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

After the release containing this script is deployed, set the Runflare postStart command to `bash /var/www/scripts/post-deploy.sh`. The script requires the deployed Composer dependencies, a persistent APP_KEY injected by the platform and a valid HTTPS APP_URL. It runs migrations, the idempotent role seeder, publishes version-matched Livewire assets, creates the storage link, and caches framework metadata. A missing Vite manifest triggers a locked npm build; set BAZAR_BUILD_ASSETS=1 only if an explicit rebuild is needed. It never rotates keys, creates a dotenv file, installs PHP dependencies, clears shared application caches, or wipes databases. For root-run hooks the runtime user defaults to www-data; set BAZAR_RUNTIME_USER to the actual PHP worker account if different. The script repairs only storage and bootstrap/cache ownership and permissions and runs normal Artisan tasks as that account. The public storage subtree is intentionally readable by the web server; private storage and logs are not public. Keep storage on persistent storage when retention is required. No world-writable permissions are used. Single replica startup is assumed: for concurrent replicas run schema migrations in one coordinated release job instead of simultaneous postStart hooks. A postStart hook is not a readiness gate; configure the platform readiness probe separately and confirm the hook exits successfully. Check deployment logs before exposing traffic. To inspect application logs, use `tail -n 100 storage/logs/laravel.log` (authorized shell only) or configure LOG_CHANNEL=stack and LOG_STACK=single,stderr for container logs. Never expose log files via public URLs.

Production URL generation uses the configured HTTPS APP_URL as the public origin for Laravel and Livewire, including the update and module endpoints. A production-only HTML Content-Security-Policy upgrade-insecure-requests header is a browser safety net, not a replacement for valid TLS or correct ingress redirect/proxy settings. Signed requests still require trustworthy request scheme/host metadata; do not broaden proxy trust to bypass signature validation.
