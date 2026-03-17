<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

// ── Home ───────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Audit form ─────────────────────────────────
Route::post('/audit', [AuditController::class, 'store'])->name('audit.store');

// ── Checkout ───────────────────────────────────
Route::get('/checkout/{plan}', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout/order', [CheckoutController::class, 'order'])->name('checkout.order');

// ── Admin (protected later) ────────────────────
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
});