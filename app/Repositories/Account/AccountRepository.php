<?php

namespace App\Repositories\Account;

use App\DTOs\AccountDTO;
use App\Models\Account;

class AccountRepository implements AccountRepositoryInterface
{
    public function __construct(
        protected Account $model
    ) {}

    public function save(AccountDTO $accountDTO): Account
    {
        return $this->model->create($accountDTO->toArray());
    }

    public function find(int $accountNumber): Account
    {
        return $this->model->where('account_number', $accountNumber)->firstOrFail();
    }
}
