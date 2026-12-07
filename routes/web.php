<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingController;


// 1. PUBLIC ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::get('/', function () {
//     return Auth::check() ? redirect()->route('dashboard.index') : redirect()->route('login');
// });

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('login');
});

// 2. PROTECTED ROUTES
Route::middleware(['auth'])->group(function () {
    // ផ្ទាំង Dashboard និង Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/invoices/{id}', [DashboardController::class, 'viewInvoice'])->name('invoices.show');
    Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');
    Route::put('/profiles/update', [ProfileController::class, 'update'])->name('profiles.update');

    // POS ROUTES
    Route::get('/pos/scan-product', [PosController::class, 'scanProduct'])->name('pos.scan');
    Route::resource('pos', PosController::class);
    Route::get('/pos/search', [PosController::class, 'search'])->name('pos.search');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/receipt/{id}', [PosController::class, 'show'])->name('pos.receipt');

    // STOCK ROUTES
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchases', PurchaseController::class);
    Route::resource('purchase-items', PurchaseItemController::class);

    // ADMIN ONLY ROUTES
    Route::resource('users', UserController::class);
    Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
    Route::resource('roles', RoleController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('settings', SettingController::class);
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/statistics', [ReportController::class, 'statistics'])->name('reports.statistics');
});
