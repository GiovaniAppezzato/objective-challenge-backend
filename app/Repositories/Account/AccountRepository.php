<?php

namespace App\Repositories\Account;

use App\DTOs\AccountDTO;
use App\Models\Account;
use Illuminate\Database\Eloquent\Model;

class AccountRepository implements AccountRepositoryInterface
{
    public function __construct(
        protected Account $model
    ) {}

    public function save(AccountDTO $accountDTO): Model
    {
        return $this->model->create($accountDTO->toArray());
    }
}