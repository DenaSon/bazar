# Engineering workflow

## Scope and approvals

MVP-00 authorizes documentation alignment only. Subsequent product work requires owner approval of the next phase in [ROADMAP.md](../product/ROADMAP.md). Link all product changes to [MVP.md](../product/MVP.md); [POST-MVP.md](../product/POST-MVP.md) is not authorized.

## Branches and reviews

Create a short-lived branch from master (e.g. chore/tooling or feat/FR-XXX once authorized), commit focused changes, open a pull request, review the diff and wait for the repository CI verify check before merging. Do not force-push or delete master. This convention is documented; actual branch protection must be configured by a repository administrator.

Recommended protection: target master; require pull requests and the verify status check from repository CI; require current branch checks before merge; block force pushes and deletion. For a solo maintainer do not require a reviewer count that prevents merging. Confirm actual repository settings; documentation does not enable branch protection.

## Test-driven development

1. Select an approved functional requirement (FR) and acceptance criterion (AC) before any product work.
2. Write a failing test that expresses the expected behavior; demonstrate the relevant failure.
3. Implement the smallest change that passes the test.
4. Refactor with all relevant tests green.
5. Link FR/AC and test evidence in the pull request; run CI.

Use tests/Unit for pure logic and tests/Feature for HTTP, Livewire, integration and database behavior. Tests/Fixtures holds technical test fixtures. Use Pest, with Laravel TestCase for feature tests. Use RefreshDatabase when database isolation is required; never connect test runs to production. SQLite is the fast suite; MySQL is the integration gate. Prefer explicit assertions of outcomes, authorization denials and edge cases. Keep technical smoke tests separate from future business requirements.

## Required checks

- composer validate --strict
- npm run build
- php artisan test (SQLite and MySQL)
- vendor/bin/pint --test
- vendor/bin/phpstan analyse --no-progress
- Headless Chromium installation, real browser launch and isolated service smoke (`bash scripts/check-services.sh` with explicit opt-in and an isolated temporary SQLite database)
- Production startup smoke: run the post-deploy hook twice on an isolated temporary database and verify the resulting caches, roles, migrations, static assets and permissions.
- bash scripts/check-boost.sh
- composer audit --locked
- npm audit --audit-level=high

Never suppress a failure or change acceptance criteria merely to make CI pass.

## CI performance standard (MVP-01C)

- Keep the workflow/job identity (Bazar CI / verify), all required checks, read-only verification permissions and cancellation of superseded runs. Run on PRs to master, pushes to master and manual dispatch; do not skip a required check based on changed paths.
- Install from both lockfiles on every run. Cache Composer package download archives by OS, architecture, PHP version and composer.lock; keep the existing setup-node npm download cache. Never cache .env, credentials, database data, vendor or node_modules as a substitute for installation. Cold runs must work without caches.
- Keep disposable MySQL 8.4; no Redis service is required. Use short readiness polling with bounded retries; MySQL probes TCP rather than the temporary initialization socket. Do not replace readiness with arbitrary sleeps or skip actual database tests.
- Use Playwright's version-matched Chromium headless shell (the current configuration has no headed channel). First try existing runner libraries and launch a real browser. If installation/launch fails, install system dependencies and repeat the launch. The complete Playwright suite and real database queue/cache smoke must run and pass. If headed browsers, recording requirements or other engines are added, revisit the installation policy.
- Run both dependency audits before slower checks; no advisory exclusions or continue-on-error. Build and verify the actual assets, test on SQLite and MySQL, run Pint, Larastan, Boost MCP and browser tests as before.
- Measure elapsed step times from GitHub Actions job logs, separately noting queue time and cache state. The successful pre-optimization reference is [49093045671](https://github.com/DenaSon/bazar/actions/runs/49093045671): approximately 43 s Chromium setup, 28 s historical container startup (before Redis removal), 11 s dependency setup/build, 2 s combined PHP test suites and 8 s service/browser smoke. Treat the first new execution as validation, not a guaranteed speedup. Evaluate repeated warm/cold runs before adding parallel jobs. At the current suite size the extra runner setup cost outweighs splitting the two short database suites; reconsider as tests grow.

Official references: https://playwright.dev/docs/browsers#chromium-headless-shell and https://docs.github.com/en/actions/concepts/workflows-and-actions/dependency-caching.

## Automatic Pint repair

The existing read-only `verify` job still runs the locked `vendor/bin/pint --test` gate. Only when that step fails on a trusted same-repository pull request (not master, forks or Dependabot), a separate `auto-format` job installs from the existing lockfile without Composer scripts/plugins, applies Pint, checks the result, and commits only tracked PHP changes to the exact PR branch. It checks the remote head before a normal, non-force push; the repair job itself never pushes to master or merges. Only this repair job requests `contents: write` and `actions: write`. Repository policy must allow these permissions; do not broaden them for forks or use pull_request_target.

The original failing revision remains red. The bot explicitly dispatches the same complete CI on the newly pushed branch because GITHUB_TOKEN push events do not guarantee a fresh run. The new head must pass every check, including Pint, before merge; check workflow_dispatch runs for that SHA as well as pull_request runs. A dispatch check may not appear in the PR Checks tab. If repository settings or required PR checks block this route, run the usual PR verification on the new commit through an authorized maintainer action. No bypass, retry loop or continue-on-error. On unrelated failures, master, forks or dispatch runs, automatic repair does not run. Locally run `vendor/bin/pint` before committing, then `vendor/bin/pint --test`. See https://docs.github.com/en/actions/concepts/security/github_token.


## Owner-approved automatic merge

Routine owner-authored, non-draft same-repository PRs to master are eligible for squash merge after all Bazar CI verify gates succeed on the current head and the tested base is still current. Owner approval of the product phase remains necessary; a separate per-PR approval is no longer needed for eligible changes. Add the `no-auto-merge` label or keep a PR in draft to hold it. Fork PRs, non-owner PRs, stale or failed runs, ambiguous mergeability, and changes to CI workflows/actions, scripts or check configuration require explicit review. Never bypass required checks or repository rules.

`Bazar Auto Merge` uses the trusted default-branch workflow on successful Bazar CI completion, including workflow_dispatch after Pint repair. It checks every required verify step, live PR identity, exact head SHA and tested base; it does not execute PR code or consume PR artifacts. The merge API includes the expected head SHA and uses squash; a separate master CI dispatch follows a successful merge. No automatic rebase, force-push, or branch deletion. A new failure or moved base leaves the PR unmerged.

**One-time repository administrator prerequisite:** create an active branch ruleset targeting master with Require a pull request before merging (zero required approvals for the solo maintainer), Require status checks to pass (select the actual `verify` check from Bazar CI), Require branches to be up to date before merging, no bypass actors, and block force pushes/deletion. The automation deliberately refuses to merge unless it can read an active strict ruleset with these PR and status-check requirements. The repository's native per-PR auto-merge setting is not needed. GitHub Actions permissions must allow the isolated merge job's contents/actions write scopes. A dispatch check that does not satisfy the ruleset must not be bypassed.

The auto-merge workflow must first exist on master. Review and merge this tooling bootstrap after CI; the first eligible product PR and the Pint-repair dispatch path must be observed before claiming end-to-end automation is proven.
