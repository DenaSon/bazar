<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\Fixtures\DatabaseProbeJob;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$database = config('database.connections.sqlite.database');
$probe = getenv('BAZAR_PROBE_ID');

if (! $app->environment('testing')
    || getenv('BAZAR_SERVICE_SMOKE') !== '1'
    || config('app.url') !== 'http://127.0.0.1:8765'
    || config('database.default') !== 'sqlite'
    || config('cache.default') !== 'database'
    || config('cache.stores.database.connection') !== 'sqlite'
    || config('queue.default') !== 'database'
    || config('queue.connections.database.connection') !== 'sqlite'
    || ! is_string($database)
    || basename($database) !== 'probe.sqlite'
    || ! is_string($probe)
    || ! preg_match('/^[a-f0-9]{16}$/', $probe)
) {
    throw new RuntimeException('Run only in the isolated database smoke environment.');
}

$key = 'foundation-probe:'.$probe;
$jobs = DB::table('jobs')->where('queue', 'foundation-probe');

if (($argv[1] ?? '') === 'enqueue') {
    Cache::store('database')->put($key, 'pending', 120);
    Bus::dispatch((new DatabaseProbeJob($key))->onConnection('database')->onQueue('foundation-probe'));

    if ($jobs->count() !== 1 || Cache::store('database')->get($key) !== 'pending') {
        throw new RuntimeException('Database queue did not persist the pending job.');
    }
} elseif (($argv[1] ?? '') === 'check') {
    if ($jobs->exists() || Cache::store('database')->get($key) !== 'processed') {
        throw new RuntimeException('Database queue worker did not process the job.');
    }

    Cache::store('database')->forget($key);
    echo "Verified: database-backed queue, worker execution and persistent cache.\n";
} else {
    throw new RuntimeException('Expected enqueue or check.');
}
