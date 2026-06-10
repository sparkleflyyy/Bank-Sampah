<x-admin-layout>
    <x-slot name="header">Marketplace</x-slot>

    <div x-data="{
        showCreate: false,
        showEdit: false,
        editData: {},
        tab: 'tersedia',
        sampahList: @js($sampahList->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama_sampah, 'jenis' => $s->jenis_sampah, 'harga' => $s->harga_per_kg, 'stok' => floatval($s->stok)])),
        selectedSampahId: '',
        editSelectedSampahId: '',
        existingImages: [],
        get selectedSampah() { return this.sampahList.find(s => s.id == this.selectedSampahId); },
        get editSelectedSampah() { return this.sampahList.find(s => s.id == this.editSelectedSampahId); },
        get maxStok() { let s = this.selectedSampah; return s ? parseFloat(s.stok).toFixed(1) : '0.0'; },
        get editMaxStok() { let s = this.editSelectedSampah; return s ? parseFloat(s.stok).toFixed(1) : '0.0'; },
        get selectedJenis() { let s = this.selectedSampah; return s ? s.jenis : ''; },
        get editSelectedJenis() { let s = this.editSelectedSampah; return s ? s.jenis : ''; },
        openEdit(produk) {
            this.editData = produk;
            this.editSelectedSampahId = produk.sampah_id || '';
            this.existingImages = produk.gambar ? (Array.isArray(produk.gambar) ? [...produk.gambar] : [produk.gambar]) : [];
            this.showEdit = true;
        },
        removeExistingImage(index) {
            this.existingImages.splice(index, 1);
        }
    }">

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ===== PAGE HEADER ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-text-main">Listing Penjualan Sampah</h2>
            <p class="text-sm text-text-muted mt-1">Kelola stok sampah untuk dijual ke industri/pengepul</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-3 py-2 bg-tertiary rounded-lg border border-primary/20">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Stok Tersedia</p>
                <p class="text-lg font-bold text-primary">{{ number_format($totalStokMarketplace, 1, ',', '.') }} Kg</p>
            </div>
            <button @click="showCreate = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Buat Listing
            </button>
        </div>
    </div>

    {{-- ===== STATUS TABS ===== --}}
    <div class="flex gap-2 mb-6">
        <button @click="tab='tersedia'" :class="tab==='tersedia' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Aktif <span class="ml-1 text-xs opacity-70">({{ $countTersedia }})</span></button>
        <button @click="tab='proses'" :class="tab==='proses' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Proses <span class="ml-1 text-xs opacity-70">({{ $countProses }})</span></button>
        <button @click="tab='terjual'" :class="tab==='terjual' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Terjual <span class="ml-1 text-xs opacity-70">({{ $countTerjual }})</span></button>
        <button @click="tab='ditutup'" :class="tab==='ditutup' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Ditutup <span class="ml-1 text-xs opacity-70">({{ $countDitutup }})</span></button>
    </div>

    {{-- ===== LISTING CARDS ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($produkList as $produk)
            <div x-show="tab === '{{ $produk->status }}'" class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition group">
                <div class="relative h-44 bg-neutral overflow-hidden">
                    @php 
                        $images = is_array($produk->gambar) ? $produk->gambar : (is_string($produk->gambar) ? [$produk->gambar] : []);
                        $hasMultipleImages = count($images) > 1;
                    @endphp
                    <div class="absolute inset-0 w-full h-full group/carousel"
                         @if(count($images) > 0)
                         x-data="{ 
                            activeSlide: 0, 
                            images: @js($images),
                            next() { this.activeSlide = this.activeSlide === this.images.length - 1 ? 0 : this.activeSlide + 1; },
                            prev() { this.activeSlide = this.activeSlide === 0 ? this.images.length - 1 : this.activeSlide - 1; }
                         }"
                         @endif
                    >
                        @if(count($images) > 0)
                            <template x-for="(img, index) in images" :key="index">
                                <img x-show="activeSlide === index" 
                                     x-transition.opacity.duration.300ms
                                     :src="'/storage/' + img" 
                                     alt="{{ $produk->nama_produk }}" 
                                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </template>
                            
                            @if($hasMultipleImages)
                                {{-- Carousel Navigation --}}
                                <button @click.prevent.stop="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover/carousel:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button @click.prevent.stop="next()" class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover/carousel:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                
                                {{-- Indicators --}}
                                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1 z-10">
                                    <template x-for="(img, index) in images" :key="index">
                                        <button @click.prevent.stop="activeSlide = index" :class="activeSlide === index ? 'bg-white w-3' : 'bg-white/50 w-1.5 hover:bg-white/80'" class="h-1.5 rounded-full transition-all duration-300"></button>
                                    </template>
                                </div>
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-full text-[9px] font-bold bg-black/60 text-white flex items-center gap-1 shadow-sm z-10">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                                    <span x-text="(activeSlide + 1) + '/' + images.length"></span>
                                </span>
                            @endif
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-neutral">
                                <svg class="w-12 h-12 text-text-muted/30" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                            </div>
                        @endif
                    </div>
                    @php
                        $badgeClass = match($produk->status) { 'tersedia' => 'bg-green-100 text-green-700', 'proses' => 'bg-amber-100 text-amber-700', 'terjual' => 'bg-blue-100 text-blue-700', default => 'bg-gray-100 text-gray-600' };
                        $badgeLabel = match($produk->status) { 'tersedia' => 'Aktif', 'proses' => 'Proses', 'terjual' => 'Terjual', 'ditutup' => 'Ditutup', default => $produk->status };
                    @endphp
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $badgeClass }} shadow-sm">{{ $badgeLabel }}</span>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-text-main mb-0.5">{{ $produk->nama_produk }}</h4>
                    <p class="text-[11px] text-text-muted mb-3">{{ ucfirst($produk->jenis_sampah) }} • ID: #PM-{{ str_pad($produk->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <div class="flex items-baseline gap-1 mb-3">
                        <span class="text-2xl font-bold text-text-main">{{ number_format($produk->stok_tersedia, 1, ',', '.') }}</span>
                        <span class="text-sm text-text-sub">Kg</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 px-3 bg-neutral rounded-lg mb-3">
                        <span class="text-xs text-text-muted">Harga/Kg:</span>
                        <span class="text-sm font-bold text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    </div>
                    @if(in_array($produk->status, ['tersedia', 'proses']))
                        <div class="flex gap-2">
                            <button @click="openEdit(@js(['id' => $produk->id, 'nama_produk' => $produk->nama_produk, 'jenis_sampah' => $produk->jenis_sampah, 'harga' => $produk->harga, 'stok_tersedia' => $produk->stok_tersedia, 'deskripsi' => $produk->deskripsi, 'gambar' => $produk->gambar]))" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 border border-app-border rounded-btn text-xs font-semibold text-text-sub hover:bg-neutral transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                Edit
                            </button>
                            <form action="{{ route('admin.marketplace.close', $produk) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menutup listing ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-2 border border-red-200 rounded-btn text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    Tutup
                                </button>
                            </form>
                        </div>
                    @elseif($produk->status === 'terjual')
                        <div class="flex items-center justify-center gap-1.5 py-2 text-xs text-blue-600 font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Semua Stok Terjual
                        </div>
                    @else
                        <form action="{{ route('admin.marketplace.reopen', $produk) }}" method="POST" onsubmit="return confirm('Yakin ingin membuka kembali listing ini? Listing akan kembali aktif dan dapat dilihat oleh pembeli.')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-2 border border-primary rounded-btn text-xs font-semibold text-primary hover:bg-tertiary transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                                Buka Kembali
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-12 h-12 mx-auto text-text-muted/30 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-text-muted text-sm">Belum ada listing produk. Klik "Buat Listing" untuk memulai.</p>
            </div>
        @endforelse
    </div>

    {{-- ===== SLIDE-OVER: BUAT LISTING BARU ===== --}}
    <div x-show="showCreate" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto" @keydown.escape.window="showCreate = false" style="display:none;">
        <div class="p-6">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-base font-bold text-text-main">Buat Listing Baru</h3>
                <button @click="showCreate = false" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <p class="text-xs text-text-muted mb-6">Publikasikan stok sampah ke pembeli industri</p>

            <form action="{{ route('admin.marketplace.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @include('admin.listing._form', ['mode' => 'create'])
            </form>
        </div>
    </div>
    <div x-show="showCreate" x-transition.opacity class="fixed inset-0 bg-black/30 z-30" @click="showCreate = false" style="display:none;"></div>

    {{-- ===== SLIDE-OVER: EDIT LISTING ===== --}}
    <div x-show="showEdit" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto" @keydown.escape.window="showEdit = false" style="display:none;">
        <div class="p-6">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-base font-bold text-text-main">Edit Listing</h3>
                <button @click="showEdit = false" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <p class="text-xs text-text-muted mb-6">Perbarui informasi listing produk</p>

            <form :action="'{{ url('admin/marketplace') }}/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')
                @include('admin.listing._form', ['mode' => 'edit'])
            </form>
        </div>
    </div>
    <div x-show="showEdit" x-transition.opacity class="fixed inset-0 bg-black/30 z-30" @click="showEdit = false" style="display:none;"></div>

    </div>
</x-admin-layout>
