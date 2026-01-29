<?php

namespace App\Http\Requests\Transaction;

use App\Enums\PaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'forma_pagamento' => [
                'required',
                Rule::in(PaymentMethodEnum::cases()),
            ],
            'numero_conta' => [
                'required',
                'integer',
            ],
            'valor' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ];
    }
}
