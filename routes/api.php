<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::prefix('product')->group(function (): void {
//     Route::get('/', [ProductController::class, 'index']);
//     Route::post('/store', [ProductController::class, 'store']);
//     Route::get('/show/{product}', [ProductController::class, 'show']);
//     Route::put('/update/{product}', [ProductController::class, 'update']);
//     Route::delete('/delete/{product}', [ProductController::class, 'destroy']);
// });
Route::apiResources([
    "product" => ProductController::class,
    "transaction" => TransactionController::class,
]);