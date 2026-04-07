<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    /**
     * Create a new class instance.
     */

    public function createProduct(array $data); // Sesuaikan return type jika perlu
    
    public function getProduct();

    public function updateStock(int $id, int $stock): void;
    
    public function findProduct($id): ?Product; // Tambahkan parameter $id
    
    public function updateProduct(int $id, array $data): bool; // Tambahkan parameter
    
    public function destroyProduct($id): bool; // Tambahkan parameter
}
