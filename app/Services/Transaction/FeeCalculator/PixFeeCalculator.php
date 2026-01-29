<?php

namespace App\Services\Transaction\FeeCalculator;

class PixFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(int $amount): int
    {
        return 0;
    }   
}