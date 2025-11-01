<?php

namespace Tests\Feature\Balance;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Balance;

class GetBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_existent_user_can_not_check_their_balance(): void
    {
        $response = $this->getJson('/api/balance/1');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'User not found.'
                ]);
    }

    public function test_user_without_balance_can_not_check_their_balance(): void
    {
        $user = User::factory()->create();
        $response = $this->getJson("/api/balance/$user->id");

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Balance not found for this user.'
                ]);
    }    

    public function test_user_can_check_their_balance(): void
    {
        $user = User::factory()->create();
        $balance = Balance::create([
            'user_id' => $user->id,
            'balance' => 100.00
        ]);
        $response = $this->getJson("/api/balance/$user->id");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'balance' => 100.00
                    ]
                ]);
    }     
}
