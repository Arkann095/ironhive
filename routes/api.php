<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CartController;

use App\Models\Product;
use App\Models\Category;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CategoryResource;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', function () {
    return ProductResource::collection(Product::all());
});

Route::get('/products/{slug}', function ($slug) {
    $product = Product::where('slug', $slug)->firstOrFail();
    return new ProductResource($product);
});

Route::get('/categories', function () {
    return CategoryResource::collection(Category::all());
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'show']);
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    // Route::get('/orders', [OrderController::class, 'index']);    
    // Route::post('/orders', [OrderController::class, 'store']);  
    Route::post('/logout', [AuthController::class, 'logout']);
});