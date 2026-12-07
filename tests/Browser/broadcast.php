<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Broadcast;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment('testing') || getenv('RACER_SERVICE_SMOKE') !== '1' || config('broadcasting.connections.reverb.options.host') !== '127.0.0.1') {
    throw new RuntimeException('Only isolated loopback broadcasts are permitted.');
}

Broadcast::connection('reverb')->broadcast(
    ['racer-foundation-probe'],
    'foundation.probe',
    ['message' => 'ok'],
);
