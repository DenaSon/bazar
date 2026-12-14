# Decisions and prerequisites

The proposal is the business source of truth. Do not invent client choices. This log lists decisions requiring confirmation or implementation detail; defaults suggested here are not approved.

| ID | Topic | Current direction / unresolved decision | Needed by |
| --- | --- | --- | --- |
| D-01 | Branding | Repository is Bazar; final commercial brand, visual identity and assets to be supplied/approved | MVP-01 |
| D-02 | Localization | Dari, Pashto, English confirmed in proposal; technical defaults implemented: fa_AF, ps, en; Asia/Kabul display timezone. Locale preference persistence merged in MVP-02A; owner approved Spatie Translatable for managed content. Full content translations and native-speaker review remain pending | MVP-01/02A |
| D-03 | Auth | Email/password, signed email verification and password broker are implemented as the provisional development path; production email service and final account identifier require owner confirmation. Optional phone is unverified contact only. No SMS or phone-only login is implemented. | MVP-02A / release |
| D-04 | Taxonomy and locations | Initial category/attribute catalog and Afghanistan province/city/area data still require approval. MVP-03 implements editable multilingual records and hierarchy without inventing seed data | MVP-03 |
| D-05 | Listing policy | Media limits, expiry, edit/review behavior, view-count rules, tariff and promotion duration | MVP-04/08 |
| D-06 | Currency | AFN and USD are candidates, not fixed contract values; approve currency set, minor-unit precision and rounding | MVP-01/08 |
| D-07 | Shop and shipping | Required seller data, fulfillment rules, fixed/seller-set delivery charges and allowed order transitions | MVP-06/07 |
| D-08 | Payment | One gateway; merchant account, documented API, callback verification, supported currencies and sandbox access | MVP-08 |
| D-09 | Commission and settlement | Approve commission percentage/basis, rounding, eligibility, cancellation and manual settlement policy | MVP-08 |
| D-10 | Content and hosting | Terms/privacy, content translations, production server/domain, backup retention and operational ownership | MVP-09 |
| D-11 | Schedule | Proposal overall estimate changed to five weeks but its detailed breakdown remains twelve weeks; provisional five-week roadmap requires confirmation | MVP-00 |
| D-12 | Repository visibility | Current repository public; do not commit confidential client material or credentials. Owner controls visibility and branch protection | All |

## Gateway blocker

If the selected payment service cannot support the required merchant account or currencies, document the blocker and obtain written agreement on a replacement or revised scope. Do not silently substitute an Iranian provider, a fake successful payment, or an unapproved cash/manual payment method. Sandbox or mock tests alone are not production payment acceptance.

## Scope decisions

The MVP does not include internal chat, automatic exchange conversion, multi-seller carts, complex product variants, automated settlement, carrier integration or a native app. The Post-MVP backlog remains separate. Update this log and the affected FR/AC only after owner approval.

### MVP-04A technical decisions

FR-02 foundation uses integer minor-unit amounts and a three-character original currency code (nullable with no amount), fixed/negotiable price types, pending_review/published/rejected/expired/inactive statuses, moderation metadata and explicit contact visibility flags defaulting to hidden. AFN/USD remain candidates; no final currency allowlist, expiry duration, paid tariff, editing/re-review or renewal rules have been invented. Define these and transactional category/location/attribute validation in the owning slices before opening writes; base model visibility is not a paid-publication authorization or a public query. Direct contact presentation must use an explicit authorized projection, never unrestricted model serialization. Listing permissions are defined centrally in AccessPermission and checked with ownership/verification; default user and seller roles can manage their own listings, verified admins with the relevant permissions can review and manage all listings. Hard delete and admin renewal of someone else's listing are not granted. No new roles or dependencies.

MVP-04B provisional catalog price configuration uses LISTING_CURRENCIES (AFN,USD candidates, both with two minor digits). This is not a payment-currency approval. Fixed price requires an amount and currency; negotiable may omit both. Amounts are exact integer minor units with no floating-point conversion. At least one explicitly enabled valid contact method is required; phone uses international format, and direct HTTPS t.me/wa.me links are the initial allowlist. No public visibility, image upload or expiry duration is activated by submission. These defaults are reviewable before release.

MVP-04C provisional image defaults: optional, max six images of 5 MiB each (LISTING_MAX_IMAGES, LISTING_MAX_IMAGE_KB), JPG/PNG/WebP detected from bytes, 4096 pixels per side and 12 megapixels. The first ordered image is the cover. Livewire stages files privately with short-lived signed previews; persistent files use a dedicated private disk, guarded owner/admin streaming route, and UUID directory names. Image changes are allowed only while pending review; public delivery, published-listing re-review and image metadata/derivatives for public display remain later work. Filesystem cleanup is compensating, not transactional; process interruption or storage failure can leave inaccessible orphan files. Persist storage/app/private across deployments and ensure PHP, ingress and temporary storage accept the configured upload sizes and GD (including WebP support) and fileinfo are available.

MVP-04D introduces private admin review and owner status/history. Rejection is available for pending listings; approval requires an explicitly configured allowlist of exact free category IDs and a positive validity duration (1–365 days). Both defaults disable approval; D-05 and paid eligibility remain unapproved. No public routes or public original media are introduced. Reviewed content and image order are checked against a server-generated review fingerprint under the listing lock. A changed or already-reviewed listing must be reloaded, not silently approved. Owner editing, renewal, expiry processing, deactivation and public browsing remain later slices. Do not enable publication configuration on production before the owner approves it, and integrate tariff eligibility before paid categories can publish.
