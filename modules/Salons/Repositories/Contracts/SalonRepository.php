<?php

namespace Modules\Salons\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Salons\Models\Salon;

/**
 * @extends Repository<Salon>
 */
interface SalonRepository extends Repository
{
    /**
     * Salons for the admin table, with branch and member counts.
     *
     * @param  array{search: string}  $filters
     * @return LengthAwarePaginator<int, Salon>
     */
    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator;

    /**
     * The salon this account works in, if any.
     */
    public function idForMember(int $userId): ?int;

    /**
     * @return list<int>
     */
    public function memberIds(Salon $salon): array;

    /**
     * Accounts that can be added to the salon: everyone who doesn't work in
     * another salon yet. Super admins run the platform and are left out.
     *
     * @return list<array{id: int, name: string, email: string}>
     */
    public function memberOptions(?Salon $salon): array;

    /**
     * @param  list<int>  $userIds
     */
    public function syncMembers(Salon $salon, array $userIds): void;
}
