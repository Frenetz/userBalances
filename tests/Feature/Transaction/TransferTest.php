<?php

namespace Tests\Feature\Transaction;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Balance;

class TransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_money_from_not_existent_user(): void
    {
        $response = $this->postJson('/api/transfer', [
            "from_user_id" => 1,
            "to_user_id" => 2,
            "amount" => 100.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Sender not found.'
                ]);
    }

    public function test_transfer_money_to_not_existent_user(): void
    {
        $user = User::factory()->create();
        $response = $this->postJson('/api/transfer', [
            "from_user_id" => $user->id,
            "to_user_id" => 2,
            "amount" => 100.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Recipient not found.'
                ]);
    }    

    public function test_transfer_money_from_user_without_balance(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();
        $this->assertDatabaseMissing('balances', [
            "user_id" => $user->id,
        ]);

        $response = $this->postJson('/api/transfer', [
            "from_user_id" => $user->id,
            "to_user_id" => $user2->id,
            "amount" => 100.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => "Sender doesn't have a balance."
                ]);
    }
    
    public function test_transfer_money_to_user_without_balance(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();
        $balance = Balance::create([
            "user_id" => $user->id,
            "balance" => 300.00
        ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 300.00
        ]);

        $response = $this->postJson('/api/transfer', [
            "from_user_id" => $user->id,
            "to_user_id" => $user2->id,
            "amount" => 100.00
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => "Money was successfully transferred."
                ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 200.00
        ]);        
        $this->assertDatabaseHas('balances', [
            "user_id" => $user2->id,
            "balance" => 100.00
        ]);                  
    }     
    
    public function test_transfer_more_money_to_recipient_than_sender_has(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();
        $balance = Balance::create([
            "user_id" => $user->id,
            "balance" => 300.00
        ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 300.00
        ]);

        $response = $this->postJson('/api/transfer', [
            "from_user_id" => $user->id,
            "to_user_id" => $user2->id,
            "amount" => 500.00
        ]);

        $response->assertStatus(409)
                ->assertJson([
                    'success' => false,
                    'message' => "Sender doesn't have enough funds."
                ]);
        $this->assertDatabaseMissing('balances', [
            "user_id" => $user->id,
            "balance" => -200.00
        ]);        
        $this->assertDatabaseMissing('balances', [
            "user_id" => $user2->id,
            "balance" => 500.00
        ]);                  
    }
    
    public function test_transfer_money_from_sender_to_recepient(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();
        $balance = Balance::create([
            "user_id" => $user->id,
            "balance" => 300.00
        ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 300.00
        ]);

        $response = $this->postJson('/api/transfer', [
            "from_user_id" => $user->id,
            "to_user_id" => $user2->id,
            "amount" => 100.00
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => "Money was successfully transferred."
                ]);
        $this->assertDatabaseHas('balances', [
            "user_id" => $user->id,
            "balance" => 200.00
        ]);        
        $this->assertDatabaseHas('balances', [
            "user_id" => $user2->id,
            "balance" => 100.00
        ]);                  
    }    
}
