# Bazar UI foundation and mandatory development standard

Status: MVP-01B; merged after successful PR CI. Applies to every later MVP phase. This is the owner-approved technical approach, not final client branding or an expansion of the commercial proposal.

## 1. Technology and component hierarchy

| Layer | Standard |
| --- | --- |
| Application | Laravel 13 / PHP 8.4 / MySQL 8.4; server-side validation and authorization |
| Interactive pages and state | Livewire 4 (locked 4.4.11) |
| UI components | Mary UI (locked 2.9.11), first choice |
| Theme and missing primitives | daisyUI 5 (locked 5.8.3) |
| Layout and responsive utilities | Tailwind CSS 4 (locked 4.3.5) |
| Browser-only behavior | Alpine supplied by Livewire; no second Alpine installation |

Inspect the installed component API or version-matched docs before writing UI. Use Mary UI when a suitable component exists. For missing primitives, compose daisyUI and semantic HTML; use Tailwind utilities for layout. Custom components are justified by real reuse or missing functionality, not preference. Do not build replacements for inputs, tables, dialogs, loading indicators or other available primitives. No separate SPA, Vue/React/Flux UI, or new frontend package without approval.

All interactive screens and workflows are full-stack Livewire slices: backend, UI, authorization, validation and tests in the same phase. Static content and reusable semantic markup may use Blade without artificial Livewire state. Avoid excessive nested components and abstract frameworks.

## 2. Shared layouts and theme

- `resources/views/components/layouts/base.blade.php`: one document root, locale HTML attributes, shared Mary Nav, Vite, Livewire assets, accessible skip link and a single Mary Toast host.
- `layouts.app`: public pages; `layouts.auth`: responsive Mary Card for authentication with a desktop-only introduction; `layouts.panel`: shared user/seller/admin panel shell, optional navigation slot. These layouts do not create auth routes, roles or product functionality. Use Livewire full-page layout selection (`#[Layout]` or the supported route/page layout API); the default namespace `layouts::app` maps to the existing public layout. Build actual role navigation with Mary Menu/Main/Drawer when routes are implemented and authorized.
- `resources/css/app.css`: provisional named light and dark daisyUI themes (`bazar` and `bazar-dark`). Use semantic utility classes, not hard-coded per-page colors. Final client brand can replace the centralized tokens without rewriting screens.

| Token | Value | Use |
| --- | --- | --- |
| primary | #0f766e | Main action and emphasis |
| secondary | #334155 | Secondary action |
| accent | #0e7490 | Complementary emphasis |
| neutral | #1e293b | Neutral strong surfaces |
| base-100 / 200 / 300 | #ffffff / #f8fafc / #e2e8f0 | Surface / background / border |
| base-content | #0f172a | Main text |
| info / success | #075985 / #166534 | Information / confirmation |
| warning / error | #854d0e / #b91c1c | Attention / error |

Content colors for semantic strong colors are white. Field/selector radius 0.5rem, box radius 0.75rem, border 1px. Prefer restrained borders and shadows, generous spacing, consistent section headers and a single clear primary action. The owner approved dark mode in MVP-03-UI: Mary ThemeToggle selects the named light/dark themes, persists locally, and preserves locale direction. Mobile consumer navigation uses the daisyUI Dock; reserve safe-area space and provide real accessible destinations only.

MVP-02B-3 adds the self-hosted variable Vazirmatn 33.003 for RTL, with Noto Sans Arabic / Noto Naskh Arabic / Tahoma / Arial fallbacks. English retains Noto Sans / system sans. The unmodified upstream WOFF2 is pinned to commit 83629f877e8f084cc07b47030b5d3a0ff06c76ec under SIL OFL 1.1 (license in resources/fonts/OFL.txt); Vite bundles the local asset, with font-display: swap. MVP-PERF-01 preloads the versioned font in the shared RTL document head, but not for English, and restricts Tailwind detection to explicit source directories. Preserve the full font for Dari/Pashto glyph coverage. No external font service. Verify actual Dari/Pashto glyph rendering and native-speaker copy before release. Source: https://github.com/rastikerdar/vazirmatn/tree/v33.003.

