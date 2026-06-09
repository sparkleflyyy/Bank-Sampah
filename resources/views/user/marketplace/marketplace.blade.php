<x-user-layout>
    <x-slot name="header">Marketplace Sampah</x-slot>

    {{-- ===== FILTER FORM CONTAINER ===== --}}
    <form id="filter-form" method="GET" action="{{ route('user.marketplace') }}" class="space-y-6">
        <input type="hidden" name="jenis_sampah" id="jenis-sampah-input" value="{{ request('jenis_sampah', 'semua') }}">

        {{-- ===== HEADER ===== --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
            <div>
                <h2 class="text-xl font-bold text-text-main">Marketplace Sampah</h2>
                <p class="text-sm text-text-muted mt-1">Temukan sumber daya berkualitas dari jaringan bank sampah kami.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative w-full md:w-64">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="pl-9 pr-4 py-2.5 bg-white border border-app-border rounded-btn text-sm w-full focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold rounded-btn text-sm transition">
                    Cari
                </button>
            </div>
        </div>

        {{-- ===== TYPE FILTER ===== --}}
        <div class="mb-4">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-xs font-semibold text-text-muted uppercase tracking-wider mr-1">Tipe:</span>
                @foreach(['semua' => 'Semua', 'plastik' => 'Plastik', 'kertas' => 'Kertas', 'logam' => 'Logam', 'kaca' => 'Kaca'] as $val => $label)
                    <button type="button" 
                            onclick="setCategory('{{ $val }}')"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ request('jenis_sampah', 'semua') === $val ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ===== ADVANCED FILTERS ===== --}}
        <div class="bg-white rounded-xl border border-app-border p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Lokasi Cabang</label>
                    <div class="relative">
                        <select name="cabang_id" onchange="submitForm()" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main pr-10 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                            <option value="">Seluruh Indonesia</option>
                            @foreach($cabangList as $c)
                                <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama_cabang }} ({{ $c->kota }})</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Harga Minimum</label>
                    <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Contoh: 1000" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Harga Maksimum</label>
                    <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Contoh: 50000" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Urutkan</label>
                    <div class="relative">
                        <select name="sort" onchange="submitForm()" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main pr-10 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="stok_desc" {{ request('sort') == 'stok_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-4 pt-4 border-t border-app-border">
                <a href="{{ route('user.marketplace') }}" class="px-4 py-2 border border-app-border text-text-sub text-xs font-semibold rounded-btn hover:bg-neutral transition">Reset Filter</a>
                <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Terapkan Filter</button>
            </div>
        </div>
    </form>

    {{-- ===== PRODUCT GRID ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($products as $p)
            @php
                $imgGradient = [
                    'plastik' => 'from-green-700 to-green-900',
                    'kertas' => 'from-teal-600 to-teal-800',
                    'logam' => 'from-amber-500 to-amber-700',
                    'kaca' => 'from-sky-600 to-sky-800',
                ][$p->jenis_sampah] ?? 'from-gray-700 to-gray-900';

                $jenisLabel = [
                    'plastik' => 'Plastik',
                    'kertas' => 'Kertas',
                    'logam' => 'Logam',
                    'kaca' => 'Kaca',
                ][$p->jenis_sampah] ?? ucfirst($p->jenis_sampah);
            @endphp
            <div class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition duration-200 group flex flex-col justify-between">
                <div>
                    {{-- Image --}}
                    @php 
                        $images = is_array($p->gambar) ? $p->gambar : (is_string($p->gambar) ? [$p->gambar] : []);
                        $hasMultipleImages = count($images) > 1;
                    @endphp
                    <div class="relative h-40 bg-gradient-to-br {{ $imgGradient }} overflow-hidden flex items-center justify-center text-white group/carousel"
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
                                     alt="{{ $p->nama_produk }}" 
                                     class="absolute inset-0 w-full h-full object-cover">
                            </template>
                            
                            @if($hasMultipleImages)
                                {{-- Carousel Navigation --}}
                                <button @click.prevent="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover/carousel:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button @click.prevent="next()" class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover/carousel:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                
                                {{-- Indicators --}}
                                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1 z-10">
                                    <template x-for="(img, index) in images" :key="index">
                                        <button @click.prevent="activeSlide = index" :class="activeSlide === index ? 'bg-white w-3' : 'bg-white/50 w-1.5 hover:bg-white/80'" class="h-1.5 rounded-full transition-all duration-300"></button>
                                    </template>
                                </div>
                            @endif
                        @else
                            <div class="text-center p-4">
                                <span class="text-4xl">♻️</span>
                                <p class="text-[10px] font-semibold tracking-wider uppercase opacity-85 mt-2">{{ $jenisLabel }}</p>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-primary text-white text-[10px] font-bold uppercase tracking-wider rounded z-10">{{ $jenisLabel }}</span>
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-200 pointer-events-none z-0"></div>
                    </div>
                    {{-- Content --}}
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold text-text-muted tracking-wider uppercase">{{ $p->cabang->kota ?? '-' }}</span>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-green-50 text-green-600">Tersedia</span>
                        </div>
                        <h3 class="text-sm font-bold text-text-main mb-1.5 line-clamp-2">{{ $p->nama_produk }}</h3>
                        <div class="flex items-center gap-1 text-xs text-text-muted mb-3">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $p->cabang->nama_cabang ?? '-' }}
                        </div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="border border-app-border rounded-lg px-3 py-1.5 flex-1">
                                <p class="text-[9px] font-semibold text-text-muted uppercase">Harga/Kg</p>
                                <p class="text-sm font-bold text-primary">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                            </div>
                            <div class="border border-app-border rounded-lg px-3 py-1.5 flex-1">
                                <p class="text-[9px] font-semibold text-text-muted uppercase">Stok</p>
                                <p class="text-sm font-bold text-text-main">{{ number_format($p->stok_tersedia, 1) }} Kg</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="{{ route('user.marketplace.detail', $p->id) }}" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        Beli Sekarang
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-app-border p-12 text-center text-text-muted">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/>
                </svg>
                <p class="font-bold text-lg text-text-main">Produk Tidak Ditemukan</p>
                <p class="text-sm mt-1">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                <a href="{{ route('user.marketplace') }}" class="mt-4 inline-block px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Reset Semua Filter</a>
            </div>
        @endforelse
    </div>

    <script>
        function setCategory(val) {
            document.getElementById('jenis-sampah-input').value = val;
            submitForm();
        }

        function submitForm() {
            document.getElementById('filter-form').submit();
        }
    </script>
</x-user-layout>
