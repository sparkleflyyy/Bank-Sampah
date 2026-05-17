<x-superadmin-layout>
    <x-slot name="header">Laporan</x-slot>

    {{-- FILTER BAR --}}
    <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Cabang</label>
                <select class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-44">
                    <option>Semua Cabang</option><option>Bandung Central</option><option>Jakarta Kemang</option><option>Surabaya Timur</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Periode</label>
                <select class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-40">
                    <option>Bulan Ini</option><option>3 Bulan</option><option>6 Bulan</option><option>1 Tahun</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Jenis Sampah</label>
                <select class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-40">
                    <option>Semua Jenis</option><option>Plastik</option><option>Kertas</option><option>Logam</option><option>Kaca</option>
                </select>
            </div>
            <div class="ml-auto flex gap-2">
                <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Export PDF
                </button>
                <button class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M10.875 12c-.621 0-1.125.504-1.125 1.125M12 10.875c-.621 0-1.125.504-1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 1.5c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5"/></svg>
                    Export Excel
                </button>
            </div>
        </div>
    </div>

    {{-- CHARTS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Bar Chart --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-sm font-bold text-text-main mb-1">Perbandingan Volume per Cabang</h3>
            <p class="text-[11px] text-text-muted mb-4">Total sampah masuk (Kg) per cabang</p>
            <div class="h-64">
                <canvas id="chartCabang"></canvas>
            </div>
        </div>
        {{-- Doughnut Chart --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-sm font-bold text-text-main mb-1">Komposisi Jenis Sampah</h3>
            <p class="text-[11px] text-text-muted mb-4">Persentase berdasarkan jenis sampah</p>
            <div class="h-64 flex items-center justify-center">
                <canvas id="chartKomposisi"></canvas>
            </div>
        </div>
    </div>

    {{-- DATA TABLE --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="px-5 py-4 border-b border-app-border">
            <h3 class="text-sm font-bold text-text-main">Rekapitulasi Data</h3>
            <p class="text-[11px] text-text-muted mt-0.5">Detail transaksi setoran dan penjualan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">No</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Cabang</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Volume (Kg)</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nilai (Rp)</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Periode</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @php
                        $data = [
                            ['no'=>1,'cab'=>'Bandung Central','jenis'=>'Plastik','vol'=>'1,250.5','nilai'=>'3,751,500','period'=>'Mei 2024'],
                            ['no'=>2,'cab'=>'Bandung Central','jenis'=>'Kertas','vol'=>'890.0','nilai'=>'1,602,000','period'=>'Mei 2024'],
                            ['no'=>3,'cab'=>'Jakarta Kemang','jenis'=>'Plastik','vol'=>'980.3','nilai'=>'2,450,750','period'=>'Mei 2024'],
                            ['no'=>4,'cab'=>'Jakarta Kemang','jenis'=>'Logam','vol'=>'245.8','nilai'=>'2,949,600','period'=>'Mei 2024'],
                            ['no'=>5,'cab'=>'Surabaya Timur','jenis'=>'Plastik','vol'=>'1,100.0','nilai'=>'3,520,000','period'=>'Mei 2024'],
                            ['no'=>6,'cab'=>'Surabaya Timur','jenis'=>'Kaca','vol'=>'320.5','nilai'=>'480,750','period'=>'Mei 2024'],
                            ['no'=>7,'cab'=>'Semarang Barat','jenis'=>'Kertas','vol'=>'670.2','nilai'=>'1,474,440','period'=>'Mei 2024'],
                            ['no'=>8,'cab'=>'Semarang Barat','jenis'=>'Logam','vol'=>'185.0','nilai'=>'2,220,000','period'=>'Mei 2024'],
                        ];
                    @endphp
                    @foreach($data as $d)
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3 text-text-sub">{{ $d['no'] }}</td>
                        <td class="px-5 py-3 font-medium text-text-main">{{ $d['cab'] }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ $d['jenis']==='Plastik' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $d['jenis']==='Kertas' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $d['jenis']==='Logam' ? 'bg-gray-200 text-gray-700' : '' }}
                                {{ $d['jenis']==='Kaca' ? 'bg-cyan-100 text-cyan-700' : '' }}
                            ">{{ $d['jenis'] }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-semibold text-text-main">{{ $d['vol'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-primary">Rp {{ $d['nilai'] }}</td>
                        <td class="px-5 py-3 text-text-sub text-xs">{{ $d['period'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-primary-dark text-white">
                        <td colspan="3" class="px-5 py-3 font-bold text-sm">Total Keseluruhan</td>
                        <td class="px-5 py-3 text-right font-bold text-sm">5,642.3</td>
                        <td class="px-5 py-3 text-right font-bold text-sm">Rp 18,449,040</td>
                        <td class="px-5 py-3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        {{-- PAGINATION --}}
        <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
            <p class="text-xs text-text-muted">Menampilkan 1-8 dari 24 data</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-primary text-white">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">3</button>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('chartCabang'), {
            type: 'bar',
            data: {
                labels: ['Bandung Central', 'Jakarta Kemang', 'Surabaya Timur', 'Semarang Barat'],
                datasets: [{
                    label: 'Volume (Kg)',
                    data: [2140.5, 1226.1, 1420.5, 855.2],
                    backgroundColor: ['#166534', '#15803d', '#22c55e', '#86efac'],
                    borderRadius: 6
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });

        new Chart(document.getElementById('chartKomposisi'), {
            type: 'doughnut',
            data: {
                labels: ['Plastik', 'Kertas', 'Logam', 'Kaca'],
                datasets: [{
                    data: [3330.8, 1560.2, 430.8, 320.5],
                    backgroundColor: ['#3b82f6', '#f59e0b', '#6b7280', '#06b6d4'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
</x-superadmin-layout>
