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
        return view('login-regis.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Blokir user nonaktif
            if ($user->status === 'nonaktif') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi admin.'])->withInput();
            }

            // Redirect berdasarkan role
            return match ($user->role) {
                'super_admin'  => redirect()->route('superadmin.dashboard'),
                'admin_cabang' => redirect()->route('admin.dashboard'),
                default        => redirect()->route('user.dashboard'),
            };
        }

        return back()->withErrors(['email' => 'Email atau password salah!'])->withInput();
    }

    public function showRegister()
    {
        return view('login-regis.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20|unique:users,phone',
            'address'  => 'nullable|string|max:255|unique:users,address',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[\W_]/'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'phone.unique' => 'Nomor telepon sudah terdaftar.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'address.unique' => 'Alamat sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.regex' => 'Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor.',
        ]);

        User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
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
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Email belum terdaftar, silakan registrasi.',
        ]);

        $otp = rand(100000, 999999);

        session([
            'reset_email' => $request->email,
            'reset_otp'   => $otp,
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
            'otp' => 'required',
        ]);

        if ($request->otp == session('reset_otp')) {
            return view('login-regis.forgot-password', [
                'reset' => true,
            ]);
        }

        return back()->with('error', 'OTP salah!');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[\W_]/'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.regex' => 'Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor.',
        ]);

        $user = User::where('email', session('reset_email'))->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'User tidak ditemukan.');
        }

        $user->password = $request->password;
        $user->save();

        session()->forget(['reset_email', 'reset_otp']);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah.');
    }
}