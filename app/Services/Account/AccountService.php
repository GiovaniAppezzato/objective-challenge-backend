<?php

namespace App\Services\Account;

use App\DTOs\AccountDTO;
use App\Repositories\Account\AccountRepository;
use Illuminate\Database\Eloquent\Model;

class AccountService implements AccountServiceInterface
{
    public function __construct(
        protected AccountRepository $repository,
    ) {}

    public function save(AccountDTO $accountDTO): Model
    {
        return $this->repository->save($accountDTO);
    }
}