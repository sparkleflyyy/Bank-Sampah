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
            'password' => 'required'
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
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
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
        'password' => 'required|min:8|confirmed'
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