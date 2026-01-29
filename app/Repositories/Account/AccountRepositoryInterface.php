<?php

namespace App\Repositories\Account;

use App\DTOs\AccountDTO;
use App\Models\Account;

interface AccountRepositoryInterface
{
    public function save(AccountDTO $accountDTO): Account;

    public function find(int $accountNumber): Account;

    public function updateBalance(int $accountId, int $newBalance): void;
}