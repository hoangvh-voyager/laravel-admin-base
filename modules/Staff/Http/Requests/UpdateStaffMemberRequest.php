<?php

namespace Modules\Staff\Http\Requests;

use Modules\Staff\Models\StaffMember;

class UpdateStaffMemberRequest extends StoreStaffMemberRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->member());
    }

    protected function salonId(): int
    {
        return $this->member()->salon_id;
    }

    private function member(): StaffMember
    {
        /** @var StaffMember $member */
        $member = $this->route('staff');

        return $member;
    }
}
