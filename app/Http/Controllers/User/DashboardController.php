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

        $query = TransaksiSetoran::with('sampah')
            ->where('user_id', $userId);

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('sampah', function ($sq) use ($search) {
                      $sq->where('nama_sampah', 'like', "%{$search}%");
                  });
            });
        }

        // Filter jenis sampah
        if ($request->filled('jenis_sampah')) {
            $query->whereHas('sampah', function ($sq) use ($request) {
                $sq->where('jenis_sampah', $request->jenis_sampah);
            });
        }

        // Filter bulan dan tahun
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_setoran', $request->bulan)
                  ->whereYear('tanggal_setoran', $request->tahun);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $setoranList = $query->orderBy('tanggal_setoran', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->appends($request->query());

        return view('user.setoran.setoran', compact('setoranList'));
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
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('user.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', Password::min(6)->max(8), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('user.profil')->with('success', 'Password berhasil diperbarui.');
    }
}
