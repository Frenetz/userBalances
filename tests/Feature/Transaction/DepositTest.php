<?php

namespace Tests\Feature\Transaction;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Balance;

class DepositTest extends TestCase
{
    use RefreshDatabase;

    public function test_deposit_money_to_not_existent_user(): void
    {
        $response = $this->postJson('/api/deposit', [
            "user_id" => 1,
            "amount" => 100.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'User not found.'
                ]);
    }

    public function test_deposit_money_to_user_without_balance(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseMissing('balances', [
            "user_id" => $user->id,
        ]);

        $response = $this->postJson('/api/deposit', [
            "user_id" => $user->id,
            "amount" => 100.00
        ]);

        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 100.00
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    "success" => true,
                    "message" => "Money was successfully credited."
                ]);
    }    

    public function test_deposit_money_to_user(): void
    {
        $user = User::factory()->create();
        $balance = Balance::create([
            "user_id" => $user->id,
            "balance" => 100.00
        ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 100.00
        ]);

        $response = $this->postJson('/api/deposit', [
            "user_id" => $user->id,
            "amount" => 100.00
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    "success" => true,
                    "message" => "Money was successfully credited."
                ]);

        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 200.00
        ]);
    }      
}
