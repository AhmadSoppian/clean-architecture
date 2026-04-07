<?php

namespace App\services;

use App\Models\User;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\TransactionRepositoryInterface;

class PaymentService
{
    /**
     * Create a new class instance.
     */
    // protected $transactionRepository;

    private $productRepositoryInterface;

    private $transactionRepositoryInterface;

    public function __construct(
        ProductRepositoryInterface $productRepositoryInterface,
        TransactionRepositoryInterface $transactionRepositoryInterface
    )
    {
        $this->productRepositoryInterface = $productRepositoryInterface;
        $this->transactionRepositoryInterface = $transactionRepositoryInterface;
    }

    public function proccessNewPayment(array $data){
        $user = User::findOrFail($data['user_id']);
        $member = $user->member;
        $discount_amount = 0;
        $tax_amount = 0;
        $total_product = 0;
        $total_amount = 0;
        foreach ($data['products'] as $key => $value){
            $product = $this->productRepositoryInterface->findProduct($value['product_id']);
            if($product->stock < $value['total_product']){
                return false;
            }

            $total_product += $value['total_product'];
            $total_amount += $total_product * $product->price;
            $recentStock = $product->stock - $value['total_product'];
            $this->productRepositoryInterface->updateStock($product->id, $recentStock);
        }
        
        $tax_amount = $total_amount * 11 / 100;

        $total_amount += $tax_amount;
        switch ($member) {
            case 'member':
                $discount_amount = $total_amount * 10 / 100;
                $total_amount -= $discount_amount;
                break;
            case 'vip':
                $discount_amount = $total_amount * 19 / 100;
                $total_amount -= $discount_amount;
                break;
            default:
                $discount_amount = 0;
                break;
        }
        $dataTransaction = [
            'total_product' => $total_product,
            'tax' => $tax_amount,
            'discount_amount' => $discount_amount,
            'total_amount' => $total_amount,
            'user_id' => $user->id
        ];
            
        $transaction = $this->transactionRepositoryInterface->createTransaction($dataTransaction);
        foreach ($data['products'] as $key => $value){
            $product = $this->productRepositoryInterface->findProduct($value['product_id']);
            $dataDetail = [
                'total_product' => $value['total_product'],
                'sub_total' => $product->price * $value['total_product'],
                'product_id' => $product->id,
                'transaction_id' => $transaction->id
            ];
            $this->transactionRepositoryInterface->createDetailTransaction($dataDetail);
        }
    }
}