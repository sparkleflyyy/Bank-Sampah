<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Sampah;
use App\Models\TransaksiSetoran;
use App\Models\PesananMarketplace;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use App\Mail\PasswordChangedNotification;

class DashboardController extends Controller
{
    
    public function index()
    {
        $totalCabangAktif = Cabang::where('status', 'aktif')->count();
        $totalNasabah     = User::where('role', 'nasabah')->count();
        $totalSampahKg    = TransaksiSetoran::where('status', 'diverifikasi')->sum('berat');
        $totalTransaksiRp = PesananMarketplace::where('status', 'selesai')->sum('total_harga');

        $trenSetoran = [];
        $trenLabels  = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $trenLabels[] = $bulan->translatedFormat('M');
            $trenSetoran[] = (float) TransaksiSetoran::where('status', 'diverifikasi')
                ->whereYear('tanggal_setoran', $bulan->year)
                ->whereMonth('tanggal_setoran', $bulan->month)
                ->sum('berat');
        }

        $komposisiSampah = TransaksiSetoran::where('transaksi_setoran.status', 'diverifikasi')
            ->join('sampah', 'transaksi_setoran.sampah_id', '=', 'sampah.id')
            ->select('sampah.jenis_sampah', DB::raw('SUM(transaksi_setoran.berat) as total_berat'))
            ->groupBy('sampah.jenis_sampah')
            ->orderByDesc('total_berat')
            ->get();

        $komposisiLabels = $komposisiSampah->pluck('jenis_sampah')->toArray();
        $komposisiData   = $komposisiSampah->pluck('total_berat')->map(fn($v) => (float) $v)->toArray();

        $topCabang = Cabang::where('cabang.status', 'aktif')
            ->leftJoin('transaksi_setoran', function ($join) {
                $join->on('cabang.id', '=', 'transaksi_setoran.cabang_id')
                     ->where('transaksi_setoran.status', 'diverifikasi');
            })
            ->select('cabang.id', 'cabang.nama_cabang', DB::raw('COALESCE(SUM(transaksi_setoran.berat), 0) as total_kg'))
            ->groupBy('cabang.id', 'cabang.nama_cabang')
            ->orderByDesc('total_kg')
            ->limit(5)
            ->get();

        $maxKg = $topCabang->max('total_kg') ?: 1;

        $aktivitas = TransaksiSetoran::with(['user', 'cabang', 'sampah'])
            ->latest('tanggal_setoran')
            ->limit(5)
            ->get();

        $cabangMap = Cabang::where('status', 'aktif')
            ->select('id', 'nama_cabang', 'alamat', 'latitude', 'longitude')
            ->get();

