<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Tahap 2: Halaman Utama
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Tahap 3: Autentikasi (Login, Register, Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Tahap 4: Dashboard & Fitur Customer
    Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::post('/customer/orders', [CustomerController::class, 'createOrder'])->name('customer.orders.store');
    Route::post('/customer/orders/{orderId}/reject-reply', [CustomerController::class, 'replyRejectMessage'])->name('customer.orders.reject-reply');
    Route::post('/customer/split/{id}/pay', [CustomerController::class, 'paySplitBill'])->name('customer.split.pay');
    Route::post('/customer/orders/{orderId}/review', [CustomerController::class, 'submitReview'])->name('customer.orders.review');
    Route::post('/customer/orders/{orderId}/report', [CustomerController::class, 'reportIssue'])->name('customer.orders.report');

    // Placeholder sementara sampai Tahap 5–7
    Route::get('/mitra/dashboard', fn () => 'Dashboard Mitra (Tahap 5)')->name('mitra.dashboard');
    Route::get('/kurir/dashboard', fn () => 'Dashboard Kurir (Tahap 6)')->name('kurir.dashboard');
    Route::get('/admin/dashboard', fn () => 'Dashboard Admin (Tahap 7)')->name('admin.dashboard');
});