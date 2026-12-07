# Package configuration plan

## Phase 1 — shared foundation

Activate permission, activitylog, media library, Scout and Sitemap explicitly through bootstrap/providers.php; publish their official config and package-owned migrations from locked dependencies. No business roles, permissions, seed data, media collections, search models, sitemap route or scheduled crawl. Generic test roles exist only in isolated test databases. Media defaults to private local storage. Explicit activity entries must exclude secrets; Activitylog is not the financial ledger. Database search is a starting driver, not a search access policy. Brick Money is exercised without defining a product currency or amount contract.

Stage Fortify, Sanctum, Horizon and Reverb upstream configs, but leave their providers inactive until phase 2/3. Reverb's initial host is loopback, with restricted origins. These files are templates, not approved auth or deployment contracts. Payment adapter remains inactive.

## Phase 2 — identity and payment prerequisites

Fortify and Sanctum are explicitly registered with all package HTTP routes suppressed. Add official two-factor and personal access token migrations, hide encrypted 2FA credentials, and use confirmation/password-confirmation flags. Passkeys remain excluded. The initial maximum token age is 60 minutes (provisional security default, not an approved client token lifecycle). No token issuance endpoints, OTP delivery, login or account registration. Shetabit provider remains inactive; payment.php has no enabled driver or default, and Local driver smoke tests run only in the isolated test suite. Live provider selection, credentials, units and callback contracts are deferred. Verify route equality and run SQLite/MySQL tests before recording completion.

## Phase 3 — operations and browser

Redis standalone logical databases, after-commit queue dispatch, worker-only Horizon, opt-in Reverb/Echo with restricted origins and Chromium verification. No product channels or production exposure. See OPERATIONS.md. Production TLS, capacity and access policy remain deferred.

Keep auto-discovery exclusions until an explicit activation decision. Use the existing permanent CI for verification and record the results. The configuration phase does not implement any product feature.
