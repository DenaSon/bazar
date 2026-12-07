# Approved packages — installation inventory

Dependency installation only. No package configuration, provider activation, published migrations, product features, service credentials or browser binaries are included.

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
| laravel/scout | v11.11.0 |
| brick/money | 0.15.2 |

| npm package | Locked version |
| --- | --- |
| laravel-echo | 2.6.3 |
| pusher-js | 8.6.0 |
| @playwright/test | 1.65.2 |

pusher-js is the transport dependency for Laravel Echo/Reverb. Playwright browser installation and execution are deferred. PHP Laravel providers listed in composer.json extra.laravel.dont-discover are deliberately inactive pending configuration.

Redis server and PHP Redis connection configuration, queue workers, Reverb process, policies, storage collections, payment credentials, API contracts and search driver configuration remain deferred.

Existing locked PHP version changes:
- None.

Existing locked npm version changes:
- None.

Verification before commit: existing route table unchanged, Composer validation and platform requirements, asset build, Pint, Larastan, SQLite and MySQL tests, Boost MCP handshake, dependency audits and Playwright CLI version.
