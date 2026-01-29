<?php

namespace App\Services\Transaction\FeeCalculator;

interface FeeCalculatorInterface
{
    public function calculate(int $amount): int;
}