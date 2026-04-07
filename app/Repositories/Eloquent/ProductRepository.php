<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    
    protected $queryProduct;

    public function __construct(Product $queryProduct)
    { 
        $this->queryProduct = $queryProduct; 
    }

    public function createProduct(array $data)
    {
        $product = $this->queryProduct->create($data);

        return $product;
    }

    public function getProduct()
    {
        $products = $this->queryProduct->paginate(10);
        
        return $products;
    }

    public function findProduct($id): ?Product
    {
        return  $this->queryProduct->find($id);
    }

    public function updateProduct(int $id, array $data): bool
    {
        $product = $this->findProduct($id);
        
        if ($product){
            return $product->update($data);
        }
        return false;
    }

    public function updateStock(int $id, int $stock): void 
    {
        $product = $this->findProduct($id);
        $product->update(['stock' => $stock]);
    }

    public function destroyProduct($id): bool
    {
        $product = $this->findProduct($id);

        if ($product){
            return $product->delete($id);
        }
        return false;
    }
}
