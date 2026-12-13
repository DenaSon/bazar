<?php

use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('production generates https asset and route URLs even over an http upstream', function () {
    config(['app.url' => 'https://bazar.example.test', 'app.asset_url' => 'http://bazar.example.test']);
    app()->instance('env', 'production');
    app()->getProvider(AppServiceProvider::class)->boot();

    expect(asset('build/assets/probe.css'))->toStartWith('https://')
        ->and(route('login'))->toStartWith('https://');

    $response = $this->get('http://bazar.example.test/register')
        ->assertOk()
        ->assertHeader('Content-Security-Policy', 'upgrade-insecure-requests')
        ->assertSee('https://bazar.example.test/bazar-mark.svg', false)
        ->assertDontSee('http://bazar.example.test', false);

    $html = $response->getContent();

    expect($html)->toMatch('/data-update-uri="https:\/\/bazar\.example\.test\/livewire-[^"]+\/update"/')
        ->toMatch('/data-module-url="https:\/\/bazar\.example\.test\/livewire-[^"]+"/');
});

test('local and test environments retain http URL generation', function () {
    expect(app()->environment())->toBe('testing')
        ->and(asset('build/assets/probe.css'))->toStartWith('http://')
        ->and(route('login'))->toStartWith('http://');

    $this->get('/register')->assertOk()->assertHeaderMissing('Content-Security-Policy');
});

test('only a configured ingress proxy can establish the https scheme for signed verification', function () {
    config(['trustedproxy.proxies' => '10.0.0.10', 'app.url' => 'https://bazar.example.test']);
    app()->instance('env', 'production');
    app()->getProvider(AppServiceProvider::class)->boot();

    // Sign against the public origin, not the development APP_URL on port 8000.
    URL::useOrigin('https://bazar.example.test');

    $user = User::factory()->unverified()->create();
    $this->actingAs($user);
    $link = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $user->getKey(),
        'hash' => sha1($user->email),
    ]);
    expect($link)->toStartWith('https://bazar.example.test/email/verify/');

    $upstream = preg_replace('/^https:/', 'http:', $link);

    $headers = ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Port' => '443'];
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
        ->get($upstream, $headers)
        ->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])
        ->get($upstream, $headers)
        ->assertRedirect(route('dashboard'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});
