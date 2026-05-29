<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Sampah;
use App\Models\TransaksiSetoran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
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
