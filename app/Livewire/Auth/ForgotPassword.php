<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class ForgotPassword extends Component
{
    public string $email = '';

    public bool $sent = false;

    public function sendResetLink(): void
    {
        abort_if(Auth::check(), 403);

        $this->email = mb_strtolower(trim($this->email));
        $this->validate(['email' => ['required', 'email', 'max:254']]);

        $key = 'auth:forgot:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => __('account.throttled')]);
        }

        RateLimiter::hit($key, 60);

        // Always show the same result for unknown and existing addresses.
        Password::sendResetLink(['email' => $this->email]);
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.auth.forgot-password');
    }
}
