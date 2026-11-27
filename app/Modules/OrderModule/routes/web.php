<?php

use Illuminate\Support\Facades\Route;
use Modules\OrderModule\Controllers\CartController;
use Modules\OrderModule\Controllers\AdminOrderController;
use Modules\OrderModule\Controllers\OrderController;

Route::middleware('web')->group(function (): void {
    Route::middleware(['auth', 'role:customer'])->group(function (): void {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
        Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.items.update');
        Route::delete('/cart/items/{product}', [CartController::class, 'destroy'])->name('cart.items.destroy');
        Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.status.update');
    });
});
