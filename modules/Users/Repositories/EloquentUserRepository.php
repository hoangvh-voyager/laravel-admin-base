<?php

namespace Modules\Users\Repositories;

use App\Core\Repositories\EloquentRepository;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Modules\Users\Repositories\Contracts\UserRepository;

/**
 * @extends EloquentRepository<User>
 */
class EloquentUserRepository extends EloquentRepository implements UserRepository
{
    protected string $model = User::class;

    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->query()
            ->with('roles:id,name')
            ->when($filters['search'] !== '', function (Builder $query) use ($filters) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $filters['search']).'%';

                $query->where(fn (Builder $q) => $q
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->when($filters['role'] !== '', fn (Builder $query) => $query->role($filters['role']))
            ->orderBy($filters['sort'], $filters['direction'])
            ->orderBy('id', $filters['direction'])
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countWithRole(string $role): int
    {
        return $this->query()->role($role)->count();
    }
}
