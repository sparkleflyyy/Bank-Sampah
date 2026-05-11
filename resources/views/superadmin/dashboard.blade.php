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
                    <p class="text-3xl font-bold text-text-main mt-1">24</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        <span class="text-[11px] font-semibold text-green-600">+2 bulan ini</span>
                    </div>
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
                    <p class="text-3xl font-bold text-text-main mt-1">3.842</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        <span class="text-[11px] font-semibold text-green-600">+128 bulan ini</span>
                    </div>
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
                    <p class="text-3xl font-bold text-text-main mt-1">12.4<span class="text-lg text-text-muted ml-0.5">Ton</span></p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        <span class="text-[11px] font-semibold text-green-600">+8.2% dari bulan lalu</span>
                    </div>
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
                    <p class="text-3xl font-bold mt-1">Rp 48.5<span class="text-lg text-white/60 ml-0.5">Jt</span></p>
                    <div class="flex items-center gap-1 mt-2">
                        <span class="px-2 py-0.5 rounded-full bg-green-400/20 text-green-300 text-[10px] font-bold">+12.4%</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </div>
            </div>
        </div>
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
                <select class="px-2.5 py-1.5 border border-app-border rounded-lg text-xs bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <option>6 Bulan</option>
                    <option>12 Bulan</option>
                </select>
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
                    <p class="text-[11px] text-text-muted mt-0.5">Berdasarkan volume bulan ini</p>
                </div>
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M18.75 4.236c.982.143 1.954.317 2.916.52A6.003 6.003 0 0016.27 9.728M18.75 4.236V4.5c0 2.108-.966 3.99-2.48 5.228m0 0a6.04 6.04 0 01-2.023 1.136 5.963 5.963 0 01-4.494 0 6.04 6.04 0 01-2.023-1.136"/></svg>
            </div>
            <div class="space-y-3">
                @php
                    $topCabang = [
                        ['name'=>'Bandung Central','vol'=>'3,450','pct'=>92,'color'=>'bg-primary'],
                        ['name'=>'Jakarta Kemang','vol'=>'2,710','pct'=>72,'color'=>'bg-primary'],
                        ['name'=>'Surabaya Timur','vol'=>'1,890','pct'=>50,'color'=>'bg-amber-500'],
                        ['name'=>'Semarang Barat','vol'=>'1,540','pct'=>41,'color'=>'bg-amber-500'],
                        ['name'=>'Yogyakarta Kota','vol'=>'1,220','pct'=>32,'color'=>'bg-red-400'],
                    ];
                @endphp
                @foreach($topCabang as $idx => $cab)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-md {{ $idx < 3 ? 'bg-primary-dark' : 'bg-gray-200' }} flex items-center justify-center text-[10px] font-bold {{ $idx < 3 ? 'text-white' : 'text-text-muted' }}">{{ $idx + 1 }}</span>
                            <span class="text-xs font-semibold text-text-main">{{ $cab['name'] }}</span>
                        </div>
                        <span class="text-[11px] font-bold text-text-sub">{{ $cab['vol'] }} Kg</span>
                    </div>
                    <div class="w-full bg-tertiary rounded-full h-1.5 ml-7">
                        <div class="{{ $cab['color'] }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $cab['pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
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
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 mt-4">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-primary"></span><span class="text-[11px] text-text-sub">Plastik — 42%</span></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span><span class="text-[11px] text-text-sub">Kertas — 28%</span></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span><span class="text-[11px] text-text-sub">Logam — 18%</span></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-red-400"></span><span class="text-[11px] text-text-sub">Kaca — 12%</span></div>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-text-main">Aktivitas Terbaru</h3>
                    <p class="text-[11px] text-text-muted mt-0.5">Log aktivitas penting dari seluruh cabang</p>
                </div>
                <button class="text-xs font-semibold text-primary hover:text-primary-dark transition">Lihat Semua</button>
            </div>
            <div class="space-y-0">
                @php
                    $activities = [
                        ['icon'=>'truck','color'=>'bg-primary/10 text-primary','title'=>'Penjualan sampah plastik sebesar 500 Kg','loc'=>'Jakarta Kemang','time'=>'2 jam lalu'],
                        ['icon'=>'user-plus','color'=>'bg-blue-500/10 text-blue-500','title'=>'Akun cabang baru berhasil ditambahkan','loc'=>'Bandung Utara','time'=>'5 jam lalu'],
                        ['icon'=>'alert','color'=>'bg-amber-500/10 text-amber-500','title'=>'Stok gudang hampir penuh (92%)','loc'=>'Surabaya Timur','time'=>'8 jam lalu'],
                        ['icon'=>'check','color'=>'bg-green-500/10 text-green-500','title'=>'Setoran sampah kertas 120 Kg diverifikasi','loc'=>'Semarang Barat','time'=>'12 jam lalu'],
                        ['icon'=>'coin','color'=>'bg-purple-500/10 text-purple-500','title'=>'Pembayaran nasabah Rp 2.450.000 diproses','loc'=>'Bandung Central','time'=>'1 hari lalu'],
                    ];
                @endphp
                @foreach($activities as $act)
                <div class="flex items-start gap-3.5 py-3 border-b border-app-border last:border-0">
                    <div class="w-9 h-9 rounded-lg {{ $act['color'] }} flex items-center justify-center flex-shrink-0 mt-0.5">
                        @if($act['icon']==='truck')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125v-5.25a2.25 2.25 0 00-.659-1.591l-2.56-2.56A2.25 2.25 0 0016.09 6H3.375A1.125 1.125 0 002.25 7.125v10.5"/></svg>
                        @elseif($act['icon']==='user-plus')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                        @elseif($act['icon']==='alert')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        @elseif($act['icon']==='check')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif($act['icon']==='coin')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-text-main">{{ $act['title'] }}</p>
                        <p class="text-[11px] text-text-muted mt-0.5">{{ $act['loc'] }}</p>
                    </div>
                    <span class="text-[10px] text-text-muted whitespace-nowrap flex-shrink-0">{{ $act['time'] }}</span>
                </div>
                @endforeach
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
                labels: ['Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr'],
                datasets: [{
                    label: 'Volume (Kg)',
                    data: [1850, 2100, 1720, 2450, 2180, 2650],
                    backgroundColor: 'rgba(30, 81, 40, 0.8)',
                    borderRadius: 6,
                    barThickness: 32,
                }, {
                    label: 'Target',
                    data: [2000, 2000, 2000, 2500, 2500, 2500],
                    type: 'line',
                    borderColor: 'rgba(245, 158, 11, 0.7)',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top', align: 'end', labels: { boxWidth: 12, font: { size: 11 }, padding: 16 } } },
                scales: {
                    y: { beginAtZero: true, ticks: { font: { size: 10 }, color: '#9ca3af' }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { ticks: { font: { size: 11 }, color: '#6b7280' }, grid: { display: false } }
                }
            }
        });

        // Komposisi Sampah
        new Chart(document.getElementById('chartKomposisi'), {
            type: 'doughnut',
            data: {
                labels: ['Plastik', 'Kertas', 'Logam', 'Kaca'],
                datasets: [{
                    data: [42, 28, 18, 12],
                    backgroundColor: ['#1e5128', '#f59e0b', '#3b82f6', '#f87171'],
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
    });
    </script>
</x-superadmin-layout>
