<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when the requested role does not exist in the roles table.
 */
class RoleNotConfiguredException extends RuntimeException
{
    public function __construct(string $message = 'Role is not configured. Run: php artisan migrate')
    {
        parent::__construct($message);
    }
}
