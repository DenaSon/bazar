# Imported packages — installation inventory

This is the inherited installation inventory, not an approval to use every package in Bazar. For subsequent verified configuration, provider registration, migrations and browser coverage see [PACKAGE-CONFIGURATION.md](PACKAGE-CONFIGURATION.md). No product features or production credentials are included.

| Composer package | Locked version |
| --- | --- |
| spatie/laravel-permission | 8.6.0 |
| spatie/laravel-activitylog | 5.1.7 |
| laravel/fortify | v1.44.0 |
| spatie/laravel-medialibrary | 11.23.16 |
| laravel/sanctum | v4.5.0 |
| laravel/reverb | v1.14.0 |
| laravel/horizon | v5.52.0 |
| shetabit/payment | v7.0.0 |
| spatie/laravel-sitemap | 8.2.0 |
| spatie/laravel-translatable | 6.15.0 (MVP-02A-L10N; PR #6 CI green) |
| laravel/scout | v11.11.0 |
| brick/money | 0.15.2 |

| npm package | Locked version |
| --- | --- |
| laravel-echo | 2.6.3 |
| pusher-js | 8.6.0 |
| @playwright/test | 1.65.2 |

pusher-js is the transport dependency for Laravel Echo/Reverb. Playwright Chromium is installed and exercised in CI. Providers are explicitly registered rather than auto-discovered; payment and passkeys remain inactive.

Redis, queue worker and Reverb foundations are configured in the imported code; verify them in Bazar CI. Production policies, storage collections, live payment credentials, API contracts, service capacity and product search scope remain deferred.

Existing locked PHP version changes:
- None.

Existing locked npm version changes:
- None.

Verification before commit: existing route table unchanged, Composer validation and platform requirements, asset build, Pint, Larastan, SQLite and MySQL tests, Boost MCP handshake, dependency audits and Playwright CLI version.

MVP-01 review: keep the existing locked dependencies to avoid introducing unrelated dependency churn. Permission, media library, activitylog, Scout, sitemap and Brick Money support the approved requirements; Fortify supports the next identity phase. Sanctum, Reverb, Horizon and the imported inactive payment adapter remain technical foundations, not product capabilities. Provider suitability and optional dependency removal will be reviewed when needed. Do not enable an unapproved payment provider, realtime product channels or API/token features simply because the dependency is installed. Preserve existing tests until a reviewed dependency change proves the replacement.
