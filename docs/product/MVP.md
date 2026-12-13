# MVP — functional requirements and acceptance criteria

Source: proposal v2.0, sections 2–4. Each FR has acceptance criteria (AC) that are implementation/test targets, not claims of delivered functionality. All product FRs are pending until their approved phase passes verification.

## FR-01 — Accounts and profiles (§2.1)

Registration and login using phone or email and password; one verification/recovery method depending on the available service. Edit name, contact, password and preferred language. Personal dashboard for listings, favorites and orders; apply to become a seller.

- AC-01.1: A visitor can register, sign in/out and use the approved recovery method. Invalid credentials and duplicate identifiers are handled safely.
- AC-01.2: A user can edit their own profile and see only their own dashboard records. Unauthorized access fails.
- AC-01.3: A user can submit a seller application without acquiring seller privileges automatically.

## FR-02 — Listings and moderation (§2.2)

Create listings with title, description, category, location, fixed/negotiable price, currency, contact and multiple images (configurable count/size). Basic category attributes. States: pending review, published, rejected, expired, inactive. Edit, remove from public view, renew and see view count. Administrator approves/rejects with optional reason.

- AC-02.1: A valid submission is saved; invalid category/location/price/currency/media is rejected. Only the owner or authorized administrator can manage it.
- AC-02.2: Only eligible published listings appear publicly; rejection reason is visible to the owner; expired or inactive listings are hidden.
- AC-02.3: The owner can edit, renew, deactivate and see view counts; moderation and paid-publication rules remain enforced.
- AC-02.4: Images respect configured limits and validated file types; unauthorized private media is not exposed.

## FR-03 — Categories and locations (§2.3)

Administrator manages categories/subcategories, activation and basic text/number/select attributes. Seed initial categories (e.g. property, vehicles, digital goods, services, employment) only from approved data. Manage province, city, area hierarchy.

- AC-03.1: Admin can create/update/disable categories, attributes and locations; regular users cannot.
- AC-03.2: A listing uses valid active taxonomy and compatible location/attribute values. No complex conditional form engine or interactive map.

## FR-04 — Browse, search and favorites (§2.4)

Homepage with location, categories, new/featured listings. Listing index/detail with pictures, specifications, price and contact. Simple title/description search; category, city, currency, same-currency price range; newest/price sort, pagination. Similar listings by category/location. Favorite and direct share link.

- AC-04.1: Search/filter/sort returns eligible published listings and never compares different currency amounts as equivalent.
- AC-04.2: Detail and similar listing pages exclude unavailable content; direct links work.
- AC-04.3: Signed-in users can add/remove own favorites without duplicates; visitors can browse without an account.

## FR-05 — Contact, trust and support (§2.5)

Show contact details according to advertiser settings; phone or external messenger link where valid. Report listings with reason and short text. Support contact form and admin review.

- AC-05.1: Hidden contact details are not leaked; valid contact links render safely.
- AC-05.2: Reports and support submissions can be reviewed by administrators; private details are not publicly visible. Rate limits protect submission endpoints.
- AC-05.3: No internal chat, secure calling or advanced dispute system is introduced.

## FR-06 — Paid listing services (§2.6)

Configurable publication tariffs by selected category; fixed-duration featured/promotion services; payment status and activation after verified payment; user/admin service purchase history.

- AC-06.1: Admin can configure applicable prices and durations. Users see the amount/currency before purchase.
- AC-06.2: Unverified/failed payment never activates paid services. Verified payment activates only the purchased benefit once; expiration is respected.
- AC-06.3: Purchase history is correctly scoped to the user and admin. No automatic recurring ladder or targeting.

## FR-07 — Seller approval and shops (§3.1)

Seller request with name, description, contact; admin approval/rejection. Public shop name, image, description and active products. Seller dashboard for its own data.

- AC-07.1: Only approved sellers receive seller capabilities; rejected/pending applicants cannot publish products.
- AC-07.2: Public shop displays eligible products; seller cannot read or change other sellers' private data.
- AC-07.3: Owner/admin can manage permitted shop details and see seller application state.

