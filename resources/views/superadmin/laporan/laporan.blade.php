<x-superadmin-layout>
    <x-slot name="header">Laporan</x-slot>

    {{-- FILTER BAR --}}
    <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <form method="GET" action="{{ route('superadmin.laporan') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Cabang</label>
                <select name="cabang_id" class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-44">
                    <option value="">Semua Cabang</option>
                    @foreach($cabangList as $cab)
                        <option value="{{ $cab->id }}" {{ $cabangId == $cab->id ? 'selected' : '' }}>{{ $cab->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Periode</label>
                <select name="periode" class="px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-40">
                    <option value="bulan_ini" {{ $periode === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="3_bulan" {{ $periode === '3_bulan' ? 'selected' : '' }}>3 Bulan</option>
                    <option value="6_bulan" {{ $periode === '6_bulan' ? 'selected' : '' }}>6 Bulan</option>
                    <option value="1_tahun" {{ $periode === '1_tahun' ? 'selected' : '' }}>1 Tahun</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
                    Filter
                </button>
                @if($cabangId || $periode !== 'bulan_ini')
                <a href="{{ route('superadmin.laporan') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-text-sub text-sm font-semibold rounded-btn transition">Reset</a>
                @endif
            </div>
        </form>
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
            <p class="text-[11px] text-text-muted mt-0.5">Detail transaksi setoran per cabang & jenis sampah</p>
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
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Terakhir Setoran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @forelse($rekapData as $idx => $d)
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3 text-text-sub">{{ $rekapData->firstItem() + $idx }}</td>
                        <td class="px-5 py-3 font-medium text-text-main">{{ $d->nama_cabang }}</td>
                        <td class="px-5 py-3">
                            @php
                                $badgeClass = match($d->jenis_sampah) {
                                    'Plastik' => 'bg-blue-100 text-blue-700',
                                    'Kertas'  => 'bg-amber-100 text-amber-700',
                                    'Logam'   => 'bg-gray-200 text-gray-700',
                                    'Kaca'    => 'bg-cyan-100 text-cyan-700',
                                    default   => 'bg-purple-100 text-purple-700',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeClass }}">{{ $d->jenis_sampah }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-semibold text-text-main">{{ number_format($d->total_volume, 1) }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-primary">Rp {{ number_format($d->total_nilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-text-sub text-xs">{{ $d->terakhir_setoran ? \Carbon\Carbon::parse($d->terakhir_setoran)->translatedFormat('d M Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-text-muted text-sm">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            Tidak ada data untuk periode dan filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($grandTotalVolume > 0)
                <tfoot>
                    <tr class="bg-primary-dark text-white">
                        <td colspan="3" class="px-5 py-3 font-bold text-sm">Total Keseluruhan</td>
                        <td class="px-5 py-3 text-right font-bold text-sm">{{ number_format($grandTotalVolume, 1) }}</td>
                        <td class="px-5 py-3 text-right font-bold text-sm">Rp {{ number_format($grandTotalNilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($rekapData->hasPages())
        <div class="px-5 py-3 border-t border-app-border">
            {{ $rekapData->links() }}
        </div>
        @else
        <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
            <p class="text-xs text-text-muted">Menampilkan {{ $rekapData->count() }} dari {{ $rekapData->total() }} data</p>
        </div>
        @endif
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cabangLabels = @json($chartCabangLabels);
        const cabangData = @json($chartCabangData);
        const kompoLabels = @json($chartKompoLabels);
        const kompoData = @json($chartKompoData);

        // Bar Chart — Volume per Cabang
        if (cabangData.length > 0) {
            const barColors = cabangData.map((_, i) => {
                const shades = ['#166534', '#15803d', '#22c55e', '#86efac', '#bbf7d0'];
                return shades[i % shades.length];
            });
            new Chart(document.getElementById('chartCabang'), {
                type: 'bar',
                data: {
                    labels: cabangLabels,
                    datasets: [{ label: 'Volume (Kg)', data: cabangData, backgroundColor: barColors, borderRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { font: { size: 10 } }, grid: { color: 'rgba(0,0,0,0.04)' } }, x: { ticks: { font: { size: 10 } }, grid: { display: false } } } }
            });
        }

        // Doughnut Chart — Komposisi Jenis Sampah
        if (kompoData.length > 0) {
            const doughnutColors = ['#3b82f6', '#f59e0b', '#6b7280', '#06b6d4', '#8b5cf6', '#f87171'];
            new Chart(document.getElementById('chartKomposisi'), {
                type: 'doughnut',
                data: {
                    labels: kompoLabels,
                    datasets: [{ data: kompoData, backgroundColor: doughnutColors.slice(0, kompoData.length), borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
            });
        }
    });
    </script>
</x-superadmin-layout>
