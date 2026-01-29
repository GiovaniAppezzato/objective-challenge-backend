<?php

namespace App\Services\Transaction\FeeCalculator;

use App\Enums\PaymentMethodEnum;

class FeeCalculatorFactory
{
    public static function create(PaymentMethodEnum $paymentMethod): FeeCalculatorInterface
    {
        return match ($paymentMethod) {
            PaymentMethodEnum::CreditCard => new CreditCardFeeCalculator(),
            PaymentMethodEnum::DebitCard => new DebitCardFeeCalculator(),
            PaymentMethodEnum::Pix => new PixFeeCalculator(),
            default => throw new \InvalidArgumentException('Método de pagamento não suportado.'),
        }; 
    }
}