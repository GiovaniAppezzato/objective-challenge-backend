<?php

namespace App\Services\Transaction\FeeCalculator;

class DebitCardFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        $percentage = (float) config('services.transaction.fees.debit_card');

        return $amount * $percentage / 100;
    }
}