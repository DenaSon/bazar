<?php

namespace App\Actions\Auth;

use App\Enums\AccountRole;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        $input['email'] = mb_strtolower(trim((string) ($input['email'] ?? '')));

        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:254', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'max:72', 'confirmed'],
        ])->validate();

        try {
            return DB::transaction(function () use ($data): User {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'locale' => app()->getLocale(),
                ]);

                $user->assignRole(Role::findOrCreate(AccountRole::User->value, 'web'));

                return $user;
            });
        } catch (UniqueConstraintViolationException $exception) {
            if (User::query()->where('email', $data['email'])->exists()) {
                throw ValidationException::withMessages(['email' => __('validation.unique', ['attribute' => __('account.email')])]);
            }

            throw $exception;
        }
    }
}
