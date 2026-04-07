<?php

namespace App\Repositories\Interfaces;

use App\Models\Transaction;

interface TransactionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function createTransaction(array $data): ?Transaction;

    public function createDetailTransaction(array $data): void;
}
