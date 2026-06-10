<x-admin-layout>
    <x-slot name="header">{{ $cabang->nama_cabang ?? 'Dashboard' }}</x-slot>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Setoran (Kg) --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-primary/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Setoran</p>
                    <p class="text-3xl font-bold text-text-main mt-1">{{ number_format($totalSetoranKg, 1, ',', '.') }}<span class="text-lg text-text-muted ml-0.5">Kg</span></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Nasabah Cabang --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-blue-500/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Nasabah</p>
                    <p class="text-3xl font-bold text-text-main mt-1">{{ number_format($totalNasabah) }}<span class="text-lg text-text-muted ml-0.5">Orang</span></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Pendapatan Penjualan --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-amber-500/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Pendapatan Penjualan</p>
                    <p class="text-3xl font-bold text-text-main mt-1">Rp {{ number_format($totalPendapatanPenjualan, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Saldo Nasabah --}}
        <div class="bg-primary-dark rounded-xl p-5 relative overflow-hidden text-white">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-white/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase">Saldo Nasabah</p>
                    <p class="text-3xl font-bold mt-1">Rp {{ number_format($totalSaldoNasabah, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== CHARTS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        {{-- Bar Chart: Tren Setoran Bulanan --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-text-main">Tren Setoran Bulanan</h3>
                    <p class="text-[11px] text-text-muted mt-0.5">Volume sampah masuk 6 bulan terakhir</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="chartSetoranBulanan"></canvas>
            </div>
        </div>

        {{-- Doughnut Chart: Komposisi Jenis Sampah --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-sm font-bold text-text-main mb-1">Komposisi Sampah</h3>
            <p class="text-[11px] text-text-muted mb-4">Distribusi jenis sampah berdasarkan berat setoran</p>
            <div class="h-52">
                <canvas id="chartKomposisi"></canvas>
            </div>
            @if(count($komposisiLabels) > 0)
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 mt-4">
                @php
                    $chartColors = ['#1e5128', '#f59e0b', '#3b82f6', '#f87171', '#8b5cf6', '#06b6d4'];
                    $totalKompo = array_sum($komposisiData) ?: 1;
                @endphp
                @foreach($komposisiLabels as $i => $label)
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $chartColors[$i % count($chartColors)] }}"></span>
                    <span class="text-[11px] text-text-sub">{{ ucfirst($label) }} — {{ round(($komposisiData[$i] / $totalKompo) * 100) }}%</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ===== TABLE: Transaksi Terbaru ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
            <h3 class="text-base font-bold text-text-main">Transaksi Terbaru</h3>
            <a href="{{ route('admin.setoran') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition">Lihat Semua</a>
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
                    @forelse($transaksiTerbaru as $trx)
                    @php
                        $initials = collect(explode(' ', $trx->user?->name ?? 'N A'))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                        $avatarColors = ['bg-primary', 'bg-amber-500', 'bg-green-600', 'bg-blue-500', 'bg-purple-500'];
                        $avatarColor = $avatarColors[$trx->id % count($avatarColors)];
                        $statusClass = match($trx->status) {
                            'diverifikasi' => 'bg-green-100 text-green-700',
                            'pending'      => 'bg-yellow-100 text-yellow-700',
                            'ditolak'      => 'bg-red-100 text-red-700',
                            default        => 'bg-gray-100 text-gray-700',
                        };
                        $statusLabel = match($trx->status) {
                            'diverifikasi' => 'Diverifikasi',
                            'pending'      => 'Pending',
                            'ditolak'      => 'Ditolak',
                            default        => ucfirst($trx->status),
                        };
                    @endphp
                    <tr class="hover:bg-neutral transition">
                        <td class="px-5 py-3.5 font-mono text-xs text-text-sub">#TRX-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full {{ $avatarColor }} flex items-center justify-center text-white text-[11px] font-bold">{{ $initials }}</div>
                                <span class="font-medium text-text-main">{{ $trx->user?->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-text-sub">{{ $trx->sampah?->nama_sampah ?? '-' }}</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">{{ number_format($trx->berat, 1, ',', '.') }} kg</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $statusClass }}">{{ $statusLabel }}</span></td>
                        <td class="px-5 py-3.5 text-right text-text-muted text-xs">{{ $trx->tanggal_setoran ? $trx->tanggal_setoran->translatedFormat('d M Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-text-muted text-sm">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                            Belum ada transaksi setoran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- FAB --}}
    <a href="{{ route('admin.setoran.create') }}" class="fixed bottom-6 right-6 w-14 h-14 bg-primary hover:bg-primary-dark text-white rounded-full shadow-lg hover:shadow-xl transition flex items-center justify-center z-10">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    </a>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tren Setoran Bulanan (Bar Chart)
        new Chart(document.getElementById('chartSetoranBulanan'), {
            type: 'bar',
            data: {
                labels: @json($trenLabels),
                datasets: [{
                    label: 'Volume (Kg)',
                    data: @json($trenSetoran),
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

        // Komposisi Sampah (Doughnut Chart)
        const kompoLabels = @json($komposisiLabels);
        const kompoData = @json($komposisiData);
        const kompoColors = ['#1e5128', '#f59e0b', '#3b82f6', '#f87171', '#8b5cf6', '#06b6d4'];

        if (kompoData.length > 0) {
            new Chart(document.getElementById('chartKomposisi'), {
                type: 'doughnut',
                data: {
                    labels: kompoLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                    datasets: [{
                        data: kompoData,
                        backgroundColor: kompoColors.slice(0, kompoData.length),
                        borderWidth: 0,
                        spacing: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
    </script>
</x-admin-layout>
