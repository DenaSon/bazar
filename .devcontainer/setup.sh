#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
fresh=0
new_env=0

if [[ ! -f composer.json ]]; then
    # Never overlay an existing application or uncommitted work.
    if [[ -n "$(find . -mindepth 1 -maxdepth 1 ! -name .git ! -name .devcontainer -print -quit)" ]]; then
        echo "Racer bootstrap stopped: workspace is not empty. Inspect files before retrying." >&2
        exit 1
    fi

    scratch="$(mktemp -d)"
    trap 'rm -rf -- "$scratch"' EXIT
    composer create-project --no-interaction --prefer-dist --no-install --no-scripts \
        laravel/laravel "$scratch/app" '^13.0'
    tar --exclude='./.git' -C "$scratch/app" -cf - . | tar -C . -xf -
    sed -i 's/^APP_NAME=.*/APP_NAME=Racer/' .env.example
    fresh=1
fi

if [[ ! -f .env ]]; then
    cp .env.example .env
    new_env=1
fi

# Fail closed if secrets are not ignored before generating a local app key.
if ! git check-ignore -q .env; then
    echo ".env must be ignored by Git before setup can continue." >&2
    exit 1
fi

composer install --no-interaction --prefer-dist

if ! grep -qE '^APP_KEY=.+$' .env; then
    php artisan key:generate --no-interaction
fi

# Only initialize the disposable local SQLite database on a new environment.
# Never run migrations automatically against an existing or external database.
if [[ "$new_env" == 1 ]] && grep -qx 'DB_CONNECTION=sqlite' .env && ! grep -qE '^DB_DATABASE=.+$' .env && [[ ! -f database/database.sqlite ]]; then
    touch database/database.sqlite
    DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/database.sqlite" php artisan migrate --no-interaction
fi

if [[ -f package-lock.json ]]; then
    npm ci --no-audit --no-fund
else
    npm install --no-audit --no-fund
fi
npm run build
php artisan --version

if [[ "$fresh" == 1 ]]; then
    php artisan test
fi

echo "Racer setup complete. Start: php artisan serve --host=0.0.0.0 --port=8000"
echo "Review git status before committing the generated application and lockfiles."
