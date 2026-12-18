<?php

namespace Modules\Users\Providers;

use App\Models\User;
use App\Modules\ModuleServiceProvider;
use Modules\Users\Policies\UserPolicy;
use Modules\Users\Repositories\Contracts\UserRepository;
use Modules\Users\Repositories\EloquentUserRepository;

class UsersServiceProvider extends ModuleServiceProvider
{
    protected string $module = 'Users';

    /**
     * @var array<class-string, class-string>
     */
    public array $singletons = [
        UserRepository::class => EloquentUserRepository::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        User::class => UserPolicy::class,
    ];
}
