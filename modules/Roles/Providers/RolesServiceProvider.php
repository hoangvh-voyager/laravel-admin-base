<?php

namespace Modules\Roles\Providers;

use App\Modules\ModuleServiceProvider;
use Modules\Roles\Policies\RolePolicy;
use Modules\Roles\Repositories\Contracts\RoleRepository;
use Modules\Roles\Repositories\EloquentRoleRepository;
use Spatie\Permission\Models\Role;

class RolesServiceProvider extends ModuleServiceProvider
{
    protected string $module = 'Roles';

    /**
     * @var array<class-string, class-string>
     */
    public array $singletons = [
        RoleRepository::class => EloquentRoleRepository::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        Role::class => RolePolicy::class,
    ];
}
