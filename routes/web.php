<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'log.activity'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    // Users Management
    Route::resource('users', UserController::class)
        ->middleware(['permission:users.view', 'permission:users.create', 'permission:users.edit', 'permission:users.delete']);

    // Companies Management
    Route::resource('companies', CompanyController::class)
        ->middleware(['permission:companies.view', 'permission:companies.create', 'permission:companies.edit', 'permission:companies.delete']);

    // Categories Management
    Route::resource('categories', CategoryController::class)
        ->middleware(['permission:categories.view', 'permission:categories.create', 'permission:categories.edit', 'permission:categories.delete']);

    // Suppliers Management
    Route::resource('suppliers', SupplierController::class)
        ->middleware(['permission:suppliers.view', 'permission:suppliers.create', 'permission:suppliers.edit', 'permission:suppliers.delete']);

    // Customers Management
    Route::resource('customers', CustomerController::class)
        ->middleware(['permission:customers.view', 'permission:customers.create', 'permission:customers.edit', 'permission:customers.delete']);

    // Products Management
    Route::resource('products', ProductController::class)
        ->middleware(['permission:products.view', 'permission:products.create', 'permission:products.edit', 'permission:products.delete']);

    // Transactions
    Route::resource('transactions', TransactionController::class)
        ->middleware(['permission:transactions.view', 'permission:transactions.create', 'permission:transactions.edit', 'permission:transactions.delete']);

    // Backup Management
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])
            ->middleware('permission:backup.create')
            ->name('index');
        Route::post('/create', [BackupController::class, 'create'])
            ->middleware('permission:backup.create')
            ->name('create');
        Route::get('/download/{filename}', [BackupController::class, 'download'])
            ->middleware('permission:backup.create')
            ->name('download');
        Route::delete('/{filename}', [BackupController::class, 'delete'])
            ->middleware('permission:backup.create')
            ->name('delete');
    });

    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])
            ->middleware('permission:logs.view')
            ->name('index');
        Route::get('/{id}', [ActivityLogController::class, 'show'])
            ->middleware('permission:logs.view')
            ->name('show');
        Route::get('/export', [ActivityLogController::class, 'export'])
            ->middleware('permission:logs.export')
            ->name('export');
        Route::delete('/{id}', [ActivityLogController::class, 'destroy'])
            ->middleware('permission:logs.view')
            ->name('destroy');
        Route::delete('/bulk', [ActivityLogController::class, 'bulkDelete'])
            ->middleware('permission:logs.view')
            ->name('bulk-delete');
    });
});
