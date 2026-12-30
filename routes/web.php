<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques - Boutique
|--------------------------------------------------------------------------
*/

Route::get('/shop', [ProduitController::class, 'index'])
    ->name('shop.index');

Route::get('/shop/{slug}-{id}', [ProduitController::class, 'show'])
    ->where('id', '[0-9]+')
    ->where('slug', '[a-zA-Z0-9\-]+')
    ->name('shop.show');

/*
|--------------------------------------------------------------------------
| Routes d'administration - protégées par le middleware "admin"
|--------------------------------------------------------------------------
| Accès uniquement si l'URL contient ?role=admin, ex :
| /admin/produits/create?role=admin
*/

Route::prefix('admin/produits')
    ->name('admin.produits.')
    ->middleware('admin')
    ->group(function () {
        Route::get('/create', [ProduitController::class, 'create'])->name('create');
        Route::post('/', [ProduitController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProduitController::class, 'edit'])->where('id', '[0-9]+')->name('edit');
        Route::put('/{id}', [ProduitController::class, 'update'])->where('id', '[0-9]+')->name('update');
        Route::delete('/{id}', [ProduitController::class, 'destroy'])->where('id', '[0-9]+')->name('destroy');
    });
