<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class SignIn
{
    public function attempt(string $email, string $password, bool $remember): void
    {
        $email = mb_strtolower(trim($email));
        $ip = (string) request()->ip();
        $key = 'auth:login:'.hash('sha256', $email.'|'.$ip);
        $ipKey = 'auth:login-ip:'.hash('sha256', $ip);

        if (RateLimiter::tooManyAttempts($key, 5) || RateLimiter::tooManyAttempts($ipKey, 30)) {
            throw ValidationException::withMessages(['email' => __('account.throttled')]);
        }

        RateLimiter::hit($ipKey, 60);

        // A confirmed two-factor account must never bypass its second factor.
        // The challenge UI is outside the currently approved scope.
        if (! Auth::attempt([
            'email' => $email,
            'password' => $password,
            'two_factor_confirmed_at' => null,
        ], $remember)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['email' => __('account.invalid_credentials')]);
        }

        RateLimiter::clear($key);
        request()->session()->regenerate();
    }
}
