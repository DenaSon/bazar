# Public homepage

MVP-02B is split into three independently reviewed stages.

## Stage 1 — structure and behavior

FR-04 and FR-11 partial. Retain the shared Bazar app layout, native Laravel locale files and the existing Livewire locale selector and identity pages. The public editorial page is server-rendered Blade, with Mary Card/Button/Badge/Icon, daisyUI primitives and Tailwind responsive layout. No artificial server-side state is needed before real search/catalog data exists.

Sections: hero and registration/account action, two transaction paths, illustrative category topics and planned location filters, explicitly unavailable listing and shop sections, seller introduction, FAQ and footer. Links point only to real routes or existing section anchors. Do not show fake inventory, counts, testimonials, prices, shop approvals or unsupported payment guarantees. Category examples are explanatory text, not seeded taxonomy or selectable filters. Actual search, location selection, category queries, ads and store data belong to their approved feature phases.

Use the Alpine runtime bundled with Livewire for the mobile section navigation, with a named toggle, expanded state, Escape handling, focus restoration and reduced-motion support. FAQ uses native details/summary with daisyUI collapse styling rather than an unlabeled checkbox. All copy has matching Dari, Pashto and English keys; the existing language selector applies the document direction. Translation copy still needs native-speaker review. Localized metadata provides title and description; do not generate fake hreflang URLs, since the current language preference is session/account-based.

## Stage 2 — visual polish

After stage 1 review, refine visual hierarchy, typography, spacing, contrast, responsive header/footer, cards and subtle interactions within the existing semantic theme. Review actual browser output at mobile, tablet and desktop sizes and in all supported languages. Do not add a separate JS framework, remote font/CDN assets or unapproved brand assets.

## Acceptance

- Public page available without authentication, signed-in visitors reach real account routes.
- Localized headings, metadata, availability text and all translation keys verified.
- Functional section navigation, mobile toggle, keyboard Escape, FAQ, language switching and real registration route tested in Chromium.
- No horizontal overflow at representative phone/tablet/desktop widths.
- Existing CI security and database checks retained; exact revision must pass before merge.
- No claim that FR-04 browsing/search or FR-07 shops is complete until their own implementation phases.

## Stage 2 implementation

The existing structure and localized copy are preserved. The hero uses a responsive two-column layout and contrasting Bento pathway tiles; semantic theme colors, larger type, restrained shadows and consistent rounded surfaces carry through the remaining sections. The shared Mary navigation receives a compact provisional brand mark and locale selector. Alpine provides sticky section navigation, hash-based active state with aria-current, outside-click dismissal and existing Escape/focus behavior. CSS limits transitions and respects reduced-motion preferences. No external media or font packages, new dependencies, fabricated data or backend changes. The brand mark is provisional, not approved client branding.

Browser checks extend the existing navigation and locale tests with active link state, narrow-width layouts in each locale, and reduced-motion behavior. Automated rendering/layout assertions do not substitute for an actual visual review; review the page in a real browser before final design acceptance.

## Stage 3 — mobile-first shared UI integration

The owner approved an extra integration pass before the taxonomy phase. Shared header: compact account disclosure (real verified-dashboard or verification link, profile, POST logout), local SVG brand mark/favicon and a targeted locale-change loading state. Authentication screens share the visual language of the homepage without hiding form controls on mobile; dashboard and profile show real account data, no placeholders for unfinished business features. Mobile inputs use 16px text and principal touch controls target 44px. The homepage adds scroll-based active section tracking and an overlay mobile section menu to prevent layout shifts. Copy is shortened in all three languages while explicitly describing unavailable services. The local variable font and its license are documented in UI-GUIDELINES.md.

Browser acceptance covers guest pages, real registration/sign-in/sign-out, unverified and verified account navigation, persisted language switching, long account names, the local font loading, 320/390/768/1280px widths and scroll active state. Test-only signed email verification uses the isolated browser test database; it does not prove live email delivery. Device-level review (especially iOS Safari, keyboard, text wrapping and Pashto glyphs) and production email configuration remain pending. No new Composer/npm dependencies, no production data migrations and no change to identity policies.

## Stage 4 — marketplace visual polish (owner approved)

Product-oriented visual hierarchy: a high-contrast hero, compact pathway cards, category discovery before explanatory sections, and a responsive five-destination daisyUI Dock. Dock links point only to existing home sections and identity routes; the central action is registration or the appropriate authenticated account destination, not a fictional listing creation route. The Mary ThemeToggle uses the named bazar/bazar-dark themes and persisted browser preference. Browser-only filtering searches the six explicitly labelled illustrative category topics; it does not search inventory, locations or the database. Live catalog and listing search remain in their owning phases. No sample ads, stores, transactions, remote assets or dependency additions. Shared layouts reserve safe-area space and keep admin pages free from consumer dock navigation. Preserve all earlier browser acceptance and verify theme persistence and category filtering. Client brand, category data and device/native-language review remain pending.
