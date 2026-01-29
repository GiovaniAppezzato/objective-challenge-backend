<?php

namespace App\Repositories\Account;

use App\DTOs\AccountDTO;
use Illuminate\Database\Eloquent\Model;

interface AccountRepositoryInterface
{
    public function save(AccountDTO $accountDTO): Model;
}