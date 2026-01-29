<?php

namespace App\Enums;

enum PaymentMethodEnum: string
{
    case Pix = 'P';
    case CreditCard = 'C';
    case DebitCard = 'D';

    public function getDescription(): string
    {
        return match ($this) {
            self::Pix => 'Pix',
            self::CreditCard => 'Cartão de Crédito',
            self::DebitCard => 'Cartão de Débito',
            default => 'Desconhecido',
        };
    }

    public function isPix(): bool
    {
        return $this === self::Pix;
    }

    public function isCreditCard(): bool
    {
        return $this === self::CreditCard;
    }

    public function isDebitCard(): bool
    {
        return $this === self::DebitCard;
    }
}
