<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\URL;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$email = $argv[1] ?? '';
$database = config('database.connections.sqlite.database');

if (! $app->environment('testing')
    || getenv('BAZAR_SERVICE_SMOKE') !== '1'
    || config('app.url') !== 'http://127.0.0.1:8765'
    || config('database.default') !== 'sqlite'
    || ! is_string($database)
    || basename($database) !== 'probe.sqlite'
    || ! str_ends_with($email, '@example.test')
) {
    throw new RuntimeException('Only isolated browser verification fixtures are permitted.');
}

$user = User::query()->where('email', $email)->firstOrFail();

echo URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
    'id' => $user->getKey(),
    'hash' => sha1($user->getEmailForVerification()),
]);
