#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
if [[ "${BAZAR_SERVICE_SMOKE:-}" != 1 ]]; then
    echo "Explicit opt-in required; use only a disposable loopback Redis instance." >&2
    exit 1
fi
test -f .env
test -f vendor/autoload.php
test -d node_modules
export APP_ENV=testing APP_DEBUG=false APP_URL=http://127.0.0.1:8765
export DB_CONNECTION=sqlite DB_URL=
export REDIS_CLIENT=phpredis REDIS_HOST=127.0.0.1 REDIS_URL= REDIS_DB=0 REDIS_CACHE_DB=1 REDIS_QUEUE_DB=2 REDIS_HORIZON_DB=3 REDIS_QUEUE_CONNECTION=queue
export BAZAR_PROBE_ID="$(php -r 'echo bin2hex(random_bytes(8));')"
export REDIS_PREFIX="bazar_smoke_$BAZAR_PROBE_ID:"
export HORIZON_PREFIX="bazar_smoke_horizon_$BAZAR_PROBE_ID:"
export CACHE_STORE=database SESSION_DRIVER=database QUEUE_CONNECTION=redis
export REVERB_APP_ID="bazar-probe-$BAZAR_PROBE_ID"
export REVERB_APP_KEY="$(php -r 'echo bin2hex(random_bytes(16));')"
export REVERB_APP_SECRET="$(php -r 'echo bin2hex(random_bytes(32));')"
export REVERB_HOST=127.0.0.1 REVERB_PORT=8766 REVERB_SCHEME=http
export REVERB_SERVER_HOST=127.0.0.1 REVERB_SERVER_PORT=8766 REVERB_ALLOWED_ORIGINS=127.0.0.1
export REVERB_SCALING_ENABLED=false BROADCAST_CONNECTION=reverb
export VITE_REVERB_ENABLED=true VITE_REVERB_APP_KEY="$REVERB_APP_KEY" VITE_REVERB_HOST="$REVERB_HOST" VITE_REVERB_PORT="$REVERB_PORT" VITE_REVERB_SCHEME="$REVERB_SCHEME"
scratch="$(mktemp -d)"
export DB_DATABASE="$scratch/probe.sqlite"
touch "$DB_DATABASE"
app_pid= reverb_pid=
cleanup() {
    code=$?
    [[ -z "$app_pid" ]] || kill "$app_pid" 2>/dev/null || true
    [[ -z "$reverb_pid" ]] || kill "$reverb_pid" 2>/dev/null || true
    if [[ "$code" != 0 ]]; then
        for log in "$scratch/app.log" "$scratch/reverb.log"; do
            [[ ! -f "$log" ]] || tail -n 60 "$log"
        done
    fi
    rm -rf "$scratch"
    exit "$code"
}
trap cleanup EXIT
php artisan config:clear
php artisan migrate --force --no-interaction
php tests/Browser/redis-probe.php enqueue
php artisan horizon:work redis --once --queue=foundation-probe --tries=1 --timeout=30 --sleep=0
php tests/Browser/redis-probe.php check
npm run build
php artisan reverb:start --host=127.0.0.1 --port=8766 >"$scratch/reverb.log" 2>&1 &
reverb_pid=$!
php -S 127.0.0.1:8765 -t public tests/Browser/router.php >"$scratch/app.log" 2>&1 &
app_pid=$!
for i in $(seq 1 30); do
    kill -0 "$reverb_pid" "$app_pid"
    if curl --silent --fail http://127.0.0.1:8765/__bazar_browser_probe >/dev/null && curl --silent http://127.0.0.1:8766/ >/dev/null; then
        break
    fi
    sleep 1
done
curl --silent --fail http://127.0.0.1:8765/__bazar_browser_probe >/dev/null
npm run test:browser
VITE_REVERB_ENABLED=false VITE_REVERB_APP_KEY= npm run build
