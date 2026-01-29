<?php

namespace App\Services\Account;

use App\DTOs\AccountDTO;
use Illuminate\Database\Eloquent\Model;

interface AccountServiceInterface
{
    public function save(AccountDTO $accountDTO): Model;
}