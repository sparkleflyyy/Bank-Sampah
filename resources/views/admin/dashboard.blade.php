<x-admin-layout>
    <x-slot name="header">Cabang Bandung Utara</x-slot>

    <!-- TODO: Replace all static data with controller/model data -->

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">+12%</span>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Setoran Hari Ini</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">428.5</span><span class="text-sm text-text-sub">kg</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-xs font-bold text-text-muted bg-neutral px-2 py-0.5 rounded">Stabil</span>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Stok Tersedia</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">1,240</span><span class="text-sm text-text-sub">kg</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/></svg>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">+5</span>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Listing Aktif</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">24</span><span class="text-sm text-text-sub">Produk</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">+Rp 2.4jt</span>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Pendapatan</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">Rp 12.8jt</span></div>
        </div>
    </div>

    {{-- ===== CHART ===== --}}
    <div class="bg-white rounded-xl border border-app-border p-6 mb-6" x-data="{ period: 'mingguan' }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
            <div>
                <h3 class="text-base font-bold text-text-main">Setoran Mingguan</h3>
                <p class="text-xs text-text-muted mt-0.5">Analisis volume sampah masuk 7 hari terakhir</p>
            </div>
            <div class="flex bg-neutral rounded-lg p-0.5 border border-app-border">
                <button @click="period='mingguan'" :class="period==='mingguan' ? 'bg-white shadow-sm text-text-main' : 'text-text-muted'" class="px-4 py-1.5 text-xs font-semibold rounded-md transition">Mingguan</button>
                <button @click="period='bulanan'" :class="period==='bulanan' ? 'bg-white shadow-sm text-text-main' : 'text-text-muted'" class="px-4 py-1.5 text-xs font-semibold rounded-md transition">Bulanan</button>
            </div>
        </div>
        <!-- TODO: Replace with Chart.js or ApexCharts -->
        <div class="flex items-end justify-between gap-3 h-48 px-2">
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-tertiary" style="height:45%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-tertiary" style="height:55%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-secondary opacity-60" style="height:70%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-secondary opacity-60" style="height:65%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-tertiary" style="height:40%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-primary-dark" style="height:90%"></div></div>
            <div class="flex-1 flex flex-col items-center"><div class="w-full rounded-t-md bg-secondary opacity-40" style="height:50%"></div></div>
        </div>
        <div class="flex justify-between px-2 mt-2">
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">SEN</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">SEL</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">RAB</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">KAM</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">JUM</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">SAB</span>
            <span class="flex-1 text-center text-[10px] font-semibold text-text-muted">MIN</span>
        </div>
    </div>

    {{-- ===== TABLE ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
            <h3 class="text-base font-bold text-text-main">Transaksi Terbaru</h3>
            <a href="#" class="text-xs font-semibold text-primary hover:text-primary-dark transition">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-app-border">
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">ID Transaksi</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nasabah</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat</th>
                    <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                    <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Waktu</th>
                </tr></thead>
                <tbody class="divide-y divide-app-border">
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-9921</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-[11px] font-bold">BP</div><span class="font-medium text-text-main">Budi Pratama</span></div></td>
                        <td class="px-5 py-3.5 text-text-sub">Plastik PET</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">12.5 kg</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700">Selesai</span></td>
                        <td class="px-5 py-3.5 text-right text-text-muted text-xs">10:45 WIB</td>
                    </tr>
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-9920</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-white text-[11px] font-bold">SL</div><span class="font-medium text-text-main">Siti Lestari</span></div></td>
                        <td class="px-5 py-3.5 text-text-sub">Kertas/Kardus</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">45.0 kg</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-yellow-100 text-yellow-700">Proses</span></td>
                        <td class="px-5 py-3.5 text-right text-text-muted text-xs">09:12 WIB</td>
                    </tr>
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-9919</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center text-white text-[11px] font-bold">AR</div><span class="font-medium text-text-main">Andi Rahma</span></div></td>
                        <td class="px-5 py-3.5 text-text-sub">Logam/Besi</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">8.2 kg</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700">Selesai</span></td>
                        <td class="px-5 py-3.5 text-right text-text-muted text-xs">Kemarin</td>
                    </tr>
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-9918</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-full bg-gray-400 flex items-center justify-center text-white text-[11px] font-bold">DK</div><span class="font-medium text-text-main">Dedi Kusuma</span></div></td>
                        <td class="px-5 py-3.5 text-text-sub">Kaca</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">15.0 kg</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-100 text-red-700">Dibatalkan</span></td>
                        <td class="px-5 py-3.5 text-right text-text-muted text-xs">Kemarin</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- FAB --}}
    <button class="fixed bottom-6 right-6 w-14 h-14 bg-primary hover:bg-primary-dark text-white rounded-full shadow-lg hover:shadow-xl transition flex items-center justify-center z-10">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    </button>
</x-admin-layout>
