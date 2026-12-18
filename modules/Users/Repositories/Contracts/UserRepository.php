<?php

namespace Modules\Users\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @extends Repository<User>
 */
interface UserRepository extends Repository
{
    /**
     * Users for the admin table, filtered and sorted.
     *
     * @param  array{search: string, role: string, sort: string, direction: 'asc'|'desc'}  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator;

    public function countWithRole(string $role): int;
}
