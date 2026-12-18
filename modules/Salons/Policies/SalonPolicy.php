<?php

namespace Modules\Salons\Policies;

use App\Models\User;
use Modules\Salons\Models\Salon;

/**
 * Salons are run by the platform: only accounts with the salons.*
 * permissions (super admins by default) open, change or close them.
 */
class SalonPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('salons.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('salons.create');
    }

    public function update(User $actor, Salon $salon): bool
    {
        return $actor->can('salons.update');
    }

    public function delete(User $actor, Salon $salon): bool
    {
        return $actor->can('salons.delete');
    }

    /**
     * Working in another salon is for super admins only, and Gate::before
     * already lets them through. Staff accounts stay in their own salon.
     */
    public function select(User $actor, Salon $salon): bool
    {
        return false;
    }
}
