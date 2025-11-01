<?php

namespace App\Exceptions;

use Exception;

class InsufficientFundsException extends Exception
{
    protected $defaultMessage = 'Insufficient funds to complete the operation.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->defaultMessage);
    }    
}
