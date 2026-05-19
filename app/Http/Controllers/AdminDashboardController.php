<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function transaksiSetoran()
    {
        return view('admin.transaksi-setoran.transaksi-setoran');
    }

    public function createSetoran()
    {
        return view('admin.transaksi-setoran.create');
    }

    public function stok()
    {
        return view('admin.stok.manajemen_stok');
    }

    public function transaksiPenjualan()
    {
        return view('admin.transaksi-penjualan.transaksi-penjualan');
    }

    public function listing()
    {
        return view('admin.listing.listing');
    }

    public function laporan()
    {
        return view('admin.laporan.laporan_cabang');
    }

    public function profil()
    {
        return view('admin.profil.profil');
    }

    public function updateProfil(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('admin.profil')->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.profil')->with('status', 'Password berhasil diperbarui.');
    }
}
