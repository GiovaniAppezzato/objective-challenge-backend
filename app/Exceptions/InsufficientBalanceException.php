<?php

namespace App\Exceptions;

use Exception;

class InsufficientBalanceException extends Exception
{
    protected $message = 'Saldo insuficiente para realizar a transação.';

    protected $code = 404;

    public function render()
    {
        return response()->json([
            'message' => $this->message,
        ], $this->code);
    }
}
