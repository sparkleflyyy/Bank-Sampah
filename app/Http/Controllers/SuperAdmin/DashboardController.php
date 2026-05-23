<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        return view('superadmin.dashboard');
    }

    public function cabang()
    {
        return view('superadmin.cabang.cabang');
    }

    /**
     * Halaman kelola akun — data dinamis dari database.
     */
    public function akun(Request $request)
    {
        $query = User::with('cabang')
            ->whereIn('role', ['nasabah', 'admin_cabang']);

        // Filter pencarian nama / email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter tab role
        if ($request->filled('role') && $request->role !== 'semua') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Daftar cabang untuk dropdown assign
        $cabangList = Cabang::where('status', 'aktif')
            ->orderBy('nama_cabang')
            ->get();

        // Statistik ringkas
        $totalNasabah    = User::where('role', 'nasabah')->count();
        $totalAdmin      = User::where('role', 'admin_cabang')->count();
        $totalAktif      = User::whereIn('role', ['nasabah', 'admin_cabang'])->where('status', 'aktif')->count();
        $totalNonaktif   = User::whereIn('role', ['nasabah', 'admin_cabang'])->where('status', 'nonaktif')->count();

        return view('superadmin.akun.akun', compact(
            'users',
            'cabangList',
            'totalNasabah',
            'totalAdmin',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Toggle status user (aktif <-> nonaktif).
     */
    public function toggleUserStatus(User $user)
    {
        // Cegah Super Admin membekukan dirinya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa mengubah status akun Anda sendiri.');
        }

        $user->update([
            'status' => $user->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        $statusText = $user->status === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}!");
    }

    /**
     * Assign user ke cabang tertentu.
     */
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

    public function laporan()
    {
        return view('superadmin.laporan.laporan');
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

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
