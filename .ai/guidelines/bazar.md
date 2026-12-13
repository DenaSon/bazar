# Bazar project rules

- Bazar is an Afghanistan-focused classifieds and multi-vendor marketplace. It is not a competition platform or a rewrite of any previous product.
- Product source of truth: docs/product/MVP.md, OVERVIEW.md, ROADMAP.md, ARCHITECTURE.md and DECISIONS.md. The requirements are derived from proposal v2.0; raise conflicts rather than invent requirements.
- Only owner-approved MVP phases may be implemented. MVP-00 is documentation alignment; implement product functionality only after the owner authorizes its phase. Post-MVP.md is a deferred backlog, not implementation authorization.
- Use Laravel 13, PHP 8.4, Livewire 4, Blade, Mary UI, Tailwind CSS 4, and MySQL 8.4. SQLite is a fast test/local option. Retain the existing Alpine integration; do not initialize a second Alpine instance.
- Keep a modular monolith and use Laravel conventions; prefer simple database-backed mechanisms. Do not add services, packages, advanced infrastructure, or product features without a clear approved need.
- Link changes and tests to FR/AC IDs. Enforce ownership and role authorization on the server, including Livewire actions.
- Use Spatie Permission for named web permissions and existing role defaults (App/Enums/AccessPermission.php and DatabaseSeeder); enforce verified account, action permission and record ownership in Laravel policies. Keep admin-wide permissions separate, no blanket Gate::before admin bypass. Do not grant roles or permissions from request input.
- Listings are contact-based; shop orders have exactly one seller and one currency. No mixed currency sums or floating-point money; verify payment server-side and idempotently; keep inventory and financial updates transactional.
- Write failing tests first for security, access, money, inventory, order transitions and moderation. Cover failure, boundary and relevant concurrency cases.
- Never commit secrets, client commercial terms, private proposal links, local databases, vendor dependencies or generated frontend bundles. Commit lockfiles.
- Run tests, Pint and Larastan and check CI for the exact revision before merging. Do not weaken existing quality gates.
- The owner authorizes routine eligible PRs to merge automatically after full CI success. Follow docs/development/WORKFLOW.md: exact head, current tested base, strict master ruleset, owner-authored same-repository PR, no draft or no-auto-merge label. CI/tooling changes require explicit review. Never bypass repository rules; phase approval still applies.

## Mandatory UI and full-stack development standard

- Read [UI-GUIDELINES.md](docs/development/UI-GUIDELINES.md) before any UI work; the component inventory in [UI-COMPONENTS.md](docs/development/UI-COMPONENTS.md) is the lookup catalog.
- Deliver each approved MVP feature as a tested full-stack vertical slice. All interactive product pages and workflows must use Livewire 4; use its native capabilities when appropriate. Prefer full-page components and the existing shared layouts. Blade is appropriate for static, semantic markup and reusable presentational composition.
- Mary UI is the first choice for every supported form control, table, notification, navigation element, dialog and other UI component. Check the installed version and component API before writing custom markup. Use daisyUI 5 for theme tokens and missing primitives, then Tailwind CSS 4 for layout/responsive utilities. Do not duplicate existing components or introduce a parallel frontend framework or Alpine instance.
- Use the common Bazar layout/theme, semantic colors, locale-aware RTL/LTR, translated interface strings, accessible labels/focus, responsive layout, and predictable loading/empty/error/success states. No feature-specific hard-coded palettes, remote fonts, or unapproved frontend dependencies.
- Use Form Objects, validation, policies, locked properties, URL state, pagination, uploads, navigation and other Livewire facilities where they actually simplify requirements. Do not use every feature indiscriminately. Async/parallel operations must not compromise financial, inventory, order or authorization invariants. Always validate/authorize on the server.
- Review UI changes against the checklist in UI-GUIDELINES.md and test the actual Livewire interaction, authorization, errors, mobile layout and locale direction as relevant. Exceptions to the component hierarchy must be documented and approved; never weaken CI to pass.

## AI workflow

Read the approved phase and its acceptance criteria before implementation. Consult version-matched documentation via Boost where available. Never claim executed checks without evidence. Use the repository root as the MCP working directory; never use production credentials or databases. Record unresolved product decisions instead of silently choosing a policy.
