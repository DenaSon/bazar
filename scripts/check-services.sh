#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
if [[ "${BAZAR_SERVICE_SMOKE:-}" != 1 ]]; then
    echo "Explicit opt-in required; uses an isolated temporary SQLite database." >&2
    exit 1
fi
test -f .env
test -f vendor/autoload.php
test -d node_modules
export APP_ENV=testing APP_DEBUG=false APP_URL=http://127.0.0.1:8765
export APP_LOCALE=fa_AF APP_FALLBACK_LOCALE=en
export DB_CONNECTION=sqlite DB_URL=
export CACHE_STORE=database DB_CACHE_CONNECTION=sqlite DB_CACHE_LOCK_CONNECTION=sqlite DB_CACHE_TABLE=cache DB_CACHE_LOCK_TABLE=cache_locks
export SESSION_DRIVER=database SESSION_CONNECTION=sqlite SESSION_TABLE=sessions SESSION_SECURE_COOKIE=false SESSION_DOMAIN=null SESSION_PATH=/
export QUEUE_CONNECTION=database DB_QUEUE_CONNECTION=sqlite DB_QUEUE_TABLE=jobs DB_QUEUE=default
export BROADCAST_CONNECTION=null MAIL_MAILER=array
export BAZAR_PROBE_ID="$(php -r 'echo bin2hex(random_bytes(8));')"
export CACHE_PREFIX="bazar_smoke_$BAZAR_PROBE_ID:"
scratch="$(mktemp -d)"
export DB_DATABASE="$scratch/probe.sqlite"
touch "$DB_DATABASE"
app_pid=
cleanup() {
    code=$?
    [[ -z "$app_pid" ]] || kill "$app_pid" 2>/dev/null || true
    if [[ "$code" != 0 && -f "$scratch/app.log" ]]; then
        tail -n 60 "$scratch/app.log"
    fi
    rm -rf "$scratch"
    exit "$code"
}
trap cleanup EXIT
php artisan config:clear
php artisan migrate --force --no-interaction
php tests/Browser/database-probe.php enqueue
php artisan queue:work database --once --queue=foundation-probe --tries=1 --timeout=30 --sleep=0
php tests/Browser/database-probe.php check
npm run build
# Livewire uses a fake upload disk in the testing environment. Real HTTP requests
# must use the normal upload implementation; CLI fixtures still use testing.
APP_ENV=browser-smoke php -S 127.0.0.1:8765 -t public tests/Browser/router.php >"$scratch/app.log" 2>&1 &
app_pid=$!
for i in $(seq 1 30); do
    kill -0 "$app_pid"
    if curl --silent --fail http://127.0.0.1:8765/__bazar_browser_probe >/dev/null; then
        break
    fi
    sleep 1
done
curl --silent --fail http://127.0.0.1:8765/__bazar_browser_probe >/dev/null
npm run test:browser
