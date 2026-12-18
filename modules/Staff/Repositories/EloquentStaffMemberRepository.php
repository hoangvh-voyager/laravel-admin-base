<?php

namespace Modules\Staff\Repositories;

use App\Core\Repositories\EloquentRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Modules\Staff\Models\StaffMember;
use Modules\Staff\Repositories\Contracts\StaffMemberRepository;

/**
 * @extends EloquentRepository<StaffMember>
 */
class EloquentStaffMemberRepository extends EloquentRepository implements StaffMemberRepository
{
    private const PIVOT = 'staff_member_service';

    protected string $model = StaffMember::class;

    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->query()
            ->select('staff_members.*')
            ->selectSub(
                DB::table(self::PIVOT)
                    ->selectRaw('count(*)')
                    ->whereColumn(self::PIVOT.'.staff_member_id', 'staff_members.id'),
                'services_count',
            )
            ->where('salon_id', $salonId)
            ->when($filters['search'] !== '', function (Builder $query) use ($filters) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $filters['search']).'%';

                $query->where(fn (Builder $q) => $q
                    ->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->when($filters['position'] !== '', fn (Builder $query) => $query->where('position', $filters['position']))
            ->when($filters['branch'] !== null, fn (Builder $query) => $query->where('branch_id', $filters['branch']))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function serviceIds(StaffMember $member): array
    {
        /** @var list<int> $ids */
        $ids = DB::table(self::PIVOT)
            ->where('staff_member_id', $member->id)
            ->orderBy('service_id')
            ->pluck('service_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->values()
            ->all();

        return $ids;
    }

    public function syncServices(StaffMember $member, array $serviceIds): void
    {
        DB::table(self::PIVOT)->where('staff_member_id', $member->id)->delete();

        DB::table(self::PIVOT)->insert(array_map(
            fn (int $serviceId): array => ['staff_member_id' => $member->id, 'service_id' => $serviceId],
            array_values(array_unique($serviceIds)),
        ));
    }
}
