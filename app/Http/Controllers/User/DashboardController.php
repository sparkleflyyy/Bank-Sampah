<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\PesananMarketplace;
use App\Models\TransaksiSetoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Metric cards
        $saldo = $user->saldo ?? 0;
        $totalBeratSetoran = TransaksiSetoran::where('user_id', $userId)
            ->where('status', 'diverifikasi')
            ->sum('berat');
        $jumlahSetoran = TransaksiSetoran::where('user_id', $userId)->count();
        $jumlahPesanan = PesananMarketplace::where('user_id', $userId)->count();

        // Marketplace purchases metrics
        $totalBeratBeli = PesananMarketplace::where('user_id', $userId)
            ->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai'])
            ->sum('jumlah_kg');
        $totalPengeluaran = PesananMarketplace::where('user_id', $userId)
            ->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai'])
            ->sum('total_harga');

        // Setoran terbaru (5 terakhir)
        $setoranTerbaru = TransaksiSetoran::with('sampah')
            ->where('user_id', $userId)
            ->orderBy('tanggal_setoran', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Pesanan terbaru (5 terakhir)
        $pesananTerbaru = PesananMarketplace::with('produkMarketplace')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Cabang aktif untuk peta Leaflet
        $cabangList = Cabang::where('status', 'aktif')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'nama_cabang', 'alamat', 'kota', 'latitude', 'longitude'])
            ->map(function($c) {
                return [
                    'name' => $c->nama_cabang,
                    'lat' => (float) $c->latitude,
                    'lng' => (float) $c->longitude,
                    'address' => $c->alamat . ', ' . $c->kota,
                ];
            });

        return view('user.dashboard', compact(
            'saldo',
            'totalBeratSetoran',
            'jumlahSetoran',
            'jumlahPesanan',
            'totalBeratBeli',
            'totalPengeluaran',
            'setoranTerbaru',
            'pesananTerbaru',
            'cabangList'
        ));
    }

    public function setoran(Request $request)
    {
        $userId = Auth::id();
        $query = TransaksiSetoran::with('sampah')->where('user_id', $userId);

        // Filter Cari (ID Transaksi atau nama material)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('sampah', function ($sq) use ($search) {
                      $sq->where('nama_sampah', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Jenis Sampah
        if ($request->filled('jenis_sampah') && $request->jenis_sampah !== 'Semua Jenis') {
            $query->whereHas('sampah', function ($q) use ($request) {
                $q->where('jenis_sampah', $request->jenis_sampah);
            });
        }

        // Filter Periode (Bulan & Tahun)
        if ($request->filled('periode') && $request->periode !== 'Semua Periode') {
            $parts = explode('-', $request->periode);
            if (count($parts) === 2) {
                $query->whereYear('tanggal_setoran', $parts[0])
                      ->whereMonth('tanggal_setoran', $parts[1]);
            }
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_setoran', $request->bulan)
                  ->whereYear('tanggal_setoran', $request->tahun);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $setoranList = $query->orderBy('tanggal_setoran', 'desc')
                             ->orderBy('created_at', 'desc')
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
        $user = Auth::user();
        $totalSetoran = TransaksiSetoran::where('user_id', $user->id)->count();
        $totalPembelian = PesananMarketplace::where('user_id', $user->id)->count();

        return view('user.profil.profil', compact('user', 'totalSetoran', 'totalPembelian'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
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
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.profil')->with('status', 'Password berhasil diperbarui!');
    }
}
