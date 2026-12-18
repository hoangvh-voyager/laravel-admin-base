<?php

namespace Modules\Roles\Services;

use App\Support\Authorization;
use Illuminate\Support\Facades\DB;
use Modules\Roles\Exceptions\RoleActionNotAllowed;
use Modules\Roles\Repositories\Contracts\RoleRepository;
use Spatie\Permission\Models\Role;

/**
 * The rules for roles. System roles keep their names because code refers
 * to them, and the super admin role can't be changed at all because it
 * passes every check anyway.
 */
class RoleService
{
    public function __construct(private readonly RoleRepository $roles) {}

    public function isSystemRole(Role $role): bool
    {
        return in_array($role->name, Authorization::SYSTEM_ROLES, true);
    }

    public function isSuperAdmin(Role $role): bool
    {
        return $role->name === Authorization::SUPER_ADMIN;
    }

    /**
     * @param  list<string>  $permissions
     */
    public function create(string $name, array $permissions): Role
    {
        return DB::transaction(function () use ($name, $permissions) {
            $role = $this->roles->create(['name' => $name, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);

            return $role;
        });
    }

    /**
     * @param  list<string>  $permissions
     *
     * @throws RoleActionNotAllowed
     */
    public function update(Role $role, string $name, array $permissions): Role
    {
        $this->ensureEditable($role);

        return DB::transaction(function () use ($role, $name, $permissions) {
            if (! $this->isSystemRole($role)) {
                $this->roles->update($role, ['name' => $name]);
            }

            $role->syncPermissions($permissions);

            return $role;
        });
    }

    /**
     * @throws RoleActionNotAllowed
     */
    public function delete(Role $role): void
    {
        if ($this->isSystemRole($role)) {
            throw RoleActionNotAllowed::deleteSystemRole();
        }

        $this->roles->delete($role);
    }

    /**
     * @throws RoleActionNotAllowed
     */
    public function ensureEditable(Role $role): void
    {
        if ($this->isSuperAdmin($role)) {
            throw RoleActionNotAllowed::editSuperAdmin();
        }
    }
}
