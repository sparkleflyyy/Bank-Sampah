<x-admin-layout>
    <x-slot name="header">Manajemen Stok Sampah</x-slot>

    <!-- TODO: Replace all static data with controller/model data -->

    {{-- ===== METRIC CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        {{-- Card 1: Total Jenis --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-2">Total Jenis</p>
                    <span class="text-3xl font-bold text-text-main">24</span>
                    <p class="text-xs text-text-muted mt-2">+2 kategori baru bulan ini</p>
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
                        <span class="text-3xl font-bold text-text-main">1,280</span>
                        <span class="text-sm text-text-sub">kg</span>
                    </div>
                    <p class="text-xs text-text-muted mt-2">Kapasitas gudang: 75% terpakai</p>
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
                    <span class="text-3xl font-bold text-red-700">5</span>
                    <p class="text-xs text-red-500 mt-2">Segera lakukan pengiriman ke pusat</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== DAFTAR INVENTARIS SAMPAH ===== --}}
    <div class="bg-white rounded-xl border border-app-border mb-6">
        <div class="px-5 py-4 border-b border-app-border">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-text-main">Daftar Inventaris Sampah</h3>
                    <p class="text-xs text-text-muted mt-0.5">Pantau dan kelola ketersediaan material di gudang cabang</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" placeholder="Cari jenis sampah..." class="pl-9 pr-4 py-2 bg-neutral border border-app-border rounded-btn text-sm w-56 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                    </div>
                    <button class="inline-flex items-center gap-1.5 px-4 py-2 border border-app-border rounded-btn text-sm font-medium text-text-sub hover:bg-neutral transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/></svg>
                        Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- TODO: Replace table rows with database query -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Kategori</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Kapasitas Stok</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Update Terakhir</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    {{-- Row 1 --}}
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-tertiary flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4.5 h-4.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-main">Botol Plastik PET</p>
                                    <p class="text-[11px] text-text-muted">ID: PLG-001</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-700">Plastik</span></td>
                        <td class="px-5 py-4">
                            <div class="min-w-[140px]">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-text-main">450 kg</span>
                                    <span class="text-text-muted">Max 500</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2"><div class="bg-red-500 h-2 rounded-full" style="width:90%"></div></div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-text-main">Hari ini, 09:45</p>
                            <p class="text-[11px] text-text-muted">Oleh: Admin 1</p>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700">Hampir Penuh</span></td>
                        <td class="px-5 py-4 text-right">
                            <button class="text-xs font-semibold text-primary hover:text-primary-dark transition">Update Stok</button>
                        </td>
                    </tr>
                    {{-- Row 2 --}}
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-main">Kardus Bekas</p>
                                    <p class="text-[11px] text-text-muted">ID: PPR-042</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-700">Kertas</span></td>
                        <td class="px-5 py-4">
                            <div class="min-w-[140px]">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-text-main">120 kg</span>
                                    <span class="text-text-muted">Max 800</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2"><div class="bg-green-500 h-2 rounded-full" style="width:15%"></div></div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-text-main">12 Okt 2023</p>
                            <p class="text-[11px] text-text-muted">Oleh: Admin 2</p>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-700">Normal</span></td>
                        <td class="px-5 py-4 text-right">
                            <button class="text-xs font-semibold text-primary hover:text-primary-dark transition">Update Stok</button>
                        </td>
                    </tr>
                    {{-- Row 3 --}}
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-main">Elektronik Kecil</p>
                                    <p class="text-[11px] text-text-muted">ID: ELK-009</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-700">E3</span></td>
                        <td class="px-5 py-4">
                            <div class="min-w-[140px]">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-text-main">85 kg</span>
                                    <span class="text-text-muted">Max 150</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2"><div class="bg-amber-500 h-2 rounded-full" style="width:57%"></div></div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-text-main">Kemarin, 16:20</p>
                            <p class="text-[11px] text-text-muted">Oleh: Admin 1</p>
                        </td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-yellow-100 text-yellow-700">Setengah</span></td>
                        <td class="px-5 py-4 text-right">
                            <button class="text-xs font-semibold text-primary hover:text-primary-dark transition">Update Stok</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-3 border-t border-app-border gap-2">
            <p class="text-xs text-text-muted">Menampilkan 1-10 dari 24 jenis sampah</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs text-text-muted hover:bg-neutral transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== UPDATE CEPAT STOK SAMPAH ===== --}}
    <!-- TODO: Wire up form submission to controller -->
    <div class="bg-white rounded-xl border border-app-border p-5" x-data="{ jumlah: 0 }">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-6 bg-primary rounded-full"></div>
            <h3 class="text-base font-bold text-text-main">Update Cepat Stok Sampah</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
                <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm pr-8 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                    <option>Pilih Material...</option>
                    <option>Botol Plastik PET</option>
                    <option>Kardus Bekas</option>
                    <option>Elektronik Kecil</option>
                    <option>Logam/Besi</option>
                    <option>Kaca</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jumlah Baru (Kg)</label>
                <div class="flex items-center gap-1">
                    <input type="number" step="0.1" min="0" x-model.number="jumlah" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                    <span class="text-sm text-text-muted font-medium">kg</span>
                </div>
            </div>
            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Aksi</label>
                <div class="flex items-center gap-2">
                    <button @click="jumlah = Math.max(0, jumlah - 1)" class="inline-flex items-center gap-1 px-4 py-2.5 border border-app-border rounded-btn text-sm font-semibold text-text-sub hover:bg-neutral transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                        Kurangi
                    </button>
                    <button @click="jumlah += 1" class="inline-flex items-center gap-1 px-4 py-2.5 bg-tertiary border border-primary/20 rounded-btn text-sm font-semibold text-primary hover:bg-primary-light transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah
                    </button>
                </div>
            </div>
            <div class="md:col-span-3">
                <button class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">
                    Konfirmasi Update
                </button>
            </div>
        </div>
    </div>
</x-admin-layout>
