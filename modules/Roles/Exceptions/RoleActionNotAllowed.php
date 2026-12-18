<?php

namespace Modules\Roles\Exceptions;

use RuntimeException;

/**
 * A business rule stopped the action. The message is safe to show the user.
 */
class RoleActionNotAllowed extends RuntimeException
{
    public static function editSuperAdmin(): self
    {
        return new self(__('The super admin role can\'t be edited.'));
    }

    public static function deleteSystemRole(): self
    {
        return new self(__('System roles can\'t be deleted.'));
    }
}
