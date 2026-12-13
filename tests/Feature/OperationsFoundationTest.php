<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('the simplified operational foundation exposes no realtime or horizon routes or commands', function () {
    $uris = collect(Route::getRoutes()->getRoutes())->map(fn ($route) => $route->uri());

    expect($uris->contains(fn (string $uri) => str_starts_with($uri, 'horizon')))->toBeFalse()
        ->and(Route::has('broadcasting.auth'))->toBeFalse()
        ->and(array_key_exists('horizon', Artisan::all()))->toBeFalse()
        ->and(array_key_exists('reverb:start', Artisan::all()))->toBeFalse()
        ->and(array_key_exists('queue:work', Artisan::all()))->toBeTrue()
        ->and(config('broadcasting.connections.reverb'))->toBeNull()
        ->and(config('horizon'))->toBeNull()
        ->and(config('reverb'))->toBeNull();
});

test('database backed operations retain after commit queues and required persistence tables', function () {
    expect(config('queue.connections.database.after_commit'))->toBeTrue()
        ->and(config('queue.connections.database.retry_after'))->toBeGreaterThan(60)
        ->and(config('queue.connections.database.driver'))->toBe('database')
        ->and(config('cache.stores.database.driver'))->toBe('database')
        ->and(config('database.redis.horizon-meta'))->toBeNull()
        ->and(Schema::hasTable('jobs'))->toBeTrue()
        ->and(Schema::hasTable('failed_jobs'))->toBeTrue()
        ->and(Schema::hasTable('cache'))->toBeTrue()
        ->and(Schema::hasTable('cache_locks'))->toBeTrue()
        ->and(Schema::hasTable('sessions'))->toBeTrue();
});
