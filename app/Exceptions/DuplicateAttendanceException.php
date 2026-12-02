<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when attendance for the same member and activity already exists.
 */
class DuplicateAttendanceException extends RuntimeException
{
    public function __construct(string $message = 'Attendance for this member and activity already exists.')
    {
        parent::__construct($message);
    }
}
