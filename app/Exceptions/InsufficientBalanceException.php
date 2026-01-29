<?php

namespace App\Exceptions;

use Exception;

class InsufficientBalanceException extends Exception
{
    public function __construct(string $message = 'Saldo insuficiente para realizar a transação.')
    {
        parent::__construct($message);
    }
}
