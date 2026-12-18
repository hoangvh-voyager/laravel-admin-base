<?php

namespace Modules\Users\Exceptions;

use RuntimeException;

/**
 * A business rule stopped the action. The message is safe to show the user.
 */
class UserActionNotAllowed extends RuntimeException
{
    public static function deleteSelf(): self
    {
        return new self(__('You can\'t delete your own account here.'));
    }

    public static function deleteLastSuperAdmin(): self
    {
        return new self(__('You can\'t delete the last super admin.'));
    }
}
