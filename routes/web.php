<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Redireciona a rota raiz para a listagem de produtos
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Cria todas as rotas do CRUD (index, create, store, edit, update, destroy)
Route::resource('products', ProductController::class);

Route::resource('categories', CategoryController::class)->except(['create', 'show']);
