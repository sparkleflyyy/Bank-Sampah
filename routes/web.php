<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\CabangController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return "Login berhasil, selamat datang di dashboard!";
})->middleware('auth');

Route::get('/forgot-password', function () {
    return view('login-regis.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendOtp'])
    ->name('password.email');

Route::get('/verify-otp', function () {
    $email = session('reset_email');
    return view('login-regis.otp-verif', compact('email'));
})->name('otp.form');

Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
    ->name('otp.verify');

Route::post('/resend-otp', [AuthController::class, 'sendOtp'])
    ->name('otp.resend');

Route::post('/update-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

// User Routes
Route::middleware(['auth', 'role:nasabah'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/setoran', [UserDashboardController::class, 'setoran'])->name('setoran');
    Route::get('/pembelian', [UserDashboardController::class, 'pembelian'])->name('pembelian');
    Route::get('/marketplace', [UserDashboardController::class, 'marketplace'])->name('marketplace');
    Route::get('/marketplace/{id}', [UserDashboardController::class, 'marketplaceDetail'])->name('marketplace.detail');
    Route::post('/marketplace/checkout', [UserDashboardController::class, 'checkout'])->name('marketplace.checkout');
    Route::get('/profil', [UserDashboardController::class, 'profil'])->name('profil');
    Route::patch('/profil', [UserDashboardController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [UserDashboardController::class, 'updatePassword'])->name('profil.password');
});

// Admin Cabang Routes
Route::middleware(['auth', 'role:admin_cabang'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/setoran', [AdminDashboardController::class, 'transaksiSetoran'])->name('setoran');
    Route::get('/setoran/create', [AdminDashboardController::class, 'createSetoran'])->name('setoran.create');
    Route::post('/setoran', [AdminDashboardController::class, 'storeSetoran'])->name('setoran.store');
    Route::patch('/setoran/{setoran}/status', [AdminDashboardController::class, 'updateSetoranStatus'])->name('setoran.status');
    Route::get('/stok', [AdminDashboardController::class, 'stok'])->name('stok');
    Route::post('/stok', [AdminDashboardController::class, 'storeStokCategory'])->name('stok.store-category');
    Route::patch('/stok/{sampah}/update', [AdminDashboardController::class, 'updateStokManual'])->name('stok.update-manual');
    Route::get('/penjualan', [AdminDashboardController::class, 'transaksiPenjualan'])->name('penjualan');
    Route::get('/marketplace', [AdminDashboardController::class, 'listing'])->name('marketplace');
    Route::post('/marketplace', [AdminDashboardController::class, 'storeListing'])->name('marketplace.store');
    Route::patch('/marketplace/{listing}', [AdminDashboardController::class, 'updateListing'])->name('marketplace.update');
    Route::patch('/marketplace/{listing}/close', [AdminDashboardController::class, 'closeListing'])->name('marketplace.close');
    Route::patch('/marketplace/{listing}/reopen', [AdminDashboardController::class, 'reopenListing'])->name('marketplace.reopen');
    Route::patch('/pesanan-masuk/{pesanan}/status', [AdminDashboardController::class, 'updatePesananStatus'])->name('pesanan.status');
    Route::get('/laporan', [AdminDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/profil', [AdminDashboardController::class, 'profil'])->name('profil');
    Route::patch('/profil', [AdminDashboardController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [AdminDashboardController::class, 'updatePassword'])->name('profil.password');
});

// Super Admin Routes
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

    // Kelola Cabang
    Route::get('/cabang', [CabangController::class, 'index'])->name('cabang');
    Route::post('/cabang', [CabangController::class, 'store'])->name('cabang.store');
    Route::patch('/cabang/{cabang}/toggle', [CabangController::class, 'toggleStatus'])->name('cabang.toggle');
    Route::delete('/cabang/{cabang}', [CabangController::class, 'destroy'])->name('cabang.destroy');

    Route::get('/akun', [SuperAdminDashboardController::class, 'akun'])->name('akun');
    Route::patch('/akun/{user}/toggle', [SuperAdminDashboardController::class, 'toggleUserStatus'])->name('akun.toggle');
    Route::patch('/akun/{user}/assign-cabang', [SuperAdminDashboardController::class, 'assignCabang'])->name('akun.assign-cabang');
    Route::patch('/akun/{user}/update-email', [SuperAdminDashboardController::class, 'updateEmail'])->name('akun.update-email');
    Route::get('/laporan', [SuperAdminDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/profile', [SuperAdminDashboardController::class, 'profile'])->name('profile');
    Route::patch('/profile', [SuperAdminDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [SuperAdminDashboardController::class, 'updatePassword'])->name('profile.password');
});
