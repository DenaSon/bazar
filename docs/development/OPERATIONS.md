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
