<<<<<<< Updated upstream
<!-- SuperAdmin Akun -->
@extends('layouts.app')
=======
<x-superadmin-layout>
    <x-slot name="header">Kelola Akun Pengguna</x-slot>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- METRIC CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-app-border p-4">
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Nasabah</p>
            <p class="text-2xl font-bold text-text-main mt-1">{{ $totalNasabah }}</p>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-4">
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Admin Cabang</p>
            <p class="text-2xl font-bold text-text-main mt-1">{{ $totalAdmin }}</p>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-4">
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Akun Aktif</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $totalAktif }}</p>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-4">
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Akun Nonaktif</p>
            <p class="text-2xl font-bold text-red-500 mt-1">{{ $totalNonaktif }}</p>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div x-data="{
        selectedUser: null,
        selectUser(user) { this.selectedUser = user; }
    }">

    {{-- SEARCH & FILTER BAR --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <form method="GET" action="{{ route('superadmin.akun') }}" class="flex items-center gap-3">
            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                       class="pl-9 pr-4 py-2 bg-white border border-app-border rounded-btn text-sm w-64 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-btn hover:bg-primary-dark transition">Cari</button>
            @if(request('search'))
                <a href="{{ route('superadmin.akun', ['role' => request('role')]) }}" class="px-3 py-2 text-sm text-text-muted hover:text-text-main transition">Reset</a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Table --}}
        <div class="lg:col-span-2">
            {{-- TABS --}}
            <div class="flex items-center gap-1 mb-4 border-b border-app-border">
                <a href="{{ route('superadmin.akun', ['search' => request('search')]) }}"
                   class="px-4 py-2.5 text-sm border-b-2 transition {{ !request('role') || request('role') === 'semua' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main' }}">
                    Semua
                </a>
                <a href="{{ route('superadmin.akun', ['role' => 'nasabah', 'search' => request('search')]) }}"
                   class="px-4 py-2.5 text-sm border-b-2 transition {{ request('role') === 'nasabah' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main' }}">
                    Nasabah
                </a>
                <a href="{{ route('superadmin.akun', ['role' => 'admin_cabang', 'search' => request('search')]) }}"
                   class="px-4 py-2.5 text-sm border-b-2 transition {{ request('role') === 'admin_cabang' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main' }}">
                    Admin Cabang
                </a>
            </div>

            {{-- TABLE --}}
            <div class="bg-white rounded-xl border border-app-border">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-app-border">
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nama & Email</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Peran</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Cabang</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Bergabung</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-app-border">
                            @forelse($users as $u)
                            @php
                                $initials = collect(explode(' ', $u->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                $colors = ['bg-blue-500', 'bg-primary', 'bg-amber-500', 'bg-purple-500', 'bg-red-400', 'bg-teal-500'];
                                $color = $colors[$u->id % count($colors)];
                                $roleBadge = $u->role === 'admin_cabang'
                                    ? 'bg-tertiary text-primary'
                                    : 'bg-blue-100 text-blue-700';
                                $userData = json_encode([
                                    'id'       => $u->id,
                                    'name'     => $u->name,
                                    'email'    => $u->email,
                                    'phone'    => $u->phone ?? '-',
                                    'address'  => $u->address ?? '-',
                                    'role'     => $u->role === 'admin_cabang' ? 'Admin Cabang' : 'Nasabah',
                                    'roleRaw'  => $u->role,
                                    'cabang'   => $u->cabang?->nama_cabang ?? 'Belum ditugaskan',
                                    'cabangId' => $u->cabang_id,
                                    'status'   => $u->status ?? 'aktif',
                                    'initials' => $initials,
                                    'color'    => $color,
                                    'joinDate' => $u->created_at->translatedFormat('d M Y'),
                                ]);
                            @endphp
                            <tr @click="selectUser({{ $userData }})"
                                :class="selectedUser?.id === {{ $u->id }} ? 'bg-tertiary' : 'hover:bg-neutral'"
                                class="cursor-pointer transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full {{ $color }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ $initials }}</div>
                                        <div>
                                            <p class="font-semibold text-text-main text-xs">{{ $u->name }}</p>
                                            <p class="text-[10px] text-text-muted">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $roleBadge }}">
                                        {{ $u->role === 'admin_cabang' ? 'ADMIN CABANG' : 'NASABAH' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-text-sub">{{ $u->cabang?->nama_cabang ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-xs text-text-sub">{{ $u->created_at->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if(($u->status ?? 'aktif') === 'aktif')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-green-600"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif</span>
                                    @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-text-muted"><span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <button @click.stop="selectUser({{ $userData }})" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-text-main">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-text-muted text-sm">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    Tidak ada pengguna ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($users->hasPages())
                <div class="px-5 py-3 border-t border-app-border">
                    {{ $users->links() }}
                </div>
                @else
                <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
                    <p class="text-xs text-text-muted">Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna</p>
                </div>
                @endif
            </div>
        </div>

        {{-- RIGHT: Detail Panel --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-app-border p-5 sticky top-20">

                {{-- Empty State --}}
                <div x-show="!selectedUser" class="text-center py-10">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    <p class="text-sm text-text-muted">Klik salah satu pengguna<br>untuk melihat detail.</p>
                </div>

                {{-- User Detail --}}
                <div x-show="selectedUser" x-cloak>
                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-sm font-bold text-text-main">Detail Pengguna</h3>
                    </div>

                    {{-- Profile Avatar --}}
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3"
                             :class="selectedUser?.color">
                            <span x-text="selectedUser?.initials"></span>
                        </div>
                        <p class="font-bold text-text-main" x-text="selectedUser?.name"></p>
                        <p class="text-xs text-text-muted mt-0.5">
                            <span x-text="selectedUser?.role"></span> •
                            <span x-text="selectedUser?.cabang"></span>
                        </p>
                    </div>

                    {{-- Email Update (hanya untuk Admin Cabang) --}}
                    <div x-show="selectedUser?.roleRaw === 'admin_cabang'" x-data="{ editEmail: false }" class="mt-4">
                        <button @click="editEmail = !editEmail"
                                class="w-full px-3 py-2 text-xs font-semibold rounded-btn transition flex items-center justify-center gap-1.5"
                                :class="editEmail ? 'bg-primary text-white' : 'bg-tertiary text-primary hover:bg-primary/20'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <span x-text="editEmail ? 'Batal' : 'Ubah Email'"></span>
                        </button>
                        <div x-show="editEmail" x-transition class="mt-3 p-3 bg-tertiary rounded-lg border border-primary/20">
                            <form :action="'/superadmin/akun/' + selectedUser?.id + '/update-email'" method="POST">
                                @csrf
                                @method('PATCH')
                                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Email Baru</label>
                                <input type="email" name="email" required
                                       :placeholder="selectedUser?.email"
                                       class="w-full px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary"/>
                                <button type="submit" class="w-full mt-2 px-3 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Simpan Email</button>
                            </form>
                        </div>
                    </div>

                    {{-- Cabang Assignment --}}
                    {{-- Cabang Assignment (hanya untuk Nasabah) --}}
                    <div x-show="selectedUser?.roleRaw === 'nasabah'" x-data="{ editCabang: false }" class="mt-4">
                        <button @click="editCabang = !editCabang"
                                class="w-full px-3 py-2 text-xs font-semibold rounded-btn transition flex items-center justify-center gap-1.5"
                                :class="editCabang ? 'bg-primary text-white' : 'bg-tertiary text-primary hover:bg-primary/20'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                            <span x-text="editCabang ? 'Batal' : 'Ubah Cabang'"></span>
                        </button>
                        <div x-show="editCabang" x-transition class="mt-3 p-3 bg-tertiary rounded-lg border border-primary/20">
                            <form :action="'/superadmin/akun/' + selectedUser?.id + '/assign-cabang'" method="POST">
                                @csrf
                                @method('PATCH')
                                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Cabang Terdaftar</label>
                                <select name="cabang_id" class="w-full px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="">— Belum Punya Cabang —</option>
                                    @foreach($cabangList as $cab)
                                        <option value="{{ $cab->id }}">{{ $cab->nama_cabang }} ({{ $cab->kota }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full mt-2 px-3 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>

                    {{-- Informasi Kontak --}}
                    <div class="mt-5 pt-5 border-t border-app-border">
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Kontak</p>
                        <div class="space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-text-muted flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                <span class="text-xs text-text-main" x-text="selectedUser?.email"></span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-text-muted flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                <span class="text-xs text-text-main" x-text="selectedUser?.phone"></span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-text-muted flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <span class="text-xs text-text-main" x-text="selectedUser?.address"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Info Bergabung --}}
                    <div class="mt-5 bg-primary-dark rounded-xl p-4 text-white">
                        <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-3">Info Akun</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-sm font-bold" x-text="selectedUser?.role"></p>
                                <p class="text-[10px] text-white/60 uppercase">Peran</p>
                            </div>
                            <div>
                                <p class="text-sm font-bold" x-text="selectedUser?.joinDate"></p>
                                <p class="text-[10px] text-white/60 uppercase">Bergabung</p>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-5 pt-4 border-t border-app-border">
                        <form :action="'/superadmin/akun/' + selectedUser?.id + '/toggle'" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">
                            @csrf
                            @method('PATCH')
                            <template x-if="selectedUser?.status === 'aktif'">
                                <button type="submit" class="w-full px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold rounded-btn transition">
                                    Bekukan Akun
                                </button>
                            </template>
                            <template x-if="selectedUser?.status !== 'aktif'">
                                <button type="submit" class="w-full px-4 py-2.5 bg-green-50 hover:bg-green-100 text-green-600 text-sm font-semibold rounded-btn transition">
                                    Aktifkan Akun
                                </button>
                            </template>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    </div>
</x-superadmin-layout>
>>>>>>> Stashed changes
