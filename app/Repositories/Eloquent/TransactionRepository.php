<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use App\Repositories\Interfaces\TransactionRepositoryInterface;

class TransactionRepository implements TransactionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    protected $transaction;
    protected $detailTransaction;
    public function __construct(
        Transaction $transaction,
        DetailTransaction $detailTransaction
    )
    {
        $this->transaction = $transaction;
        $this->detailTransaction = $detailTransaction;
    }

    public function createTransaction(array $data): ?Transaction {
            $transaction = $this->transaction->create(
                [
                    'total_product' => $data['total_product'],
                    'tax' => $data['tax'],
                    'discount_amount' => $data['discount_amount'],
                    'total_amount' => $data['total_amount'],
                    'user_id' => $data['user_id']
                ]
            );
            return $transaction;
        }

    public function createDetailTransaction(array $data): void {
            $this->detailTransaction->create(
            [
                'total_product' => $data['total_product'],
                'sub_total' => $data['sub_total'],
                'product_id' => $data['product_id'],
                'transaction_id' => $data['transaction_id']
            ]
        );
    }
}
