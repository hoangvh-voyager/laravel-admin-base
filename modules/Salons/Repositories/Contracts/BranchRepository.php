<?php

namespace Modules\Salons\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Salons\Models\Branch;

/**
 * @extends Repository<Branch>
 */
interface BranchRepository extends Repository
{
    /**
     * @param  array{search: string}  $filters
     * @return LengthAwarePaginator<int, Branch>
     */
    public function paginateForSalon(int $salonId, array $filters, int $perPage): LengthAwarePaginator;

    /**
     * @return list<array{id: int, name: string}>
     */
    public function optionsForSalon(int $salonId): array;

    public function existsInSalon(int $branchId, int $salonId): bool;

    public function countForSalon(int $salonId): int;
}
