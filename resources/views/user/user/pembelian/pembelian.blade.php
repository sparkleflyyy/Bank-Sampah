<x-user-layout>
    <x-slot name="header">Riwayat Pembelian Saya</x-slot>

    {{-- ===== HEADER & DOWNLOAD ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-1">Ringkasan Aktivitas</p>
            <h2 class="text-xl font-bold text-text-main">Riwayat Pembelian Saya</h2>
        </div>
        <button class="inline-flex items-center gap-2 px-4 py-2 border border-app-border rounded-btn text-sm font-medium text-text-main hover:bg-neutral transition duration-200 bg-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Unduh Riwayat
        </button>
    </div>

    {{-- ===== STATUS FILTER ===== --}}
    <div class="mb-6" x-data="{ activeFilter: 'semua' }">
        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Status</p>
        <div class="flex flex-wrap gap-2">
            <button
                @click="activeFilter = 'semua'"
                :class="activeFilter === 'semua' ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'"
                class="px-4 py-2 rounded-btn text-sm font-semibold transition duration-200"
            >Semua</button>
            <button
                @click="activeFilter = 'diproses'"
                :class="activeFilter === 'diproses' ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'"
                class="px-4 py-2 rounded-btn text-sm font-semibold transition duration-200"
            >Diproses</button>
            <button
                @click="activeFilter = 'selesai'"
                :class="activeFilter === 'selesai' ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'"
                class="px-4 py-2 rounded-btn text-sm font-semibold transition duration-200"
            >Selesai</button>
            <button
                @click="activeFilter = 'dibatalkan'"
                :class="activeFilter === 'dibatalkan' ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'"
                class="px-4 py-2 rounded-btn text-sm font-semibold transition duration-200"
            >Dibatalkan</button>
        </div>
    </div>

    {{-- ===== TRANSACTION CARDS ===== --}}
    <!-- TODO: Replace static cards with foreach loop from controller data -->
    <div class="space-y-4 mb-8">

        {{-- Card 1: Pupuk Organik Cair (EXPANDED with timeline) --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden" x-data="{ open: true }">
            {{-- Card Header --}}
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Produk</p>
                        <p class="text-sm font-bold text-text-main">Pupuk Organik Cair</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Cabang</p>
                        <p class="text-sm text-text-sub">Bank Sampah Mentari</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</p>
                        <p class="text-sm text-text-sub">24 Okt 2023</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total</p>
                        <p class="text-sm font-bold text-text-main">Rp 45.000</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-yellow-100 text-yellow-700">Diproses</span>
                    <button @click="open = !open" class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1">
                        Lihat Detail
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Expandable Timeline --}}
            <div x-show="open" x-collapse>
                <div class="px-5 pb-5">
                    <div class="border border-app-border rounded-lg p-5">
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-4">Status Perjalanan Paket</p>
                        <div class="relative pl-6 space-y-5">
                            {{-- Timeline line --}}
                            <div class="absolute left-[9px] top-2 bottom-2 w-px bg-app-border"></div>

                            {{-- Step 1: Active --}}
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-primary flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-text-main">Pesanan Sedang Dikirim</p>
                                    <p class="text-xs text-text-muted mt-0.5">Kurir sedang dalam perjalanan menuju lokasi Anda</p>
                                    <p class="text-[11px] text-text-muted mt-1">Hari ini, 14:20</p>
                                </div>
                            </div>

                            {{-- Step 2: Done --}}
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-app-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-text-muted"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-text-sub">Pesanan Telah Diproses</p>
                                    <p class="text-xs text-text-muted mt-0.5">Produk telah dikemas dan disiapkan untuk pengiriman</p>
                                    <p class="text-[11px] text-text-muted mt-1">23 Okt 2023, 08:15</p>
                                </div>
                            </div>

                            {{-- Step 3: Done --}}
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-app-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-text-muted"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-text-sub">Pembayaran Berhasil</p>
                                    <p class="text-xs text-text-muted mt-0.5">Transaksi diverifikasi oleh sistem Bank Sampah</p>
                                    <p class="text-[11px] text-text-muted mt-1">22 Okt 2023, 09:30</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Tas Belanja Daur Ulang (SELESAI) --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden" x-data="{ open: false }">
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Produk</p>
                        <p class="text-sm font-bold text-text-main">Tas Belanja Daur Ulang</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Cabang</p>
                        <p class="text-sm text-text-sub">Bank Sampah Hijau</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</p>
                        <p class="text-sm text-text-sub">18 Okt 2023</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total</p>
                        <p class="text-sm font-bold text-text-main">Rp 125.000</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                    <button @click="open = !open" class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1">
                        Lihat Detail
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div x-show="open" x-collapse>
                <div class="px-5 pb-5">
                    <div class="border border-app-border rounded-lg p-5">
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-4">Status Perjalanan Paket</p>
                        <div class="relative pl-6 space-y-5">
                            <div class="absolute left-[9px] top-2 bottom-2 w-px bg-app-border"></div>
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-green-500 flex items-center justify-center">
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-text-main">Pesanan Diterima</p>
                                    <p class="text-xs text-text-muted mt-0.5">Pesanan telah diterima oleh pembeli</p>
                                    <p class="text-[11px] text-text-muted mt-1">20 Okt 2023, 10:00</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-app-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-text-muted"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-text-sub">Pesanan Dikirim</p>
                                    <p class="text-xs text-text-muted mt-0.5">Paket dikirim melalui kurir</p>
                                    <p class="text-[11px] text-text-muted mt-1">19 Okt 2023, 14:30</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-app-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-text-muted"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-text-sub">Pembayaran Berhasil</p>
                                    <p class="text-xs text-text-muted mt-0.5">Transaksi diverifikasi oleh sistem Bank Sampah</p>
                                    <p class="text-[11px] text-text-muted mt-1">18 Okt 2023, 09:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Eco-Enzyme (DIBATALKAN) --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden" x-data="{ open: false }">
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Produk</p>
                        <p class="text-sm font-bold text-text-main">Eco-Enzyme Literan</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Cabang</p>
                        <p class="text-sm text-text-sub">Bank Sampah Mandiri</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</p>
                        <p class="text-sm text-text-sub">12 Okt 2023</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total</p>
                        <p class="text-sm font-bold text-text-main">Rp 88.000</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-red-100 text-red-700">Dibatalkan</span>
                    <button @click="open = !open" class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1">
                        Lihat Detail
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div x-show="open" x-collapse>
                <div class="px-5 pb-5">
                    <div class="border border-app-border rounded-lg p-5">
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-4">Status Perjalanan Paket</p>
                        <div class="relative pl-6 space-y-5">
                            <div class="absolute left-[9px] top-2 bottom-2 w-px bg-app-border"></div>
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-red-500 flex items-center justify-center">
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-red-600">Pesanan Dibatalkan</p>
                                    <p class="text-xs text-text-muted mt-0.5">Pesanan dibatalkan oleh pengguna</p>
                                    <p class="text-[11px] text-text-muted mt-1">12 Okt 2023, 15:45</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-6 top-0.5 w-[18px] h-[18px] rounded-full bg-app-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-text-muted"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-text-sub">Pembayaran Berhasil</p>
                                    <p class="text-xs text-text-muted mt-0.5">Transaksi diverifikasi oleh sistem Bank Sampah</p>
                                    <p class="text-[11px] text-text-muted mt-1">12 Okt 2023, 09:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== FOOTER INFO ===== --}}
    <div class="text-center py-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-tertiary mb-3">
            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
            </svg>
        </div>
        <!-- TODO: Wire up dynamic count from controller -->
        <p class="text-sm font-semibold text-text-main">Menampilkan 3 dari 136 transaksi terakhir</p>
        <p class="text-xs text-text-muted mt-1">Gunakan filter untuk menemukan transaksi spesifik.</p>
    </div>
</x-user-layout>
