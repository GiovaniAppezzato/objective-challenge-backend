<?php

namespace App\Repositories\Transaction;

use App\DTOs\TransactionDTO;
use App\Models\Transaction;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function __construct(
        protected Transaction $model
    ) {}

    public function save(TransactionDTO $transactionDTO): Transaction
    {
        return $this->model->create($transactionDTO->toArray());
    }
}
