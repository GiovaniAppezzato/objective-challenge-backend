<?php

namespace App\DTOs;

class AccountDTO extends AbstractDTO
{
    public function __construct(
        public readonly int $account_number,
        public readonly int $balance,
    ) {}
}
