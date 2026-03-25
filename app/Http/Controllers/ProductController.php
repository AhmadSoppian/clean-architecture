<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;

class ProductController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        
        $product = $this->productRepository->createProduct($data);
        if ($product){
            return response()->json([
                'sta1tus' => 'success',
                'message' => 'product created'
            ], 201);
        }
        return response()->json([
                'status' => 'failed',
                'message' => 'unknown error'
            ], 500);
    }

    public function index(Request $request)
    {
        $product = $this->productRepository->getProduct();
            if ($product){
                return response()->json([
                    'status' => 'success',
                    'message' => 'product showed',
                    'data' => $product
                ], 200);
            }
            return response()->json([
                    'status' => 'failed',
                    'message' => 'unknown error'
                ], 500);
    }
    public function show(int $id)
    {
        $product = $this->productRepository->findProduct($id);
            if ($product){
                return response()->json([
                    'status' => 'success',
                    'message' => 'product showed',
                    'data' => $product
                ], 200);
            }
            return response()->json([
                    'status' => 'failed',
                    'message' => 'unknown error'
                ], 500);
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $data = $request->validated();
        
        $product = $this->productRepository->updateProduct($id, $data);
        if ($product){
            return response()->json([
                'status' => 'success',
                'message' => 'product updated'
            ], 200);
        }
        return response()->json([
                'status' => 'failed',
                'message' => 'unknown error'
            ], 500);
    }
    public function destroy(int $id)
    {
        $product = $this->productRepository->destroyProduct($id);
        if ($product){
            return response()->json([
                'status' => 'success',
                'message' => 'product deleted'
            ], 204);
        }
        return response()->json([
                'status' => 'failed',
                'message' => 'unknown error'
            ], 500);
    }
}