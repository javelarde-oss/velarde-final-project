<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Users Management
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

        // Services Management
        Route::get('/services', [AdminController::class, 'services'])->name('admin.services');
        Route::get('/services/create', [AdminController::class, 'createService'])->name('admin.services.create');
        Route::post('/services', [AdminController::class, 'storeService'])->name('admin.services.store');
        Route::get('/services/{id}/edit', [AdminController::class, 'editService'])->name('admin.services.edit');
        Route::put('/services/{id}', [AdminController::class, 'updateService'])->name('admin.services.update');
        Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('admin.services.delete');

        // Orders Management
        Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
        Route::get('/orders/{id}', [AdminController::class, 'viewOrder'])->name('admin.orders.show');
        Route::delete('/orders/{id}', [AdminController::class, 'deleteOrder'])->name('admin.orders.delete');
    });

    // Customer Routes
    Route::middleware('role:customer')->prefix('customer')->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
        Route::get('/orders', [CustomerController::class, 'orders'])->name('customer.orders');
        Route::get('/orders/create', [CustomerController::class, 'createOrder'])->name('customer.orders.create');
        Route::post('/orders', [CustomerController::class, 'storeOrder'])->name('customer.orders.store');
        Route::get('/orders/{id}', [CustomerController::class, 'viewOrder'])->name('customer.orders.show');
        Route::get('/orders/{id}/edit', [CustomerController::class, 'editOrder'])->name('customer.orders.edit');
        Route::put('/orders/{id}', [CustomerController::class, 'updateOrder'])->name('customer.orders.update');
        Route::delete('/orders/{id}', [CustomerController::class, 'cancelOrder'])->name('customer.orders.cancel');
    });

    // Staff Routes
    Route::middleware('role:staff')->prefix('staff')->group(function () {
        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
        Route::get('/orders', [StaffController::class, 'orders'])->name('staff.orders');
        Route::get('/orders/{id}', [StaffController::class, 'viewOrder'])->name('staff.orders.show');
        Route::post('/orders/{id}/status', [StaffController::class, 'updateOrderStatus'])->name('staff.orders.update-status');
        Route::get('/orders/{id}/delivery-completion', [StaffController::class, 'deliveryCompletion'])->name('staff.orders.delivery-completion');
        Route::post('/orders/{id}/delivery-completion', [StaffController::class, 'storeDeliveryCompletion'])->name('staff.orders.store-delivery-completion');
    });

    // Payment Staff Routes
    Route::middleware('role:payment_staff')->prefix('payment')->group(function () {
        Route::get('/dashboard', [PaymentController::class, 'dashboard'])->name('payment.dashboard');
        Route::get('/orders', [PaymentController::class, 'pendingOrders'])->name('payment.orders');
        Route::get('/orders/{id}', [PaymentController::class, 'viewOrder'])->name('payment.orders.show');
        Route::get('/orders/{id}/record-payment', [PaymentController::class, 'recordPayment'])->name('payment.orders.record');
        Route::post('/orders/{id}/record-payment', [PaymentController::class, 'storePayment'])->name('payment.orders.store');
        Route::get('/payments', [PaymentController::class, 'paymentHistory'])->name('payment.payments');
        Route::get('/payments/{id}', [PaymentController::class, 'viewPayment'])->name('payment.payments.show');
        Route::get('/payments/{id}/edit', [PaymentController::class, 'editPayment'])->name('payment.payments.edit');
        Route::put('/payments/{id}', [PaymentController::class, 'updatePayment'])->name('payment.payments.update');
    });
});

require __DIR__.'/auth.php';
