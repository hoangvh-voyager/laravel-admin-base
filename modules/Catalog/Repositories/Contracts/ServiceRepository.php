<?php

namespace Modules\Catalog\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Catalog\Models\Service;

/**
 * @extends Repository<Service>
 */
interface ServiceRepository extends Repository
{
    /**
     * @param  array{search: string, category: string, status: string}  $filters
     * @return LengthAwarePaginator<int, Service>
     */
    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator;

    /**
     * Categories the salon already uses, for the filter and for suggestions.
     *
     * @return list<string>
     */
    public function categoriesForSalon(int $salonId): array;
}
