<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Employee;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Shared Authenticated Routes (Secure File Downloads)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/orders/{order}/files/{file}/download', [FileDownloadController::class, 'downloadOrderFile'])->name('orders.files.download');
    Route::get('/orders/{order}/proofs/{proof}/download', [FileDownloadController::class, 'downloadPaymentProof'])->name('orders.proofs.download');
});

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:customer'])->prefix('customer')->as('customer.')->group(function () {
    Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [Customer\OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/calculate-price', [Customer\OrderController::class, 'calculatePrice'])->name('orders.calculate_price');
    Route::post('/orders', [Customer\OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [Customer\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [Customer\OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/orders/{order}/payment', [Customer\PaymentController::class, 'create'])->name('payments.create');
    Route::post('/orders/{order}/payment', [Customer\PaymentController::class, 'store'])->name('payments.store');

    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/notifications', [Customer\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [Customer\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [Customer\NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
});

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:employee'])->prefix('employee')->as('employee.')->group(function () {
    Route::get('/dashboard', [Employee\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [Employee\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Employee\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [Employee\OrderController::class, 'updateStatus'])->name('orders.update_status');

    Route::get('/payments', [Employee\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{proof}', [Employee\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{proof}/approve', [Employee\PaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{proof}/reject', [Employee\PaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/inventory', [Employee\InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{item}/adjust', [Employee\InventoryController::class, 'adjustStock'])->name('inventory.adjust');
    Route::get('/inventory/{item}/movements', [Employee\InventoryController::class, 'movements'])->name('inventory.movements');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.update_status');
    Route::post('/orders/{order}/cancel', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/payments', [Admin\PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::get('/payments/{proof}', [Admin\PaymentVerificationController::class, 'show'])->name('payments.show');
    Route::post('/payments/{proof}/approve', [Admin\PaymentVerificationController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{proof}/reject', [Admin\PaymentVerificationController::class, 'reject'])->name('payments.reject');

    // Services & Pricing Management
    Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [Admin\ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [Admin\ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [Admin\ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [Admin\ServiceController::class, 'update'])->name('services.update');
    Route::post('/services/{service}/options', [Admin\ServiceController::class, 'storeOption'])->name('services.options.store');
    Route::delete('/services/{service}/options/{option}', [Admin\ServiceController::class, 'deleteOption'])->name('services.options.destroy');
    Route::post('/services/{service}/materials', [Admin\ServiceController::class, 'syncMaterial'])->name('services.materials.sync');
    Route::delete('/services/{service}/materials/{material}', [Admin\ServiceController::class, 'deleteMaterial'])->name('services.materials.destroy');

    // Inventory Management
    Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [Admin\InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [Admin\InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{item}/edit', [Admin\InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{item}', [Admin\InventoryController::class, 'update'])->name('inventory.update');
    Route::post('/inventory/{item}/adjust', [Admin\InventoryController::class, 'adjustStock'])->name('inventory.adjust');
    Route::get('/inventory/{item}/movements', [Admin\InventoryController::class, 'movements'])->name('inventory.movements');

    // Customer Management
    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');

    // Employee Accounts Management
    Route::get('/employees', [Admin\EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [Admin\EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [Admin\EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [Admin\EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [Admin\EmployeeController::class, 'update'])->name('employees.update');

    // Reports & Activity Logs
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/activity-logs', [Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
});
