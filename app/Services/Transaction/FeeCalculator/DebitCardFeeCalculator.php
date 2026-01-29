<?php

namespace App\Services\Transaction\FeeCalculator;

class DebitCardFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        $percentage = 3.00;

        return $amount * $percentage / 100;
    }
}