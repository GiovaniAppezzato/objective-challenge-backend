<?php

namespace App\Services\Transaction\FeeCalculator;

class CreditCardFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        $percentage = (float) config('services.transaction.fees.credit_card');

        return $amount * $percentage / 100;
    }
}