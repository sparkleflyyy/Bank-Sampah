<x-superadmin-layout>
    <x-slot name="header">Kelola Cabang</x-slot>

    <div x-data="{ showSlideOver: false }">

    {{-- HEADER BAR --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" placeholder="Cari cabang..." class="pl-9 pr-4 py-2 bg-white border border-app-border rounded-btn text-sm w-56 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
        </div>
        <button @click="showSlideOver = true" class="px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Cabang
        </button>
    </div>

    {{-- METRIC CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-primary-dark rounded-xl p-5 text-white">
            <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-1">Total Cabang Aktif</p>
            <span class="text-4xl font-bold">24</span>
            <div class="flex items-center gap-1 mt-2">
                <span class="px-2 py-0.5 rounded-full bg-green-400/20 text-green-300 text-[10px] font-bold">+2 Bulan Ini</span>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between mb-1">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Volume Sampah Kolektif</p>
                <span class="text-xs font-semibold text-primary">Target 85%</span>
            </div>
            <span class="text-3xl font-bold text-text-main">12.450</span>
            <span class="text-sm text-text-muted ml-1">Kilogram</span>
            <div class="w-full bg-tertiary rounded-full h-2 mt-3">
                <div class="bg-primary h-2 rounded-full" style="width: 72%"></div>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <select class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
            <option>Semua Kota</option><option>Bandung</option><option>Jakarta</option><option>Surabaya</option>
        </select>
        <select class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
            <option>Semua Status</option><option>Aktif</option><option>Non-Aktif</option>
        </select>
        <span class="ml-auto text-xs text-text-muted">Menampilkan 1-10 dari 24 Cabang</span>
    </div>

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
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Volume (Kg)</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @php
                        $cabangData = [
                            ['init'=>'BC','name'=>'Bandung Central','id'=>'CAB-001','addr'=>'Jl. Merdeka No. 12, S...','admin'=>'Andi Wijaya','color'=>'bg-primary','nasabah'=>'1,240','vol'=>'3,450.5','status'=>'Aktif'],
                            ['init'=>'JK','name'=>'Jakarta Kemang','id'=>'CAB-002','addr'=>'Jl. Kemang Raya No...','admin'=>'Siti Aminah','color'=>'bg-amber-500','nasabah'=>'892','vol'=>'2,710.0','status'=>'Aktif'],
                            ['init'=>'ST','name'=>'Surabaya Timur','id'=>'CAB-003','addr'=>'Kawasan Industri Ru...','admin'=>'Budi Santoso','color'=>'bg-blue-500','nasabah'=>'430','vol'=>'0.0','status'=>'Non-Aktif'],
                        ];
                    @endphp
                    @foreach($cabangData as $i => $c)
                    <tr class="hover:bg-neutral transition {{ $i % 2 !== 0 ? 'bg-neutral' : '' }}">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg {{ $c['color'] }} flex items-center justify-center text-white text-xs font-bold">{{ $c['init'] }}</div>
                                <div>
                                    <p class="font-semibold text-text-main">{{ $c['name'] }}</p>
                                    <p class="text-[10px] text-text-muted">ID: {{ $c['id'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub text-xs max-w-[160px] truncate">{{ $c['addr'] }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full {{ $c['color'] }} flex items-center justify-center text-white text-[9px] font-bold">{{ substr($c['admin'], 0, 1) }}</div>
                                <span class="text-text-main font-medium text-xs">{{ $c['admin'] }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ $c['nasabah'] }}</td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ $c['vol'] }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if($c['status'] === 'Aktif')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Aktif</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-600">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-primary" title="Lihat"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                                <button class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-amber-600" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                                <button class="p-1.5 rounded-lg hover:bg-red-50 transition text-text-muted hover:text-red-600" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- PAGINATION --}}
        <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
            <p class="text-xs text-text-muted">Menampilkan 1-3 dari 24 cabang</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-primary text-white">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">3</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
    </div>

    {{-- SLIDE-OVER: Tambah Cabang --}}
    <div x-show="showSlideOver" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showSlideOver=false" class="absolute inset-0 bg-black/40"></div>
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative w-full max-w-md bg-white shadow-2xl flex flex-col">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-app-border">
                <div>
                    <h2 class="text-lg font-bold text-text-main">Tambah Cabang Baru</h2>
                    <p class="text-xs text-text-muted mt-0.5">Lengkapi informasi untuk membuka unit cabang baru.</p>
                </div>
                <button @click="showSlideOver=false" class="p-1.5 rounded-lg hover:bg-neutral transition"><svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            {{-- Form --}}
            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
                {{-- Info Cabang --}}
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Informasi Cabang</p>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Cabang</label>
                    <input type="text" placeholder="Contoh: Bandung Utara" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Kota Operasional</label>
                    <select class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Pilih Kota</option><option>Bandung</option><option>Jakarta</option><option>Surabaya</option><option>Semarang</option><option>Yogyakarta</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Alamat Lengkap</label>
                    <textarea rows="3" placeholder="Masukkan alamat lengkap unit..." class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Latitude</label>
                        <input type="number" step="0.0000001" placeholder="-6.8940000" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Longitude</label>
                        <input type="number" step="0.0000001" placeholder="107.6100000" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                </div>
                <p class="text-[10px] text-text-muted -mt-3">Dapatkan koordinat dari Google Maps (klik kanan → "What's here?")</p>

                {{-- Divider --}}
                <div class="border-t border-app-border pt-5">
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-4">Akun Admin Cabang</p>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Admin</label>
                            <input type="text" placeholder="Nama lengkap admin" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Email Admin</label>
                            <input type="email" placeholder="admin@banksampah.com" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Password</label>
                            <input type="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-main mb-1.5">Konfirmasi Password</label>
                            <input type="password" placeholder="Ulangi password" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-app-border space-y-2">
                <button class="w-full px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Simpan Cabang</button>
                <button @click="showSlideOver=false" class="w-full px-4 py-2.5 text-sm font-semibold text-text-sub hover:text-text-main transition">Batal</button>
            </div>
        </div>
    </div>

    </div>
</x-superadmin-layout>
