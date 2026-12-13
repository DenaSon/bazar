#!/usr/bin/env bash

cd "$(dirname "$0")/.." || exit 1
umask 0007

# Keep optional setup failures visible without aborting the container hook.
optional() {
    if ! "$@"; then
        printf '[post-deploy] Warning: %s failed.\n' "$*" >&2
        return 0
    fi
}

echo '[post-deploy] Preparing writable directories.'
optional mkdir -p storage/app/private storage/app/public storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
optional touch storage/logs/laravel.log

# Keep the hook's existing user. If root, share access with the PHP worker group.
if [[ "$(id -u)" == 0 ]]; then
    runtime_user="${BAZAR_RUNTIME_USER:-www-data}"
    if runtime_group="$(id -gn "$runtime_user" 2>/dev/null)"; then
        optional chgrp -R "$runtime_group" storage bootstrap/cache
    else
        echo '[post-deploy] Warning: PHP worker group unknown; preserving existing ownership.' >&2
    fi
fi
optional chmod -R ug+rwX,o-rwx storage/framework storage/logs storage/app/private bootstrap/cache
optional find storage/framework storage/logs storage/app/private bootstrap/cache -type d -exec chmod g+s {} +
optional chmod 0755 storage storage/app
optional chmod -R a+rX,go-w storage/app/public

echo '[post-deploy] Refreshing framework configuration.'
php artisan config:clear --no-interaction || exit 1
optional php artisan route:clear --no-interaction
optional php artisan view:clear --no-interaction
optional php artisan event:clear --no-interaction

echo '[post-deploy] Applying pending migrations and role seed data.'
php artisan migrate --force --no-interaction || exit 1
php artisan db:seed --force --no-interaction || exit 1

echo '[post-deploy] Publishing Livewire assets.'
optional bash -c 'umask 0022; php artisan livewire:publish --assets --no-interaction'
if [[ -d public/vendor/livewire ]]; then
    optional chmod a+rx public/vendor
    optional chmod -R a+rX public/vendor/livewire
fi

if [[ ! -e public/storage && ! -L public/storage ]]; then
    optional php artisan storage:link --no-interaction
fi

echo '[post-deploy] Caching framework metadata.'
optional php artisan optimize --no-interaction

echo '[post-deploy] Finished. Review any warnings above.'
