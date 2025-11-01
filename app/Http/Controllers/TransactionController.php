<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Responses\ApiResponse;
use App\Services\{TransactionService};
use App\Http\Requests\{DepositRequest, WithdrawRequest, TransferRequest};

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {

    }

    public function storeDeposit(DepositRequest $request) {
        $data = $request->validated();
        $this->transactionService->storeDeposit($data);
        return ApiResponse::success(200, "Money was successfully credited.");
    }

    public function storeWithdraw(WithdrawRequest $request) {
        $data = $request->validated();
        $this->transactionService->storeWithdraw($data);
        return ApiResponse::success(200, "Money was successfully withdrawn.");        
    }
    
    public function storeTransfer(TransferRequest $request) {
        $data = $request->validated();
        $this->transactionService->storeTransfer($data);
        return ApiResponse::success(200, "Money was successfully transferred.");
    }
}
