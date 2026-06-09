<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CabangController extends Controller
{
    /**
     * Tampilkan halaman kelola cabang dengan data dari DB.
     */
    public function index(Request $request)
    {
        $query = Cabang::withCount([
            'users as nasabah_count' => function ($q) {
                $q->where('role', 'nasabah');
            },
        ])->with(['users' => function ($q) {
            $q->where('role', 'admin_cabang')->select('id', 'name', 'cabang_id');
        }]);

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('nama_cabang', 'like', '%' . $request->search . '%');
        }

        // Filter kota
        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cabangList = $query->latest()->paginate(10)->withQueryString();

        // Data untuk metric cards
        $totalCabangAktif = Cabang::where('status', 'aktif')->count();

        // Daftar kota untuk dropdown filter
        $kotaList = Cabang::select('kota')->distinct()->orderBy('kota')->pluck('kota');

        return view('superadmin.cabang.cabang', compact(
            'cabangList',
            'totalCabangAktif',
            'kotaList'
        ));
    }

    /**
     * Simpan cabang baru + buat akun admin cabang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_cabang'    => ['required', 'string', 'max:255'],
            'kota'           => ['required', 'string', 'max:255'],
            'alamat'         => ['required', 'string'],
            'latitude'       => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'      => ['nullable', 'numeric', 'between:-180,180'],
            'admin_name'     => ['required', 'string', 'max:255'],
            'admin_email'    => ['required', 'email', 'unique:users,email'],
            'admin_password' => ['required', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request) {
            // Buat cabang
            $cabang = Cabang::create([
                'nama_cabang' => $request->nama_cabang,
                'kota'        => $request->kota,
                'alamat'      => $request->alamat,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'status'      => 'aktif',
            ]);

            // Buat akun admin cabang
            User::create([
                'name'      => $request->admin_name,
                'email'     => $request->admin_email,
                'password'  => Hash::make($request->admin_password),
                'role'      => 'admin_cabang',
                'cabang_id' => $cabang->id,
                'status'    => 'aktif',
            ]);
        });

        return redirect()->route('superadmin.cabang')
            ->with('success', 'Cabang baru berhasil ditambahkan!');
    }

    /**
     * Toggle status cabang (aktif/nonaktif).
     */
    public function toggleStatus(Cabang $cabang)
    {
        $cabang->update([
            'status' => $cabang->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        $statusText = $cabang->status === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('superadmin.cabang')
            ->with('success', "Cabang {$cabang->nama_cabang} berhasil {$statusText}!");
    }

    /**
     * Hapus cabang (beserta admin cabang-nya).
     */
    public function destroy(Cabang $cabang)
    {
        $nama = $cabang->nama_cabang;
        $cabang->delete();

        return redirect()->route('superadmin.cabang')
            ->with('success', "Cabang {$nama} berhasil dihapus!");
    }
}
