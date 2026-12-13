<?php

namespace App\Livewire\Auth;

use App\Actions\Auth\ResetUserPassword;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.auth')]
class ResetPassword extends Component
{
    #[Locked]
    public string $token;

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $email = request()->query('email');
        $this->email = is_string($email) ? $email : '';
    }

    public function resetPassword(): void
    {
        abort_if(Auth::check(), 403);

        $this->email = mb_strtolower(trim($this->email));
        $this->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'min:10', 'max:72', 'confirmed'],
        ]);

        $key = 'auth:reset:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => __('account.throttled')]);
        }

        RateLimiter::hit($key, 60);

        $status = Password::reset([
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
            'token' => $this->token,
        ], function (User $user, string $password): void {
            app(ResetUserPassword::class)->reset($user, [
                'password' => $password,
                'password_confirmation' => $this->password_confirmation,
            ]);

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => __('account.reset_failed')]);
        }

        $this->reset('password', 'password_confirmation');
        session()->flash('account_status', __('account.password_reset'));
        $this->redirectRoute('login');
    }

    public function render(): View
    {
        return view('livewire.auth.reset-password');
    }
}
