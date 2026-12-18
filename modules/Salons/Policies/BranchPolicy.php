<?php

namespace Modules\Salons\Policies;

use App\Models\User;
use Modules\Salons\Contracts\CurrentSalon;
use Modules\Salons\Models\Branch;

/**
 * Staff manage the branches of their own salon only.
 */
class BranchPolicy
{
    public function __construct(private readonly CurrentSalon $salon) {}

    public function viewAny(User $actor): bool
    {
        return $actor->can('branches.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('branches.create');
    }

    public function update(User $actor, Branch $branch): bool
    {
        return $actor->can('branches.update') && $this->inCurrentSalon($branch);
    }

    public function delete(User $actor, Branch $branch): bool
    {
        return $actor->can('branches.delete') && $this->inCurrentSalon($branch);
    }

    private function inCurrentSalon(Branch $branch): bool
    {
        return $branch->salon_id === $this->salon->id();
    }
}
