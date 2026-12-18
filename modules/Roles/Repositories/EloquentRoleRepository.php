<?php

namespace Modules\Roles\Repositories;

use App\Core\Repositories\EloquentRepository;
use Illuminate\Support\Collection;
use Modules\Roles\Repositories\Contracts\RoleRepository;
use Spatie\Permission\Models\Role;

/**
 * @extends EloquentRepository<Role>
 */
class EloquentRoleRepository extends EloquentRepository implements RoleRepository
{
    protected string $model = Role::class;

    public function allWithCounts(): Collection
    {
        return $this->query()
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->get();
    }
}
