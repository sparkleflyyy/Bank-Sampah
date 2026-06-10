<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\PesananMarketplace;
use App\Models\TransaksiSetoran;
use App\Models\ProdukMarketplace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use App\Mail\PasswordChangedNotification;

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
        $query = TransaksiSetoran::with(['sampah', 'cabang'])->where('user_id', $userId);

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
        $userId = Auth::id();
        $pesananList = PesananMarketplace::with(['produkMarketplace', 'cabang'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('user.pembelian.pembelian', compact('pesananList'));
    }

    public function marketplace(Request $request)
    {
        $query = ProdukMarketplace::with('cabang')
            ->where('status', 'tersedia')
            ->where('stok_tersedia', '>', 0);

        // Search filter
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Kategori / Jenis Sampah filter
        if ($request->filled('jenis_sampah') && $request->jenis_sampah !== 'semua') {
            $query->where('jenis_sampah', $request->jenis_sampah);
        }

        // Cabang filter
        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        // Harga Min
        if ($request->filled('harga_min')) {
            $hargaMin = (float) str_replace(['Rp', '.', ' ', ','], '', $request->harga_min);
            if ($hargaMin > 0) {
                $query->where('harga', '>=', $hargaMin);
            }
        }

        // Harga Max
        if ($request->filled('harga_max')) {
            $hargaMax = (float) str_replace(['Rp', '.', ' ', ','], '', $request->harga_max);
            if ($hargaMax > 0) {
                $query->where('harga', '<=', $hargaMax);
            }
        }

        // Sorting
        $sort = $request->input('sort', 'terbaru');
        if ($sort == 'harga_asc') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort == 'harga_desc') {
            $query->orderBy('harga', 'desc');
        } elseif ($sort == 'stok_desc') {
            $query->orderBy('stok_tersedia', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();
        $cabangList = Cabang::where('status', 'aktif')->get();

        return view('user.marketplace.marketplace', compact('products', 'cabangList'));
    }

    public function marketplaceDetail($id)
    {
        $product = ProdukMarketplace::with('cabang')->findOrFail($id);
        return view('user.marketplace.detail', compact('product'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk_marketplace,id',
            'jumlah_kg' => 'required|numeric|min:0.1',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'catatan' => 'nullable|string|max:500',
        ]);

        $product = ProdukMarketplace::findOrFail($request->produk_id);

        if ($request->jumlah_kg > $product->stok_tersedia) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah pembelian melebihi stok yang tersedia.'])->withInput();
        }

        $totalHarga = $request->jumlah_kg * $product->harga;

        // Handle File Upload
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('bukti_pembayaran', $filename, 'public');
        } else {
            return back()->withErrors(['bukti_pembayaran' => 'Bukti pembayaran wajib diunggah.'])->withInput();
        }

        // Create Order
        PesananMarketplace::create([
            'cabang_id' => $product->cabang_id,
            'user_id' => Auth::id(),
            'produk_marketplace_id' => $product->id,
            'jumlah_kg' => $request->jumlah_kg,
            'total_harga' => $totalHarga,
            'bukti_pembayaran' => $filename,
            'catatan' => $request->catatan,
            'status' => 'menunggu_pembayaran',
        ]);

        return redirect()->route('user.pembelian')->with('success', 'Pesanan berhasil dibuat! Silakan tunggu verifikasi dari Admin Cabang.');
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

        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Kirim notifikasi email perubahan password
        Mail::to($user->email)->send(new PasswordChangedNotification($user));

        return redirect()->route('user.profil')->with('status', 'Password berhasil diperbarui!');
    }
}
