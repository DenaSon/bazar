<?php

namespace Tests\Fixtures;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Redis;

class RedisProbeJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $probeKey) {}

    public function handle(): void
    {
        Redis::connection('queue')->setex($this->probeKey, 120, 'processed');
    }
}
