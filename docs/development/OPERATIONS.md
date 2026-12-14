# Operations foundation

Bazar uses database-backed queue, cache and sessions. SQLite is the local default; MySQL is the production database. Horizon, Reverb, Laravel Echo and Pusher have been removed by owner decision. No realtime service or Redis server is required for application startup or CI.

## Production defaults

```dotenv
DB_CONNECTION=mysql
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
BROADCAST_CONNECTION=null
```

MySQL and MariaDB schema creation explicitly uses InnoDB, regardless of the server's default storage engine. Keep utf8mb4 and strict SQL mode. Existing MyISAM tables are not converted automatically: back up and inspect data and migration history before any manual repair. A failed initial migration may leave a partially created users table; never use migrate:fresh on a database with valuable data.

Set the database credentials and HTTPS application URL separately. In production, generated Laravel URLs (including Vite assets) use HTTPS even if the upstream connection is HTTP. Keep APP_URL and any ASSET_URL override on the public HTTPS origin; local/testing URLs are not forced. Enable the HTTP-to-HTTPS redirect at the hosting ingress, not an unconditional redirect inside the container.

For TLS termination at a reverse proxy, set TRUSTED_PROXIES to the actual ingress IP addresses or CIDRs provided by the host, comma separated. Only the forwarded scheme and port are trusted; forwarded host and client IP are not accepted by this change. The setting is unset by default. Never trust arbitrary client-provided headers: use a wildcard only when the hosting provider guarantees the backend is accessible exclusively through a trusted ingress that overwrites these headers. Confirm signed email verification URLs through the actual proxy and keep SESSION_SECURE_COOKIE=true in HTTPS deployments. Keep the existing application key. Deploy from the lockfiles, run pending migrations and refresh configuration caches. The web document root must be public/; persist the application storage and protect its permissions.

Run the standard Laravel worker under the process manager:

```bash
php artisan queue:work database --sleep=3 --tries=3 --timeout=60
```

The default database retry_after is 90 seconds, longer than the worker timeout. Restart workers after deployments using php artisan queue:restart. Configure real mail before allowing public registration. Do not start the removed services; remove their environment variables and process definitions from deployment configuration. No destructive data cleanup is required.

## Verification

CI starts disposable MySQL, runs the SQLite and MySQL suites, then exercises the database queue and persistent cache in a temporary SQLite database using a real queue worker. The complete Chromium suite runs against a temporary loopback HTTP server, including account and admin journeys. No Redis server, websocket server or external service is needed.

With development dependencies and Chromium installed, run BAZAR_SERVICE_SMOKE=1 bash scripts/check-services.sh. Never use a production environment for smoke testing. The script creates and removes its isolated temporary database. Browser traces and reports are ignored by Git.

Redis remains an optional framework driver and local compose example, not a required component. Install the PHP Redis extension manually only if a future approved phase needs Redis. Production capacity, queue concurrency and retention must be reviewed before scaling. Internal chat and realtime product features remain outside MVP.

## Runflare post-start hook

After deploying the release containing this script, set Runflare postStart to `bash /var/www/scripts/post-deploy.sh`. The hook uses the existing execution user. It prepares writable directories/logs, shares the runtime group when the hook is root (www-data by default if present; set BAZAR_RUNTIME_USER if different), clears framework metadata, applies pending migrations and the idempotent role seeder, publishes Livewire assets, creates a missing public storage link and runs optimize. It does not switch users, validate or regenerate APP_KEY, install dependencies, build frontend assets, clear shared application cache, or restart workers. Build Vite assets and install Composer dependencies during image creation. The platform must supply a persistent APP_KEY and correct HTTPS APP_URL. Nonessential command failures emit warnings and do not abort the hook; configuration-clear, migration and seed failures still exit nonzero to avoid serving an incompatible schema. Inspect startup logs; a successful hook exit alone does not prove all optional steps worked. No world-writable permissions are used. Single replica startup is assumed: coordinate migrations in a separate release job for multiple replicas. Restart queue workers separately when needed. Use a readiness probe, keep storage persistent when required, and inspect logs privately using `tail -n 100 storage/logs/laravel.log` or LOG_CHANNEL=stack with LOG_STACK=single,stderr. Never expose logs via public URLs.

Production URL generation uses the configured HTTPS APP_URL as the public origin for Laravel and Livewire, including the update and module endpoints. A production-only HTML Content-Security-Policy upgrade-insecure-requests header is a browser safety net, not a replacement for valid TLS or correct ingress redirect/proxy settings. Signed requests still require trustworthy request scheme/host metadata; do not broaden proxy trust to bypass signature validation.

## Role and permission seeding (MVP-04A)

The existing post-deploy db:seed step provisions the code-managed permissions in App\\Enums\\AccessPermission for the three existing web roles. It is idempotent and preserves account membership, unrelated custom permissions and direct user grants. Re-running the seeder restores the documented built-in role defaults; there is no runtime permission-management UI yet. Revocations of managed defaults intended to persist across releases must change the matrix explicitly. Never grant the admin or seller role automatically at registration. Listing access uses Laravel policies with verified accounts, exact ownership and explicit Spatie permissions; no global super-admin bypass. Before rollout ensure the migration and seeder finish successfully; administrators need the seeded permissions to enter existing taxonomy administration.

## Frontend first-load performance (MVP-PERF-01)

The shared RTL layout preloads the existing local Vite-versioned Vazirmatn WOFF2; English does not. Keep font-display: swap, the original Dari/Pashto glyph coverage and the existing Livewire/Alpine runtime. Tailwind scans explicit application, Blade, translation and component sources, not compiled views or test/document output. When adding a new template source directory, include it explicitly in app.css. Build assets from the locked packages before deploying.

For Apache deployments that honor public/.htaccess, the existing content-hashed Vite CSS, JS and WOFF2 files receive Cache-Control: public, max-age=31536000, immutable when mod_rewrite and mod_headers are enabled. mod_deflate/mod_filter enable compression for CSS, JS and SVG; WOFF2 is already compressed. If Runflare serves static files through Nginx or another ingress instead, configure the equivalent policy there. Scope it to successful existing content-hashed /build/assets/ files only; never cache HTML, Livewire requests, signed or private listing media, or the Vite manifest under this policy. Do not cache old unhashed assets as immutable. Retain the old hashed files during rolling deployment where possible.

After deploying, inspect the public homepage with browser DevTools on a cold load (cache disabled) and then a normal reload (cache enabled). Confirm the font request starts early, returns 200 with a font/woff2 content type and matches the stylesheet font URL, CSS/JS are compressed when negotiated, and hashed static assets have the cache header above. Compare TTFB, font response end, first contentful paint, LCP and CLS on the same connection/device before and after deployment; also verify English, Dari and Pashto, dark mode and registration/listing workflows. Browser CI validates font discovery, real font loading and request reuse, but its loopback timings are diagnostic only. Production cache/compression and real-network performance require verification against the actual ingress; do not infer them from CI.
