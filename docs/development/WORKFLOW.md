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
- Chromium installation and isolated service smoke (`bash scripts/check-services.sh` with explicit opt-in and disposable Redis)
- bash scripts/check-boost.sh
- composer audit --locked
- npm audit --audit-level=high

Never suppress a failure or change acceptance criteria merely to make CI pass.
