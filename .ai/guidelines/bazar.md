# Bazar project rules

- Bazar is an Afghanistan-focused classifieds and multi-vendor marketplace. It is not a competition platform or a rewrite of any previous product.
- Product source of truth: docs/product/MVP.md, OVERVIEW.md, ROADMAP.md, ARCHITECTURE.md and DECISIONS.md. The requirements are derived from proposal v2.0; raise conflicts rather than invent requirements.
- Only owner-approved MVP phases may be implemented. MVP-00 is documentation alignment; implement product functionality only after the owner authorizes its phase. Post-MVP.md is a deferred backlog, not implementation authorization.
- Use Laravel 13, PHP 8.4, Livewire 4, Blade, Mary UI, Tailwind CSS 4, and MySQL 8.4. SQLite is a fast test/local option. Retain the existing Alpine integration; do not initialize a second Alpine instance.
- Keep a modular monolith and use Laravel conventions; prefer simple database-backed mechanisms. Do not add services, packages, advanced infrastructure, or product features without a clear approved need.
- Link changes and tests to FR/AC IDs. Enforce ownership and role authorization on the server, including Livewire actions.
- Listings are contact-based; shop orders have exactly one seller and one currency. No mixed currency sums or floating-point money; verify payment server-side and idempotently; keep inventory and financial updates transactional.
- Write failing tests first for security, access, money, inventory, order transitions and moderation. Cover failure, boundary and relevant concurrency cases.
- Never commit secrets, client commercial terms, private proposal links, local databases, vendor dependencies or generated frontend bundles. Commit lockfiles.
- Run tests, Pint and Larastan and check CI for the exact revision before merging. Do not weaken existing quality gates.

## AI workflow

Read the approved phase and its acceptance criteria before implementation. Consult version-matched documentation via Boost where available. Never claim executed checks without evidence. Use the repository root as the MCP working directory; never use production credentials or databases. Record unresolved product decisions instead of silently choosing a policy.
