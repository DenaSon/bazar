<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Redis;
use Tests\Fixtures\RedisProbeJob;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment('testing') || getenv('RACER_SERVICE_SMOKE') !== '1' || config('database.redis.queue.host') !== '127.0.0.1') {
    throw new RuntimeException('Run only in the isolated loopback smoke environment.');
}

$key = 'foundation-probe:'.getenv('RACER_PROBE_ID');

if (($argv[1] ?? '') === 'enqueue') {
    foreach (['default', 'cache', 'queue', 'horizon-meta'] as $name) {
        Redis::connection($name)->setex($key, 120, $name);
    }
    foreach (['default', 'cache', 'queue', 'horizon-meta'] as $name) {
        if (Redis::connection($name)->get($key) !== $name) {
            throw new RuntimeException("Redis isolation failed: {$name}");
        }
    }
    Bus::dispatch((new RedisProbeJob($key))->onConnection('redis')->onQueue('foundation-probe'));
} elseif (($argv[1] ?? '') === 'check') {
    if (Redis::connection('queue')->get($key) !== 'processed') {
        throw new RuntimeException('Horizon worker did not process the Redis job.');
    }
    foreach (['default', 'cache', 'queue', 'horizon-meta'] as $name) {
        Redis::connection($name)->del($key);
    }
    echo "Verified: Redis logical isolation and Horizon queue execution.\n";
} else {
    throw new RuntimeException('Expected enqueue or check.');
}
