<?php

namespace Modules\Roles\Repositories\Contracts;

use App\Core\Repositories\Contracts\Repository;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

/**
 * @extends Repository<Role>
 */
interface RoleRepository extends Repository
{
    /**
     * Every role with how many permissions and users it has.
     *
     * @return Collection<int, Role>
     */
    public function allWithCounts(): Collection;
}
