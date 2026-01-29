<?php

namespace App\DTOs;

use App\Enums\PaymentMethodEnum;

class TransactionDTO extends AbstractDTO
{
    public function __construct(
        public readonly int $account_id,
        public readonly PaymentMethodEnum $payment_method,
        public readonly int $amount,
        public readonly int $fee,
    ) {}
}
