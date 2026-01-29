<?php

namespace App\Services\Transaction\FeeCalculator;

class PixFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        $percentage = (float) config('services.transaction.fees.pix');

        return $amount * $percentage / 100;
    }   
}