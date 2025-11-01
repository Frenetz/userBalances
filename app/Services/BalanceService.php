<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Repositories\BalanceRepository;
use App\Exceptions\{BalanceNotFoundException, UserNotFoundException};

class BalanceService
{
    public function __construct(private UserService $userService,
                                private BalanceRepository $balanceRepository) {
    }

    public function getUserBalance($user_id) {
        $user = $this->userService->getUserById($user_id);
        if (!$user) {
            throw new UserNotFoundException();
        }

        $balance = $this->balanceRepository->getUserBalance($user_id);
        if (!$balance) {
            throw new BalanceNotFoundException();
        }
        return $balance->balance;
    }
}
