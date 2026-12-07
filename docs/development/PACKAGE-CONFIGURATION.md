# Package configuration — verified technical foundation

## Phase 1 — shared foundation

Activate permission, activitylog, media library, Scout and Sitemap explicitly through bootstrap/providers.php; publish their official config and package-owned migrations from locked dependencies. No business roles, permissions, seed data, media collections, search models, sitemap route or scheduled crawl. Generic test roles exist only in isolated test databases. Media defaults to private local storage. Explicit activity entries must exclude secrets; Activitylog is not the financial ledger. Database search is a starting driver, not a search access policy. Brick Money is exercised without defining a product currency or amount contract.

Stage Fortify, Sanctum, Horizon and Reverb upstream configs, but leave their providers inactive until phase 2/3. Reverb's initial host is loopback, with restricted origins. These files are templates, not approved auth or deployment contracts. Payment adapter remains inactive.

## Phase 2 — identity and payment prerequisites

Fortify and Sanctum are explicitly registered with all package HTTP routes suppressed. Add official two-factor and personal access token migrations, hide encrypted 2FA credentials, and use confirmation/password-confirmation flags. Passkeys remain excluded. The initial maximum token age is 60 minutes (provisional security default, not an approved client token lifecycle). No token issuance endpoints, OTP delivery, login or account registration. Shetabit provider remains inactive; payment.php has no enabled driver or default, and Local driver smoke tests run only in the isolated test suite. Live provider selection, credentials, units and callback contracts are deferred. Verify route equality and run SQLite/MySQL tests before recording completion.

## Phase 3 — operations and browser

Redis standalone logical databases, after-commit queue dispatch, worker-only Horizon, opt-in Reverb/Echo with restricted origins and Chromium verification. No product channels or production exposure. See OPERATIONS.md. Production TLS, capacity and access policy remain deferred.

Explicit provider registration is intentional; keep auto-discovery exclusions in composer.json. No product features were implemented.

## Verification record

| Phase | Verified configuration commit | Successful Actions run |
| --- | --- | --- |
| 1 — shared | cd65e3d005a41284d8c1e36d44a8e2b8b39440e8 | [47899296258](https://github.com/DenaSon/racer/actions/runs/47899296258) |
| 2 — identity | 3534c28be3716ec601a863a74a006cfdc9dcfdf3 | [47902085386](https://github.com/DenaSon/racer/actions/runs/47902085386) |
| 3 — operations | 7d7112e7061af6f31c444b2077bd9a21806efb7c | [47905361218](https://github.com/DenaSon/racer/actions/runs/47905361218) |

Phase 3: 17 tests / 67 assertions on each of SQLite and MySQL, one Chromium end-to-end smoke test, real Redis job processing via Horizon worker, actual Reverb/Echo message delivery, unchanged HTTP routes, clean Pint and Larastan, successful Boost server handshake, and no dependency advisories reported at execution time. Full supervisor lifecycle, multi-browser coverage, production deployment and actual Codex client MCP attachment are not verified by this run.

One-time configuration workflows and scripts have been retired. The permanent CI must execute all checks unconditionally. Its result for the cleanup commit is a separate verification gate.
