<?php

namespace Modules\Roles\Policies;

use App\Models\User;
use App\Support\Authorization;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('roles.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('roles.create');
    }

    public function update(User $actor, Role $role): bool
    {
        return $actor->can('roles.update') && $role->name !== Authorization::SUPER_ADMIN;
    }

    public function delete(User $actor, Role $role): bool
    {
        return $actor->can('roles.delete') && ! in_array($role->name, Authorization::SYSTEM_ROLES, true);
    }
}
