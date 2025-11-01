<?php

namespace Tests\Feature\Transaction;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Balance;

class WithdrawTest extends TestCase
{
    use RefreshDatabase;

    public function test_withdrawing_money_from_a_non_existent_user(): void
    {
        $response = $this->postJson('/api/withdraw', [
            "user_id" => 1,
            "amount" => 100.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'User not found.'
                ]);
    }

    public function test_withdrawing_money_from_user_without_balance(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseMissing('balances', [
            "user_id" => $user->id,
        ]);

        $response = $this->postJson('/api/withdraw', [
            "user_id" => $user->id,
            "amount" => 100.00
        ]);

        $this->assertDatabaseMissing('balances', [
            "user_id" => $user->id,
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    "success" => false,
                    "message" => "Balance not found for this user."
                ]);
    }    

    public function test_withdrawing_more_money_from_user_than_their_have(): void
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

        $response = $this->postJson('/api/withdraw', [
            "user_id" => $user->id,
            "amount" => 200.00
        ]);

        $response->assertStatus(409)
                ->assertJson([
                    "success" => false,
                    "message" => "Insufficient funds to complete the operation."
                ]);

        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 100.00
        ]);
    }

    public function test_withdrawing_more_money_from_user(): void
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

        $response = $this->postJson('/api/withdraw', [
            "user_id" => $user->id,
            "amount" => 50.00
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    "success" => true,
                    "message" => "Money was successfully withdrawn."
                ]);

        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 50.00
        ]);
    }    
}
