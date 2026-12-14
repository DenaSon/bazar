# MVP development roadmap

The owner approves phases individually. A completed imported technical baseline is not a completed Bazar MVP. Product requirements and acceptance IDs are in [MVP.md](MVP.md).

The latest proposal states a five-week overall estimate but still contains an older twelve-week breakdown. The five-week grouping below is a provisional engineering plan, subject to owner confirmation; it does not change commercial terms or waive scope. Gateway access, content and acceptance delays can affect the schedule.

| Phase | Target | Scope | Exit criteria | State |
| --- | --- | --- | --- | --- |
| MVP-00 | Week 1 | Align product docs, agent rules, scope and roadmap | No previous product requirements in active docs; approved scope traceable | Merged (documentation) |
| MVP-01 | Week 1 | Bazar technical foundation and identity, language direction, locale/timezone decisions, base UI, dependency review, CI | Bazar config and tooling consistent; exact revision green; no unapproved integrations | Merged; CI green |
| MVP-01B | Week 1 | Shared UI design system, layouts, Livewire/Mary/daisyUI conventions and tests | Mandatory UI guidelines, theme/layouts, synced agent rules, mobile and locale tests, exact revision CI green | Merged; PR CI green |
| MVP-01C | Week 1 | CI performance and standards | Locked installs, faster readiness/headless setup, all existing gates retained, exact revision CI green and timing comparison | Merged; PR #4 CI green |
| MVP-02A | Week 1 | Account registration, login/logout, recovery, profile, role foundations and language preference (FR-01, FR-11 partial) | Auth/access tests; role isolation; locale persistence; approved recovery channel for release | Merged; PR #5 CI green; production email decision pending |
| MVP-02A-L10N | Week 1 | Spatie Translatable foundation for managed multilingual content (FR-11 partial) | Locked package, deterministic fallback, JSON persistence and search tests on SQLite/MySQL; CI green | Merged; PR #6 CI green |
| MVP-02B-1 | Week 1 | Public homepage foundation: section navigation, professional product introduction, category/location presentation, listing/store sections, seller introduction, FAQ, footer, account links, three languages and initial SEO (FR-04/11 partial) | Responsive localized shell; functional links and Alpine navigation; no fake listings or dead controls; browser and feature tests | Merged; PR #7 CI green |
| MVP-02B-2 | Week 1 | Homepage visual polish: typography, spacing, hierarchy, responsive refinement and restrained motion | Owner-approved visual review on phone/tablet/desktop, three languages, accessibility and full CI green | Merged; PR #8 CI green; device preview pending |
| MVP-02B-3 | Week 1 | Final mobile-first UI integration: shared navigation, typography, authentication and account screens, locale feedback, homepage scroll state | Real account browser journeys, responsive RTL/LTR checks, full CI and device preview | Merged; PR #9 CI green; device preview pending |
| MVP-03 | Week 2 | Categories, attributes, locations and admin shell (FR-03, FR-13 partial) | Admin create/update/disable, translations, access, validation and hierarchy tests; approved seed data pending | Merged; PR #11 CI green |
| MVP-03-UI | Week 2 | Marketplace visual polish, mobile dock, dark theme and category preview discovery (FR-04/11 partial) | Theme persistence, working links, preview filtering, mobile RTL/LTR browser checks and owner device review | Merged; PR #17 CI green; owner approved initial appearance |
| MVP-04 | Week 2 | Listing lifecycle, media, moderation and counts (FR-02) | Owner/admin policies; state/media/publication tests | Pending |
| MVP-04A | Week 2 | Listing schema, model relations, state and price types, Spatie role/permission baseline and ownership policy | SQLite/MySQL schema and authorization tests; no public mutation or browse routes yet | Merged; PR #18 CI green |
| MVP-04B | Week 2 | Authorized multi-step listing submission, dynamic specifications, price/contact validation and preview | Livewire and database acceptance, idempotency, taxonomy reference integrity and full CI | Merged; PR #19 CI green |
| MVP-04C | Week 2 | Private listing image upload, preview, cover order and pending image management (FR-02/AC-02.4) | File validation, authorization, persistence, rollback and browser checks | Merged; PR #20 CI green |
| MVP-PERF-01 | Week 2 | First-load frontend performance, RTL font preload, deterministic CSS sources and versioned static asset cache (NFR-01/03/06) | Locale and real font browser regression tests, full CI; verify actual ingress cache/compression and compare cold/warm production timings | Merged; PR #21 and master CI green; production timings pending |
| MVP-04D | Week 2 | Admin moderation, audited review transitions and owner listing status (FR-02/AC-02.2; FR-13/AC-13.1/13.2) | Private review screen, optional rejection reason, guarded approval, stale-review protection and authorization tests | In review |
| MVP-05 | Week 2 | Public listing browse, search, favorites, contact, reports/support (FR-04/05) | Published-only visibility; filter/ownership/report tests | Pending |
| MVP-06 | Week 3 | Seller application, approval, shops, products and stock (FR-07/08) | Cross-seller isolation and product availability tests | Pending |
| MVP-07 | Week 3–4 | Single-shop/currency cart, checkout, orders, manual fulfillment (FR-09/10) | Amount integrity, inventory concurrency, order-state and ownership tests | Pending |
| MVP-08 | Week 4 | One approved gateway, commission, manual settlement, paid ads (FR-06/12, FR-11 currency) | Verified/idempotent callbacks; money, inventory and settlement tests; provider sandbox check if available | Pending |
| MVP-09 | Week 5 | Complete admin, localization, policies, SEO, responsive review and release (FR-11/13 and NFRs) | End-to-end acceptance, MySQL and CI green; deployment/backup and client handover | Pending |

## Gates and sequencing

- Before payment implementation, resolve gateway/merchant access, supported currencies, monetary units and settlement/commission rules. Provider-independent tests do not constitute live integration.
- Each approved product feature is a full-stack Livewire 4 / Mary UI / daisyUI vertical slice; follow [UI-GUIDELINES.md](../development/UI-GUIDELINES.md). Complete MVP-01B and MVP-01C before MVP-02A. Complete the approved identity slice before MVP-02B-1, and verify its structure before MVP-02B-2; implement real catalog/location/listing data in their owning phases.
- Establish roles, localization and money primitives early; do not build unrelated generic frameworks.
- For each phase: select FR/AC, create a short-lived branch, add tests, implement the smallest complete flow, review diff, run CI, and merge only after the approved phase and verified green checks; routine eligible PRs may be merged automatically under the documented strict ruleset, while CI/tooling changes require explicit review.
- Track phase status here when actually verified. A draft/open PR is not a completed phase. No Post-MVP implementation in this roadmap.
- Release only when all agreed MVP FRs pass, third-party prerequisites are resolved, and owner accepts the delivered scope; provide source, deployment instructions, user/seller/admin interfaces and initial admin training.
