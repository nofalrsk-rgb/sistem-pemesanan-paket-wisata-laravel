<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;

Route::get('/', [PackageController::class, 'index'])->name('home');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/paket/{package}/pesan', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/pemesanan-saya', [BookingController::class, 'myBookings'])->name('bookings.mine');
    Route::patch('/pemesanan/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('destinasi', DestinationController::class)->parameters(['destinasi' => 'destination']);
    Route::resource('paket', AdminPackageController::class)->parameters(['paket' => 'package']);
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
    Route::patch('/pembayaran/{payment}/konfirmasi', [PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
});
