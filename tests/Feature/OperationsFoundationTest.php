<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

test('operational foundations expose no dashboard or broadcast authentication routes', function () {
    $uris = collect(Route::getRoutes()->getRoutes())->map(fn ($route) => $route->uri());

    expect($uris->contains(fn (string $uri) => str_starts_with($uri, 'horizon')))->toBeFalse()
        ->and(Route::has('broadcasting.auth'))->toBeFalse()
        ->and(array_key_exists('horizon', Artisan::all()))->toBeTrue()
        ->and(array_key_exists('reverb:start', Artisan::all()))->toBeTrue();
});

test('queue metadata and cache have separate logical redis databases and safe defaults', function () {
    $databases = collect(['default', 'cache', 'queue', 'horizon-meta'])
        ->map(fn (string $name) => (int) config("database.redis.{$name}.database"));

    expect($databases->unique()->count())->toBe(4)
        ->and(config('horizon.use'))->toBe('horizon-meta')
        ->and(config('queue.connections.redis.connection'))->toBe('queue')
        ->and(config('queue.connections.redis.after_commit'))->toBeTrue()
        ->and(config('queue.connections.database.after_commit'))->toBeTrue()
        ->and(config('horizon.defaults.supervisor-1.timeout'))->toBeLessThan(config('queue.connections.redis.retry_after'))
        ->and(config('reverb.apps.apps.0.allowed_origins'))->not->toContain('*')
        ->and(config('reverb.apps.apps.0.rate_limiting.enabled'))->toBeTrue();
});
