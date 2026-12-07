<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;
use Tests\Fixtures\StackProbe;

if (getenv('APP_ENV') !== 'testing' || getenv('RACER_SERVICE_SMOKE') !== '1' || ! in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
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

$app->booted(function () {
    Livewire::component('foundation-probe', StackProbe::class);

    Route::middleware('web')->get('/__racer_browser_probe', function () {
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
