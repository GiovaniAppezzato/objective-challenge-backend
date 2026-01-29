<?php

namespace App\Services\Transaction\FeeCalculator;

class CreditCardFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        $percentage = 5.00;

        return $amount * $percentage / 100;
    }
}