<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates the three roles. Safe to run many times.
 * If nobody is super-admin yet, the oldest user becomes super-admin
 * (this is the first admin created by install.sh).
 */
class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (User::ROLES as $name) {
            Role::findOrCreate($name, 'web');
        }

        if (! User::role(User::ROLE_SUPER_ADMIN)->exists()) {
            User::query()->orderBy('id')->first()?->assignRole(User::ROLE_SUPER_ADMIN);
        }
    }
}
