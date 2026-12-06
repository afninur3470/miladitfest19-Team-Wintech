<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MitraController;
use Illuminate\Support\Facades\Route;

// Tahap 2: Halaman Utama
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Akses file publik (bukti foto kurir, lampiran laporan, dll.)
Route::get('/media/{path}', function (string $path) {
    $clean = ltrim(str_replace('..', '', $path), '/');
    $fullPath = storage_path('app/public/' . $clean);

    if (!is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('media.public');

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

    // Tahap 5: Dashboard & Fitur Mitra (tetap aktif untuk uji lokal di perangkat Anda)
    Route::get('/mitra/dashboard', [MitraController::class, 'dashboard'])->name('mitra.dashboard');
    Route::post('/mitra/store/toggle', [MitraController::class, 'toggleStore'])->name('mitra.store.toggle');
    Route::post('/mitra/payment-methods', [MitraController::class, 'savePaymentMethods'])->name('mitra.payment-methods.save');
    Route::post('/mitra/pricing', [MitraController::class, 'savePricing'])->name('mitra.pricing.save');
    Route::post('/mitra/bindings', [MitraController::class, 'saveBindingPricing'])->name('mitra.binding.save');
    Route::get('/mitra/orders/{orderId}/document', [MitraController::class, 'downloadOrderDocument'])->name('mitra.orders.document');
    Route::post('/mitra/orders/{orderId}/confirm', [MitraController::class, 'confirmOrder'])->name('mitra.orders.confirm');
    Route::post('/mitra/orders/{orderId}/reject-message', [MitraController::class, 'sendRejectMessage'])->name('mitra.orders.reject-message');
    Route::post('/mitra/orders/{orderId}/refund-complete', [MitraController::class, 'completeRefundSession'])->name('mitra.orders.refund-complete');
    Route::post('/mitra/orders/{orderId}/status', [MitraController::class, 'updateOrderStatus'])->name('mitra.orders.status');

    // Tahap 6: Dashboard & Fitur Kurir
    Route::get('/kurir/dashboard', [KurirController::class, 'dashboard'])->name('kurir.dashboard');
    Route::post('/kurir/deliveries/{deliveryId}/accept', [KurirController::class, 'acceptDelivery'])->name('kurir.deliveries.accept');
    Route::post('/kurir/deliveries/{deliveryId}/status', [KurirController::class, 'updateDeliveryStatus'])->name('kurir.deliveries.status');

    // Tahap 7: Dashboard & Fitur Admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/users/{userId}/status', [AdminController::class, 'updateUserStatus'])->name('admin.users.status');
    Route::post('/admin/reports/{reportId}/status', [AdminController::class, 'updateReportStatus'])->name('admin.reports.status');
    Route::post('/admin/promotions', [AdminController::class, 'storePromotion'])->name('admin.promotions.store');
    Route::post('/admin/promotions/{promoId}/toggle', [AdminController::class, 'togglePromotion'])->name('admin.promotions.toggle');
});