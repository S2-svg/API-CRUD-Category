<?php

use App\Http\Controllers\API\CategoryController as APICategoryController;
use Illuminate\Support\Facades\Route;

// Route::get('/categories', [APICategoryController::class, 'index']);
// Route::post('/categories', [APICategoryController::class, 'store']);
// Route::get('/categories/{id}', [APICategoryController::class, 'show']);
// Route::put('/categories/{id}', [APICategoryController::class, 'update']);
// Route::delete('/categories/{id}', [APICategoryController::class, 'destroy']);

Route::apiResource('categories', APICategoryController::class);
