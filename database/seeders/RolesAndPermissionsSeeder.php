<?php

namespace Database\Seeders;

use App\Support\Authorization;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run again at any time: it creates missing roles and the
 * permissions of every enabled module, and resets the system roles to the
 * default permissions their modules give them.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Authorization::allPermissions() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate(Authorization::SUPER_ADMIN, 'web');

        foreach (Authorization::defaultRolePermissions() as $role => $permissions) {
            Role::findOrCreate($role, 'web')->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
