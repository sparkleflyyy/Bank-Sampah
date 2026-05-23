<x-superadmin-layout>
    <x-slot name="header">Dashboard</x-slot>

    {{-- METRIC CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Cabang Aktif --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-primary/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Cabang</p>
                    <p class="text-3xl font-bold text-text-main mt-1">{{ $totalCabangAktif }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Nasabah --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-blue-500/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Nasabah</p>
                    <p class="text-3xl font-bold text-text-main mt-1">{{ number_format($totalNasabah) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Sampah --}}
        <div class="bg-white rounded-xl border border-app-border p-5 relative overflow-hidden">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-amber-500/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Sampah Terkumpul</p>
                    <p class="text-3xl font-bold text-text-main mt-1">{{ number_format($totalSampahKg, 1) }}<span class="text-lg text-text-muted ml-0.5">Kg</span></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="bg-primary-dark rounded-xl p-5 relative overflow-hidden text-white">
            <div class="absolute -top-3 -right-3 w-16 h-16 bg-white/5 rounded-full"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase">Total Transaksi</p>
                    <p class="text-3xl font-bold mt-1">Rp {{ number_format($totalTransaksiRp, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PETA LOKASI CABANG ===== --}}
    <div class="bg-white rounded-xl border border-app-border mb-6 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                <h3 class="text-sm font-bold text-text-main">Peta Sebaran Cabang Bank Sampah</h3>
            </div>
            <span class="px-2.5 py-1 bg-tertiary text-primary text-[11px] font-bold rounded-full">{{ count($cabangMap) }} Cabang Terdaftar</span>
        </div>
        <div id="map-cabang" style="height: 380px; z-index: 0;"></div>
    </div>

    {{-- MIDDLE ROW: Chart + Top Cabang --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        {{-- Grafik Tren Setoran --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-text-main">Tren Setoran Bulanan</h3>
                    <p class="text-[11px] text-text-muted mt-0.5">Volume sampah masuk 6 bulan terakhir</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="chartSetoran"></canvas>
            </div>
        </div>

        {{-- Top 5 Cabang --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-text-main">Top 5 Cabang</h3>
                    <p class="text-[11px] text-text-muted mt-0.5">Berdasarkan volume setoran</p>
                </div>
            </div>
            <div class="space-y-3">
                @forelse($topCabang as $idx => $cab)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-md {{ $idx < 3 ? 'bg-primary-dark' : 'bg-gray-200' }} flex items-center justify-center text-[10px] font-bold {{ $idx < 3 ? 'text-white' : 'text-text-muted' }}">{{ $idx + 1 }}</span>
                            <span class="text-xs font-semibold text-text-main">{{ $cab->nama_cabang }}</span>
                        </div>
                        <span class="text-[11px] font-bold text-text-sub">{{ number_format($cab->total_kg, 1) }} Kg</span>
                    </div>
                    <div class="w-full bg-tertiary rounded-full h-1.5 ml-7">
                        <div class="{{ $idx < 3 ? 'bg-primary' : ($idx < 4 ? 'bg-amber-500' : 'bg-red-400') }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $maxKg > 0 ? round(($cab->total_kg / $maxKg) * 100) : 0 }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-text-muted text-center py-4">Belum ada data setoran.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BOTTOM ROW: Komposisi Sampah + Aktivitas --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Komposisi Jenis Sampah --}}
        <div class="bg-white rounded-xl border border-app-border p-5">
            <h3 class="text-sm font-bold text-text-main mb-1">Komposisi Sampah</h3>
            <p class="text-[11px] text-text-muted mb-4">Distribusi jenis sampah seluruh cabang</p>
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
                    <span class="text-[11px] text-text-sub">{{ $label }} — {{ round(($komposisiData[$i] / $totalKompo) * 100) }}%</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-text-main">Aktivitas Terbaru</h3>
                    <p class="text-[11px] text-text-muted mt-0.5">Setoran terakhir dari seluruh cabang</p>
                </div>
            </div>
            <div class="space-y-0">
                @forelse($aktivitas as $act)
                <div class="flex items-start gap-3.5 py-3 border-b border-app-border last:border-0">
                    <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-text-main">
                            Setoran {{ $act->sampah?->jenis_sampah ?? 'Sampah' }} sebesar {{ number_format($act->berat, 1) }} Kg
                        </p>
                        <p class="text-[11px] text-text-muted mt-0.5">
                            {{ $act->cabang?->nama_cabang ?? '-' }} • {{ $act->user?->name ?? '-' }}
                        </p>
                    </div>
                    <span class="text-[10px] text-text-muted whitespace-nowrap flex-shrink-0">
                        {{ $act->tanggal_setoran ? $act->tanggal_setoran->diffForHumans() : '-' }}
                    </span>
                </div>
                @empty
                <p class="text-xs text-text-muted text-center py-6">Belum ada aktivitas setoran.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tren Setoran
        new Chart(document.getElementById('chartSetoran'), {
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

        // Komposisi Sampah
        const kompoLabels = @json($komposisiLabels);
        const kompoData = @json($komposisiData);
        const kompoColors = ['#1e5128', '#f59e0b', '#3b82f6', '#f87171', '#8b5cf6', '#06b6d4'];

        if (kompoData.length > 0) {
            new Chart(document.getElementById('chartKomposisi'), {
                type: 'doughnut',
                data: {
                    labels: kompoLabels,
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

        // ===== INIISALISASI PETA LOKASI CABANG =====
        const cabangData = @json($cabangMap);
        let defaultCenter = [-6.9175, 107.6191]; // Default Bandung
        let zoomLevel = 12;

        // Jika ada data cabang dengan koordinat valid, tengahkan ke cabang pertama
        const validCabang = cabangData.filter(c => c.latitude && c.longitude);
        if (validCabang.length > 0) {
            defaultCenter = [parseFloat(validCabang[0].latitude), parseFloat(validCabang[0].longitude)];
        }

        const map = L.map('map-cabang').setView(defaultCenter, zoomLevel);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        }).addTo(map);

        // Custom green marker icon
        const greenIcon = L.divIcon({
            className: '',
            html: '<div style="background:#1e5128;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;"><div style="transform:rotate(45deg);color:#fff;font-weight:700;font-size:14px;">♻</div></div>',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -34]
        });

        // Add markers dynamically
        const bounds = [];
        validCabang.forEach(c => {
            const lat = parseFloat(c.latitude);
            const lng = parseFloat(c.longitude);
            const markerPos = [lat, lng];
            bounds.push(markerPos);

            const popupContent = `
                <div style="font-family:Inter,sans-serif;min-width:200px;">
                    <div style="font-weight:700;font-size:13px;color:#1A2E0F;margin-bottom:6px;">${c.nama_cabang}</div>
                    <div style="display:flex;align-items:start;gap:6px;margin-bottom:6px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#5A7052" stroke-width="2" style="flex-shrink:0;margin-top:2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span style="color:#5A7052;font-size:11px;">${c.alamat || '-'}</span>
                    </div>
                </div>
            `;

            L.marker(markerPos, { icon: greenIcon })
                .addTo(map)
                .bindPopup(popupContent);
        });

        // Sesuaikan view map agar mencakup seluruh marker cabang yang valid
        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [40, 40] });
        } else if (bounds.length === 1) {
            map.setView(bounds[0], 14);
        }
    });
    </script>
</x-superadmin-layout>
