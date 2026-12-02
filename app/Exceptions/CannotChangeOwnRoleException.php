<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when an administrator tries to change their own role.
 */
class CannotChangeOwnRoleException extends RuntimeException
{
    public function __construct(string $message = 'You cannot change your own role.')
    {
        parent::__construct($message);
    }
}
