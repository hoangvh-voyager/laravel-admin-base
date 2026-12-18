<?php

namespace Modules\Users\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('users.view');
    }

    public function view(User $actor, User $user): bool
    {
        return $actor->can('users.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('users.create');
    }

    /**
     * Only a super admin may change a super admin. Gate::before already lets
     * super admins through, so here we only have to block everyone else.
     */
    public function update(User $actor, User $user): bool
    {
        return $actor->can('users.update') && ! $user->isSuperAdmin();
    }

    public function delete(User $actor, User $user): bool
    {
        return $actor->can('users.delete')
            && ! $user->isSuperAdmin()
            && ! $actor->is($user);
    }
}
