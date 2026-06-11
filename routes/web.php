<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/user', function () {
//     return view('user');
// });

// Route::get('/product', function () {
//     return view('product');
// });
Route::get('/user', [App\Http\Controllers\UserController::class, 'index'])->name('user.index');
Route::get('/user/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('user.show')->where('id', '[0-9]+');

//Category
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('category.index');
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])->name('category.create');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])->name('category.store');
Route::get('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');
Route::get('/categories/{id}/edit', [App\Http\Controllers\CategoryController::class, 'edit'])->name('category.edit');
Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('category.update');
Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('category.destroy');
//Product
Route::get('/product', [App\Http\Controllers\ProductController::class, 'index'])->name('product.index');
