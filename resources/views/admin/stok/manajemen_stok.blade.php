<x-admin-layout>
    <x-slot name="header">Manajemen Stok Sampah</x-slot>

    <div x-data="{ showSlideOver: false, showUpdateModal: false, updateSampah: {} }">

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        {{ session('error') }}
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

    {{-- ===== HEADER BAR ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-lg font-bold text-text-main">Inventaris Sampah</h2>
            <p class="text-xs text-text-muted mt-0.5">Pantau dan kelola ketersediaan material di gudang cabang</p>
        </div>
        <button @click="showSlideOver = true" class="px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Kategori
        </button>
    </div>

    {{-- ===== METRIC CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        {{-- Card 1: Total Jenis --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-2">Total Jenis</p>
                    <span class="text-3xl font-bold text-text-main">{{ $totalJenis }}</span>
                    <p class="text-xs text-text-muted mt-2">Kategori sampah terdaftar</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>
        {{-- Card 2: Total Stok --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-2">Total Stok</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-bold text-text-main">{{ number_format($totalStok, 1) }}</span>
                        <span class="text-sm text-text-sub">kg</span>
                    </div>
                    <p class="text-xs text-text-muted mt-2">Akumulasi semua kategori</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </div>
            </div>
        </div>
        {{-- Card 3: Stok Hampir Habis --}}
        <div class="bg-red-50 rounded-xl border border-red-200 p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold text-red-600 tracking-wider uppercase mb-2">Stok Hampir Habis</p>
                    <span class="text-3xl font-bold text-red-700">{{ $stokHampirHabis }}</span>
                    <p class="text-xs text-red-500 mt-2">Stok di bawah 5 kg</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SEARCH & FILTER ===== --}}
    <form method="GET" action="{{ route('admin.stok') }}" class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sampah..." class="pl-9 pr-4 py-2 bg-white border border-app-border rounded-btn text-sm w-56 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
        </div>
        <select name="jenis_sampah" onchange="this.form.submit()" class="px-3 py-2 pr-8 border border-app-border rounded-btn text-sm bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-primary" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2712%27 height=%2712%27 viewBox=%270 0 12 12%27%3E%3Cpath fill=%27%238A8A7A%27 d=%27M6 8L1 3h10z%27/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 0.5rem center;">
            <option value="">Semua Jenis</option>
            <option value="plastik" {{ request('jenis_sampah') === 'plastik' ? 'selected' : '' }}>Plastik</option>
            <option value="kertas" {{ request('jenis_sampah') === 'kertas' ? 'selected' : '' }}>Kertas</option>
            <option value="logam" {{ request('jenis_sampah') === 'logam' ? 'selected' : '' }}>Logam</option>
            <option value="kaca" {{ request('jenis_sampah') === 'kaca' ? 'selected' : '' }}>Kaca</option>
        </select>
        <span class="ml-auto text-xs text-text-muted">Menampilkan {{ $stokList->firstItem() ?? 0 }}-{{ $stokList->lastItem() ?? 0 }} dari {{ $stokList->total() }} jenis sampah</span>
    </form>

    {{-- ===== DAFTAR INVENTARIS SAMPAH ===== --}}
    <div class="bg-white rounded-xl border border-app-border mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nama Sampah</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Harga / Kg</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Stok</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Update Terakhir</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @forelse($stokList as $sampah)
                    @php
                        $jenisConfig = [
                            'plastik' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon_bg' => 'bg-tertiary', 'icon_text' => 'text-primary'],
                            'kertas'  => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'icon_bg' => 'bg-amber-50', 'icon_text' => 'text-amber-600'],
                            'logam'   => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon_bg' => 'bg-blue-50', 'icon_text' => 'text-blue-600'],
                            'kaca'    => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'icon_bg' => 'bg-purple-50', 'icon_text' => 'text-purple-600'],
                        ];
                        $cfg = $jenisConfig[$sampah->jenis_sampah] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon_bg' => 'bg-gray-50', 'icon_text' => 'text-gray-600'];
                    @endphp
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg {{ $cfg['icon_bg'] }} flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4.5 h-4.5 {{ $cfg['icon_text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-main">{{ $sampah->nama_sampah }}</p>
                                    <p class="text-[11px] text-text-muted">ID: {{ $sampah->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $cfg['bg'] }} {{ $cfg['text'] }}">{{ ucfirst($sampah->jenis_sampah) }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-semibold text-text-main">Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-text-main">{{ number_format($sampah->stok, 1) }}</span>
                                <span class="text-xs text-text-muted">kg</span>
                                @if($sampah->stok < 5)
                                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse" title="Stok hampir habis"></span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-text-main">{{ $sampah->updated_at->format('d M Y') }}</p>
                            <p class="text-[11px] text-text-muted">{{ $sampah->updated_at->format('H:i') }} WIB</p>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <button
                                @click="updateSampah = { id: {{ $sampah->id }}, nama: '{{ addslashes($sampah->nama_sampah) }}', stok: {{ $sampah->stok }}, harga: {{ $sampah->harga_per_kg }} }; showUpdateModal = true"
                                class="text-xs font-semibold text-primary hover:text-primary-dark transition">
                                Update Stok
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-text-muted">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <p class="font-semibold">Belum ada data stok</p>
                            <p class="text-xs mt-1">Klik "Tambah Kategori" untuk menambahkan kategori sampah pertama.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($stokList->hasPages())
        <div class="px-5 py-3 border-t border-app-border">
            {{ $stokList->links() }}
        </div>
        @endif
    </div>

    {{-- ===== SLIDE-OVER: Tambah Kategori Sampah ===== --}}
    <div x-show="showSlideOver" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showSlideOver=false" class="absolute inset-0 bg-black/40"></div>
        <div x-show="showSlideOver" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative w-full max-w-md h-full bg-white shadow-2xl flex flex-col">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-app-border">
                <div>
                    <h2 class="text-lg font-bold text-text-main">Tambah Kategori Sampah</h2>
                    <p class="text-xs text-text-muted mt-0.5">Tambahkan jenis sampah baru ke inventaris cabang.</p>
                </div>
                <button @click="showSlideOver=false" class="p-1.5 rounded-lg hover:bg-neutral transition"><svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            {{-- Form --}}
            <form method="POST" action="{{ route('admin.stok.store-category') }}" class="flex-1 flex flex-col min-h-0 overflow-hidden">
                @csrf
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Informasi Sampah</p>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Sampah</label>
                        <input type="text" name="nama_sampah" value="{{ old('nama_sampah') }}" placeholder="Contoh: Botol Plastik PET" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Jenis Sampah</label>
                        <select name="jenis_sampah" required class="w-full appearance-none bg-white border border-app-border rounded-btn px-3 py-2.5 text-sm pr-8 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                            <option value="">Pilih Jenis...</option>
                            <option value="plastik" {{ old('jenis_sampah') === 'plastik' ? 'selected' : '' }}>Plastik</option>
                            <option value="kertas" {{ old('jenis_sampah') === 'kertas' ? 'selected' : '' }}>Kertas</option>
                            <option value="logam" {{ old('jenis_sampah') === 'logam' ? 'selected' : '' }}>Logam</option>
                            <option value="kaca" {{ old('jenis_sampah') === 'kaca' ? 'selected' : '' }}>Kaca</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Harga per Kg (Rp)</label>
                        <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg') }}" placeholder="Contoh: 3500" min="0" step="100" required class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                </div>
                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-app-border space-y-2">
                    <button type="submit" class="w-full px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Simpan Kategori</button>
                    <button type="button" @click="showSlideOver=false" class="w-full px-4 py-2.5 text-sm font-semibold text-text-sub hover:text-text-main transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL: Update Stok Manual ===== --}}
    <div x-show="showUpdateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div x-show="showUpdateModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showUpdateModal=false" class="absolute inset-0 bg-black/40"></div>
        {{-- Modal Content --}}
        <div x-show="showUpdateModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-app-border">
                <div>
                    <h2 class="text-lg font-bold text-text-main">Update Stok Manual</h2>
                    <p class="text-xs text-text-muted mt-0.5">
                        <span x-text="updateSampah.nama"></span>
                        — Stok saat ini: <span class="font-semibold" x-text="updateSampah.stok"></span> kg
                    </p>
                    <p class="text-xs text-text-muted mt-0.5">
                        Harga saat ini: <span class="font-semibold text-primary" x-text="'Rp ' + Number(updateSampah.harga || 0).toLocaleString('id-ID')"></span> / kg
                    </p>
                </div>
                <button @click="showUpdateModal=false" class="p-1.5 rounded-lg hover:bg-neutral transition"><svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            {{-- Form --}}
            <form method="POST" :action="`{{ url('admin/stok') }}/${updateSampah.id}/update`" x-data="{ tipe: 'tambah', jumlah: '', errorMsg: '' }" @submit.prevent="
                errorMsg = '';
                if (parseFloat(jumlah) > 0 && tipe === 'kurang' && updateSampah.stok == 0) {
                    errorMsg = 'Stok anda 0, tidak dapat mengurangi stok karena stok tidak mencukupi.';
                    return;
                }
                if (parseFloat(jumlah) > 0 && tipe === 'kurang' && parseFloat(jumlah) > parseFloat(updateSampah.stok)) {
                    errorMsg = 'Jumlah pengurangan melebihi stok tersedia.';
                    return;
                }
                $el.submit();
            ">
                @csrf
                @method('PATCH')
                <div class="px-6 py-5 space-y-5">
                    {{-- Client-side error message --}}
                    <div x-show="errorMsg" x-transition class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        <span x-text="errorMsg"></span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Tipe Update</label>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe" value="tambah" x-model="tipe" @change="errorMsg = ''" class="w-4 h-4 text-primary border-app-border focus:ring-primary"/>
                                <span class="text-sm text-text-main font-medium">Tambah Stok</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe" value="kurang" x-model="tipe" @change="errorMsg = ''" class="w-4 h-4 text-red-600 border-app-border focus:ring-red-500"/>
                                <span class="text-sm text-text-main font-medium">Kurangi Stok</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Jumlah (Kg)</label>
                        <input type="number" name="jumlah" x-model="jumlah" step="0.1" min="0" placeholder="Masukkan jumlah (0 jika hanya ubah harga)..." required @input="errorMsg = ''" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Harga per Kg (Rp) <span class="text-text-muted font-normal">(kosongkan jika tidak berubah)</span></label>
                        <input type="number" name="harga_per_kg" :placeholder="'Harga saat ini: Rp ' + Number(updateSampah.harga || 0).toLocaleString('id-ID')" min="0" step="100" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-1.5">Catatan <span class="text-text-muted font-normal">(opsional)</span></label>
                        <textarea name="catatan" rows="3" placeholder="Contoh: Setoran dari nasabah harian..." class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none"></textarea>
                    </div>
                </div>
                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-app-border">
                    <button type="button" @click="showUpdateModal=false; errorMsg=''" class="px-4 py-2.5 text-sm font-semibold text-text-sub hover:text-text-main transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Konfirmasi Update</button>
                </div>
            </form>
        </div>
    </div>

    </div>
</x-admin-layout>
