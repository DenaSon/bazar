#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
umask 0007
trap 'printf "Post-deploy failed at line %s.\n" "$LINENO" >&2' ERR

fail() { printf '%s\n' "$*" >&2; exit 1; }
log() { printf '[bazar post-deploy] %s\n' "$*"; }

test -f artisan && test -f vendor/autoload.php || fail 'Deploy Composer dependencies before startup.'
runtime_user="${BAZAR_RUNTIME_USER:-}"
if [[ -z "$runtime_user" ]]; then
    if [[ "$(id -u)" == 0 ]]; then
        runtime_user=www-data
    else
        runtime_user="$(id -un)"
    fi
fi
id "$runtime_user" >/dev/null 2>&1 || fail 'Set BAZAR_RUNTIME_USER to the actual PHP worker account.'
runtime_group="$(id -gn "$runtime_user")"

runner=()
if [[ "$(id -un)" != "$runtime_user" ]]; then
    [[ "$(id -u)" == 0 ]] || fail 'Cannot switch to the specified PHP worker account.'
    command -v runuser >/dev/null || fail 'runuser is required when the hook runs as root.'
    runner=(runuser -u "$runtime_user" --)
fi
artisan() { "${runner[@]}" php artisan "$@" --no-interaction; }

log 'Preparing runtime directories and log permissions.'
mkdir -p storage/app/private storage/app/public storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch storage/logs/laravel.log
if [[ "$(id -u)" == 0 ]]; then
    chown -R "$runtime_user:$runtime_group" storage bootstrap/cache
fi
chmod 0751 storage storage/app
chmod -R u+rwX,g+rwX,o-rwx storage/app/private storage/framework storage/logs bootstrap/cache
find storage/framework storage/logs storage/app/private bootstrap/cache -type d -exec chmod g+s {} +
find storage/logs -type f -name '*.log' -exec chmod 0660 {} +
chmod -R u+rwX,go+rX,go-w storage/app/public

log 'Clearing stale framework metadata and checking configuration.'
artisan config:clear
"${runner[@]}" php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $url = parse_url((string) config("app.url"));
    if (!$app->isProduction() || config("app.debug") || ($url["scheme"] ?? "") !== "https" || empty($url["host"])) {
        fwrite(STDERR, "Require APP_ENV=production, APP_DEBUG=false and an HTTPS APP_URL.\n");
        exit(1);
    }
    $app->make("encrypter");
'
artisan route:clear
artisan view:clear
artisan event:clear

if [[ "${BAZAR_BUILD_ASSETS:-0}" == 1 || ! -s public/build/manifest.json ]]; then
    log 'Building missing or explicitly requested Vite assets.'
    command -v npm >/dev/null || fail 'Build Vite assets during image build or include npm in the image.'
    npm ci --include=dev --no-audit --no-fund
    npm run build
fi
test -s public/build/manifest.json || fail 'Vite build manifest is missing.'
chmod -R a+rX public/build

log 'Publishing the installed Livewire version.'
mkdir -p public/vendor/livewire
if [[ "$(id -u)" == 0 ]]; then
    chown -R "$runtime_user:$runtime_group" public/vendor/livewire
fi
artisan livewire:publish --assets
test -s public/vendor/livewire/manifest.json || fail 'Livewire asset publication failed.'
chmod a+rx public/vendor
chmod -R a+rX public/vendor/livewire

log 'Applying pending migrations and role seed data.'
artisan migrate --force
artisan db:seed --force

log 'Ensuring the public storage link exists.'
if [[ -L public/storage ]]; then
    [[ "$(readlink -f public/storage)" == "$(readlink -f storage/app/public)" ]] || fail 'Existing public/storage link targets an unexpected directory.'
elif [[ -e public/storage ]]; then
    fail 'public/storage exists and is not the expected symlink.'
else
    ln -s "$PWD/storage/app/public" public/storage
fi

log 'Caching framework metadata.'
artisan optimize
artisan queue:restart
log 'Production initialization completed.'
