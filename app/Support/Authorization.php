<?php

namespace App\Support;

use App\Modules\ModuleManager;

/**
 * The roles every app has. Permissions belong to modules: each module
 * lists its own in module.json, and only switched-on modules count.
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
     * Permissions of the enabled modules, grouped by module.
     *
     * @return array<string, list<string>>
     */
    public static function permissionGroups(): array
    {
        return app(ModuleManager::class)->permissionGroups();
    }

    /**
     * @return list<string>
     */
    public static function allPermissions(): array
    {
        return app(ModuleManager::class)->allPermissions();
    }

    /**
     * Default permissions for each system role, collected from the enabled
     * modules. The super admin gets everything through Gate::before.
     *
     * @return array<string, list<string>>
     */
    public static function defaultRolePermissions(): array
    {
        return [
            self::ADMIN => [],
            self::USER => [],
            ...app(ModuleManager::class)->rolePermissions(),
        ];
    }
}
