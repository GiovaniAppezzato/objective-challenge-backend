<?php

namespace App\Http\Controllers;

use App\DTOs\AccountDTO;
use App\Services\Account\AccountService;
use App\Http\Resources\AccountResource;
use App\Http\Requests\Account\StoreAccountRequest;
use App\Http\Requests\Account\ShowAccountRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AccountController extends Controller
{
    public function __construct(
        protected AccountService $service
    ) {}

    public function store(StoreAccountRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $accountDTO = new AccountDTO(
            account_number: $validated['numero_conta'],
            balance: to_cents($validated['saldo']),  
        );

        $account = $this->service->save($accountDTO);

        return response()->json(new AccountResource($account), Response::HTTP_CREATED);
    }

    public function show(ShowAccountRequest $request): AccountResource
    {
        $accountNumber = $request->validated()['numero_conta'];

        $account = $this->service->find($accountNumber);

        return new AccountResource($account);
    }
}
