<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethodEnum;
use App\Http\Resources\AccountResource;
use App\Services\Transaction\TransactionService;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $service
    ) {}

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $paymentMethod = PaymentMethodEnum::from($validated['forma_pagamento']);

        $account = $this->service->process(
            accountNumber: $validated['numero_conta'],
            amount: to_cents($validated['valor']),
            paymentMethod: $paymentMethod,
        );

        return response()->json(new AccountResource($account), Response::HTTP_CREATED);
    }
}
