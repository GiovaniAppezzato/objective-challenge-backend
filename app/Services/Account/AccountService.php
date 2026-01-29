<?php

namespace App\Services\Account;

use App\Models\Account;
use App\DTOs\AccountDTO;
use App\Repositories\Account\AccountRepository;
use App\Exceptions\InsufficientBalanceException;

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

    public function debit(int $accountNumber, int $amount): Account
    {
        $account = $this->find($accountNumber);

        if (! $this->hasSufficientBalance($account, $amount)) {
            throw new InsufficientBalanceException();
        }

        $newBalance = $account->balance - $amount;

        $this->repository->updateBalance($account->id, $newBalance);

        return $account->refresh();
    }

    private function hasSufficientBalance(Account $account, int $amount): bool
    {
        return $account->balance >= $amount;
    }
}