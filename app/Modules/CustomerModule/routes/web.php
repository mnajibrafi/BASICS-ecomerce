<?php

use Illuminate\Support\Facades\Route;
use Modules\CustomerModule\Controllers\AddressController;
use Modules\CustomerModule\Controllers\AdminDashboardController;

Route::middleware('web')->group(function (): void {
    require __DIR__ . '/auth.php';

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
    });

    Route::middleware(['auth', 'role:customer'])->group(function (): void {
        Route::apiResource('addresses', AddressController::class)->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);

        Route::get('/user/dashboard', function () {
            return view('dashboard');
        })->name('user.dashboard');
    });
});
