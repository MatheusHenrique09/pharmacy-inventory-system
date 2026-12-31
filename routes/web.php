<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

// Redireciona a rota raiz para a listagem de produtos
Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::patch('products/{product}/restore', [ProductController::class, 'restore'])->withTrashed()->name('products.restore');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except(['create', 'show']);
    Route::get('products/{product}/movements', [StockMovementController::class, 'index'])->withTrashed()->name('products.movements.index');
    Route::post('products/{product}/movements', [StockMovementController::class, 'store'])->name('products.movements.store');
});
