<?php

namespace App\Exceptions;

use Exception;

class UserNotFoundException extends Exception
{
    protected $defaultMessage = 'User not found.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->defaultMessage);
    }
}
