# Localization and managed content

Owner-approved architecture for Bazar. Scope: FR-11 partial; foundation only. Use Laravel's built-in translation system for interface labels, navigation, validation, notifications and fixed copy. Use Spatie Laravel Translatable 6.15.0 for database-backed fields whose editorial owners must provide translations: category names/descriptions, attribute labels and options, managed geographic names, and approved administrative content. Do not automatically translate listings, user/shop/product descriptions or other user-generated content unless a later requirement explicitly authorizes that feature.

## Locale contract

- The sole supported-locale catalog is `config('app.supported_locales')`: Dari `fa_AF`, Pashto `ps`, English `en`.
- Active locale follows the validated existing middleware, guest session and authenticated preference.
- UI files are under `lang/{locale}`. Use `__()` and existing validation translations. HTML language tags use hyphens where required (fa-AF) but storage keys use the exact catalog key (fa_AF).
- Database translations use one JSON column per translatable attribute, not a separate translation table. JSON object key order is not part of the data contract; compare exact key/value mappings independent of ordering and render language tabs in configured locale order. Explicit provider registration follows existing conventions. The provider uses the configured Laravel fallback locale (currently en), with arbitrary-language fallback disabled. Missing translations must not be presented as complete editorial content.
- Search defaults to all three approved locales. Use explicit locale lists when a feature calls for locale-specific filtering; limit search length, use trusted column and locale selectors, keep ownership/publication constraints, and treat percent/underscore LIKE wildcards deliberately. Measure query plans as data grows; JSON substring matching is not a full-text index. SQLite lower() is ASCII-only by default, so do not claim identical Unicode case-folding across databases.

## Model and form standard

On an approved content model, use Spatie's HasTranslations trait, declare the translatable attributes, and add JSON columns in that feature's own migration. Stable identifiers, slugs, prices, ownership and status are not translated by default. Display the active-locale attribute with normal escaped Blade output. For administrative editing, load getTranslations('name') or explicit getTranslation(..., false) values so fallback text cannot masquerade as an authored translation.

Example JSON:

```json
{"fa_AF":"وسایل نقلیه","ps":"وسایط","en":"Vehicles"}
```

For publishing required names, validate the exact three allowed keys and require a nonempty string for each. Derive keys from the shared catalog; apply appropriate field length and content constraints. Example validation:

```php
$locales = implode(',', array_keys(config('app.supported_locales')));
$rules = [
    'name' => ['required', 'array:'.$locales, 'required_array_keys:'.$locales],
    'name.*' => ['required', 'string', 'max:120'],
];
```

The package itself does not restrict accepted locale keys; validation is mandatory in each write path. Use setTranslations for merging validated updates and replaceTranslations only when explicitly replacing the entire validated map. Do not accidentally erase translations in unrelated locales. Use authorization and transactions where needed.

For editor UI, prefer Livewire Form Objects and Mary UI Input/Textarea inside x-tabs / x-tab for the three locales. Apply RTL/LTR to each input as appropriate. Show missing translation errors in the relevant tab, with accessible labels. Preserve form state across tab switching. No new UI framework or translation service.

## Verification

The provider and test-only model exercise locale configuration, JSON storage, selected locale and fallback, partial updates, multilingual search and allowed-key validation. Tests run on both configured SQLite and MySQL CI suites; no production translation table is created. Existing auth locale behavior must remain intact.

The dependency is locked to the verified upstream 6.15.0 tag; PHP ^8.4, Laravel 12/13 components and laravel-package-tools ^1.93 are satisfied by the existing lock. Review exact-revision Composer validation, installation, audits and all CI gates before merging. Existing dependency versions must not change incidentally.

Official package: https://github.com/spatie/laravel-translatable/tree/6.15.0

This package stores human-authored translations; it does not translate automatically or guarantee faster runtime queries. Production copy and terminology need editorial approval.
