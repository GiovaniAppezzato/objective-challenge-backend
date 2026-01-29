<?php

namespace Tests\Feature\Account;

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_show_an_existing_account(): void
    {
        $balance = 170.07;

        Account::factory()->create([
            'account_number' => $accountNumber = 234,
            'balance' => to_cents($balance),
        ]);

        $response = $this->getJson('/api/conta?numero_conta=' . $accountNumber);

        $response->assertStatus(200)
            ->assertJson([
                'numero_conta' => $accountNumber,
                'saldo' => $balance,
            ]);
    }

    public function test_it_returns_404_when_account_does_not_exist(): void
    {
        $response = $this->getJson('/api/conta?numero_conta=123');

        $response->assertStatus(404);
    }

    public function test_it_fails_to_show_account_without_account_number(): void
    {
        $response = $this->getJson('/api/conta');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }

    public function test_it_fails_to_show_account_with_invalid_account_number(): void
    {
        $response = $this->getJson('/api/conta?numero_conta=ABC');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['numero_conta']);
    }
}
