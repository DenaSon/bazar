<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;
use Tests\Fixtures\StackProbe;

if (getenv('APP_ENV') !== 'browser-smoke' || getenv('BAZAR_SERVICE_SMOKE') !== '1' || ! in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    exit;
}

$public = realpath(__DIR__.'/../../public');
$path = realpath($public.parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($path && str_starts_with($path, $public.DIRECTORY_SEPARATOR) && is_file($path) && ! str_ends_with($path, '.php')) {
    return false;
}

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';

$app->booted(function () use ($app) {
    $database = config('database.connections.sqlite.database');
    abort_unless($app->environment('browser-smoke')
        && config('database.default') === 'sqlite'
        && is_string($database)
        && basename($database) === 'probe.sqlite'
        && is_file($database), 403);

    // Keep real HTTP uploads and saved listing images inside the disposable smoke directory.
    config([
        'filesystems.disks.local.root' => dirname($database).'/private',
        'filesystems.disks.listing-images.root' => dirname($database).'/private/listing-images',
    ]);

    Livewire::component('foundation-probe', StackProbe::class);

    Route::middleware('web')->get('/__bazar_browser_probe', function () {
        $slot = Blade::render(<<<'BLADE'
            <main>
                <livewire:foundation-probe />
                <div x-data="{ visible: true }">
                    <button type="button" x-on:click="visible = !visible">Toggle fixture</button>
                    <span x-show="visible">Alpine toggle target</span>
                </div>
            </main>
            BLADE);

        return view('layouts.app', ['slot' => new HtmlString($slot)]);
    });
});

$app->handleRequest(Request::capture());
