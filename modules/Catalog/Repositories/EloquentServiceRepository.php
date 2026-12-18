<?php

namespace Modules\Catalog\Repositories;

use App\Core\Repositories\EloquentRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Catalog\Contracts\ServiceDirectory;
use Modules\Catalog\Models\Service;
use Modules\Catalog\Repositories\Contracts\ServiceRepository;

/**
 * @extends EloquentRepository<Service>
 */
class EloquentServiceRepository extends EloquentRepository implements ServiceDirectory, ServiceRepository
{
    protected string $model = Service::class;

    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->query()
            ->where('salon_id', $salonId)
            ->when($filters['search'] !== '', function (Builder $query) use ($filters) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $filters['search']).'%';

                $query->where(fn (Builder $q) => $q
                    ->where('name', 'like', $term)
                    ->orWhere('category', 'like', $term));
            })
            ->when($filters['category'] !== '', fn (Builder $query) => $query->where('category', $filters['category']))
            ->when($filters['status'] === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($filters['status'] === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->orderBy('category')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function categoriesForSalon(int $salonId): array
    {
        /** @var list<string> $categories */
        $categories = $this->query()
            ->where('salon_id', $salonId)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->map(fn (mixed $category): string => (string) $category)
            ->values()
            ->all();

        return $categories;
    }

    public function optionsForSalon(int $salonId): array
    {
        /** @var list<array{id: int, name: string, category: string|null}> $options */
        $options = $this->query()
            ->where('salon_id', $salonId)
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get(['id', 'name', 'category'])
            ->map(fn (Service $service): array => [
                'id' => $service->id,
                'name' => $service->name,
                'category' => $service->category,
            ])
            ->values()
            ->all();

        return $options;
    }

    public function namesFor(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        /** @var array<int, string> $names */
        $names = $this->query()
            ->whereKey($ids)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();

        return $names;
    }

    public function allBelongToSalon(array $ids, int $salonId): bool
    {
        $ids = array_values(array_unique($ids));

        if ($ids === []) {
            return true;
        }

        return $this->query()->whereKey($ids)->where('salon_id', $salonId)->count() === count($ids);
    }
}
