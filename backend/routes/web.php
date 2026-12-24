<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/menu', [OrderController::class, 'menu'])->name('api.menu');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

/* ==================== ADMIN ROUTES ==================== */
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::patch('/orders/{foodOrder}', [DashboardController::class, 'updateStatus'])->name('orders.update');
    Route::delete('/orders/{foodOrder}', [DashboardController::class, 'destroy'])->name('orders.destroy');
});
