# Racer — GitHub Codespaces

Open [Racer in Codespaces](https://codespaces.new/DenaSon/racer) and select the default branch (`master`) and the smallest available machine.

The dev container provisions PHP 8.4, Composer, Node.js 24 and common PHP extensions. On first creation, `setup.sh` initializes the official Laravel 13 application in the empty repository workspace, installs dependencies, creates a local app key, initializes a fresh local SQLite database where applicable, builds assets and runs the default tests.

The bootstrap does not push, publish ports publicly, use production credentials, or connect to a production database. Application files and dependency lockfiles must be reviewed and committed from the Codespace after successful setup.

## Verify and start

```bash
php -v
composer --version
node -v
php artisan --version
php artisan test
php artisan serve --host=0.0.0.0 --port=8000
```

Open port 8000 from the Ports tab and keep its visibility Private.

If setup fails, inspect the creation log and run `bash .devcontainer/setup.sh` again after resolving the error. The script refuses to overlay a nonempty workspace without composer.json.

## First application commit

Stop the development server if needed, review the changed files, and check that .env is ignored:

```bash
git status --short
git check-ignore .env
git add -A
git diff --cached --stat
git commit -m "Initialize Racer with Laravel 13"
git push origin master
```

Never commit .env, private keys, vendor, node_modules, or a development database. Keep composer.lock and package-lock.json.

## Scope

This is environment bootstrap only. SQLite is temporary for the framework smoke test; the intended project database is MySQL. Livewire 4, Mary UI, Alpine integration through Livewire, Pest, Larastan, Boost and CI will be configured in subsequent verified steps. No legacy data or product features are included.

Stop the Codespace when not in use to conserve account compute quota.