## 3. Livewire 4 usage

| Capability | Use / guardrail |
| --- | --- |
| Full-page components, Route::livewire, Layout | Interactive pages; choose app/auth/panel shell. Use version-matched APIs. |
| Single-file / multi-file / class components | Simple cohesive component vs larger separated PHP and markup; follow existing conventions, no forced conversion. |
| Form Objects, Validate, rules(), wire:model | Reusable form state and server validation. Use submit or blur by default, debounce live search; do not send a request per keystroke unnecessarily. |
| Computed | Derived query/state, not uncontrolled repeated heavy queries. |
| Locked | Protect immutable IDs/state from client mutation, never replace policies or scoped queries. |
| Url | Shareable category, city, currency, search/sort and pagination; validate query input. |
| Session | Non-sensitive transient UI preference only; avoid storing secrets or authoritative money state. |
| WithPagination | Bounded listing/table result sets, reset page when filters change. |
| WithFileUploads | Validate MIME, size, count, ownership; private staging and approved publication. |
| Events, reactive props and slots | Use for explicit component boundaries; avoid global event spaghetti and duplicated state. |
| Navigate, wire:current | Internal GET navigation and active menu styling. Full reload for locale/root direction changes or authentication/security context changes when required. Never use navigation for a mutation. |
| wire:loading, wire:target, data-loading, disabled submit | Targeted feedback, avoid duplicate submits; backend idempotency remains mandatory. |
| wire:confirm, Mary Modal | Accessible confirmation for destructive actions; server rechecks permissions/state. |
| wire:dirty | Unsynchronized browser/server state, not proof of database persistence. |
| Lazy / defer, Islands | Isolate slow independent read widgets only after a measured need; provide skeleton and failure states. |
| Async | Only independent fire-and-forget noncritical operations. Not payment, stock, settlement, checkout or conflicting writes. |
| wire:sort | Optional category/media reordering; validate complete ordering and ownership, persist transactionally. |
| wire:intersect | Optional progressive loading; retain accessible pagination and avoid unbounded results. |
| wire:show, wire:text, wire:ref, transitions | Small local display behavior; use native browser semantics and avoid unnecessary JS. |
| wire:poll / streaming / renderless actions | Only for a justified use case with bounded load; no internal messaging in MVP. |
| wire:ignore, scripts, JS modules | Escape hatch for approved third-party widgets; handle cleanup across navigation. |
| Testing | Test Livewire state, validation, action results, policies, tenant/owner isolation and browser-critical journeys. |

Confirm syntax against the exact locked release rather than copying examples from an unverified major/minor version. Use Livewire's native Alpine integration and minimal client-side state. Domain rules, queries and transactions remain in Laravel; components orchestrate presentation and actions.

## 4. Approved UI patterns

| Pattern | Preferred implementation |
| --- | --- |
| Forms | Mary Form, Input, Password, Select, Choices, Checkbox, Textarea, Errors, Button; Livewire Form Object for nontrivial forms. Labels, inline errors, accessible hints, submit spinner scoped to action. |
| Page headings | Mary Header, use-h1 for page title, Breadcrumbs when hierarchy helps. |
| Admin lists | Mary Table with server-side filters, sorting, bounded pagination; row policies; mobile readable layout. |
| Cards | Mary Card, Badge, Avatar, Icon; semantic headings and trusted links. |
| Modal/drawer | Mary Modal/Drawer with meaningful label, focus, cancel and action-specific pending state. |
| Notices | Mary Toast trait and shared host; Alert/Errors for persistent failure or instructions. Do not rely solely on short-lived toast for validation/security errors. |
| Empty/loading/error | Mary Loading/Progress, daisyUI Skeleton, Alert/Card; no fake data or dead buttons. Keep existing results if appropriate during loading. |
| Navigation | Mary Nav/Menu/Main/Drawer, Breadcrumbs; wire:navigate only for trusted internal GET URLs. |
| Media | Mary File/ImageLibrary/ImageGallery where suitable, use basic File first if enough. Validate and authorize server-side. |
| Mobile filters | Mary Drawer or Collapse; URL state for shareable filters, no duplicate parallel forms. |
| Order/checkout | Mary Steps only if useful; one seller/currency, transactional service logic. |

