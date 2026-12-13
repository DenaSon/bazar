<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Fortify;
use Laravel\Sanctum\Guard;
use Shetabit\Multipay\Drivers\Local\Local;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Provider\PaymentServiceProvider;

uses(RefreshDatabase::class);

test('only explicit web authentication endpoints are exposed', function () {
    expect(Fortify::$registersRoutes)->toBeFalse()
        ->and(config('fortify.views'))->toBeFalse()
        ->and(config('fortify.features'))->toBe(['two-factor-authentication'])
        ->and(config('sanctum.routes'))->toBeFalse()
        ->and(Route::has('login'))->toBeTrue()
        ->and(Route::has('register'))->toBeTrue()
        ->and(Route::has('two-factor.login'))->toBeFalse()
        ->and(Route::has('sanctum.csrf-cookie'))->toBeFalse();
});

test('two factor secrets are encrypted and hidden until confirmation', function () {
    $user = User::factory()->create();
    app(EnableTwoFactorAuthentication::class)($user);
    $user->refresh();

    expect(Fortify::currentEncrypter()->decrypt($user->two_factor_secret))->not->toBeEmpty()
        ->and($user->recoveryCodes())->toHaveCount(8)
        ->and($user->hasEnabledTwoFactorAuthentication())->toBeFalse()
        ->and($user->toArray())->not->toHaveKeys(['two_factor_secret', 'two_factor_recovery_codes']);
});

test('personal access tokens are hashed scoped expirable and revocable', function () {
    $user = User::factory()->create();
    $token = $user->createToken('foundation-test', ['foundation:read'], now()->addMinutes(10));
    $plain = $token->plainTextToken;
    $raw = explode('|', $plain, 2)[1];

    expect($token->accessToken->token)->toBe(hash('sha256', $raw))
        ->and($token->accessToken->can('foundation:read'))->toBeTrue()
        ->and($token->accessToken->can('foundation:write'))->toBeFalse()
        ->and(config('sanctum.expiration'))->toBe(60);

    $guard = new Guard(Auth::getFacadeRoot(), config('sanctum.expiration'), 'users');
    $request = Request::create('/foundation-test', 'GET', server: ['HTTP_AUTHORIZATION' => 'Bearer '.$plain]);
    expect($guard($request)?->id)->toBe($user->id);

    $token->accessToken->forceFill(['expires_at' => now()->subMinute()])->save();
    expect($guard($request))->toBeNull();

    $token->accessToken->forceFill(['expires_at' => now()->addMinute()])->save();
    $token->accessToken->delete();
    expect($guard($request))->toBeNull();
});

test('payment integration is disabled outside isolated driver tests', function () {
    expect(config('payment.default'))->toBeNull()
        ->and(config('payment.drivers'))->toBe([])
        ->and(config('payment.map'))->toBe([])
        ->and(app()->providerIsLoaded(PaymentServiceProvider::class))->toBeFalse();

    $invoice = (new Invoice)->amount(1000);
    $driver = new Local($invoice, []);
    expect($driver->purchase())->not->toBeEmpty();

    $invoice->detail('failedPurchase', 'foundation test failure');
    expect(fn () => $driver->purchase())->toThrow(PurchaseFailedException::class);
});
