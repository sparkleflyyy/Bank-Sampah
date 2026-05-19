<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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