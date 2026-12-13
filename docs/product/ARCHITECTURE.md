# Architecture and non-functional requirements

Source: proposal v2.0, section 5. Implementation guidance below translates the requirements into engineering checks; it does not add commercial scope.

## Technical architecture

Modular monolith: public site, user panel, seller panel and administrator panel share one Laravel application and MySQL database. Use Laravel 13, PHP 8.4, Livewire 4, Blade kits, Mary UI and Tailwind CSS. Prefer standard Eloquent, policies, form validation, actions/services where justified and database transactions. Do not introduce microservices, separate SPA, dedicated search clusters or additional infrastructure unless explicitly approved.

All interactive MVP screens use Livewire 4, Mary UI first, daisyUI 5 for theme/complementary primitives, and Tailwind CSS 4 for responsive composition. Deliver backend, UI and tests together; share the app/auth/panel shells and follow the mandatory [UI development standard](../development/UI-GUIDELINES.md).

Logical modules: Identity, Taxonomy/Locations, Classifieds, Marketplace/Catalog, Orders, Payments/Finance, Administration/Support. These are boundaries, not instructions to create a custom package framework.

## Non-functional requirements

| ID | Requirement | Verification target |
| --- | --- | --- |
| NFR-01 | Responsive UI; mobile/tablet/desktop, clear validation, RTL/LTR | Check core journeys at representative viewport sizes and all approved languages |
| NFR-02 | Server-side authorization, password hashing, input validation, sensitive-action throttling, HTTPS | Negative authorization tests for routes and Livewire actions; secure production configuration |
| NFR-03 | Efficient listings and images, indexes, pagination, avoid N+1 | Review query plans/indexes for main filters and verify bounded page size; no unsupported capacity guarantee |
| NFR-04 | SEO-friendly public URLs, titles, descriptions, basic sitemap | Verify metadata and sitemap contain only public eligible pages; private/admin pages excluded |
| NFR-05 | Logging, backup and recoverability | Document database/media backup and restore, test recovery in safe environment; exclude secrets from logs |
| NFR-06 | Maintainability and tests | Migrations, readable modules, Pest tests, Pint, Larastan and CI for exact commit |

## Domain invariants

- Classifieds and shop orders are distinct. A listing is not a purchasable product.
- Use explicit owner/seller IDs and server-side policies. Public queries must apply publication/activation rules.
- Monetary values must use exact arithmetic and explicit ISO currency; decide storage/rounding before finance implementation. Never aggregate different currencies into one amount.
- One shop and one currency per order. Snapshot commercial amounts and verify gateway callbacks against the expected order/service purchase. Prevent duplicate processing.
- Inventory adjustments and financial records require transactional updates and replay/concurrency tests. Audit logs are not the financial ledger.
- Admin controls moderation and seller approval; public access must never bypass those gates.
- UTC for persisted timestamps; Asia/Kabul is the MVP-01 display timezone; the technical locale codes are fa_AF, ps and en. The final translations and product-level language preference behavior are verified in later phases.
- Use the existing locked stack and database-backed search/queue/cache where sufficient. The owner removed Horizon and Reverb. Redis is an optional framework driver, not a runtime dependency. Standard database queue workers and database-backed cache and sessions are sufficient for MVP. No product chat channels.

See [development stack](../development/STACK.md), [workflow](../development/WORKFLOW.md) and [decisions](DECISIONS.md).
