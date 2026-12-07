#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
test -f artisan
test -f composer.lock
test -f package-lock.json

if ! git check-ignore -q .env; then
    echo ".env must be ignored by Git." >&2
    exit 1
fi

new_env=0
if [[ ! -f .env ]]; then
    cp .env.example .env
    new_env=1
fi

composer install --no-interaction --prefer-dist --no-progress
if ! grep -qE '^APP_KEY=.+$' .env; then
    php artisan key:generate --no-interaction
fi

# Only initialize a newly created, disposable local SQLite database.
# Never apply migrations automatically to a pre-existing or external database.
if [[ "$new_env" == 1 ]] && grep -qx 'DB_CONNECTION=sqlite' .env && ! grep -qE '^DB_DATABASE=.+$' .env && [[ ! -e database/database.sqlite ]]; then
    test ! -L database
    git check-ignore -q database/database.sqlite
    touch database/database.sqlite
    DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/database.sqlite" DB_URL= php artisan migrate --no-interaction
fi

npm ci --no-audit --no-fund
npm run build
php artisan --version
echo "Racer development environment ready."
