<?php

namespace App\Livewire\Account;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.panel')]
class Profile extends Component
{
    use Toast;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $emailPassword = '';

    public string $currentPassword = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = $this->user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    public function saveProfile(): void
    {
        $user = $this->user();
        $this->email = mb_strtolower(trim($this->email));
        $this->name = trim($this->name);
        $this->phone = trim($this->phone);
        $emailChanged = $this->email !== $user->email;

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/'],
        ];

        if ($emailChanged) {
            $rules['emailPassword'] = ['required', 'current_password:web'];
        }

        $this->validate($rules);
        $this->reset('emailPassword');

        $user->fill([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone === '' ? null : $this->phone,
        ]);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => __('validation.unique', ['attribute' => __('account.email')])]);
        }

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
            $this->redirectRoute('verification.notice');

            return;
        }

        $this->success(__('account.profile_saved'));
    }

    public function changePassword(): void
    {
        $user = $this->user();

        $this->validate([
            'currentPassword' => ['required', 'current_password:web'],
            'password' => ['required', 'string', 'min:10', 'max:72', 'confirmed'],
        ]);

        $user->forceFill([
            'password' => $this->password,
            'remember_token' => Str::random(60),
        ])->save();

        request()->session()->regenerate();
        $this->reset('currentPassword', 'password', 'password_confirmation');
        $this->success(__('account.password_changed'));
    }

    private function user(): User
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    public function render(): View
    {
        return view('livewire.account.profile');
    }
}
