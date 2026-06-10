<x-superadmin-layout>
    <x-slot name="header">Kelola Cabang</x-slot>

    <div x-data="{ showSlideOver: false }">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        <p class="font-semibold mb-1">Terjadi kesalahan:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- HEADER BAR --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <form method="GET" action="{{ route('superadmin.cabang') }}" class="relative">
            {{-- Pertahankan filter saat search --}}
            @if(request('kota'))<input type="hidden" name="kota" value="{{ request('kota') }}">@endif
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari cabang..." class="pl-9 pr-4 py-2 bg-white border border-app-border rounded-btn text-sm w-56 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
        </form>
        <button @click="showSlideOver = true" class="px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Cabang
        </button>
    </div>

    {{-- METRIC CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-primary-dark rounded-xl p-5 text-white">
            <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-1">Total Cabang Aktif</p>
            <span class="text-4xl font-bold">{{ $totalCabangAktif }}</span>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1">Total Semua Cabang</p>
            <span class="text-3xl font-bold text-text-main">{{ $cabangList->total() }}</span>
            <span class="text-sm text-text-muted ml-1">Cabang</span>
        </div>
    </div>

    {{-- FILTERS --}}
    <form method="GET" action="{{ route('superadmin.cabang') }}" class="flex flex-wrap items-center gap-3 mb-4">
        @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
        <select name="kota" onchange="this.form.submit()" class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
            <option value="">Semua Kota</option>
            @foreach($kotaList as $kota)
                <option value="{{ $kota }}" {{ request('kota') === $kota ? 'selected' : '' }}>{{ $kota }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
        </select>
        <span class="ml-auto text-xs text-text-muted">Menampilkan {{ $cabangList->firstItem() ?? 0 }}-{{ $cabangList->lastItem() ?? 0 }} dari {{ $cabangList->total() }} Cabang</span>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Cabang</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Alamat</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Admin Pengelola</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nasabah</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @forelse($cabangList as $i => $cabang)
                    @php
                        $admin = $cabang->users->first();
                        $colors = ['bg-primary', 'bg-amber-500', 'bg-blue-500', 'bg-purple-500', 'bg-rose-500', 'bg-teal-500'];
                        $color = $colors[$cabang->id % count($colors)];
                        $initials = collect(explode(' ', $cabang->nama_cabang))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                    @endphp
                    <tr class="hover:bg-neutral transition {{ $i % 2 !== 0 ? 'bg-neutral' : '' }}">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg {{ $color }} flex items-center justify-center text-white text-xs font-bold">{{ $initials }}</div>
                                <div>
                                    <p class="font-semibold text-text-main">{{ $cabang->nama_cabang }}</p>
                                    <p class="text-[10px] text-text-muted">{{ $cabang->kota }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub text-xs max-w-[200px] truncate" title="{{ $cabang->alamat }}">{{ Str::limit($cabang->alamat, 35) }}</td>
                        <td class="px-5 py-3.5">
                            @if($admin)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full {{ $color }} flex items-center justify-center text-white text-[9px] font-bold">{{ strtoupper(substr($admin->name, 0, 1)) }}</div>
                                <span class="text-text-main font-medium text-xs">{{ $admin->name }}</span>
                            </div>
                            @else
                            <span class="text-text-muted text-xs italic">Belum ada admin</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ number_format($cabang->nasabah_count) }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if($cabang->status === 'aktif')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Aktif</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-600">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1">
                                {{-- Toggle Status --}}
                                <form method="POST" action="{{ route('superadmin.cabang.toggle', $cabang) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted {{ $cabang->status === 'aktif' ? 'hover:text-amber-600' : 'hover:text-green-600' }}" title="{{ $cabang->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($cabang->status === 'aktif')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @endif
                                    </button>
                                </form>
                                {{-- Hapus --}}
                                <form method="POST" action="{{ route('superadmin.cabang.destroy', $cabang) }}" onsubmit="return confirm('Yakin ingin menghapus cabang {{ $cabang->nama_cabang }}? Semua data terkait akan ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 transition text-text-muted hover:text-red-600" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-text-muted">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
                            <p class="font-semibold">Belum ada cabang</p>
                            <p class="text-xs mt-1">Klik "Tambah Cabang" untuk menambahkan cabang pertama.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- PAGINATION --}}
        @if($cabangList->hasPages())
        <div class="px-5 py-3 border-t border-app-border">
            {{ $cabangList->links() }}
        </div>
        @endif
    </div>

    {{-- SLIDE-OVER: Tambah Cabang --}}
    <div x-show="showSlideOver" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showSlideOver=false" class="absolute inset-0 bg-black/40"></div>
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative w-full max-w-md h-full bg-white shadow-2xl flex flex-col">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-app-border">
                <div>
                    <h2 class="text-lg font-bold text-text-main">Tambah Cabang Baru</h2>
                    <p class="text-xs text-text-muted mt-0.5">Lengkapi informasi untuk membuka unit cabang baru.</p>
                </div>
                <button @click="showSlideOver=false" class="p-1.5 rounded-lg hover:bg-neutral transition"><svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            {{-- Form --}}
            <form method="POST" action="{{ route('superadmin.cabang.store') }}" class="flex-1 flex flex-col min-h-0 overflow-hidden">
                @csrf
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
                    {{-- Info Cabang --}}
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Informasi Cabang</p>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Cabang</label>
                        <input type="text" name="nama_cabang" value="{{ old('nama_cabang') }}" placeholder="Contoh: Bandung Utara" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Kota Operasional</label>
                        <input type="text" name="kota" value="{{ old('kota') }}" placeholder="Contoh: Bandung" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Alamat Lengkap</label>
                        <textarea rows="3" name="alamat" placeholder="Masukkan alamat lengkap unit..." required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Latitude</label>
                            <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" placeholder="-6.8940000" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Longitude</label>
                            <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" placeholder="107.6100000" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                    </div>
                    <p class="text-[10px] text-text-muted -mt-3">Dapatkan koordinat dari Google Maps (klik kanan → "What's here?")</p>

                    {{-- Divider --}}
                    <div class="border-t border-app-border pt-5">
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-4">Akun Admin Cabang</p>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Admin</label>
                                <input type="text" name="admin_name" value="{{ old('admin_name') }}" placeholder="Nama lengkap admin" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-text-main mb-1.5">Email Admin</label>
                                <input type="email" name="admin_email" value="{{ old('admin_email') }}" placeholder="admin@banksampah.com" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-text-main mb-1.5">Password</label>
                                <input type="password" name="admin_password" placeholder="Minimal 8 karakter" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-text-main mb-1.5">Konfirmasi Password</label>
                                <input type="password" name="admin_password_confirmation" placeholder="Ulangi password" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-app-border space-y-2">
                    <button type="submit" class="w-full px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Simpan Cabang</button>
                    <button type="button" @click="showSlideOver=false" class="w-full px-4 py-2.5 text-sm font-semibold text-text-sub hover:text-text-main transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    </div>
</x-superadmin-layout>
