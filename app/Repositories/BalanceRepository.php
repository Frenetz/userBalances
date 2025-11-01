<?php

namespace App\Repositories;

use App\Models\{User, Balance};

class BalanceRepository {
    public function getUserBalance(int $user_id) {
        return Balance::where("user_id", $user_id)->first();
    }

    public function getUserBalanceForUpdate(int $user_id) {
        return Balance::where("user_id", $user_id)->lockForUpdate()->first();
    }    

    public function createBalance(int $user_id) {
        return Balance::create([
            "user_id" => $user_id
        ]);
    }

    public function increaseBalance(int $user_id, $amount) {
        Balance::where('user_id', $user_id)->increment('balance', $amount);
    }

    public function decreaseBalance(int $user_id, $amount) {
        Balance::where('user_id', $user_id)->decrement('balance', $amount);
    }
}