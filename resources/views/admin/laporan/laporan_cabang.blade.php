<x-admin-layout>
    <x-slot name="header">Laporan Cabang</x-slot>

    <div x-data="{ tab: 'setoran' }">

    {{-- ===== PERIOD SELECTOR ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        {{-- Tabs --}}
        <div class="flex gap-2">
            <button @click="tab='setoran'" :class="tab==='setoran' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Setoran</button>
            <button @click="tab='penjualan'" :class="tab==='penjualan' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Penjualan</button>
            <button @click="tab='stok'" :class="tab==='stok' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Stok</button>
        </div>
        {{-- Date Range + Export --}}
        <div class="flex items-center gap-2 flex-wrap">
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Periode Laporan</p>
            <div class="flex items-center gap-1 bg-white border border-app-border rounded-btn px-3 py-2">
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                <input type="date" value="2024-01-01" class="text-sm border-0 bg-transparent focus:outline-none w-28"/>
                <span class="text-text-muted text-xs">—</span>
                <input type="date" value="2024-01-31" class="text-sm border-0 bg-transparent focus:outline-none w-28"/>
            </div>
            <button class="px-4 py-2 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Tampilkan</button>
            <button class="px-3 py-2 border border-app-border rounded-btn text-xs font-medium text-text-sub hover:bg-neutral transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                PDF
            </button>
            <button class="px-3 py-2 border border-app-border rounded-btn text-xs font-medium text-text-sub hover:bg-neutral transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 0v.375"/></svg>
                Excel
            </button>
        </div>
    </div>

    <!-- TODO: Replace all static data with controller queries -->

    {{-- ===== METRIC CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
        <div class="bg-primary-dark rounded-xl p-5 text-white">
            <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-2">Total Berat Sampah Terkumpul</p>
            <div class="flex items-baseline gap-1 mb-2">
                <span class="text-3xl font-bold">12,482</span>
                <span class="text-sm text-white/70">Kg</span>
            </div>
            <div class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                <span class="text-xs text-green-300 font-semibold">+12.5% dibanding bulan lalu</span>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between mb-2">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Payout Nasabah</p>
                <div class="w-8 h-8 rounded-lg bg-tertiary flex items-center justify-center"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
            </div>
            <span class="text-2xl font-bold text-text-main">Rp 42.1M</span>
            <p class="text-xs text-text-muted mt-1">Sesuai Target Operasional</p>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between mb-2">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Nasabah Aktif</p>
                <div class="w-8 h-8 rounded-lg bg-tertiary flex items-center justify-center"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg></div>
            </div>
            <span class="text-2xl font-bold text-text-main">1,204</span>
            <div class="flex items-center gap-1 mt-1">
                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                <span class="text-xs text-green-600 font-semibold">49 Pendaftaran Baru</span>
            </div>
        </div>
    </div>

    {{-- ===== INSIGHT CEPAT ===== --}}
    <div class="bg-tertiary rounded-xl border border-primary/20 px-5 py-3 mb-6 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6">
        <div class="flex items-center gap-2">
            <span class="text-sm">📈</span>
            <span class="text-xs font-medium text-text-main">Setoran meningkat <span class="font-bold text-primary">12.5%</span> dari bulan sebelumnya</span>
        </div>
        <div class="hidden sm:block w-px h-5 bg-primary/20"></div>
        <div class="flex items-center gap-2">
            <span class="text-sm">⚠️</span>
            <span class="text-xs font-medium text-text-main">Kategori <span class="font-bold text-amber-600">Logam</span> menurun 8% — perlu perhatian</span>
        </div>
    </div>

    {{-- ===== CHARTS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-6">
        {{-- Bar Chart --}}
        <!-- TODO: Replace with Chart.js dynamic data -->
        <div class="lg:col-span-3 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-1">
                <div>
                    <h3 class="text-base font-bold text-text-main">Tren Setoran Mingguan</h3>
                    <p class="text-xs text-text-muted">Januari 2024</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-primary"></div><span class="text-[11px] text-text-muted">Organik</span></div>
                    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-tertiary"></div><span class="text-[11px] text-text-muted">Anorganik</span></div>
                </div>
            </div>
            <div class="flex items-end justify-between gap-4 h-48 mt-6 px-2">
                <div class="flex-1 flex gap-1 items-end justify-center">
                    <div class="w-6 bg-tertiary rounded-t" style="height:35%"></div>
                    <div class="w-6 bg-primary rounded-t" style="height:50%"></div>
                </div>
                <div class="flex-1 flex gap-1 items-end justify-center">
                    <div class="w-6 bg-tertiary rounded-t" style="height:55%"></div>
                    <div class="w-6 bg-primary rounded-t" style="height:70%"></div>
                </div>
                <div class="flex-1 flex gap-1 items-end justify-center">
                    <div class="w-6 bg-tertiary rounded-t" style="height:45%"></div>
                    <div class="w-6 bg-primary rounded-t" style="height:60%"></div>
                </div>
                <div class="flex-1 flex gap-1 items-end justify-center">
                    <div class="w-6 bg-tertiary rounded-t" style="height:70%"></div>
                    <div class="w-6 bg-primary-dark rounded-t" style="height:90%"></div>
                </div>
            </div>
            <div class="flex justify-between px-2 mt-2">
                <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">MIN | U1</span>
                <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">MIN | U2</span>
                <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">MIN | U3</span>
                <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">MIN | U4</span>
            </div>
        </div>

        {{-- Donut Chart / Komposisi --}}
        <!-- TODO: Replace with Chart.js Doughnut -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-base font-bold text-text-main mb-5">Komposisi Sampah</h3>
            <div class="flex justify-center mb-5">
                <div class="relative w-36 h-36">
                    <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="#E2EBD9" stroke-width="3"/>
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="#3B6D11" stroke-width="3" stroke-dasharray="45 55" stroke-dashoffset="0" stroke-linecap="round"/>
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="#7DA85C" stroke-width="3" stroke-dasharray="30 70" stroke-dashoffset="-45" stroke-linecap="round"/>
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="#5A7052" stroke-width="3" stroke-dasharray="15 85" stroke-dashoffset="-75" stroke-linecap="round"/>
                        <circle cx="18" cy="18" r="15.915" fill="none" stroke="#C4D4B8" stroke-width="3" stroke-dasharray="10 90" stroke-dashoffset="-90" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-lg font-bold text-text-main">100%</span>
                        <span class="text-[10px] text-text-muted">Total</span>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-sm bg-primary"></div><span class="text-xs font-medium text-text-main">Plastik</span></div>
                    <span class="text-xs font-bold text-text-main">45%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-sm bg-secondary"></div><span class="text-xs font-medium text-text-main">Kertas & Karton</span></div>
                    <span class="text-xs font-bold text-text-main">30%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-sm bg-text-sub"></div><span class="text-xs font-medium text-text-main">Logam</span></div>
                    <span class="text-xs font-bold text-text-main">15%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-sm bg-app-border"></div><span class="text-xs font-medium text-text-main">Lain-lain</span></div>
                    <span class="text-xs font-bold text-text-main">10%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TABEL RINCIAN ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <h3 class="text-base font-bold text-text-main">Rincian Transaksi Setoran</h3>
            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
                <input type="text" placeholder="Cari transaksi..." class="pl-9 pr-4 py-2 bg-neutral border border-app-border rounded-btn text-sm w-48 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-app-border">
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">ID Transaksi</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nasabah</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Kategori</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat (Kg)</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nilai (Rp)</th>
                    <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-app-border">
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-98210</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-7 h-7 rounded-full bg-primary flex items-center justify-center text-white text-[10px] font-bold">AW</div><span class="font-medium text-text-main">Andi Wijaya</span></div></td>
                        <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Plastik PET</span></td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">12.5 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">Rp 45.000</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Selesai</span></td>
                    </tr>
                    <tr class="hover:bg-neutral transition bg-neutral">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-98211</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-7 h-7 rounded-full bg-amber-500 flex items-center justify-center text-white text-[10px] font-bold">SR</div><span class="font-medium text-text-main">Siti Rahma</span></div></td>
                        <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Kertas HVS</span></td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">8.2 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">Rp 16.400</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700">Proses</span></td>
                    </tr>
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-98212</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-7 h-7 rounded-full bg-green-600 flex items-center justify-center text-white text-[10px] font-bold">BP</div><span class="font-medium text-text-main">Budi Pratama</span></div></td>
                        <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">Besi Tua</span></td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">25.0 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">Rp 125.000</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Selesai</span></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-primary/20 bg-tertiary">
                        <td class="px-5 py-3 font-bold text-text-main text-sm" colspan="3">Total Periode Ini</td>
                        <td class="px-5 py-3 font-bold text-text-main text-sm">45.7 kg</td>
                        <td class="px-5 py-3 font-bold text-primary text-sm">Rp 186.400</td>
                        <td class="px-5 py-3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-3 border-t border-app-border gap-2">
            <p class="text-xs text-text-muted">Menampilkan 1-10 dari 124 transaksi</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-primary text-white">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">3</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
    </div>

    </div>
</x-admin-layout>
