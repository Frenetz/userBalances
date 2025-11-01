<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{TransactionController, BalanceController};

Route::post('/deposit', [TransactionController::class, 'storeDeposit']);
Route::post('/withdraw', [TransactionController::class, 'storeWithdraw']);
Route::post('/transfer', [TransactionController::class, 'storeTransfer']);
Route::get('/balance/{user_id}', [BalanceController::class, 'show']);