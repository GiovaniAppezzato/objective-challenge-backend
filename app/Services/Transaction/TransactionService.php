<?php

namespace App\Services\Transaction;

use App\DTOs\TransactionDTO;
use App\Enums\PaymentMethodEnum;
use App\Models\Account;
use App\Services\Account\AccountService;
use App\Services\Transaction\FeeCalculator\FeeCalculatorFactory;
use App\Repositories\Transaction\TransactionRepository;

class TransactionService implements TransactionServiceInterface
{
    public function __construct(
        protected TransactionRepository $repository,
        protected AccountService $accountService,
    ) {}

    public function process(int $accountNumber, int $amount, PaymentMethodEnum $paymentMethod): Account 
    {
        $fee = FeeCalculatorFactory::create($paymentMethod)->calculate($amount);

        $account = $this->accountService->debit($accountNumber, $amount + $fee);

        $transactionDTO = new TransactionDTO(
            account_id: $account->id,
            amount: $amount,
            fee: $fee,
            payment_method: $paymentMethod,
        );

        $this->repository->save($transactionDTO);

        return $account;
    }
}