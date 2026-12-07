# Racer project rules

- This repository is a clean rewrite; do not copy legacy architecture or data.
- Use Laravel 13, Livewire 4, Mary UI, Tailwind 4 and daisyUI 5. Alpine is supplied by Livewire; never initialize a second Alpine instance.
- Use PHP 8.4 or newer compatible versions, MySQL 8.4 for database integration, and isolated SQLite for fast tests.
- Do not implement unapproved business rules or post-MVP scope. Link accepted functionality to FR and AC identifiers.
- Write failing tests first for security, access, financial and competition domain rules. Verify success, negative, boundary and relevant concurrency cases.
- Never commit secrets, local databases, vendor dependencies or generated frontend bundles. Commit dependency lockfiles.
- Run tests, Pint and Larastan before merging. Do not remove failing tests or weaken quality gates to make a run pass.

## Scope gate

Until the project owner explicitly authorizes implementation, limit changes to infrastructure, tooling, documentation, and technical verification. Do not implement product features, business routes, domain migrations, or product screens. Technical smoke-test fixtures are allowed only in tests.

## AI workflow

Consult version-matched documentation via Boost when available. Run relevant tests before and after changes; never claim an executed result without evidence. Use the repository root as the MCP working directory. Do not run agents against production credentials or production databases.
