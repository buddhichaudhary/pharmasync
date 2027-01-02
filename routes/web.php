<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Guests only. throttle: 5 login attempts per minute per IP slows down password guessing.
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Logged-in and still-active users.
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // RBAC: each group needs one permission from config/rbac.php (403 if the role does not have it).
    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::post('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::get('roles', RoleController::class)->name('roles.index');
    });

    Route::middleware('permission:pharmacies.manage')->group(function () {
        Route::resource('pharmacies', PharmacyController::class)->except(['show', 'destroy']);
    });

    // Aim 1: medicines and suppliers (no delete routes: records are deactivated, BR-01).
    Route::middleware('permission:medicines.manage')->group(function () {
        Route::resource('medicines', MedicineController::class)->except(['show', 'destroy']);
        Route::post('medicines/{medicine}/toggle', [MedicineController::class, 'toggle'])->name('medicines.toggle');
    });

    Route::middleware('permission:suppliers.manage')->group(function () {
        Route::resource('suppliers', SupplierController::class)->except(['show', 'destroy']);
    });

    // Aim 2: purchases and stock.
    Route::middleware('permission:purchases.manage')->group(function () {
        Route::get('purchases/medicines', [PurchaseController::class, 'medicines'])->name('purchases.medicines');   // autocomplete
        Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware('permission:stock.manage')->group(function () {
        Route::get('stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('stock/{medicine}/levels', [StockController::class, 'edit'])->name('stock.edit');
        Route::put('stock/{medicine}/levels', [StockController::class, 'update'])->name('stock.update');
    });
});
