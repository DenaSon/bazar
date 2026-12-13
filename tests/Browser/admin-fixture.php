<?php

use App\Enums\AccountRole;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Spatie\Permission\Models\Role;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$email = $argv[1] ?? '';
$password = $argv[2] ?? '';
$database = config('database.connections.sqlite.database');

if (! $app->environment('testing')
    || getenv('BAZAR_SERVICE_SMOKE') !== '1'
    || config('app.url') !== 'http://127.0.0.1:8765'
    || config('database.default') !== 'sqlite'
    || ! is_string($database)
    || basename($database) !== 'probe.sqlite'
    || ! str_ends_with($email, '@example.test')
    || strlen($password) < 16
) {
    throw new RuntimeException('Only isolated browser admin fixtures are permitted.');
}

Role::findOrCreate(AccountRole::Admin->value, 'web');
User::factory()->create(['email' => $email, 'password' => $password, 'locale' => 'en'])
    ->assignRole(AccountRole::Admin->value);
