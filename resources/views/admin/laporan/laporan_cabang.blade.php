<x-admin-layout>
    <x-slot name="header">Laporan Cabang</x-slot>

    {{-- ===== FILTER BAR ===== --}}
    <div class="bg-white rounded-xl border border-app-border p-5 mb-6 print:hidden">
        <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap items-end gap-4">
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
                    Tampilkan
                </button>
                @if($periode !== 'bulan_ini')
                <a href="{{ route('admin.laporan') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-text-sub text-sm font-semibold rounded-btn transition">Reset</a>
                @endif
            </div>
            <div class="flex gap-2 ml-auto">
                <button type="button" onclick="window.print()" class="px-3 py-2 border border-app-border rounded-btn text-xs font-medium text-text-sub hover:bg-neutral transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    PDF
                </button>
                <button type="button" onclick="window.print()" class="px-3 py-2 border border-app-border rounded-btn text-xs font-medium text-text-sub hover:bg-neutral transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18.75 12h.008v.008h-.008V12zm-3 0h.008v.008h-.008V12z"/></svg>
                    Print
                </button>
            </div>
        </form>
    </div>

    {{-- ===== PRINT HEADER (hidden on screen, shown on print) ===== --}}
    <div class="hidden print:block mb-6">
        <h1 class="text-xl font-bold text-text-main">Laporan Cabang — {{ $cabang->nama_cabang ?? 'Cabang' }}</h1>
        <p class="text-sm text-text-sub mt-1">
            Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d M Y') }}
        </p>
        <hr class="mt-3 border-app-border">
    </div>

    {{-- ===== PERIODE INFO ===== --}}
    <div class="bg-tertiary rounded-xl border border-primary/20 px-5 py-3 mb-6 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6 print:bg-white print:border-gray-300">
        <div class="flex items-center gap-2">
            <span class="text-sm">📅</span>
            <span class="text-xs font-medium text-text-main">
                Periode: <span class="font-bold text-primary">{{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d M Y') }}</span>
                — <span class="font-bold text-primary">{{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d M Y') }}</span>
            </span>
        </div>
        <div class="hidden sm:block w-px h-5 bg-primary/20"></div>
        <div class="flex items-center gap-2">
            <span class="text-sm">🏢</span>
            <span class="text-xs font-medium text-text-main">Cabang: <span class="font-bold text-primary">{{ $cabang->nama_cabang ?? '-' }}</span></span>
        </div>
    </div>

    {{-- ===== METRIC CARDS / REKAPITULASI ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Setoran --}}
        <div class="bg-primary-dark rounded-xl p-5 text-white relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-white/5 rounded-full"></div>
            <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-2">Total Setoran</p>
            <div class="flex items-baseline gap-1 mb-1">
                <span class="text-3xl font-bold">{{ number_format($totalSetoran) }}</span>
                <span class="text-sm text-white/70">Transaksi</span>
            </div>
        </div>

        {{-- Total Berat Sampah --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-primary/5 rounded-full"></div>
            <div class="flex items-start justify-between mb-2">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Berat Sampah</p>
                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg></div>
            </div>
            <span class="text-2xl font-bold text-text-main">{{ number_format($totalBeratSampah, 1, ',', '.') }}</span>
            <span class="text-sm text-text-muted ml-1">Kg</span>
        </div>

        {{-- Total Pendapatan Penjualan --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-amber-500/5 rounded-full"></div>
            <div class="flex items-start justify-between mb-2">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Pendapatan Penjualan</p>
                <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center"><svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg></div>
            </div>
            <span class="text-2xl font-bold text-text-main">Rp {{ number_format($totalPendapatanPenjualan, 0, ',', '.') }}</span>
        </div>

        {{-- Total Saldo Nasabah --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-blue-500/5 rounded-full"></div>
            <div class="flex items-start justify-between mb-2">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Saldo Nasabah</p>
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center"><svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg></div>
            </div>
            <span class="text-2xl font-bold text-text-main">Rp {{ number_format($totalSaldoNasabah, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- ===== CHARTS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-6 print:hidden">
        {{-- Bar Chart: Tren Setoran --}}
        <div class="lg:col-span-3 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-1">
                <div>
                    <h3 class="text-base font-bold text-text-main">Tren Setoran</h3>
                    <p class="text-xs text-text-muted">Volume setoran per bulan dalam periode terpilih</p>
                </div>
            </div>
            <div class="h-56 mt-4">
                <canvas id="chartTrenSetoran"></canvas>
            </div>
        </div>

        {{-- Doughnut Chart: Komposisi Sampah --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-base font-bold text-text-main mb-1">Komposisi Sampah</h3>
            <p class="text-xs text-text-muted mb-4">Distribusi jenis sampah periode terpilih</p>
            <div class="h-52 flex items-center justify-center">
                <canvas id="chartKomposisiLaporan"></canvas>
            </div>
            @if(count($komposisiLabels) > 0)
            <div class="space-y-2 mt-4">
                @php
                    $chartColors = ['#3b82f6', '#f59e0b', '#6b7280', '#06b6d4', '#8b5cf6', '#f87171'];
                    $totalKompo = array_sum($komposisiData) ?: 1;
                @endphp
                @foreach($komposisiLabels as $i => $label)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-sm" style="background-color: {{ $chartColors[$i % count($chartColors)] }}"></span>
                        <span class="text-xs font-medium text-text-main">{{ ucfirst($label) }}</span>
                    </div>
                    <span class="text-xs font-bold text-text-main">{{ round(($komposisiData[$i] / $totalKompo) * 100) }}%</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ===== TABEL RINCIAN TRANSAKSI ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <h3 class="text-base font-bold text-text-main">Rincian Transaksi Setoran</h3>
            <p class="text-xs text-text-muted">{{ $setoranList->total() }} transaksi ditemukan</p>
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
                    @forelse($setoranList as $idx => $setoran)
                    @php
                        $initials = collect(explode(' ', $setoran->user?->name ?? 'N A'))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                        $avatarColors = ['bg-primary', 'bg-amber-500', 'bg-green-600', 'bg-blue-500', 'bg-purple-500'];
                        $avatarColor = $avatarColors[$setoran->id % count($avatarColors)];
                        $statusClass = match($setoran->status) {
                            'diverifikasi' => 'bg-green-100 text-green-700',
                            'pending'      => 'bg-yellow-100 text-yellow-700',
                            'ditolak'      => 'bg-red-100 text-red-700',
                            default        => 'bg-gray-100 text-gray-700',
                        };
                        $statusLabel = match($setoran->status) {
                            'diverifikasi' => 'Diverifikasi',
                            'pending'      => 'Pending',
                            'ditolak'      => 'Ditolak',
                            default        => ucfirst($setoran->status),
                        };
                        $badgeClass = match($setoran->sampah?->jenis_sampah) {
                            'plastik' => 'bg-blue-100 text-blue-700',
                            'kertas'  => 'bg-amber-100 text-amber-700',
                            'logam'   => 'bg-gray-200 text-gray-700',
                            'kaca'    => 'bg-cyan-100 text-cyan-700',
                            default   => 'bg-purple-100 text-purple-700',
                        };
                    @endphp
                    <tr class="hover:bg-neutral transition {{ $idx % 2 === 1 ? 'bg-neutral' : '' }}">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-{{ str_pad($setoran->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full {{ $avatarColor }} flex items-center justify-center text-white text-[10px] font-bold">{{ $initials }}</div>
                                <span class="font-medium text-text-main">{{ $setoran->user?->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeClass }}">{{ $setoran->sampah?->nama_sampah ?? '-' }}</span></td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ number_format($setoran->berat, 1, ',', '.') }} kg</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusClass }}">{{ $statusLabel }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-text-muted text-sm">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            Tidak ada data transaksi untuk periode yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($grandTotalBerat > 0)
                <tfoot>
                    <tr class="bg-primary-dark text-white">
                        <td colspan="3" class="px-5 py-3 font-bold text-sm">Total Periode Ini</td>
                        <td class="px-5 py-3 font-bold text-sm">{{ number_format($grandTotalBerat, 1, ',', '.') }} kg</td>
                        <td class="px-5 py-3 font-bold text-sm">Rp {{ number_format($grandTotalNilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($setoranList->hasPages())
        <div class="px-5 py-3 border-t border-app-border print:hidden">
            {{ $setoranList->links() }}
        </div>
        @else
        <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
            <p class="text-xs text-text-muted">Menampilkan {{ $setoranList->count() }} dari {{ $setoranList->total() }} transaksi</p>
        </div>
        @endif
    </div>

    {{-- ===== PRINT STYLES ===== --}}
    <style>
        @media print {
            /* Hide sidebar, navbar, and non-essential UI */
            nav, aside, .print\\:hidden { display: none !important; }
            body { background: white !important; }
            main { margin: 0 !important; padding: 0 !important; }
            .rounded-xl { border-radius: 0 !important; }
            .shadow-lg, .shadow-sm { box-shadow: none !important; }
        }
    </style>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const trenLabels = @json($trenLabels);
        const trenData = @json($trenData);
        const kompoLabels = @json($komposisiLabels);
        const kompoData = @json($komposisiData);

        // Bar Chart — Tren Setoran
        if (trenData.length > 0) {
            new Chart(document.getElementById('chartTrenSetoran'), {
                type: 'bar',
                data: {
                    labels: trenLabels,
                    datasets: [{
                        label: 'Volume (Kg)',
                        data: trenData,
                        backgroundColor: 'rgba(30, 81, 40, 0.8)',
                        borderRadius: 6,
                        barThickness: 32,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 10 }, color: '#9ca3af' }, grid: { color: 'rgba(0,0,0,0.04)' } },
                        x: { ticks: { font: { size: 11 }, color: '#6b7280' }, grid: { display: false } }
                    }
                }
            });
        }

        // Doughnut Chart — Komposisi Jenis Sampah
        if (kompoData.length > 0) {
            const doughnutColors = ['#3b82f6', '#f59e0b', '#6b7280', '#06b6d4', '#8b5cf6', '#f87171'];
            new Chart(document.getElementById('chartKomposisiLaporan'), {
                type: 'doughnut',
                data: {
                    labels: kompoLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                    datasets: [{
                        data: kompoData,
                        backgroundColor: doughnutColors.slice(0, kompoData.length),
                        borderWidth: 0,
                        spacing: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
    </script>
</x-admin-layout>
