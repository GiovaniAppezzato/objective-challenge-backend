<?php

namespace App\Services\Account;

use App\DTOs\AccountDTO;
use App\Models\Account;

interface AccountServiceInterface
{
    public function save(AccountDTO $accountDTO): Account;

    public function find(int $accountNumber): Account;

    public function debit(int $accountNumber, int $amount): Account;
}