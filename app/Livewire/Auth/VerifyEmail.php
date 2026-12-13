<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class VerifyEmail extends Component
{
    public bool $sent = false;

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        if ($user->hasVerifiedEmail()) {
            $this->redirectRoute('dashboard');
        }
    }

    public function resend(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        if ($user->hasVerifiedEmail()) {
            $this->redirectRoute('dashboard');

            return;
        }

        $key = 'auth:verify:'.$user->getKey();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages(['verification' => __('account.throttled')]);
        }

        RateLimiter::hit($key, 60);
        $user->sendEmailVerificationNotification();
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.auth.verify-email');
    }
}
