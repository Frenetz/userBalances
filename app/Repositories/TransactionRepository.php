<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository {
    public function createTransaction($transactionInfo) {
        return Transaction::create($transactionInfo);
    }
}