## FR-08 — Products and stock (§3.2)

Create/update/activate/deactivate products with title, description, category, images, price, currency, quantity. Public product list/detail shows shop and purchase action. One price and one stock quantity per product.

- AC-08.1: Approved sellers can manage their own products; invalid amount, currency, stock or files fail validation.
- AC-08.2: Inactive/unavailable items cannot be purchased; public pages expose only eligible items. No variant, warehouse or bulk import.

## FR-09 — Cart and checkout (§3.3)

Single-shop, single-currency cart; add/remove/change quantity; recipient name, phone, delivery address and note. Show subtotal and seller-defined/fixed shipping fee before payment. Unique order number, amount, currency, payment state and order history.

- AC-09.1: Mixed seller/currency items cannot form a checkout; invalid quantity or unavailable stock is rejected.
- AC-09.2: Server calculates authoritative amounts using persisted prices and shipping; client-submitted totals are not trusted. Preserve agreed order line prices and currency.
- AC-09.3: Buyer can see only their orders and seller only their shop orders. Repeated checkout cannot create unintended duplicate payment effects.

## FR-10 — Order fulfillment and stock integrity (§3.4)

Order states: awaiting payment, paid, preparing, shipped, delivered, canceled. Stock control at order/confirmation and restoration on eligible cancellation. Seller coordinates shipping manually.

- AC-10.1: Enforce permitted status transitions and role checks; payment state cannot be forged by a seller or browser.
- AC-10.2: Stock cannot become negative or be restored twice. Concurrent purchases/cancellations preserve inventory consistency.
- AC-10.3: Seller can record shipment and delivery manually; no carrier integration, automatic refund or multi-seller order splitting.

## FR-11 — Language and currencies (§4.1)

Dari, Pashto, English UI; select/save language; agreed translations for fixed texts/categories; direction follows language. Define approved currencies, store amount and currency for listing, product, order and transaction. Display original amounts; pay in supported gateway currencies.

- AC-11.1: All MVP journeys use the selected UI language and correct RTL/LTR. User-generated text remains unchanged.
- AC-11.2: Currency codes and monetary units are validated. Price sorting, financial summaries and payment reconciliation are per currency.
- AC-11.3: Unsupported payment currency is not accepted. No live conversion or automated translation.

## FR-12 — Payment, commission and settlement (§4.2)

Integrate one documented, approved gateway with active merchant account; store transaction ID, amount, currency, status; verify server-side. Basic commission on completed sales, seller share, reporting by currency, manual settlement records.

- AC-12.1: A payment is marked successful only after verified provider response matching the expected transaction, amount and currency.
- AC-12.2: Replayed or duplicate callbacks cannot double-pay, duplicate benefits or duplicate stock/ledger effects. Failed/unknown callbacks do not activate service or mark order paid.
- AC-12.3: Commission and seller share use consistent monetary rounding and are recorded once for an eligible completed sale. Reports never combine currencies.
- AC-12.4: Admin can record manual settlement with amount, currency and reference without double-settling eligible balances; sellers see their own records only.
- AC-12.5: Post-payment cancellation is handled manually by admin; no automated refund, wallet, escrow or direct multi-seller disbursement. Live gateway delivery depends on approved provider credentials and supported currencies.

## FR-13 — Central administration (§4.3)

Manage account status, sellers, shops, categories, locations, listings, products, reports, orders, payments, listing tariffs, commission, manual settlement, support and general settings. Basic counts and sales per currency. Terms and privacy pages.

- AC-13.1: Authorized administrator can manage these records; normal users and sellers cannot enter administrative actions.
- AC-13.2: Dashboard counts and per-currency totals reflect recorded data; critical administrative and financial actions are auditable.
- AC-13.3: Public terms/privacy pages display owner-approved content; support/report handling is recorded.

## Cross-cutting acceptance

All FRs must satisfy [architecture and quality requirements](ARCHITECTURE.md). Phase-specific choices pending approval are tracked in [DECISIONS.md](DECISIONS.md). Do not implement [Post-MVP](POST-MVP.md) features to satisfy MVP criteria.
