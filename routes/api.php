<?php

use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)->names([
    'index'   => 'api.categories.index',
    'store'   => 'api.categories.store',
    'show'    => 'api.categories.show',
    'update'  => 'api.categories.update',
    'destroy' => 'api.categories.destroy',
]);

Route::apiResource('products', ProductController::class)->names([
    'index'   => 'api.products.index',
    'store'   => 'api.products.store',
    'show'    => 'api.products.show',
    'update'  => 'api.products.update',
    'destroy' => 'api.products.destroy',
]);

// Route::get('/categories', [APICategoryController::class, 'index']);
// Route::post('/categories', [APICategoryController::class, 'store']);
// Route::get('/categories/{id}', [APICategoryController::class, 'show']);
// Route::put('/categories/{id}', [APICategoryController::class, 'update']);
// Route::delete('/categories/{id}', [APICategoryController::class, 'destroy']);

// Route::apiResource('categories', APICategoryController::class);

