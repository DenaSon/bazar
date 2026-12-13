<?php

namespace Database\Seeders;

use App\Enums\AccessPermission;
use App\Enums\AccountRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function (): void {
            foreach (AccessPermission::cases() as $permission) {
                Permission::findOrCreate($permission->value, 'web');
            }

            foreach (AccountRole::cases() as $accountRole) {
                $role = Role::findOrCreate($accountRole->value, 'web');
                $defaults = AccessPermission::forRole($accountRole);

                // Synchronize only the code-managed permissions; preserve unrelated
                // custom permissions, direct user grants, and existing role membership.
                foreach (AccessPermission::cases() as $permission) {
                    if (in_array($permission, $defaults, true)) {
                        $role->givePermissionTo($permission->value);
                    } else {
                        $role->revokePermissionTo($permission->value);
                    }
                }
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
