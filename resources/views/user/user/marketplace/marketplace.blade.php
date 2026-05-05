<x-user-layout>
    <x-slot name="header">Marketplace Sampah</x-slot>

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-text-main italic">Marketplace Sampah</h2>
            <p class="text-sm text-text-muted mt-1">Temukan sumber daya berkualitas dari jaringan bank sampah kami.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" placeholder="Cari jenis sampah..." class="pl-9 pr-4 py-2.5 bg-white border border-app-border rounded-btn text-sm w-56 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold rounded-btn text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Keranjang (0)
            </button>
        </div>
    </div>

    {{-- ===== TYPE FILTER ===== --}}
    <div class="mb-4" x-data="{ active: 'semua' }">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-semibold text-text-muted uppercase tracking-wider mr-1">Tipe:</span>
            <template x-for="t in ['Semua','Plastik','Kertas','Logam','Elektronik','Kaca']" :key="t">
                <button @click="active = t.toLowerCase()" :class="active === t.toLowerCase() ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'" class="px-3 py-1.5 rounded-full text-xs font-semibold transition" x-text="t"></button>
            </template>
        </div>
    </div>

    {{-- ===== ADVANCED FILTERS ===== --}}
    <div class="bg-white rounded-xl border border-app-border p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Lokasi Cabang</label>
                <div class="relative">
                    <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main pr-10 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                        <option>Seluruh Indonesia</option>
                        <option>Jakarta</option><option>Bandung</option><option>Surabaya</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Rentang Harga (Rp/Kg)</label>
                <div class="flex items-center gap-2">
                    <input type="text" value="Rp 0" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                    <span class="text-text-muted text-xs">—</span>
                    <input type="text" value="Rp 50.000" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Urutkan</label>
                <div class="relative">
                    <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main pr-10 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                        <option>Terbaru</option><option>Harga Terendah</option><option>Harga Tertinggi</option><option>Stok Terbanyak</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PRODUCT GRID ===== --}}
    <!-- TODO: Replace with foreach from controller -->
    @php
        $products = [
            ['name'=>'Botol PET Bening Bersih','cat'=>'Plastik PET','badge'=>'Premium','badgeColor'=>'bg-primary','avail'=>'Tersedia','availColor'=>'text-green-600 bg-green-50','branch'=>'Cabang Jakarta Selatan','price'=>'Rp 4.500','stock'=>'850 Kg','img'=>'from-green-700 to-green-900'],
            ['name'=>'Kertas Kantor Putih A4','cat'=>'Kertas HVS','badge'=>'Campuran','badgeColor'=>'bg-secondary','avail'=>'Terbatas','availColor'=>'text-amber-600 bg-amber-50','branch'=>'Cabang Bandung Kota','price'=>'Rp 2.800','stock'=>'120 Kg','img'=>'from-teal-600 to-teal-800'],
            ['name'=>'Kaleng Minuman Bekas','cat'=>'Logam/Aluminium','badge'=>'','badgeColor'=>'','avail'=>'Tersedia','availColor'=>'text-green-600 bg-green-50','branch'=>'Cabang Surabaya Timur','price'=>'Rp 12.000','stock'=>'2.400 Kg','img'=>'from-amber-500 to-amber-700'],
            ['name'=>'Botol PET Bening Bersih','cat'=>'Plastik PET','badge'=>'Premium','badgeColor'=>'bg-primary','avail'=>'Tersedia','availColor'=>'text-green-600 bg-green-50','branch'=>'Cabang Jakarta Selatan','price'=>'Rp 4.500','stock'=>'850 Kg','img'=>'from-green-700 to-green-900'],
            ['name'=>'Kertas Kantor Putih A4','cat'=>'Kertas HVS','badge'=>'Campuran','badgeColor'=>'bg-secondary','avail'=>'Terbatas','availColor'=>'text-amber-600 bg-amber-50','branch'=>'Cabang Bandung Kota','price'=>'Rp 2.800','stock'=>'120 Kg','img'=>'from-teal-600 to-teal-800'],
            ['name'=>'Kaleng Minuman Bekas','cat'=>'Logam/Aluminium','badge'=>'','badgeColor'=>'','avail'=>'Tersedia','availColor'=>'text-green-600 bg-green-50','branch'=>'Cabang Surabaya Timur','price'=>'Rp 12.000','stock'=>'2.400 Kg','img'=>'from-amber-500 to-amber-700'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($products as $p)
        <div class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition duration-200 group">
            {{-- Image --}}
            <div class="relative h-40 bg-gradient-to-br {{ $p['img'] }} overflow-hidden">
                @if($p['badge'])
                <span class="absolute top-3 left-3 px-2.5 py-1 {{ $p['badgeColor'] }} text-white text-[10px] font-bold uppercase tracking-wider rounded">{{ $p['badge'] }}</span>
                @endif
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-200"></div>
            </div>
            {{-- Content --}}
            <div class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold text-text-muted tracking-wider uppercase">{{ $p['cat'] }}</span>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $p['availColor'] }}">{{ $p['avail'] }}</span>
                </div>
                <h3 class="text-sm font-bold text-text-main mb-1.5">{{ $p['name'] }}</h3>
                <div class="flex items-center gap-1 text-xs text-text-muted mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $p['branch'] }}
                </div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="border border-app-border rounded-lg px-3 py-1.5">
                        <p class="text-[9px] font-semibold text-text-muted uppercase">Harga/Kg</p>
                        <p class="text-sm font-bold text-primary">{{ $p['price'] }}</p>
                    </div>
                    <div class="border border-app-border rounded-lg px-3 py-1.5">
                        <p class="text-[9px] font-semibold text-text-muted uppercase">Stok</p>
                        <p class="text-sm font-bold text-text-main">{{ $p['stock'] }}</p>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    Beli Sekarang
                </button>
            </div>
        </div>
        @endforeach
    </div>
</x-user-layout>
