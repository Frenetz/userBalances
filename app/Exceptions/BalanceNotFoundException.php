<?php

namespace App\Exceptions;

use Exception;

class BalanceNotFoundException extends Exception
{
    protected $defaultMessage = 'Balance not found for this user.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->defaultMessage);
    }    
}
