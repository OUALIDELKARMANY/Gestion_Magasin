<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ProduitController;


Route::inertia('/', 'welcome')->name('home');

Route::resource('categories', CategorieController::class);
Route::resource('produits', ProduitController::class);
// cette ligne permet de créer toutes les routes pour le controller CategorieController comme categories.index, categories.create

Route::resource('fournisseurs', FournisseurController::class);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
