<?php

namespace Tests\Fixtures;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;

class DatabaseProbeJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $probeKey) {}

    public function handle(): void
    {
        Cache::store('database')->put($this->probeKey, 'processed', 120);
    }
}
