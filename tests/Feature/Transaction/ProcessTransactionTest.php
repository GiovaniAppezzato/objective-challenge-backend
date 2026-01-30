<?php

namespace Tests\Feature\Transaction;

use App\Models\Account;
use App\Enums\PaymentMethodEnum;
use App\Services\Transaction\FeeCalculator\FeeCalculatorFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_a_pix_transaction_successfully(): void
    {
        $accountNumber = 234;
        $initialBalance = 100.00;
        $transactionValue = 10.00;

        $initialBalanceInCents = to_cents($initialBalance);
        $transactionValueInCents = to_cents($transactionValue);

        $fee = FeeCalculatorFactory::create(PaymentMethodEnum::Pix)->calculate($transactionValueInCents);
        $expectedBalanceInCents = $initialBalanceInCents - ($transactionValueInCents + $fee);

        Account::factory()->create([
            'account_number' => $accountNumber,
            'balance' => $initialBalanceInCents,
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::Pix->value, 
            accountNumber: $accountNumber, 
            amount: $transactionValue,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => from_cents($expectedBalanceInCents),
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => $expectedBalanceInCents,
        ]);

        $this->assertDatabaseHas('transactions', [
            'payment_method' => PaymentMethodEnum::Pix,
            'amount' => $transactionValueInCents,
            'fee' => $fee,
        ]);
    }

    public function test_it_can_create_a_debit_card_transaction_successfully(): void
    {
        $accountNumber = 234;
        $initialBalance = 100.00;
        $transactionValue = 10.00;

        $initialBalanceInCents = to_cents($initialBalance);
        $transactionValueInCents = to_cents($transactionValue);

        $fee = FeeCalculatorFactory::create(PaymentMethodEnum::DebitCard)->calculate($transactionValueInCents);
        $expectedBalanceInCents = $initialBalanceInCents - ($transactionValueInCents + $fee);

        Account::factory()->create([
            'account_number' => $accountNumber,
            'balance' => $initialBalanceInCents,
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::DebitCard->value, 
            accountNumber: $accountNumber, 
            amount: $transactionValue,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => from_cents($expectedBalanceInCents),
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => $expectedBalanceInCents,
        ]);

        $this->assertDatabaseHas('transactions', [
            'payment_method' => PaymentMethodEnum::DebitCard,
            'amount' => $transactionValueInCents,
            'fee' => $fee,
        ]);
    }

    public function test_it_can_create_a_credit_card_transaction_successfully(): void
    {
        $accountNumber = 234;
        $initialBalance = 100.00;
        $transactionValue = 10.00;
        
        $initialBalanceInCents = to_cents($initialBalance);
        $transactionValueInCents = to_cents($transactionValue);

        $fee = FeeCalculatorFactory::create(PaymentMethodEnum::CreditCard)->calculate($transactionValueInCents);
        $expectedBalanceInCents = $initialBalanceInCents - ($transactionValueInCents + $fee);

        Account::factory()->create([
            'account_number' => $accountNumber,
            'balance' => $initialBalanceInCents,
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::CreditCard->value, 
            accountNumber: $accountNumber, 
            amount: $transactionValue,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => from_cents($expectedBalanceInCents),
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => $expectedBalanceInCents,
        ]);

        $this->assertDatabaseHas('transactions', [
            'payment_method' => PaymentMethodEnum::CreditCard,
            'amount' => $transactionValueInCents,
            'fee' => $fee,
        ]);
    }

    public function test_it_fails_to_create_transaction_without_payment_method(): void
    {
        $payload = $this->buildPayload(
            accountNumber: 234, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['forma_pagamento']);
    }

    public function test_it_fails_to_create_transaction_without_account_number(): void
    {
        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::Pix->value, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_create_transaction_without_amount(): void
    {
        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::Pix->value, 
            accountNumber: 234,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['valor']);
    }

    public function test_it_fails_to_create_transaction_with_invalid_payment_method(): void
    {
        $payload = $this->buildPayload(
            paymentMethod: 'Other method', 
            accountNumber: 234,
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['forma_pagamento']);
    }

    public function test_it_returns_404_when_insufficient_balance_for_pix(): void
    {
        Account::factory()->create([
            'account_number' => 234,
            'balance' => to_cents(5.00),
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::Pix->value, 
            accountNumber: 234, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(404);
    }

    public function test_it_returns_404_when_insufficient_balance_for_debit_card(): void
    {
        Account::factory()->create([
            'account_number' => 234,
            'balance' => to_cents(5.00),
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::DebitCard->value, 
            accountNumber: 234, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(404);
    }

    public function test_it_returns_404_when_insufficient_balance_for_credit_card(): void
    {
        Account::factory()->create([
            'account_number' => 234,
            'balance' => to_cents(5.00),
        ]);

        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::CreditCard->value, 
            accountNumber: 234, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(404);
    }

    public function test_it_returns_404_when_account_does_not_exist(): void
    {
        $payload = $this->buildPayload(
            paymentMethod: PaymentMethodEnum::Pix->value, 
            accountNumber: 123, 
            amount: 10.00,
        );

        $response = $this->postJson('/api/transacao', $payload);

        $response->assertStatus(404);
    }

    private function buildPayload($paymentMethod = null, $accountNumber = null, $amount = null): array 
    {
        return array_filter([
            'forma_pagamento' => $paymentMethod,
            'numero_conta'    => $accountNumber,
            'valor'           => $amount,
        ], fn ($value) => $value !== null);
    }
}
