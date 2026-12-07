# Racer development stack

Laravel 13, PHP 8.4, Livewire 4, Mary UI 2, Tailwind CSS 4, daisyUI 5, Vite, Node 24, Pest 4, Larastan, Pint and Laravel Boost.

Alpine is provided by Livewire; do not add a separate Alpine script. The RTL layout is a technical starting point, not an approved product design.

## Local and CI databases

The default local example uses SQLite for zero-configuration startup. The intended application database is MySQL 8.4. CI runs database integration tests on a disposable MySQL service as well as SQLite; neither is connected to production.

To use a dedicated local MySQL database, create an empty development database and set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in your untracked .env. Run migrations only after confirming the target is your disposable development database. Never reuse production credentials.

## Quality gates

Use composer install and npm ci to respect the lockfiles. Build with npm run build, run php artisan test, vendor/bin/pint --test and vendor/bin/phpstan analyse --no-progress.

No legacy migration, authentication workflow, competition engine or other product capability is implemented by this stack installation.
