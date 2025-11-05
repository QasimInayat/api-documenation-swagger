<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\BrandController;
use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\API\V1\ProductController;
use App\Http\Controllers\API\V1\VariationController;

Route::prefix('v1')->group(function () {

    // Public endpoints
    Route::get('brands', [BrandController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{id}', [ProductController::class, 'show']);
    Route::get('products/{id}/variations', [VariationController::class, 'indexByProduct']);

    // Protected endpoints (create/update/delete) - require Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        // Brands
        Route::post('brands', [BrandController::class, 'store']);
        Route::put('brands/{id}', [BrandController::class, 'update']);
        Route::delete('brands/{id}', [BrandController::class, 'destroy']);

        // Categories
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{id}', [CategoryController::class, 'update']);
        Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

        // Products
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{id}', [ProductController::class, 'update']);
        Route::delete('products/{id}', [ProductController::class, 'destroy']);

        // Variations
        Route::post('products/{id}/variations', [VariationController::class, 'store']);
        Route::put('variations/{id}', [VariationController::class, 'update']);
        Route::delete('variations/{id}', [VariationController::class, 'destroy']);
    });
});
