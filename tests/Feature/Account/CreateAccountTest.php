<?php

namespace Tests\Feature\Account;

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_an_account_successfully(): void
    {
        $accountNumber = 234;
        $balance = 180.37;

        $payload = $this->buildPayload($accountNumber, $balance);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => $balance,
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => to_cents($balance),
        ]);
    }

    public function test_it_can_create_an_account_with_zero_balance(): void
    {
        $accountNumber = 234;

        $payload = $this->buildPayload($accountNumber, 0);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => 0,
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => 0,
        ]);
    }

    public function test_it_can_create_an_account_with_decimal_balance(): void
    {
        $accountNumber = 234;
        $balance = 1250.99;

        $payload = $this->buildPayload($accountNumber, $balance);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => $balance,
            ]);

        $this->assertDatabaseHas('accounts', [
            'account_number' => $accountNumber,
            'balance' => to_cents($balance),
        ]);
    }

    public function test_it_can_create_multiple_different_accounts(): void
    {
        $accounts = [
            $this->buildPayload(123, 100.00),
            $this->buildPayload(456, 200.00),
            $this->buildPayload(789, 300.00),
        ];

        foreach ($accounts as $account) {
            $response = $this->postJson('/api/conta', $account);
            $response->assertStatus(201);
        }

        $this->assertEquals(3, Account::count());
    }

    public function test_it_fails_to_create_account_without_account_number(): void
    {
        $payload = $this->buildPayload(balance: 100.00);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_create_account_without_balance(): void
    {
        $payload = $this->buildPayload(accountNumber: 234);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['saldo']);
    }

    public function test_it_fails_to_create_account_with_invalid_account_number_type(): void
    {
        $payload = $this->buildPayload('ABC', 100.00);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_create_account_with_invalid_balance_type(): void
    {
        $payload = $this->buildPayload(234, 'invalid');

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['saldo']);
    }

    public function test_it_fails_to_create_account_with_negative_balance(): void
    {
        $payload = [
            'numero_conta' => 234,
            'saldo' => -50.00,
        ];

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['saldo']);
    }

    public function test_it_fails_to_create_account_with_duplicate_account_number(): void
    {
        $duplicateAccountNumber = 234;

        Account::factory()->create([
            'account_number' => $duplicateAccountNumber,
            'balance' => 100.00,
        ]);

        $payload = $this->buildPayload($duplicateAccountNumber, 200.00);

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);

        $this->assertEquals(1, Account::where('account_number', $duplicateAccountNumber)->count());
    }

    private function buildPayload($accountNumber = null, $balance = null): array 
    {
        return array_filter([
            'numero_conta'    => $accountNumber,
            'saldo'           => $balance,
        ], fn ($value) => $value !== null);
    }
}
