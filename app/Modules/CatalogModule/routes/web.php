<?php

use Illuminate\Support\Facades\Route;
use Modules\CatalogModule\Controllers\AdminCategoryController;
use Modules\CatalogModule\Controllers\CategoryController;
use Modules\CatalogModule\Controllers\ProductController;

Route::middleware('web')->group(function (): void {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::prefix('admin')->name('admin.')->group(function (): void {
            Route::resource('categories', AdminCategoryController::class)->except(['show']);
        });
    });

    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
