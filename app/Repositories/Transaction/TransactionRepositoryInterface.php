<?php

namespace App\Repositories\Transaction;

use App\DTOs\TransactionDTO;
use App\Models\Transaction;

interface TransactionRepositoryInterface
{
    public function save(TransactionDTO $transactionDTO): Transaction;
}