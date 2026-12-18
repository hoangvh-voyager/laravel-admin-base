<?php

namespace App\Modules;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Adds a module's permissions to the database and gives its default
 * permissions to the roles named in its module.json. It only adds, so
 * changes an admin made to a role stay.
 */
class PermissionSync
{
    public function __construct(private readonly PermissionRegistrar $registrar) {}

    public function syncModule(Module $module): void
    {
        $this->registrar->forgetCachedPermissions();

        foreach ($module->allPermissions() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach ($module->rolePermissions as $role => $permissions) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }

        $this->registrar->forgetCachedPermissions();
    }
}