Inspect [UI-COMPONENTS.md](UI-COMPONENTS.md) for all reviewed components. Some advanced widgets require additional JS/CSS libraries: verify the exact version's requirements for Chart, DatePicker, Calendar, Editor, Signature, ImageLibrary and others before use. Do not install their dependencies preemptively or load CDN scripts in layouts. Never trust raw markup, link values, user HTML or client-provided totals.

## 5. Localization, responsive and accessibility

- All interface copy, labels, validation, empty/error states and actions use translation keys in fa_AF, ps, en. User content is unchanged. Current locale determines HTML lang and dir. Use logical start/end, ms/me, ps/pe and text-start/text-end; never assume LTR or RTL.
- Design mobile-first, check phone/tablet/desktop, no unintended horizontal scrolling; tables may use a labelled horizontal container when necessary. Use stable dimensions for images, visible focus, native buttons/links, keyboard operability, labelled fields, visible errors, and adequate contrast. Icon-only controls require accessible names. Do not communicate status with color alone.
- On mobile, target at least 44 CSS pixels for primary touch controls, keep input text at least 16 CSS pixels to avoid iOS focus zoom, allow long names/emails to wrap, and check guest and authenticated layouts at 320 and 390 CSS pixels in every locale. Test at tablet and desktop widths as well. Use semantic disclosure buttons with expanded state and Escape support rather than inaccessible custom menus.
- Use the shared page shell and consistent tokens; avoid unnecessary animation, preserve focus and test navigating back. Respect reduced motion where adding custom transitions.
- Locale changes must update the document language/direction, including after navigation; verify this with a browser test when adding the actual language selector in MVP-02.

## 6. Mandatory review / acceptance checklist

Every UI PR must:
- Identify FR/AC IDs and the page's shared layout; implement backend + UI + tests as one slice.
- Show that suitable Mary components and native Livewire features were checked first; justify any custom replacement or new dependency.
- Use the theme and logical responsive utilities, no duplicate Alpine/JS framework, no unapproved external assets.
- Check keyboard navigation, validation, loading, empty, error, success, translations and RTL/LTR relevant to the feature.
- Verify server-side authorization/ownership, validated input, rate limiting when relevant, and transactional/idempotent business actions.
- Run Pest on SQLite/MySQL, Pint, Larastan, asset build, applicable Playwright/browser tests and both security audits; do not merge on a failed or missing CI result.

MVP-01B acceptance: shared app/auth/panel layouts and theme, no new dependencies or product endpoints, rendered locale/direction and theme tests for all three languages, mobile no-overflow smoke and retained Mary/Livewire/Alpine test, synced durable agent rules, and exact-commit CI green. The full translation corpus, approved fonts/branding, real authentication and production panel navigation remain later work.

## References

- Livewire 4: https://livewire.laravel.com/docs/4.x/components ; https://livewire.laravel.com/docs/4.x/pages ; https://livewire.laravel.com/docs/4.x/navigate ; https://livewire.laravel.com/docs/4.x/islands
- Mary UI: https://mary-ui.com/docs/installation ; https://mary-ui.com/docs/components/form ; https://mary-ui.com/docs/components/toast
- daisyUI 5: https://daisyui.com/docs/themes/ ; https://daisyui.com/docs/config/ ; https://daisyui.com/components/
- Installed-source catalog: [UI-COMPONENTS.md](UI-COMPONENTS.md).

## Managed content translation

Use [LOCALIZATION.md](LOCALIZATION.md): Laravel language files for UI; Spatie Translatable JSON attributes for approved multilingual database content. Use Mary UI tabs for three-locale editorial forms when appropriate, validate all required translations on the server, and do not silently translate or overwrite user-generated text.
