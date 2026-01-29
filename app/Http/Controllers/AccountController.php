<?php

namespace App\Http\Controllers;

use App\DTOs\AccountDTO;
use App\Services\Account\AccountService;
use App\Http\Resources\AccountResource;
use App\Http\Requests\StoreAccountRequest;
use Illuminate\Http\Response;

class AccountController extends Controller
{
    public function __construct(
        protected AccountService $service
    ) {}

    public function store(StoreAccountRequest $request): AccountResource
    {
        $validated = $request->validated();

        $accountDTO = AccountDTO::fromStoreRequest($validated);

        $account = $this->service->save($accountDTO);

        return new AccountResource($account, Response::HTTP_CREATED);
    }
}
