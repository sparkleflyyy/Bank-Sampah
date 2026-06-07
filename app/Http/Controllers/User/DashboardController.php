<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. Aktivitas Setoran
        $totalBeratSetoran = $user->transaksiSetoran()
            ->where('status', 'diverifikasi')
            ->sum('berat');
        
        $saldo = $user->saldo;

        $jumlahSetoran = $user->transaksiSetoran()->count();

        $setoranTerbaru = $user->transaksiSetoran()
            ->with('sampah')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 2. Aktivitas Pembelian
        $totalPembelian = $user->pesananMarketplace()->count();

        $totalBeratPembelian = $user->pesananMarketplace()
            ->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai'])
            ->sum('jumlah_kg');

        $totalPengeluaran = $user->pesananMarketplace()
            ->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai'])
            ->sum('total_harga');

        $pembelianTerbaru = $user->pesananMarketplace()
            ->with('produkMarketplace')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 3. Peta Cabang
        $cabangList = \App\Models\Cabang::where('status', 'aktif')->get();

        return view('user.dashboard', compact(
            'totalBeratSetoran',
            'saldo',
            'jumlahSetoran',
            'setoranTerbaru',
            'totalPembelian',
            'totalBeratPembelian',
            'totalPengeluaran',
            'pembelianTerbaru',
            'cabangList'
        ));
    }

    public function setoran(Request $request)
    {
        $user = auth()->user();
        $query = $user->transaksiSetoran()->with('sampah');

        // Filter Jenis Sampah
        if ($request->filled('jenis_sampah') && $request->jenis_sampah !== 'Semua Jenis') {
            $query->whereHas('sampah', function ($q) use ($request) {
                $q->where('jenis_sampah', $request->jenis_sampah);
            });
        }

        // Filter Cari (ID Transaksi atau nama sampah)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('sampah', function($sq) use ($search) {
                      $sq->where('nama_sampah', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter Periode (Bulan & Tahun)
        if ($request->filled('periode') && $request->periode !== 'Semua Periode') {
            $parts = explode('-', $request->periode);
            if (count($parts) === 2) {
                $query->whereYear('tanggal_setoran', $parts[0])
                      ->whereMonth('tanggal_setoran', $parts[1]);
            }
        }

        $setoranList = $query->orderBy('tanggal_setoran', 'desc')
                             ->paginate(10)
                             ->withQueryString();

        // Generate list periode 12 bulan terakhir untuk filter dropdown
        $periodes = [];
        for ($i = 0; $i < 12; $i++) {
            $date = \Carbon\Carbon::now()->subMonths($i);
            $periodes[$date->format('Y-m')] = $date->translatedFormat('F Y');
        }

        return view('user.setoran.setoran', compact('setoranList', 'periodes'));
    }

    public function pembelian()
    {
        return view('user.pembelian.pembelian');
    }

    public function marketplace()
    {
        return view('user.marketplace.marketplace');
    }

    public function marketplaceDetail($id)
    {
        return view('user.marketplace.detail');
    }

    public function profil()
    {
        return view('user.profil.profil');
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('user.profil')->with('status', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->route('user.profil')->with('status', 'Password berhasil diperbarui!');
    }
}
