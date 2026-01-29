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
        $payload = [
            'numero_conta' => $accountNumber = 234,
            'saldo' => $balance = 180.37,
        ];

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
        $payload = [
            'numero_conta' => $accountNumber = 234,
            'saldo' => 0,
        ];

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
        $payload = [
            'numero_conta' => $accountNumber = 234,
            'saldo' => $balance = 1250.99,
        ];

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
            ['numero_conta' => 123, 'saldo' => 100.00],
            ['numero_conta' => 456, 'saldo' => 200.00],
            ['numero_conta' => 789, 'saldo' => 300.00],
        ];

        foreach ($accounts as $account) {
            $response = $this->postJson('/api/conta', $account);
            $response->assertStatus(201);
        }

        $this->assertEquals(3, Account::count());
    }

    public function test_it_fails_to_create_account_without_account_number(): void
    {
        $payload = [
            'saldo' => 100.00,
        ];

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_create_account_without_balance(): void
    {
        $payload = [
            'numero_conta' => 234,
        ];

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['saldo']);
    }

    public function test_it_fails_to_create_account_with_invalid_account_number_type(): void
    {
        $payload = [
            'numero_conta' => 'abc',
            'saldo' => 100.00,
        ];

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_create_account_with_invalid_balance_type(): void
    {
        $payload = [
            'numero_conta' => 234,
            'saldo' => 'invalid',
        ];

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

        $payload = [
            'numero_conta' => $duplicateAccountNumber,
            'saldo' => 200.00,
        ];

        $response = $this->postJson('/api/conta', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);

        $this->assertEquals(1, Account::where('account_number', $duplicateAccountNumber)->count());
    }
}
