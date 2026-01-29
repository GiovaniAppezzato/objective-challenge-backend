<?php

namespace App\Services\Account;

use App\DTOs\AccountDTO;
use App\Repositories\Account\AccountRepository;
use App\Models\Account;

class AccountService implements AccountServiceInterface
{
    public function __construct(
        protected AccountRepository $repository,
    ) {}

    public function save(AccountDTO $accountDTO): Account
    {
        return $this->repository->save($accountDTO);
    }

    public function find(int $accountNumber): Account
    {
        return $this->repository->find($accountNumber);
    }
}