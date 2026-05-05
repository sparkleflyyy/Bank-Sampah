<x-user-layout>
    <x-slot name="header">Riwayat Setoran Saya</x-slot>

    {{-- ===== FILTER BAR ===== --}}
    <!-- TODO: Wire up filters to controller query params -->
    <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Bulan & Tahun -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Bulan & Tahun</label>
                <div class="relative">
                    <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option>Januari 2024</option>
                        <option>Februari 2024</option>
                        <option>Maret 2024</option>
                        <option>April 2024</option>
                        <option>Mei 2024</option>
                        <option>Juni 2024</option>
                        <option>Juli 2024</option>
                        <option>Agustus 2024</option>
                        <option>September 2024</option>
                        <option>Oktober 2024</option>
                        <option>November 2024</option>
                        <option>Desember 2024</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Jenis Sampah -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
                <div class="relative">
                    <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option>Semua Jenis</option>
                        <option>Kertas</option>
                        <option>Plastik</option>
                        <option>Logam</option>
                        <option>Kaca</option>
                        <option>Kardus</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Cari Transaksi -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Cari Transaksi</label>
                <div class="relative">
                    <div class="absolute left-3.5 top-1/2 transform -translate-y-1/2 pointer-events-none">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        placeholder="ID Transaksi atau catatan..."
                        class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm text-text-main placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"
                    />
                </div>
            </div>

            <!-- Filter Button -->
            <div>
                <button class="w-full py-2.5 px-6 bg-primary hover:bg-primary-dark text-white font-semibold rounded-btn transition duration-200 shadow-sm hover:shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>
            </div>
        </div>
    </div>

    {{-- ===== DETAIL SETORAN ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <div>
                <h3 class="text-base font-bold text-text-main">Detail Setoran</h3>
                <!-- TODO: Wire up dynamic count from controller -->
                <p class="text-xs text-text-muted mt-0.5">Menampilkan 12 data setoran terakhir</p>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2 border border-app-border rounded-btn text-sm font-medium text-text-main hover:bg-neutral transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Unduh Riwayat
            </button>
        </div>

        <!-- Table -->
        <!-- TODO: Replace static rows with foreach loop from controller data -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat (Kg)</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Harga/Kg</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    <!-- Row 1 -->
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 text-text-sub">12 Maret 2024</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Kertas</span>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">15.5 kg</td>
                        <td class="px-5 py-3.5 text-text-sub">Rp 3.000</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp 46.500</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 text-text-sub">10 Maret 2024</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-orange-100 text-orange-700">Plastik</span>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">4.2 kg</td>
                        <td class="px-5 py-3.5 text-text-sub">Rp 5.500</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp 23.100</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 text-text-sub">08 Maret 2024</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800">Logam</span>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">12.0 kg</td>
                        <td class="px-5 py-3.5 text-text-sub">Rp 12.000</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp 144.000</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-yellow-100 text-yellow-700">Proses</span>
                        </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 text-text-sub">05 Maret 2024</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-sky-100 text-sky-700">Kaca</span>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">8.5 kg</td>
                        <td class="px-5 py-3.5 text-text-sub">Rp 2.500</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp 21.250</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                        </td>
                    </tr>
                    <!-- Row 5 -->
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 text-text-sub">02 Maret 2024</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-lime-100 text-lime-700">Kardus</span>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">20.0 kg</td>
                        <td class="px-5 py-3.5 text-text-sub">Rp 3.500</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp 70.000</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-user-layout>
