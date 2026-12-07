# Package configuration plan

## Phase 1 — shared foundation

Activate permission, activitylog, media library, Scout and Sitemap explicitly through bootstrap/providers.php; publish their official config and package-owned migrations from locked dependencies. No business roles, permissions, seed data, media collections, search models, sitemap route or scheduled crawl. Generic test roles exist only in isolated test databases. Media defaults to private local storage. Explicit activity entries must exclude secrets; Activitylog is not the financial ledger. Database search is a starting driver, not a search access policy. Brick Money is exercised without defining a product currency or amount contract.

Stage Fortify, Sanctum, Horizon and Reverb upstream configs, but leave their providers inactive until phase 2/3. Reverb's initial host is loopback, with restricted origins. These files are templates, not approved auth or deployment contracts. Payment adapter remains inactive.

## Phase 2 — identity and payment prerequisites

Fortify, Sanctum and transitive providers, auth/API route exposure, token lifecycle and OTP/2FA contract; configure payment only after provider selection, with no live credentials. No actual user flows, login screens, API endpoints or payment implementation without owner approval.

## Phase 3 — operations and browser

Redis, queue and Horizon access policy, Reverb/Echo, browser tests and service isolation. No product broadcast channels or production exposure. Verify services independently.

Keep auto-discovery exclusions until an explicit activation decision. Use the existing permanent CI for verification and record the results. The configuration phase does not implement any product feature.
