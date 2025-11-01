<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository {
    public function getUserById($user_id) {
        return User::find($user_id);
    }
}