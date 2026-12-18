<?php

namespace App\Support;

/**
 * Single source of truth for roles and permissions.
 *
 * Add a new module by adding its permissions to PERMISSIONS, then run
 * `php artisan db:seed --class=RolesAndPermissionsSeeder` to sync them.
 */
final class Authorization
{
    public const SUPER_ADMIN = 'super-admin';

    public const ADMIN = 'admin';

    public const USER = 'user';

    /**
     * Roles that ship with the app. They can't be deleted, and the
     * super admin role can't be edited because it bypasses every check.
     *
     * @var list<string>
     */
    public const SYSTEM_ROLES = [self::SUPER_ADMIN, self::ADMIN, self::USER];

    /**
     * Permissions grouped by module.
     *
     * @var array<string, list<string>>
     */
    public const PERMISSIONS = [
        'users' => ['users.view', 'users.create', 'users.update', 'users.delete'],
        'roles' => ['roles.view', 'roles.create', 'roles.update', 'roles.delete'],
    ];

    /**
     * Default permissions for each system role. The super admin gets
     * everything through Gate::before, so it needs no list here.
     *
     * @var array<string, list<string>>
     */
    public const DEFAULT_ROLE_PERMISSIONS = [
        self::ADMIN => [
            'users.view', 'users.create', 'users.update', 'users.delete',
            'roles.view',
        ],
        self::USER => [],
    ];

    /**
     * @return list<string>
     */
    public static function allPermissions(): array
    {
        return array_merge(...array_values(self::PERMISSIONS));
    }
}
