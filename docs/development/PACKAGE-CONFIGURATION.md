# Package configuration — imported technical foundation

## Imported stage 1 — shared foundation

Activate permission, activitylog, media library, Scout and Sitemap explicitly through bootstrap/providers.php; publish their official config and package-owned migrations from locked dependencies. No business roles, permissions, seed data, media collections, search models, sitemap route or scheduled crawl. Generic test roles exist only in isolated test databases. Media defaults to private local storage. Explicit activity entries must exclude secrets; Activitylog is not the financial ledger. Database search is a starting driver, not a search access policy. Brick Money is exercised without defining a product currency or amount contract.

Stage Fortify, Sanctum, Horizon and Reverb upstream configs, but leave their providers inactive until imported stages 2/3. Reverb's initial host is loopback, with restricted origins. These files are templates, not approved auth or deployment contracts. Payment adapter remains inactive.

## Imported stage 2 — identity and payment prerequisites

Fortify and Sanctum are explicitly registered with all package HTTP routes suppressed. Add official two-factor and personal access token migrations, hide encrypted 2FA credentials, and use confirmation/password-confirmation flags. Passkeys remain excluded. The initial maximum token age is 60 minutes (provisional security default, not an approved client token lifecycle). No token issuance endpoints, OTP delivery, login or account registration. Shetabit provider remains inactive; payment.php has no enabled driver or default, and Local driver smoke tests run only in the isolated test suite. Live provider selection, credentials, units and callback contracts are deferred. Verify route equality and run SQLite/MySQL tests before recording completion.

## Imported stage 3 — operations and browser

Redis standalone logical databases, after-commit queue dispatch, worker-only Horizon, opt-in Reverb/Echo with restricted origins and Chromium verification. No product channels or production exposure. See OPERATIONS.md. Production TLS, capacity and access policy remain deferred.

Explicit provider registration is intentional; keep auto-discovery exclusions in composer.json. No product features were implemented.

## Bazar verification and scope

The configuration and test code were imported. Previous repository CI runs are not Bazar verification and are not listed as successful Bazar runs. Run the existing full CI against the Bazar revision. Do not weaken tests to accommodate a rename.

Fortify and Sanctum technical registration does not implement Bazar authentication. Shetabit Payment is inactive and no gateway is approved; it is not evidence of support for Afghan merchants/currencies. MVP-01 preserves locked dependencies; select the actual provider in MVP-08 after merchant and currency verification. Redis/Horizon/Reverb are optional infrastructure, not authorization for internal chat. Product scope is defined in [MVP.md](../product/MVP.md).

MVP-01 tests exact minor amounts using AFN and USD as candidate currencies only. This does not approve currencies, define the final monetary schema or enable a gateway.

## Bazar multilingual content foundation

MVP-02A-L10N adds the explicitly registered Spatie Translatable provider. See [LOCALIZATION.md](LOCALIZATION.md) for the approved split between Laravel interface translations and database JSON translations, supported locale keys, fallback and validation. No translation tables or production content models are introduced by this foundation.