        return view('superadmin.dashboard', compact(
            'totalCabangAktif', 'totalNasabah', 'totalSampahKg', 'totalTransaksiRp',
            'trenLabels', 'trenSetoran', 'komposisiLabels', 'komposisiData',
            'topCabang', 'maxKg', 'aktivitas', 'cabangMap'
        ));
    }

    public function cabang()
    {
        return view('superadmin.cabang.cabang');
    }

    public function akun(Request $request)
    {
        $query = User::with('cabang')->whereIn('role', ['nasabah', 'admin_cabang']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'semua') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $cabangList = Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get();

        $totalNasabah  = User::where('role', 'nasabah')->count();
        $totalAdmin    = User::where('role', 'admin_cabang')->count();
        $totalAktif    = User::whereIn('role', ['nasabah', 'admin_cabang'])->where('status', 'aktif')->count();
        $totalNonaktif = User::whereIn('role', ['nasabah', 'admin_cabang'])->where('status', 'nonaktif')->count();

        return view('superadmin.akun.akun', compact(
            'users', 'cabangList', 'totalNasabah', 'totalAdmin', 'totalAktif', 'totalNonaktif'
        ));
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa mengubah status akun Anda sendiri.');
        }

        $user->update([
            'status' => $user->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        $statusText = $user->status === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}!");
    }

    public function assignCabang(Request $request, User $user)
    {
        $request->validate([
            'cabang_id' => ['nullable', 'exists:cabang,id'],
        ]);

        $user->update([
            'cabang_id' => $request->cabang_id,
        ]);

        $cabangName = $request->cabang_id
            ? Cabang::find($request->cabang_id)->nama_cabang
            : 'Tidak Ada';

        return back()->with('success', "Cabang {$user->name} diubah ke: {$cabangName}!");
    }

    /**
     * Update email Admin Cabang.
     */
    public function updateEmail(Request $request, User $user)
    {
        if ($user->role !== 'admin_cabang') {
            return back()->with('error', 'Fitur ini hanya tersedia untuk Admin Cabang.');
        }

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $oldEmail = $user->email;
        $user->update(['email' => $request->email]);

        return back()->with('success', "Email {$user->name} berhasil diubah dari {$oldEmail} ke {$request->email}!");
    }

    public function laporan(Request $request)
    {
        $cabangList = Cabang::orderBy('nama_cabang')->get();
        $cabangId = $request->input('cabang_id');
        $periode  = $request->input('periode', 'bulan_ini');

        $tanggalAkhir = Carbon::now();
        $tanggalAwal  = match ($periode) {
            '3_bulan' => Carbon::now()->subMonths(3)->startOfMonth(),
            '6_bulan' => Carbon::now()->subMonths(6)->startOfMonth(),
            '1_tahun' => Carbon::now()->subYear()->startOfMonth(),
            default   => Carbon::now()->startOfMonth(),
        };

        $queryRekap = TransaksiSetoran::query()
            ->join('sampah', 'transaksi_setoran.sampah_id', '=', 'sampah.id')
            ->join('cabang', 'transaksi_setoran.cabang_id', '=', 'cabang.id')
            ->select(
                'cabang.nama_cabang', 'sampah.jenis_sampah',
                DB::raw('SUM(transaksi_setoran.berat) as total_volume'),
                DB::raw('SUM(transaksi_setoran.total_nilai) as total_nilai'),
                DB::raw('MAX(transaksi_setoran.tanggal_setoran) as terakhir_setoran')
            )
            ->whereBetween('transaksi_setoran.tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->where('transaksi_setoran.status', 'diverifikasi');

        if ($cabangId) {
            $queryRekap->where('transaksi_setoran.cabang_id', $cabangId);
        }

        $rekapData = $queryRekap
            ->groupBy('cabang.nama_cabang', 'sampah.jenis_sampah')
            ->orderBy('cabang.nama_cabang')
            ->paginate(10)
            ->withQueryString();

        $queryTotal = TransaksiSetoran::query()
            ->whereBetween('tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->where('status', 'diverifikasi');

        if ($cabangId) {
            $queryTotal->where('cabang_id', $cabangId);
        }

        $grandTotalVolume = (float) $queryTotal->sum('berat');
        $grandTotalNilai  = (float) $queryTotal->sum('total_nilai');

        $chartCabangQuery = TransaksiSetoran::query()
            ->join('cabang', 'transaksi_setoran.cabang_id', '=', 'cabang.id')
            ->select('cabang.nama_cabang', DB::raw('SUM(transaksi_setoran.berat) as total_kg'))
            ->whereBetween('transaksi_setoran.tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->where('transaksi_setoran.status', 'diverifikasi')
            ->groupBy('cabang.nama_cabang')
            ->orderByDesc('total_kg');

        if ($cabangId) {
            $chartCabangQuery->where('transaksi_setoran.cabang_id', $cabangId);
        }

        $chartCabang = $chartCabangQuery->get();
        $chartCabangLabels = $chartCabang->pluck('nama_cabang')->toArray();
        $chartCabangData   = $chartCabang->pluck('total_kg')->map(fn($v) => (float) $v)->toArray();

        $chartKompoQuery = TransaksiSetoran::query()
            ->join('sampah', 'transaksi_setoran.sampah_id', '=', 'sampah.id')
            ->select('sampah.jenis_sampah', DB::raw('SUM(transaksi_setoran.berat) as total_kg'))
            ->whereBetween('transaksi_setoran.tanggal_setoran', [$tanggalAwal, $tanggalAkhir])
            ->where('transaksi_setoran.status', 'diverifikasi')
            ->groupBy('sampah.jenis_sampah')
            ->orderByDesc('total_kg');

        if ($cabangId) {
            $chartKompoQuery->where('transaksi_setoran.cabang_id', $cabangId);
        }

        $chartKompo = $chartKompoQuery->get();
        $chartKompoLabels = $chartKompo->pluck('jenis_sampah')->toArray();
        $chartKompoData   = $chartKompo->pluck('total_kg')->map(fn($v) => (float) $v)->toArray();

        return view('superadmin.laporan.laporan', compact(
            'cabangList', 'cabangId', 'periode', 'rekapData',
            'grandTotalVolume', 'grandTotalNilai',
            'chartCabangLabels', 'chartCabangData',
            'chartKompoLabels', 'chartKompoData'
        ));
    }

    public function profile()
    {
        return view('superadmin.profile.profile');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($validated);

        return back()->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Kirim notifikasi email perubahan password
        Mail::to($user->email)->send(new PasswordChangedNotification($user));

        return back()->with('status', 'password-updated');
    }
}
