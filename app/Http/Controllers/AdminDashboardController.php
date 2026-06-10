<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\PesananMarketplace;
use App\Models\ProdukMarketplace;
use App\Models\Sampah;
use App\Models\TransaksiSetoran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use App\Mail\PasswordChangedNotification;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin cabang dengan data dinamis dari database.
     */
    public function index()
    {
        $cabangId = Auth::user()->cabang_id;
        $cabang = Auth::user()->cabang;

        // Metric Cards
        $totalSetoranKg = (float) TransaksiSetoran::where('cabang_id', $cabangId)
            ->where('status', 'diverifikasi')
            ->sum('berat');

        $totalNasabah = User::where('role', 'nasabah')
            ->where('cabang_id', $cabangId)
            ->where('status', 'aktif')
            ->count();

        $totalPendapatanPenjualan = (float) PesananMarketplace::where('cabang_id', $cabangId)
            ->where('status', 'selesai')
            ->sum('total_harga');

        $totalSaldoNasabah = (float) User::where('role', 'nasabah')
            ->where('cabang_id', $cabangId)
            ->where('status', 'aktif')
            ->sum('saldo');

        // Chart: Tren Setoran Bulanan 6 bulan terakhir
        $trenLabels = [];
        $trenSetoran = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $trenLabels[] = $bulan->translatedFormat('M Y');
            $trenSetoran[] = (float) TransaksiSetoran::where('cabang_id', $cabangId)
                ->where('status', 'diverifikasi')
                ->whereYear('tanggal_setoran', $bulan->year)
                ->whereMonth('tanggal_setoran', $bulan->month)
                ->sum('berat');
        }

        // Chart: Komposisi Jenis Sampah
        $komposisiSampah = TransaksiSetoran::where('transaksi_setoran.cabang_id', $cabangId)
            ->where('transaksi_setoran.status', 'diverifikasi')
            ->join('sampah', 'transaksi_setoran.sampah_id', '=', 'sampah.id')
            ->select('sampah.jenis_sampah', DB::raw('SUM(transaksi_setoran.berat) as total_berat'))
            ->groupBy('sampah.jenis_sampah')
            ->orderByDesc('total_berat')
            ->get();

        $komposisiLabels = $komposisiSampah->pluck('jenis_sampah')->toArray();
        $komposisiData = $komposisiSampah->pluck('total_berat')->map(fn($v) => (float) $v)->toArray();

        // Transaksi Terbaru (5 terakhir)
        $transaksiTerbaru = TransaksiSetoran::with(['user', 'sampah'])
            ->where('cabang_id', $cabangId)
            ->orderBy('tanggal_setoran', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'cabang',
            'totalSetoranKg',
            'totalNasabah',
            'totalPendapatanPenjualan',
            'totalSaldoNasabah',
            'trenLabels',
            'trenSetoran',
            'komposisiLabels',
            'komposisiData',
            'transaksiTerbaru'
        ));
    }

    /**
     * Menampilkan daftar transaksi setoran dengan filter, search, dan pagination.
     */
    public function transaksiSetoran(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        // Query dasar: setoran milik cabang admin yang login
        $query = TransaksiSetoran::with(['user', 'sampah'])
            ->where('cabang_id', $cabangId);

        // Filter: search nama nasabah
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter: status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: jenis sampah
        if ($request->filled('jenis_sampah')) {
            $query->where('sampah_id', $request->jenis_sampah);
        }

        // Filter: dari tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_setoran', '>=', $request->dari_tanggal);
        }

        // Filter: sampai tanggal
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_setoran', '<=', $request->sampai_tanggal);
        }

        // Metric cards (tanpa filter, seluruh data cabang)
        $metricQuery = TransaksiSetoran::where('cabang_id', $cabangId);
        $totalSetoran = $metricQuery->count();
        $totalBerat = $metricQuery->sum('berat');
        $totalNilai = $metricQuery->sum('total_nilai');
        $totalNasabah = User::where('role', 'nasabah')
            ->where('cabang_id', $cabangId)
            ->where('status', 'aktif')
            ->count();

        // Daftar jenis sampah untuk dropdown filter
        $sampahList = Sampah::where('cabang_id', $cabangId)->get();

        // Data setoran dengan pagination
        $setoranList = $query->orderBy('tanggal_setoran', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi-setoran.transaksi-setoran', compact(
            'setoranList',
            'sampahList',
            'totalSetoran',
            'totalBerat',
            'totalNilai',
            'totalNasabah'
        ));
    }

    /**
     * Menampilkan form input setoran baru dengan data nasabah dan sampah.
     */
    public function createSetoran()
    {
        $cabangId = Auth::user()->cabang_id;

        $nasabahList = User::where('role', 'nasabah')
            ->where('cabang_id', $cabangId)
            ->where('status', 'aktif')
            ->orderBy('name')
            ->get();

        $sampahList = Sampah::where('cabang_id', $cabangId)
            ->orderBy('nama_sampah')
            ->get();

        return view('admin.transaksi-setoran.create', compact('nasabahList', 'sampahList'));
    }

    /**
     * Menyimpan transaksi setoran baru (multi-row: 1 record per jenis sampah).
     */
    public function storeSetoran(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        $request->validate([
            'user_id'          => ['required', 'exists:users,id'],
            'tanggal_setoran'  => ['required', 'date'],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.sampah_id' => ['required', 'exists:sampah,id'],
            'items.*.berat'     => ['required', 'numeric', 'min:0.1'],
            'catatan'          => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $cabangId) {
            $user = User::findOrFail($request->user_id);

            foreach ($request->items as $item) {
                $sampah = Sampah::where('id', $item['sampah_id'])
                    ->where('cabang_id', $cabangId)
                    ->firstOrFail();

                $totalNilai = $item['berat'] * $sampah->harga_per_kg;

                // Simpan record transaksi setoran
                TransaksiSetoran::create([
                    'user_id'         => $user->id,
                    'sampah_id'       => $sampah->id,
                    'cabang_id'       => $cabangId,
                    'berat'           => $item['berat'],
                    'total_nilai'     => $totalNilai,
                    'status'          => 'diverifikasi',
                    'tanggal_setoran' => $request->tanggal_setoran,
                ]);

                // Update stok sampah di cabang
                $sampah->increment('stok', $item['berat']);

                // Update saldo nasabah
                $user->increment('saldo', $totalNilai);
            }
        });

        return redirect()->route('admin.setoran')
            ->with('success', 'Transaksi setoran berhasil disimpan.');
    }

    /**
     * Mengubah status setoran (verifikasi/tolak) dengan rollback/apply saldo & stok.
     */
    public function updateSetoranStatus(Request $request, TransaksiSetoran $setoran)
    {
        $request->validate([
            'status' => ['required', 'in:pending,diverifikasi,ditolak'],
        ]);

        $oldStatus = $setoran->status;
        $newStatus = $request->status;

        // Tidak ada perubahan
        if ($oldStatus === $newStatus) {
            return redirect()->route('admin.setoran')
                ->with('info', 'Status tidak berubah.');
        }

        DB::transaction(function () use ($setoran, $oldStatus, $newStatus) {
            // Rollback jika status lama sudah diverifikasi
            if ($oldStatus === 'diverifikasi') {
                $setoran->user->decrement('saldo', $setoran->total_nilai);
                $setoran->sampah->decrement('stok', $setoran->berat);
            }

            // Apply jika status baru diverifikasi
            if ($newStatus === 'diverifikasi') {
                $setoran->user->increment('saldo', $setoran->total_nilai);
                $setoran->sampah->increment('stok', $setoran->berat);
            }

            $setoran->update(['status' => $newStatus]);
        });

        return redirect()->route('admin.setoran')
            ->with('success', 'Status setoran berhasil diperbarui.');
    }

    /**
     * Menampilkan halaman manajemen stok sampah dengan data dinamis.
     */
    public function stok(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        // Query dasar: sampah milik cabang admin yang login
        $query = Sampah::where('cabang_id', $cabangId);

        // Filter: search nama sampah
        if ($request->filled('search')) {
            $query->where('nama_sampah', 'like', '%' . $request->search . '%');
        }

        // Filter: jenis/kategori sampah
        if ($request->filled('jenis_sampah')) {
            $query->where('jenis_sampah', $request->jenis_sampah);
        }

        // Metric cards (tanpa filter, seluruh data cabang)
        $metricQuery = Sampah::where('cabang_id', $cabangId);
        $totalJenis = $metricQuery->count();
        $totalStok = $metricQuery->sum('stok');
        $stokHampirHabis = Sampah::where('cabang_id', $cabangId)
            ->where('stok', '<', 5)
            ->count();

        // Data stok dengan pagination
        $stokList = $query->orderBy('nama_sampah')
            ->paginate(10)
            ->withQueryString();

        return view('admin.stok.manajemen_stok', compact(
            'stokList',
            'totalJenis',
            'totalStok',
            'stokHampirHabis'
        ));
    }

    /**
     * Menyimpan kategori/jenis sampah baru di cabang admin yang login.
     */
    public function storeStokCategory(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        $request->validate([
            'nama_sampah'  => ['required', 'string', 'max:255'],
            'jenis_sampah' => ['required', 'in:plastik,kertas,logam,kaca'],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
        ]);

        $sampah = Sampah::create([
            'cabang_id'    => $cabangId,
            'nama_sampah'  => $request->nama_sampah,
            'jenis_sampah' => $request->jenis_sampah,
            'harga_per_kg' => $request->harga_per_kg,
            'stok'         => 0,
        ]);

        // Catat log aktivitas
        LogAktivitas::create([
            'cabang_id'  => $cabangId,
            'user_id'    => Auth::id(),
            'tipe'       => 'tambah_kategori',
            'deskripsi'  => 'Admin ' . Auth::user()->name . ' menambahkan kategori sampah baru: ' . $sampah->nama_sampah . ' (' . $sampah->jenis_sampah . ')',
        ]);

        return redirect()->route('admin.stok')
            ->with('success', 'Kategori sampah "' . $sampah->nama_sampah . '" berhasil ditambahkan.');
    }

    /**
     * Mengupdate stok sampah secara manual (tambah/kurang) dengan pencatatan log.
     */
    public function updateStokManual(Request $request, Sampah $sampah)
    {
        $cabangId = Auth::user()->cabang_id;

        // Pastikan sampah milik cabang admin yang login
        if ($sampah->cabang_id !== $cabangId) {
            abort(403);
        }

        $request->validate([
            'jumlah'       => ['required', 'numeric', 'min:0'],
            'tipe'         => ['required', 'in:tambah,kurang'],
            'harga_per_kg' => ['nullable', 'numeric', 'min:0'],
            'catatan'      => ['nullable', 'string', 'max:500'],
        ]);

        $stokLama = $sampah->stok;
        $hargaLama = $sampah->harga_per_kg;
        $jumlah = $request->jumlah;
        $tipe = $request->tipe;

        if ($jumlah > 0) {
            if ($tipe === 'kurang') {
                // Validasi stok 0
                if ($stokLama == 0) {
                    return redirect()->route('admin.stok')
                        ->with('error', 'Stok anda 0, tidak dapat mengurangi stok karena stok tidak mencukupi.');
                }
                // Validasi jumlah pengurangan tidak melebihi stok
                if ($jumlah > $stokLama) {
                    return redirect()->route('admin.stok')
                        ->with('error', 'Jumlah pengurangan melebihi stok tersedia. Stok saat ini: ' . number_format($stokLama, 1, ',', '.') . ' kg.');
                }
                $sampah->decrement('stok', $jumlah);
            } else {
                $sampah->increment('stok', $jumlah);
            }
        }

        // Update harga jika ada perubahan
        $hargaBaru = $hargaLama;
        if ($request->filled('harga_per_kg') && $request->harga_per_kg != $hargaLama) {
            $hargaBaru = $request->harga_per_kg;
            $sampah->update(['harga_per_kg' => $hargaBaru]);
        }

        $stokBaru = $sampah->fresh()->stok;
        $alasan = $request->catatan ?? 'Tidak ada catatan';

        // Buat deskripsi log
        $logDeskripsi = 'Admin ' . Auth::user()->name . ' mengubah stok ' . $sampah->nama_sampah . ' dari ' . number_format($stokLama, 1, ',', '.') . 'kg menjadi ' . number_format($stokBaru, 1, ',', '.') . 'kg';
        if ($hargaBaru != $hargaLama) {
            $logDeskripsi .= ', harga dari Rp ' . number_format($hargaLama, 0, ',', '.') . ' menjadi Rp ' . number_format($hargaBaru, 0, ',', '.');
        }
        $logDeskripsi .= ' (Alasan: ' . $alasan . ')';

        // Catat log aktivitas
        LogAktivitas::create([
            'cabang_id'  => $cabangId,
            'user_id'    => Auth::id(),
            'tipe'       => 'update_stok',
            'deskripsi'  => $logDeskripsi,
        ]);

        return redirect()->route('admin.stok')
            ->with('success', 'Stok ' . $sampah->nama_sampah . ' berhasil diperbarui dari ' . number_format($stokLama, 1, ',', '.') . ' kg menjadi ' . number_format($stokBaru, 1, ',', '.') . ' kg.');
    }

    /**
     * Menampilkan halaman pesanan masuk marketplace cabang admin.
     */
    public function transaksiPenjualan(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        // Query pesanan masuk untuk cabang ini
        $query = PesananMarketplace::with(['user', 'produkMarketplace'])
            ->where('cabang_id', $cabangId);

        // Filter: status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: search nama pembeli
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Metric counts per status
        $baseQuery = PesananMarketplace::where('cabang_id', $cabangId);
        $countMenunggu = (clone $baseQuery)->whereIn('status', ['menunggu_pembayaran', 'dibayar'])->count();
        $countDikonfirmasi = (clone $baseQuery)->where('status', 'dikonfirmasi')->count();
        $countSelesai = (clone $baseQuery)->where('status', 'selesai')->count();
        $countDitolak = (clone $baseQuery)->where('status', 'ditolak')->count();

        $pesananList = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi-penjualan.transaksi-penjualan', compact(
            'pesananList',
            'countMenunggu',
            'countDikonfirmasi',
            'countSelesai',
            'countDitolak'
        ));
    }

    /**
     * Mengubah status pesanan marketplace (dikonfirmasi, selesai, ditolak).
     * Trigger: Kurangi/refund stok di produk_marketplace dan sampah.
     */
    public function updatePesananStatus(Request $request, PesananMarketplace $pesanan)
    {
        $cabangId = Auth::user()->cabang_id;

        // Pastikan pesanan milik cabang admin yang login
        if ($pesanan->cabang_id !== $cabangId) {
            abort(403);
        }

        $request->validate([
            'status' => ['required', 'in:dikonfirmasi,selesai,ditolak'],
        ]);

        $oldStatus = $pesanan->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return redirect()->route('admin.penjualan')
                ->with('info', 'Status tidak berubah.');
        }

        DB::transaction(function () use ($pesanan, $oldStatus, $newStatus) {
            $produk = $pesanan->produkMarketplace;
            $jumlahKg = $pesanan->jumlah_kg;

            // Status lama sudah dikonfirmasi/selesai → refund stok jika diubah ke ditolak
            $wasConfirmed = in_array($oldStatus, ['dikonfirmasi', 'selesai']);
            $willConfirm = in_array($newStatus, ['dikonfirmasi', 'selesai']);

            // Refund stok jika sebelumnya sudah dikonfirmasi, sekarang ditolak
            if ($wasConfirmed && !$willConfirm) {
                // Kembalikan stok produk marketplace
                $produk->increment('stok_tersedia', $jumlahKg);

                // Cek apakah masih ada pesanan aktif (dikonfirmasi) lainnya
                $pesananAktifLain = PesananMarketplace::where('produk_marketplace_id', $produk->id)
                    ->where('id', '!=', $pesanan->id)
                    ->where('status', 'dikonfirmasi')
                    ->exists();
                $produk->update(['status' => $pesananAktifLain ? 'proses' : 'tersedia']);

                // Kembalikan stok fisik sampah di cabang
                $this->adjustSampahStok($pesanan->cabang_id, $produk->jenis_sampah, $jumlahKg, 'tambah');
            }

            // Kurangi stok jika baru dikonfirmasi dari status belum dikonfirmasi
            if (!$wasConfirmed && $willConfirm) {
                // Kurangi stok produk marketplace
                $produk->decrement('stok_tersedia', $jumlahKg);
                if ($produk->fresh()->stok_tersedia <= 0) {
                    $produk->update(['status' => 'terjual']);
                } else {
                    $produk->update(['status' => 'proses']);
                }

                // Kurangi stok fisik sampah di cabang
                $this->adjustSampahStok($pesanan->cabang_id, $produk->jenis_sampah, $jumlahKg, 'kurang');
            }

            $pesanan->update(['status' => $newStatus]);
        });

        return redirect()->route('admin.penjualan')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Helper: Menyesuaikan stok fisik sampah berdasarkan jenis_sampah di cabang.
     */
    private function adjustSampahStok(int $cabangId, string $jenisSampah, float $jumlahKg, string $tipe): void
    {
        $sampahList = Sampah::where('cabang_id', $cabangId)
            ->where('jenis_sampah', $jenisSampah)
            ->orderBy('stok', 'desc')
            ->get();

        $remaining = $jumlahKg;

        foreach ($sampahList as $sampah) {
            if ($remaining <= 0) break;

            if ($tipe === 'kurang') {
                $deduct = min($sampah->stok, $remaining);
                $sampah->decrement('stok', $deduct);
                $remaining -= $deduct;
            } else {
                $sampah->increment('stok', $remaining);
                $remaining = 0;
            }
        }
    }

    /**
     * Menampilkan halaman listing produk marketplace cabang admin.
     */
    public function listing()
    {
        $cabangId = Auth::user()->cabang_id;

        // Ambil semua produk marketplace milik cabang
        $produkList = ProdukMarketplace::where('cabang_id', $cabangId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung total stok tersedia di marketplace
        $totalStokMarketplace = $produkList->sum('stok_tersedia');

        // Ambil data sampah individual dari Manajemen Stok untuk dropdown
        $sampahList = Sampah::where('cabang_id', $cabangId)
            ->orderBy('nama_sampah')
            ->get();

        // Count per status
        $countTersedia = $produkList->where('status', 'tersedia')->count();
        $countProses = $produkList->where('status', 'proses')->count();
        $countTerjual = $produkList->where('status', 'terjual')->count();
        $countDitutup = $produkList->where('status', 'ditutup')->count();

        return view('admin.listing.listing', compact(
            'produkList',
            'totalStokMarketplace',
            'sampahList',
            'countTersedia',
            'countProses',
            'countTerjual',
            'countDitutup'
        ));
    }

    /**
     * Menyimpan listing produk marketplace baru.
     * Validasi: stok listing tidak boleh melebihi stok fisik di sampah.
     */
    public function storeListing(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;

        $request->validate([
            'nama_produk'   => ['required', 'string', 'max:255'],
            'jenis_sampah'  => ['required', 'in:plastik,kertas,logam,kaca'],
            'harga'         => ['required', 'numeric', 'min:1'],
            'stok_tersedia'  => ['required', 'numeric', 'min:0.1'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'gambar'        => ['nullable', 'array', 'max:5'],
            'gambar.*'      => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        // Validasi: stok listing tidak boleh melebihi stok fisik
        $stokFisik = Sampah::where('cabang_id', $cabangId)
            ->where('jenis_sampah', $request->jenis_sampah)
            ->sum('stok');

        if ($request->stok_tersedia > $stokFisik) {
            return redirect()->route('admin.marketplace')
                ->with('error', 'Stok listing (' . number_format($request->stok_tersedia, 1, ',', '.') . ' kg) melebihi stok fisik gudang (' . number_format($stokFisik, 1, ',', '.') . ' kg) untuk jenis ' . $request->jenis_sampah . '.');
        }

        // Upload gambar jika ada
        $gambarPaths = null;
        if ($request->hasFile('gambar')) {
            $gambarPaths = [];
            foreach ($request->file('gambar') as $file) {
                $gambarPaths[] = $file->store('listings', 'public');
            }
        }

        ProdukMarketplace::create([
            'cabang_id'     => $cabangId,
            'jenis_sampah'  => $request->jenis_sampah,
            'nama_produk'   => $request->nama_produk,
            'deskripsi'     => $request->deskripsi,
            'harga'         => $request->harga,
            'stok_tersedia' => $request->stok_tersedia,
            'gambar'        => $gambarPaths,
            'status'        => 'tersedia',
        ]);

        return redirect()->route('admin.marketplace')
            ->with('success', 'Listing "' . $request->nama_produk . '" berhasil dipublikasikan.');
    }

    /**
     * Menutup listing produk marketplace.
     */
    public function closeListing(ProdukMarketplace $listing)
    {
        $cabangId = Auth::user()->cabang_id;

        if ($listing->cabang_id !== $cabangId) {
            abort(403);
        }

        $listing->update(['status' => 'ditutup']);

        return redirect()->route('admin.marketplace')
            ->with('success', 'Listing "' . $listing->nama_produk . '" berhasil ditutup.');
    }

    /**
     * Membuka kembali listing produk marketplace yang sudah ditutup.
     */
    public function reopenListing(ProdukMarketplace $listing)
    {
        $cabangId = Auth::user()->cabang_id;

        if ($listing->cabang_id !== $cabangId) {
            abort(403);
        }

        if ($listing->status !== 'ditutup') {
            return redirect()->route('admin.marketplace')
                ->with('error', 'Listing hanya dapat dibuka kembali jika statusnya "Ditutup".');
        }

        $listing->update(['status' => 'tersedia']);

        return redirect()->route('admin.marketplace')
            ->with('success', 'Listing "' . $listing->nama_produk . '" berhasil dibuka kembali.');
    }

    /**
     * Mengupdate listing produk marketplace.
     */
    public function updateListing(Request $request, ProdukMarketplace $listing)
    {
        $cabangId = Auth::user()->cabang_id;

        if ($listing->cabang_id !== $cabangId) {
            abort(403);
        }

        $request->validate([
            'nama_produk'   => ['required', 'string', 'max:255'],
            'jenis_sampah'  => ['required', 'in:plastik,kertas,logam,kaca'],
            'harga'         => ['required', 'numeric', 'min:1'],
            'stok_tersedia' => ['required', 'numeric', 'min:0.1'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'gambar'        => ['nullable', 'array', 'max:5'],
            'gambar.*'      => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        // Validasi: stok listing tidak boleh melebihi stok fisik
        $stokFisik = Sampah::where('cabang_id', $cabangId)
            ->where('jenis_sampah', $request->jenis_sampah)
            ->sum('stok');

        if ($request->stok_tersedia > $stokFisik) {
            return redirect()->route('admin.marketplace')
                ->with('error', 'Stok listing (' . number_format($request->stok_tersedia, 1, ',', '.') . ' kg) melebihi stok fisik gudang (' . number_format($stokFisik, 1, ',', '.') . ' kg) untuk jenis ' . $request->jenis_sampah . '.');
        }

        $data = [
            'nama_produk'   => $request->nama_produk,
            'jenis_sampah'  => $request->jenis_sampah,
            'harga'         => $request->harga,
            'stok_tersedia' => $request->stok_tersedia,
            'deskripsi'     => $request->deskripsi,
        ];

        // Proses gambar yang dipertahankan
        $existingGambar = $request->input('existing_gambar', []);
        $currentGambar = is_array($listing->gambar) ? $listing->gambar : [];

        // Hapus gambar dari storage jika tidak ada di existing_gambar
        foreach ($currentGambar as $oldPath) {
            if (!in_array($oldPath, $existingGambar)) {
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        }

        $finalGambarPaths = $existingGambar;

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $finalGambarPaths[] = $file->store('listings', 'public');
            }
        }

        $data['gambar'] = count($finalGambarPaths) > 0 ? $finalGambarPaths : null;

        // Update status berdasarkan stok
        if ($request->stok_tersedia > 0 && $listing->status === 'terjual') {
            $data['status'] = 'tersedia';
        }

        $listing->update($data);

        return redirect()->route('admin.marketplace')
            ->with('success', 'Listing "' . $listing->nama_produk . '" berhasil diperbarui.');
    }

    /**
     * Menampilkan halaman laporan cabang dengan data dinamis, filter periode, dan ekspor.
     */
    public function laporan(Request $request)
    {
        $cabangId = Auth::user()->cabang_id;
        $cabang = Auth::user()->cabang;

        // Ambil filter periode
        $periode = $request->input('periode', 'bulan_ini');

        // Hitung rentang tanggal berdasarkan periode
        $tanggalAkhir = Carbon::now();
        $tanggalAwal = match ($periode) {
            '3_bulan' => Carbon::now()->subMonths(3)->startOfMonth(),
            '6_bulan' => Carbon::now()->subMonths(6)->startOfMonth(),
            '1_tahun' => Carbon::now()->subYear()->startOfMonth(),
            default   => Carbon::now()->startOfMonth(), // bulan_ini
        };

        // ── Rekapitulasi Metrics ──
        $totalSetoran = TransaksiSetoran::where('cabang_id', $cabangId)
            ->where('status', 'diverifikasi')
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->count();

        $totalBeratSampah = (float) TransaksiSetoran::where('cabang_id', $cabangId)
            ->where('status', 'diverifikasi')
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->sum('berat');

        $totalPendapatanPenjualan = (float) PesananMarketplace::where('cabang_id', $cabangId)
            ->where('status', 'selesai')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->sum('total_harga');

        $totalSaldoNasabah = (float) User::where('role', 'nasabah')
            ->where('cabang_id', $cabangId)
            ->where('status', 'aktif')
            ->sum('saldo');

        // ── Chart: Tren Setoran per Bulan ──
        $trenLabels = [];
        $trenData = [];
        $monthsCount = match ($periode) {
            '3_bulan' => 3,
            '6_bulan' => 6,
            '1_tahun' => 12,
            default   => 1,
        };

        // Minimal 1 bulan, tampilkan chart dari awal periode
        $chartMonths = max($monthsCount, 1);
        for ($i = $chartMonths - 1; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $trenLabels[] = $bulan->translatedFormat('M Y');
            $trenData[] = (float) TransaksiSetoran::where('cabang_id', $cabangId)
                ->where('status', 'diverifikasi')
                ->whereYear('tanggal_setoran', $bulan->year)
                ->whereMonth('tanggal_setoran', $bulan->month)
                ->sum('berat');
        }

        // ── Chart: Komposisi Jenis Sampah ──
        $komposisiSampah = TransaksiSetoran::where('transaksi_setoran.cabang_id', $cabangId)
            ->where('transaksi_setoran.status', 'diverifikasi')
            ->whereBetween('transaksi_setoran.tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->join('sampah', 'transaksi_setoran.sampah_id', '=', 'sampah.id')
            ->select('sampah.jenis_sampah', DB::raw('SUM(transaksi_setoran.berat) as total_berat'))
            ->groupBy('sampah.jenis_sampah')
            ->orderByDesc('total_berat')
            ->get();

        $komposisiLabels = $komposisiSampah->pluck('jenis_sampah')->toArray();
        $komposisiData = $komposisiSampah->pluck('total_berat')->map(fn($v) => (float) $v)->toArray();

        // ── Tabel Transaksi Setoran (paginated) ──
        $setoranList = TransaksiSetoran::with(['user', 'sampah'])
            ->where('cabang_id', $cabangId)
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('tanggal_setoran', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Grand totals untuk footer tabel
        $grandTotalBerat = (float) TransaksiSetoran::where('cabang_id', $cabangId)
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->sum('berat');

        $grandTotalNilai = (float) TransaksiSetoran::where('cabang_id', $cabangId)
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->sum('total_nilai');

        return view('admin.laporan.laporan_cabang', compact(
            'cabang',
            'periode',
            'tanggalAwal',
            'tanggalAkhir',
            'totalSetoran',
            'totalBeratSampah',
            'totalPendapatanPenjualan',
            'totalSaldoNasabah',
            'trenLabels',
            'trenData',
            'komposisiLabels',
            'komposisiData',
            'setoranList',
            'grandTotalBerat',
            'grandTotalNilai'
        ));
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

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Kirim notifikasi email perubahan password
        Mail::to($user->email)->send(new PasswordChangedNotification($user));

        return redirect()->route('admin.profil')->with('status', 'Password berhasil diperbarui.');
    }
}
