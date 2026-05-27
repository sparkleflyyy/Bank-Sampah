<?php

namespace App\Http\Controllers;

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
