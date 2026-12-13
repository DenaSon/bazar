<?php

namespace App\Livewire\Auth;

use App\Actions\Auth\CreateNewUser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): void
    {
        abort_if(Auth::check(), 403);

        $key = 'auth:register:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => __('account.throttled')]);
        }

        RateLimiter::hit($key, 60);

        $user = app(CreateNewUser::class)->create([
            'name' => trim($this->name),
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ]);

        $this->reset('password', 'password_confirmation');
        Auth::login($user);
        request()->session()->regenerate();
        event(new Registered($user));

        $this->redirectRoute('verification.notice');
    }

    public function render(): View
    {
        return view('livewire.auth.register');
    }
}
