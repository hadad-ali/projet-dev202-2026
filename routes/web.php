<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

// localhost:8000/
Route::get('/', [PagesController::class, 'home'])->name('hm');

// localhost:8000/about-us
Route::get('/about-us', [PagesController::class, 'about'])->name('abt');

Route::get(
    '/hello',
    [PagesController::class, 'hello']
);

Route::get(
    '/hello/{nom}',
    [PagesController::class, 'helloName']
);

Route::get('/hello/{gender}/{nom}',
    [PagesController::class, 'helloGender']);

Route::get('/users', [PagesController::class, 'listUsers']);

// CRUD
// afficher liste des produits
Route::get('/products', [ProductsController::class, 'list'])->name('products.index');

// afficher détail d'un produit
Route::get('/product/{id}', [ProductsController::class, 'detail'])->name('products.detail');

// afficher le formulaire d'ajout d'un produit
Route::get('/products/add', [ProductsController::class, 'create'])->name('products.create');
// recoit le formulaire d'ajout
Route::post('/store', [ProductsController::class, 'store'])->name('products.store');

// afficher le formulaire de modification d'un produit
Route::get('/products/edit/{id}', [ProductsController::class, 'edit'])->name('products.edit');
// recoit le formulaire de modification
Route::put('/update', [ProductsController::class, 'update'])->name('products.update');

// supprimer un produits
Route::delete('/products/delete/{id}', [ProductsController::class, 'delete']);
