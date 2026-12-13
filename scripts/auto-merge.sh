#!/usr/bin/env bash
set -euo pipefail

skip() { printf '::notice::%s\n' "$*"; exit 0; }
fail() { printf '::error::%s\n' "$*" >&2; exit 1; }

# Restricted to this repository. Inputs come from GitHub event/API metadata,
# not a PR title, body, artifact, or code checkout.
[[ "${GITHUB_REPOSITORY:-}" == 'DenaSon/bazar' ]] || skip 'Repository not eligible.'
[[ "${GITHUB_EVENT_NAME:-}" == 'workflow_run' ]] || skip 'Not a CI completion event.'
api="repos/$GITHUB_REPOSITORY"
run_id="$(jq -er '.workflow_run.id' "$GITHUB_EVENT_PATH")"
attempt="$(jq -er '.workflow_run.run_attempt' "$GITHUB_EVENT_PATH")"
[[ "$run_id" =~ ^[0-9]+$ && "$attempt" =~ ^[0-9]+$ ]] || fail 'Invalid run metadata.'

run="$(gh api "$api/actions/runs/$run_id")"
workflow_id="$(gh api "$api/actions/workflows/ci.yml" --jq '.id')"
jq -e --arg repo "$GITHUB_REPOSITORY" --argjson workflow "$workflow_id" --argjson attempt "$attempt" '
    .workflow_id == $workflow and .path == ".github/workflows/ci.yml"
    and .run_attempt == $attempt and .status == "completed" and .conclusion == "success"
    and .head_repository.full_name == $repo
    and (.event == "pull_request" or .event == "workflow_dispatch")
    and .head_branch != "master"
' <<< "$run" >/dev/null || skip 'CI run is no longer eligible.'

head="$(jq -er '.head_sha' <<< "$run")"
branch="$(jq -er '.head_branch' <<< "$run")"
[[ "$head" =~ ^[0-9a-f]{40}$ ]] || fail 'Invalid commit SHA.'
git check-ref-format "refs/heads/$branch" || fail 'Invalid branch.'
latest="$(gh api --method GET "$api/actions/workflows/ci.yml/runs" -f head_sha="$head" -f per_page=1 --jq '.workflow_runs[0].id')"
[[ "$latest" == "$run_id" ]] || skip 'A newer CI run exists for this revision.'

# A successful overall workflow alone is insufficient: every named verify gate
# must actually have run and succeeded (not skipped or continue-on-error).
jobs="$(gh api "$api/actions/runs/$run_id/jobs?filter=latest&per_page=100")"
jq -e '
    [.jobs[] | select(.name == "verify")] as $v |
    ($v | length) == 1 and $v[0].conclusion == "success"
    and ([
        "Validate development setup", "Install locked dependencies",
        "Audit PHP dependencies", "Audit frontend dependencies", "Code style",
        "Static analysis", "SQLite tests", "MySQL tests",
        "Install and verify headless Chromium",
        "Database queue and browser smoke", "Production startup smoke", "Verify Boost MCP"
    ] | all(.[]; . as $name | any($v[0].steps[]; .name == $name and .conclusion == "success")))
' <<< "$jobs" >/dev/null || fail 'A required CI gate is missing or not successful.'

# Require a strict, active ruleset on master to close the race between the
# final base check and the merge API call. Never bypass repository rules.
base_info="$(gh api "$api/branches/master")"
jq -e '.protected == true' <<< "$base_info" >/dev/null || skip 'Configure master protection before enabling automatic merges.'
if ! rules="$(gh api "$api/rules/branches/master")"; then
    skip 'Could not verify active master rules; no merge attempted.'
fi
jq -e '
    any(.[]; .type == "pull_request")
    and any(.[]; .type == "required_status_checks"
        and .parameters.strict_required_status_checks_policy == true
        and any(.parameters.required_status_checks[]; .context == "verify" or .context == "Bazar CI / verify"))
' <<< "$rules" >/dev/null || skip 'An active strict ruleset requiring pull requests and the verify check is required.'
master="$(jq -er '.commit.sha' <<< "$base_info")"
[[ "$master" =~ ^[0-9a-f]{40}$ ]] || fail 'Invalid master SHA.'

