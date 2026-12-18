<?php

namespace Modules\Staff\Policies;

use App\Models\User;
use Modules\Salons\Contracts\CurrentSalon;
use Modules\Staff\Models\StaffMember;

/**
 * Staff profiles are managed inside their own salon only.
 */
class StaffMemberPolicy
{
    public function __construct(private readonly CurrentSalon $salon) {}

    public function viewAny(User $actor): bool
    {
        return $actor->can('staff.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('staff.create');
    }

    public function update(User $actor, StaffMember $member): bool
    {
        return $actor->can('staff.update') && $member->salon_id === $this->salon->id();
    }

    public function delete(User $actor, StaffMember $member): bool
    {
        return $actor->can('staff.delete') && $member->salon_id === $this->salon->id();
    }
}
