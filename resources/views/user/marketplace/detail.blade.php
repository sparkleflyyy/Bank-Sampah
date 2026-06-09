<x-user-layout>
    <x-slot name="header">Detail Produk Marketplace</x-slot>

    @php
        $imgGradient = [
            'plastik' => 'from-green-700 to-green-900',
            'kertas' => 'from-teal-600 to-teal-800',
            'logam' => 'from-amber-500 to-amber-700',
            'kaca' => 'from-sky-600 to-sky-800',
        ][$product->jenis_sampah] ?? 'from-gray-700 to-gray-900';

        $jenisLabel = [
            'plastik' => 'Plastik',
            'kertas' => 'Kertas',
            'logam' => 'Logam',
            'kaca' => 'Kaca',
        ][$product->jenis_sampah] ?? ucfirst($product->jenis_sampah);
    @endphp

    <div class="max-w-5xl mx-auto">
        {{-- Back Button --}}
        <a href="{{ route('user.marketplace') }}" class="inline-flex items-center gap-2 text-sm text-text-sub hover:text-primary mb-6 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Katalog
        </a>

        {{-- Error Alerts --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
                <p class="font-bold mb-1">Terjadi kesalahan pada data yang diisi:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Main Detail Card Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            {{-- Left column: Image & Detail Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-app-border overflow-hidden">
                    {{-- Large image header --}}
                    @php 
                        $images = is_array($product->gambar) ? $product->gambar : (is_string($product->gambar) ? [$product->gambar] : []);
                        $hasMultipleImages = count($images) > 1;
                    @endphp
                    
                    <div class="relative h-64 bg-gradient-to-br {{ $imgGradient }} flex items-center justify-center text-white overflow-hidden group"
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
                                     alt="{{ $product->nama_produk }}" 
                                     class="absolute inset-0 w-full h-full object-cover">
                            </template>
                            
                            @if($hasMultipleImages)
                                {{-- Carousel Navigation --}}
                                <button @click.prevent.stop="prev()" class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button @click.prevent.stop="next()" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition opacity-0 group-hover:opacity-100 z-10 focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                
                                {{-- Indicators --}}
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                                    <template x-for="(img, index) in images" :key="index">
                                        <button @click.prevent.stop="activeSlide = index" :class="activeSlide === index ? 'bg-white w-4' : 'bg-white/50 w-2 hover:bg-white/80'" class="h-2 rounded-full transition-all duration-300"></button>
                                    </template>
                                </div>
                            @endif
                        @else
                            <div class="text-center p-6">
                                <span class="text-6xl">♻️</span>
                                <h3 class="text-lg font-bold tracking-wider uppercase opacity-90 mt-3">{{ $jenisLabel }}</h3>
                            </div>
                        @endif
                        <span class="absolute top-4 left-4 px-3 py-1 bg-primary text-white text-xs font-bold uppercase tracking-wider rounded z-10">{{ $jenisLabel }}</span>
                    </div>

                    {{-- Product Information --}}
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs font-bold text-text-muted tracking-wider uppercase">{{ $product->cabang->kota ?? '-' }}</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-app-border"></span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-green-50 text-green-600">Stok Tersedia</span>
                        </div>
                        <h1 class="text-xl font-bold text-text-main mb-3">{{ $product->nama_produk }}</h1>

                        <div class="flex items-center gap-2 text-sm text-text-sub mb-5">
                            <span class="font-semibold">Penjual:</span>
                            <span class="inline-flex items-center gap-1 text-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $product->cabang->nama_cabang ?? '-' }}
                            </span>
                        </div>

                        <div class="border-t border-app-border pt-4">
                            <h3 class="text-xs font-bold text-text-muted uppercase tracking-wider mb-2">Deskripsi Produk</h3>
                            <p class="text-sm text-text-sub leading-relaxed whitespace-pre-line">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Bank Transfer Detail Card --}}
                <div class="bg-white rounded-xl border border-app-border p-6">
                    <h3 class="text-sm font-bold text-text-main mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12h-15M9 21h6M3 9v12m18-12v12"/>
                        </svg>
                        Informasi Pembayaran (Transfer Bank)
                    </h3>
                    <div class="bg-neutral border border-app-border rounded-xl p-4">
                        <p class="text-xs text-text-muted mb-3 leading-relaxed">
                            Silakan lakukan transfer total belanja Anda ke rekening cabang bank sampah yang bersangkutan di bawah ini:
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider">Bank Tujuan</p>
                                <p class="text-sm font-bold text-text-main mt-0.5">{{ $product->cabang->nama_bank ?: 'Bank BCA' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider">Nomor Rekening</p>
                                <p class="text-sm font-bold text-text-main mt-0.5 tracking-wider">{{ $product->cabang->nomor_rekening ?: '123-456-7890 (a.n Bank Sampah)' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right column: Checkout Form Card --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-app-border p-6 sticky top-6"
                     x-data="{ 
                        qty: 1.0, 
                        price: {{ $product->harga }}, 
                        maxStock: {{ $product->stok_tersedia }}, 
                        receiptPreview: null,
                        formatRupiah(num) {
                            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
                        },
                        onFileChange(e) {
                            const file = e.target.files[0];
                            if (file) {
                                this.receiptPreview = URL.createObjectURL(file);
                            }
                        }
                     }">
                    <h3 class="text-base font-bold text-text-main mb-4">Form Pembelian</h3>

                    <form action="{{ route('user.marketplace.checkout') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $product->id }}">

                        {{-- Price Per Kg Info --}}
                        <div class="flex justify-between items-center text-sm border-b border-app-border pb-3">
                            <span class="text-text-muted">Harga per Kg</span>
                            <span class="font-bold text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                        </div>

                        {{-- Quantity (Kg) Input --}}
                        <div>
                            <label class="block text-xs font-semibold text-text-sub mb-2">Jumlah Pembelian (Kg)</label>
                            <div class="flex items-center">
                                <button type="button" @click="if(qty > 0.5) { qty = parseFloat((qty - 0.5).toFixed(1)) }" class="px-3 py-2 border border-app-border border-r-0 rounded-l-btn bg-neutral hover:bg-app-border transition text-sm font-bold text-text-sub">-</button>
                                <input type="number" 
                                       name="jumlah_kg" 
                                       x-model.number="qty" 
                                       step="0.1" 
                                       min="0.1" 
                                       :max="maxStock" 
                                       class="w-full text-center border border-app-border py-2 text-sm font-bold text-text-main focus:outline-none focus:ring-1 focus:ring-primary"
                                       required>
                                <button type="button" @click="if(qty + 0.5 <= maxStock) { qty = parseFloat((qty + 0.5).toFixed(1)) }" class="px-3 py-2 border border-app-border border-l-0 rounded-r-btn bg-neutral hover:bg-app-border transition text-sm font-bold text-text-sub">+</button>
                            </div>
                            <p class="text-[10px] text-text-muted mt-1.5 flex justify-between">
                                <span>Min: 0.1 Kg</span>
                                <span>Maks stok: {{ number_format($product->stok_tersedia, 1) }} Kg</span>
                            </p>
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label class="block text-xs font-semibold text-text-sub mb-1.5">Catatan Pembelian (Opsional)</label>
                            <textarea name="catatan" rows="3" placeholder="Contoh: Titip di pos satpam, bungkus plastik tebal" class="w-full bg-neutral border border-app-border rounded-btn p-3 text-xs text-text-main placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200">{{ old('catatan') }}</textarea>
                        </div>

                        {{-- Bukti Pembayaran Upload --}}
                        <div>
                            <label class="block text-xs font-semibold text-text-sub mb-1.5">Unggah Bukti Transfer (Gambar)</label>
                            <div class="relative flex flex-col items-center justify-center border-2 border-dashed border-app-border rounded-btn p-4 bg-neutral hover:bg-white transition duration-200 cursor-pointer">
                                <input type="file" 
                                       name="bukti_pembayaran" 
                                       accept="image/*" 
                                       @change="onFileChange" 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       required>
                                
                                {{-- Preview receipt --}}
                                <template x-if="receiptPreview">
                                    <div class="text-center w-full">
                                        <img :src="receiptPreview" class="h-28 mx-auto object-contain rounded border border-app-border mb-2">
                                        <p class="text-[10px] text-primary font-semibold">Ganti bukti pembayaran</p>
                                    </div>
                                </template>
                                <template x-if="!receiptPreview">
                                    <div class="text-center">
                                        <svg class="w-8 h-8 text-text-muted mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-xs font-semibold text-text-sub">Pilih File Bukti</p>
                                        <p class="text-[10px] text-text-muted mt-0.5">Format JPG/PNG (Maks 2MB)</p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Estimation Summary --}}
                        <div class="bg-neutral rounded-xl p-3 space-y-1.5 border border-app-border mt-3">
                            <div class="flex justify-between text-xs text-text-muted">
                                <span>Subtotal</span>
                                <span x-text="formatRupiah(qty * price)"></span>
                            </div>
                            <div class="flex justify-between text-xs font-bold text-text-main border-t border-app-border pt-1.5 mt-1.5">
                                <span>Total Pembayaran</span>
                                <span class="text-primary text-sm font-bold" x-text="formatRupiah(qty * price)"></span>
                            </div>
                        </div>

                        {{-- Checkout Button --}}
                        <button type="submit" 
                                class="w-full py-3 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition duration-200 shadow hover:shadow-md active:scale-[0.99] flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Konfirmasi Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-user-layout>
