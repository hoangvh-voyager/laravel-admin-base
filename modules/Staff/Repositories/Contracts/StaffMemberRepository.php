<?php

namespace Modules\Staff\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Staff\Models\StaffMember;

/**
 * @extends Repository<StaffMember>
 */
interface StaffMemberRepository extends Repository
{
    /**
     * Staff for the admin table. Each row carries a services_count.
     *
     * @param  array{search: string, position: string, branch: int|null}  $filters
     * @return LengthAwarePaginator<int, StaffMember>
     */
    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator;

    /**
     * @return list<int>
     */
    public function serviceIds(StaffMember $member): array;

    /**
     * @param  list<int>  $serviceIds
     */
    public function syncServices(StaffMember $member, array $serviceIds): void;
}
