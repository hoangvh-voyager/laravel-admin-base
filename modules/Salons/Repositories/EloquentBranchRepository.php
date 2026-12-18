<?php

namespace Modules\Salons\Repositories;

use App\Core\Repositories\EloquentRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Salons\Models\Branch;
use Modules\Salons\Repositories\Contracts\BranchRepository;

/**
 * @extends EloquentRepository<Branch>
 */
class EloquentBranchRepository extends EloquentRepository implements BranchRepository
{
    protected string $model = Branch::class;

    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->query()
            ->where('salon_id', $salonId)
            ->when($filters['search'] !== '', function (Builder $query) use ($filters) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $filters['search']).'%';

                $query->where(fn (Builder $q) => $q
                    ->where('name', 'like', $term)
                    ->orWhere('address', 'like', $term));
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function optionsForSalon(int $salonId): array
    {
        /** @var list<array{id: int, name: string}> $options */
        $options = $this->query()
            ->where('salon_id', $salonId)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Branch $branch): array => ['id' => $branch->id, 'name' => $branch->name])
            ->values()
            ->all();

        return $options;
    }

    public function existsInSalon(int $branchId, int $salonId): bool
    {
        return $this->query()->whereKey($branchId)->where('salon_id', $salonId)->exists();
    }

    public function countForSalon(int $salonId): int
    {
        return $this->query()->where('salon_id', $salonId)->count();
    }
}
