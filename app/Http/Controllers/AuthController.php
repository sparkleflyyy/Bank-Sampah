<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $request->email)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {

            Auth::login($user, $request->remember);

            $request->session()->regenerate();

            return redirect('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|regex:/^[0-9]+$/|min:10|max:13|unique:users,phone',
            'address'  => 'nullable|string|max:255|unique:users,address',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:8|confirmed',
        ], [
            'phone.regex'     => 'Nomor telepon hanya boleh berisi angka.',
            'phone.min'       => 'Nomor telepon minimal 10 digit.',
            'phone.max'       => 'Nomor telepon maksimal 13 digit.',
            'phone.unique'    => 'Nomor telepon sudah terdaftar. Silakan login.',
            'email.unique'    => 'Email sudah terdaftar. Silakan login.',
            'address.unique'  => 'Alamat sudah terdaftar. Silakan login.',
            'password.min'    => 'Password minimal 6 karakter.',
            'password.max'    => 'Password maksimal 8 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $otp = rand(100000, 999999);

        session([
            'reset_email' => $request->email,
            'reset_otp' => $otp
        ]);

        Mail::raw(
            "Kode OTP reset password Anda adalah: $otp",
            function ($message) use ($request) {

                $message->to($request->email)
                        ->subject('Kode OTP Reset Password');

            }
        );

        return redirect()->route('otp.form')
            ->with('success', 'Kode OTP berhasil dikirim ke email.');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        if ($request->otp == session('reset_otp')) {

    return view('forgot-password', [
        'reset' => true
    ]);
    }

        return back()->with('error', 'OTP salah!');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|max:8|confirmed',
        ], [
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.max'       => 'Password maksimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

    $user = User::where('email', session('reset_email'))->first();

    if (!$user) {

        return redirect()->route('login')
            ->with('error', 'User tidak ditemukan.');
    }

    $user->password = $request->password;

    $user->save();

    session()->forget([
        'reset_email',
        'reset_otp'
    ]);

    return redirect()->route('login')
        ->with('success', 'Password berhasil diubah.');
}
}