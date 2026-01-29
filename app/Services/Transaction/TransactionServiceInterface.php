<?php

namespace App\Services\Transaction;

use App\Models\Account;
use App\Enums\PaymentMethodEnum;

interface TransactionServiceInterface
{
    public function process(int $accountNumber, int $amount, PaymentMethodEnum $paymentMethod): Account;
}