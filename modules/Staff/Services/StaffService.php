<?php

namespace Modules\Staff\Services;

use Illuminate\Support\Facades\DB;
use Modules\Staff\Models\StaffMember;
use Modules\Staff\Repositories\Contracts\StaffMemberRepository;

/**
 * Adds, changes and removes the people who work in a salon.
 */
class StaffService
{
    public function __construct(private readonly StaffMemberRepository $staff) {}

    /**
     * @param  array{name: string, phone?: string|null, email?: string|null, position: string, branch_id?: int|string|null, hired_on?: string|null}  $data
     * @param  list<int>  $serviceIds
     */
    public function create(int $salonId, array $data, bool $active, array $serviceIds): StaffMember
    {
        return DB::transaction(function () use ($salonId, $data, $active, $serviceIds) {
            $member = $this->staff->create([
                'salon_id' => $salonId,
                ...$this->attributes($data),
                'is_active' => $active,
            ]);

            $this->staff->syncServices($member, $serviceIds);

            return $member;
        });
    }

    /**
     * @param  array{name: string, phone?: string|null, email?: string|null, position: string, branch_id?: int|string|null, hired_on?: string|null}  $data
     * @param  list<int>  $serviceIds
     */
    public function update(StaffMember $member, array $data, bool $active, array $serviceIds): StaffMember
    {
        return DB::transaction(function () use ($member, $data, $active, $serviceIds) {
            $this->staff->update($member, [
                ...$this->attributes($data),
                'is_active' => $active,
            ]);

            $this->staff->syncServices($member, $serviceIds);

            return $member;
        });
    }

    public function delete(StaffMember $member): void
    {
        $this->staff->delete($member);
    }

    /**
     * @param  array{name: string, phone?: string|null, email?: string|null, position: string, branch_id?: int|string|null, hired_on?: string|null}  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        $branchId = $data['branch_id'] ?? null;

        return [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'position' => $data['position'],
            'branch_id' => $branchId === null || $branchId === '' ? null : (int) $branchId,
            'hired_on' => $data['hired_on'] ?? null,
        ];
    }
}
