<?php

namespace App\DTOs;

class AccountDTO extends AbstractDTO
{
    public function __construct(
        public readonly int $account_number,
        public readonly int $balance,
    ) {}

    public static function fromStoreRequest(array $data): self
    {
        return new self(
            account_number: $data['numero_conta'],
            balance: to_cents($data['saldo']),
        );
    }
}
