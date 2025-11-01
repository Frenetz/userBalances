<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Repositories\UserRepository;

class UserService
{
    public function __construct(private UserRepository $userRepository) {
        
    }

    public function getUserById($user_id) {
        return $this->userRepository->getUserById($user_id);
    }
}