prs="$(gh api --method GET "$api/pulls" -f state=open -f base=master -f head="DenaSon:$branch" -f per_page=100)"
eligible="$(jq -c --arg repo "$GITHUB_REPOSITORY" --arg head "$head" '
    map(select(.state == "open" and .draft == false and .base.ref == "master"
        and .head.repo.full_name == $repo and .head.sha == $head
        and .author_association == "OWNER" and .user.login == "DenaSon"
        and (any(.labels[]; .name == "no-auto-merge") | not)))
' <<< "$prs")"
[[ "$(jq 'length' <<< "$eligible")" == 1 ]] || skip 'No unique eligible owner-authored pull request (drafts, forks and no-auto-merge are excluded).'
number="$(jq -er '.[0].number' <<< "$eligible")"
[[ "$number" =~ ^[0-9]+$ ]] || fail 'Invalid pull request number.'

# A normal PR run tests GitHub's merge ref against the recorded base. A
# dispatch run (including a Pint repair) tests head directly, so master must
# already be an ancestor of that head.
if [[ "$(jq -r '.event' <<< "$run")" == 'pull_request' ]]; then
    jq -e --argjson number "$number" --arg head "$head" --arg master "$master" '
        any(.pull_requests[]; .number == $number and .head.sha == $head
            and .base.ref == "master" and .base.sha == $master)
    ' <<< "$run" >/dev/null || skip 'The tested base has changed or is unknown; update and retest the PR.'
else
    comparison="$(gh api "$api/compare/$master...$head" --jq '.status')"
    [[ "$comparison" == 'ahead' || "$comparison" == 'identical' ]] || skip 'Dispatch did not test a head containing current master.'
fi

# CI/security gate changes require one explicit review, not a self-approval.
# Include previous_filename so renames cannot evade the gate.
pr="$(gh api "$api/pulls/$number")"
file_count="$(jq -er '.changed_files' <<< "$pr")"
files="$(gh api --paginate --slurp "$api/pulls/$number/files?per_page=100")"
[[ "$(jq 'add | length' <<< "$files")" == "$file_count" ]] || skip 'Could not inspect every changed file.'
if jq -e '
    def sensitive:
        startswith(".github/workflows/") or startswith(".github/actions/")
        or startswith("scripts/") or . == "phpunit.xml" or . == "phpunit.xml.dist"
        or startswith("pint.json") or startswith("phpstan.")
        or startswith("playwright.config.");
    add | any(.[]; (.filename | sensitive) or ((.previous_filename // "") | sensitive))
' <<< "$files" >/dev/null; then
    skip 'CI/tooling changes require explicit review and merge.'
fi

# Re-read live state immediately before the atomic expected-head merge.
# The strict required-check ruleset must remain in force; no admin bypass.
pr="$(gh api "$api/pulls/$number")"
jq -e --arg repo "$GITHUB_REPOSITORY" --arg head "$head" --arg master "$master" '
    .state == "open" and .merged == false and .draft == false and .mergeable == true
    and .head.repo.full_name == $repo and .head.sha == $head
    and .base.ref == "master" and .base.sha == $master
    and .author_association == "OWNER" and .user.login == "DenaSon"
    and (any(.labels[]; .name == "no-auto-merge") | not)
' <<< "$pr" >/dev/null || skip 'PR eligibility changed or mergeability is not confirmed.'
[[ "$(gh api "$api/branches/master" --jq '.commit.sha')" == "$master" ]] || skip 'Master moved; retest is required.'

result="$(gh api --method PUT "$api/pulls/$number/merge" -f sha="$head" -f merge_method=squash)"
jq -e '.merged == true' <<< "$result" >/dev/null || fail 'GitHub did not merge the PR.'
printf 'Merged PR #%s at verified head %s.\n' "$number" "$head"
# Token-authenticated merges may not trigger a push workflow. Dispatch a
# post-merge check explicitly; master runs are excluded from auto-merge.
gh workflow run ci.yml --repo "$GITHUB_REPOSITORY" --ref master
