#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
test -f artisan
test -f composer.lock
test -f package-lock.json

# This one-time installer operates on a clean development checkout only.
git diff --quiet
git diff --cached --quiet
test ! -e .env
cp .env.example .env
git check-ignore -q .env

composer require --no-interaction --no-update 'php:^8.4' 'livewire/livewire:^4.0' 'robsontenorio/mary:^2.9'
composer remove --no-interaction --no-update --dev phpunit/phpunit
composer require --no-interaction --no-update --dev 'pestphp/pest:^4.0' 'pestphp/pest-plugin-laravel:^4.0' 'larastan/larastan:^3.0' 'laravel/boost:^2.0'
composer update livewire/livewire robsontenorio/mary pestphp/pest pestphp/pest-plugin-laravel larastan/larastan laravel/boost phpunit/phpunit --with-all-dependencies --no-interaction --prefer-dist --no-progress
composer validate --strict
php artisan key:generate --no-interaction

npm install --save-dev 'daisyui@^5.0' --no-audit --no-fund

# Integrate the UI package without an installer replacing the existing skeleton.
python3 - <<'PY'
from pathlib import Path
css = Path('resources/css/app.css')
text = css.read_text()
needle = "@import 'tailwindcss';"
assert needle in text
css.write_text(text.replace(needle, needle + "\n\n@plugin 'daisyui';\n@source '../../vendor/robsontenorio/mary/src/View/Components/**/*.php';", 1))
PY

mkdir -p resources/views/layouts tests/Fixtures .ai/guidelines docs/development
cat > resources/views/layouts/app.blade.php <<'BLADE'
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-base-100 text-base-content">
    {{ $slot }}
    @livewireScripts
</body>
</html>
BLADE

cat > tests/Pest.php <<'PHP'
<?php

pest()->extend(Tests\TestCase::class)->in('Feature');
PHP

cat > tests/Fixtures/StackProbe.php <<'PHP'
<?php

namespace Tests\Fixtures;

use Livewire\Component;

class StackProbe extends Component
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }

    public function render(): string
    {
        return <<<'BLADE'
            <div>
                <span>{{ $count }}</span>
                <x-button label="Increment" wire:click="increment" class="btn-primary" />
                <div x-data="{ visible: true }" x-show="visible">Alpine fixture</div>
            </div>
            BLADE;
    }
}
PHP

cat > tests/Feature/StackTest.php <<'PHP'
<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\Fixtures\StackProbe;

uses(RefreshDatabase::class);

test('the livewire and mary component stack renders and updates', function () {
    Livewire::test(StackProbe::class)
        ->assertSee('Increment')
        ->assertSee('Alpine fixture')
        ->assertSet('count', 0)
        ->call('increment')
        ->assertSet('count', 1);
});

test('the configured test database supports persistence', function () {
    $expectedDriver = getenv('RACER_EXPECT_DB_DRIVER') ?: 'sqlite';

    expect(DB::connection()->getDriverName())->toBe($expectedDriver);

    $user = User::factory()->create();

    $this->assertDatabaseHas('users', ['id' => $user->id]);
});
PHP

cat > phpstan.neon <<'NEON'
includes:
    - vendor/larastan/larastan/extension.neon
    - vendor/nesbot/carbon/extension.neon

parameters:
    paths:
        - app
    level: 5
    tmpDir: storage/framework/cache/phpstan
NEON

cat > .ai/guidelines/racer.md <<'MD'
# Racer project rules

- This repository is a clean rewrite; do not copy legacy architecture or data.
- Use Laravel 13, Livewire 4, Mary UI, Tailwind 4 and daisyUI 5. Alpine is supplied by Livewire; never initialize a second Alpine instance.
- Use PHP 8.4 or newer compatible versions, MySQL 8.4 for database integration, and isolated SQLite for fast tests.
- Do not implement unapproved business rules or post-MVP scope. Link accepted functionality to FR and AC identifiers.
- Write failing tests first for security, access, financial and competition domain rules. Verify success, negative, boundary and relevant concurrency cases.
- Never commit secrets, local databases, vendor dependencies or generated frontend bundles. Commit dependency lockfiles.
- Run tests, Pint and Larastan before merging. Do not remove failing tests or weaken quality gates to make a run pass.
MD

cat > docs/development/STACK.md <<'MD'
# Racer development stack

Laravel 13, PHP 8.4, Livewire 4, Mary UI 2, Tailwind CSS 4, daisyUI 5, Vite, Node 24, Pest 4, Larastan, Pint and Laravel Boost.

Alpine is provided by Livewire; do not add a separate Alpine script. The RTL layout is a technical starting point, not an approved product design.

## Local and CI databases

The default local example uses SQLite for zero-configuration startup. The intended application database is MySQL 8.4. CI runs database integration tests on a disposable MySQL service as well as SQLite; neither is connected to production.

To use a dedicated local MySQL database, create an empty development database and set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in your untracked .env. Run migrations only after confirming the target is your disposable development database. Never reuse production credentials.

## Quality gates

Use composer install and npm ci to respect the lockfiles. Build with npm run build, run php artisan test, vendor/bin/pint --test and vendor/bin/phpstan analyse --no-progress.

No legacy migration, authentication workflow, competition engine or other product capability is implemented by this stack installation.
MD

# Boost package installation is distinct from connecting an agent to its MCP server.
php artisan boost:install --guidelines --skills --no-interaction
npm run build
vendor/bin/pint
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress

# Assert the selected versions and exercise the real database drivers.
php artisan --version
composer show livewire/livewire
composer show robsontenorio/mary
composer show pestphp/pest
composer show larastan/larastan
composer show laravel/boost
npm ls --depth=0
test -f composer.lock
test -f package-lock.json

DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= RACER_EXPECT_DB_DRIVER=sqlite php artisan test
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=racer_test DB_USERNAME=racer DB_PASSWORD=racer_ci_only DB_URL= RACER_EXPECT_DB_DRIVER=mysql php artisan test

# Do not stage a generated secret, local database, or installed dependencies.
git add -A
if git diff --cached --name-only | grep -Fxv '.env.example' | grep -E '(^|/)(\.env($|\.)|auth\.json$|vendor/|node_modules/|database\.sqlite$|public/build/|[^/]*\.key$)'; then
    echo "Unexpected generated files staged."
    exit 1
fi
git diff --cached --check
git diff --cached --stat
