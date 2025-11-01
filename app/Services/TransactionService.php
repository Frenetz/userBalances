<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Repositories\{TransactionRepository, BalanceRepository};
use App\Exceptions\{UserNotFoundException, BalanceNotFoundException, InsufficientFundsException};
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function __construct(private UserService $userService, 
                                private TransactionRepository $transactionRepository,
                                private BalanceRepository $balanceRepository) {
    }

    public function storeDeposit(array $data) {
        $user = $this->userService->getUserById($data['user_id']);
        if (!$user) {
            throw new UserNotFoundException();
        }

        DB::transaction(function () use ($data) {
            $balance = $this->balanceRepository->getUserBalanceForUpdate($data['user_id']);
            if (!$balance) {
                $balance = $this->balanceRepository->createBalance($data['user_id']);
            }

            $transactionInfo = [
                'user_id' => $data['user_id'],
                'amount' => $data['amount'],
                'type' => 'deposit',
            ];
            if (!empty($data['comment'])) {
                $transactionInfo['comment'] = $data['comment'];
            }

            $this->transactionRepository->createTransaction($transactionInfo);
            $this->balanceRepository->increaseBalance($data['user_id'], $data['amount']);
        });
    }

    public function storeWithdraw(array $data) {
        $user = $this->userService->getUserById($data['user_id']);
        if (!$user) {
            throw new UserNotFoundException();
        }

        DB::transaction(function () use ($data) {
            $balance = $this->balanceRepository->getUserBalanceForUpdate($data['user_id']);
            if (!$balance) {
                throw new BalanceNotFoundException();
            }

            if ($balance->balance < $data['amount']) {
                throw new InsufficientFundsException();
            }

            $transactionInfo = [
                'user_id' => $data['user_id'],
                'amount' => $data['amount'],
                'type' => 'withdraw',
            ];
            if (!empty($data['comment'])) {
                $transactionInfo['comment'] = $data['comment'];
            }

            $this->transactionRepository->createTransaction($transactionInfo);
            $this->balanceRepository->decreaseBalance($data['user_id'], $data['amount']);
        });
    }

    public function storeTransfer(array $data) {
        $sender = $this->userService->getUserById($data['from_user_id']);
        $recipient = $this->userService->getUserById($data['to_user_id']);
        if (!$sender) {
            throw new UserNotFoundException('Sender not found.');
        }
        if (!$recipient) {
            throw new UserNotFoundException('Recipient not found.');
        }

        DB::transaction(function () use ($data) {
            $senderBalance = $this->balanceRepository->getUserBalanceForUpdate($data['from_user_id']);
            if (!$senderBalance) {
                throw new BalanceNotFoundException("Sender doesn't have a balance.");
            }
            if ($senderBalance->balance < $data['amount']) {
                throw new InsufficientFundsException("Sender doesn't have enough funds.");
            }

            $recipientBalance = $this->balanceRepository->getUserBalanceForUpdate($data['to_user_id']);
            if (!$recipientBalance) {
                $this->balanceRepository->createBalance($data['to_user_id']);
            }

            $transactionOutInfo = [
                'user_id' => $data['from_user_id'],
                'related_user_id' => $data['to_user_id'],
                'amount' => $data['amount'],
                'type' => 'transfer_out',
            ];
            
            $transactionInInfo = [
                'user_id' => $data['to_user_id'],
                'related_user_id' => $data['from_user_id'],
                'amount' => $data['amount'],
                'type' => 'transfer_in',
            ];
            
            if (!empty($data['comment'])) {
                $transactionInInfo['comment'] = $data['comment'];
                $transactionOutInfo['comment'] = $data['comment'];
            }

            $this->transactionRepository->createTransaction($transactionOutInfo);
            $this->transactionRepository->createTransaction($transactionInInfo);

            $this->balanceRepository->decreaseBalance($data['from_user_id'], $data['amount']);
            $this->balanceRepository->increaseBalance($data['to_user_id'], $data['amount']);
        });
    }
}