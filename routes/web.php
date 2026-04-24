<?php

use App\Http\Controllers\Web\AdminProductPageController;
use App\Http\Controllers\Web\AuthPageController;
use App\Http\Controllers\Web\CatalogPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogPageController::class, 'index'])->name('catalog.index');
Route::get('/product/{id}', [CatalogPageController::class, 'show'])->whereNumber('id')->name('catalog.show');

Route::get('/login', [AuthPageController::class, 'login'])->name('login');

Route::prefix('admin')->group(function (): void {
    Route::get('/products', [AdminProductPageController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminProductPageController::class, 'create'])->name('admin.products.create');
    Route::get('/products/{id}/edit', [AdminProductPageController::class, 'edit'])->whereNumber('id')->name('admin.products.edit');
});
