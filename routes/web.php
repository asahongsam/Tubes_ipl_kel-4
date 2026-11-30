<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TenantDashboardController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Tubes IPL Kelompok 4 (koStay)
|--------------------------------------------------------------------------
| Sistem Manajemen & Pembayaran Kost (koStay)
*/

Route::get('/', function () {
    $standarRooms = Room::where('room_type', 'Standar')->orderBy('room_number')->get();
    $eksklusifRooms = Room::where('room_type', 'Eksklusif')->orderBy('room_number')->get();
    return view('landing', compact('standarRooms', 'eksklusifRooms'));
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Tenant Dashboard Routes (Protected by auth & role:tenant)
Route::middleware(['auth', 'role:tenant'])->prefix('dashboard')->name('tenant.')->group(function () {
    Route::get('/', [TenantDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tagihan', [TenantDashboardController::class, 'invoices'])->name('invoices.index');
    Route::post('/tagihan/{invoice}/bayar', [TenantDashboardController::class, 'payInvoice'])->name('invoices.pay');
    Route::get('/keluhan', [TenantDashboardController::class, 'complaints'])->name('complaints.index');
    Route::post('/keluhan', [TenantDashboardController::class, 'storeComplaint'])->name('complaints.store');
});

// Admin / Pemilik Kost Dashboard Routes (Protected by auth & role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/penghuni', [AdminDashboardController::class, 'tenants'])->name('tenants.index');
    Route::get('/keuangan', [AdminDashboardController::class, 'finance'])->name('finance.index');
    Route::get('/keluhan', [AdminDashboardController::class, 'complaints'])->name('complaints.index');
    Route::get('/profil', [AdminDashboardController::class, 'profile'])->name('profile');
});
