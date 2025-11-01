<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BalanceService;
use App\Http\Responses\ApiResponse;

class BalanceController extends Controller
{    
    public function __construct(private BalanceService $balanceService) {
    }

    public function show($user_id) {
        $balance = $this->balanceService->getUserBalance($user_id);
        $data = ["balance" => $balance];
        return ApiResponse::success(200, null, $data);
    }    
}
