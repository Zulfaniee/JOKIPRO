<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Joki\DashboardController as JokiDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PUBLIC ROUTES
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================================
// AUTHENTICATED ROUTES
// ============================================================
Route::middleware('auth')->group(function () {

    // Dashboard (redirect by role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---- CUSTOMER ROUTES ----
    Route::middleware('role:customer')->prefix('orders')->name('customer.orders.')->group(function () {
        Route::get('/',          [CustomerOrderController::class, 'index'])->name('index');
        Route::get('/create',    [CustomerOrderController::class, 'create'])->name('create');
        Route::post('/',         [CustomerOrderController::class, 'store'])->name('store');
        Route::get('/{order}',   [CustomerOrderController::class, 'show'])->name('show');
        Route::post('/{order}/payment', [CustomerOrderController::class, 'uploadPayment'])->name('uploadPayment');
    });

    // ---- JOKI ROUTES ----
    Route::middleware('role:joki')->prefix('joki')->name('joki.')->group(function () {
        Route::get('/dashboard',         [JokiDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders',            [JokiDashboardController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}',    [JokiDashboardController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [JokiDashboardController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{order}/complete', [JokiDashboardController::class, 'completeOrder'])->name('orders.complete');
    });

    // ---- ADMIN ROUTES ----
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard',                    [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/orders',                       [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',               [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/assign',       [AdminOrderController::class, 'assignJoki'])->name('orders.assign');
        Route::post('/orders/{order}/cancel',       [AdminOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/delete',       [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/payments',                     [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/confirm',  [AdminPaymentController::class, 'confirm'])->name('payments.confirm');
        Route::post('/payments/{payment}/reject',   [AdminPaymentController::class, 'reject'])->name('payments.reject');

        // Payouts to Joki
        Route::get('/payouts',                        [AdminPayoutController::class, 'index'])->name('payouts.index');
        Route::post('/payouts/{payout}/pay',          [AdminPayoutController::class, 'markPaid'])->name('payouts.pay');

        Route::get('/users',                        [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/role',           [AdminUserController::class, 'updateRole'])->name('users.role');
    });

});
