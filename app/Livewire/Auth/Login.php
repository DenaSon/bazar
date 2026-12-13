<?php

namespace App\Livewire\Auth;

use App\Actions\Auth\SignIn;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        abort_if(Auth::check(), 403);

        $this->email = mb_strtolower(trim($this->email));

        $this->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:255'],
            'remember' => ['boolean'],
        ]);

        app(SignIn::class)->attempt($this->email, $this->password, $this->remember);
        $this->reset('password');
        $this->redirectRoute('dashboard');
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
