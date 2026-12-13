#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
[[ "${BAZAR_POST_DEPLOY_SMOKE:-}" == 1 ]] || { echo 'Explicit disposable smoke opt-in required.' >&2; exit 1; }
scratch="$(mktemp -d)"
export APP_ENV=production APP_DEBUG=false APP_URL=https://bazar.example.test ASSET_URL=https://bazar.example.test
export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
export DB_CONNECTION=sqlite DB_URL= DB_DATABASE="$scratch/post-deploy.sqlite"
export CACHE_STORE=database SESSION_DRIVER=database QUEUE_CONNECTION=database
export DB_CACHE_CONNECTION=sqlite DB_CACHE_LOCK_CONNECTION=sqlite DB_QUEUE_CONNECTION=sqlite SESSION_CONNECTION=sqlite
export MAIL_MAILER=array LOG_CHANNEL=single LOG_LEVEL=warning
export BAZAR_RUNTIME_USER="$(id -un)" BAZAR_BUILD_ASSETS=0
touch "$DB_DATABASE"
cleanup() {
    code=$?
    php artisan config:clear >/dev/null || true
    php artisan route:clear >/dev/null || true
    php artisan view:clear >/dev/null || true
    php artisan event:clear >/dev/null || true
    rm -rf "$scratch"
    exit "$code"
}
trap cleanup EXIT
bash scripts/post-deploy.sh
bash scripts/post-deploy.sh
php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    if (!$app->configurationIsCached() || !$app->routesAreCached() ||
        Illuminate\Support\Facades\DB::table("roles")->count() !== 3 ||
        !Illuminate\Support\Facades\Schema::hasTable("categories") ||
        !is_link("public/storage") || !is_readable("public/vendor/livewire/livewire.min.js") ||
        !is_writable("storage/logs/laravel.log")) {
        throw new RuntimeException("Post-deploy verification failed.");
    }
'
echo 'Verified two consecutive production initialization runs on an isolated database.'
