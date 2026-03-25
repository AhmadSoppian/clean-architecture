<?php

namespace App\services;

use App\Repositories\Interfaces\TransactionRepositoryInterface;

class PaymentService
{
    /**
     * Create a new class instance.
     */
    protected $transactionRepository;

    public function __construct( TransactionRepositoryInterface $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }
}