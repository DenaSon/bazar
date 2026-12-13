<?php

namespace Database\Seeders;

use App\Enums\AccountRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (AccountRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }
    }
}
