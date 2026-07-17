<?php

use App\Http\Controllers\{AuthController,DashboardController,OrderController,PublicTrackingController,UserController};
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicTrackingController::class, 'index'])->name('home');
Route::get('/seguimiento', [PublicTrackingController::class, 'search'])->name('tracking.search');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('users', UserController::class)->except(['show', 'destroy']);
    Route::get('/orders/archived', [OrderController::class, 'archived'])->name('orders.archived');
    Route::patch('/orders/{id}/restore', [OrderController::class, 'restore'])->name('orders.restore');
    Route::patch('/orders/{order}/status', [OrderController::class, 'changeStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::resource('orders', OrderController::class)->except('destroy');
});
