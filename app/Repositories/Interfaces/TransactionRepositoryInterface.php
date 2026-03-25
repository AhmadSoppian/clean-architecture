<?php

namespace App\Repositories\Interfaces;

interface TransactionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function processPayment(array $data): bool;
}
