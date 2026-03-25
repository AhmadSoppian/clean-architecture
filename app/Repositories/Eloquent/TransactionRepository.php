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
    protected $detail;
    public function __construct(
        Transaction $transaction,
        DetailTransaction $detail
    )
    {
        $this->transaction = $transaction;
        $this->detail = $detail;
    }

public function processPayment(array $data): bool {
        return false;
    }
}
