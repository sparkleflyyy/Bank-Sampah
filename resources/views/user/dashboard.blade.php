<x-user-layout>
    <x-slot name="header">Ringkasan Aktivitas</x-slot>

    {{-- ===== AKTIVITAS SETORAN ===== --}}
    <section class="mb-10">
        <!-- Section Title -->
        <div class="flex items-center gap-2 mb-6">
            <div class="w-1 h-6 bg-primary rounded-full"></div>
            <h2 class="text-xl font-bold text-text-main">Aktivitas Setoran</h2>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <!-- Card 1: Total Sampah Terkumpul -->
            <div class="bg-white rounded-xl border border-app-border p-5">
                <p class="text-xs font-semibold text-text-muted tracking-wider uppercase mb-3">Total Sampah Terkumpul</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-text-main">{{ number_format($totalBeratSetoran, 1, ',', '.') }}</span>
                    <span class="text-lg font-medium text-text-sub">kg</span>
                </div>
            </div>

            <!-- Card 2: Nilai Setoran (Green card) -->
            <div class="bg-primary-dark rounded-xl p-5 text-white">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-xs font-semibold text-white text-opacity-70 tracking-wider uppercase">Nilai Setoran</p>
                </div>
                <p class="text-xs text-white text-opacity-60 mb-2">Saldo Tersedia</p>
                <span class="text-2xl font-bold">Rp {{ number_format($saldo, 0, ',', '.') }}</span>
            </div>

            <!-- Card 3: Jumlah Setoran -->
            <div class="bg-white rounded-xl border border-app-border p-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-tertiary flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="18" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-3xl font-bold text-text-main">{{ $jumlahSetoran }}</span>
                        <p class="text-xs font-semibold text-text-muted tracking-wider uppercase">Jumlah Setoran</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== PETA LOKASI CABANG ===== --}}
        <div class="bg-white rounded-xl border border-app-border mb-6 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    <h3 class="text-sm font-bold text-text-main">Lokasi Cabang Bank Sampah</h3>
                </div>
                <span class="px-2.5 py-1 bg-tertiary text-primary text-[11px] font-bold rounded-full">{{ $cabangList->count() }} Cabang</span>
            </div>
            <div id="map-cabang" style="height: 380px; z-index: 0;"></div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Set view center to the first branch or default Bandung
            const centerLat = {{ $cabangList->first() ? $cabangList->first()->latitude : -6.9175 }};
            const centerLng = {{ $cabangList->first() ? $cabangList->first()->longitude : 107.6191 }};
            const map = L.map('map-cabang').setView([centerLat, centerLng], 12);

            // Tile layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19
            }).addTo(map);

            // Custom green marker icon
            const greenIcon = L.divIcon({
                className: '',
                html: '<div style="background:#3B6D11;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;"><div style="transform:rotate(45deg);color:#fff;font-weight:700;font-size:14px;">♻</div></div>',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -34]
            });

            // Dynamic branch data from database
            const branches = (@json($cabangList)).map(function(c) {
                return {
                    name: c.nama_cabang,
                    lat: parseFloat(c.latitude),
                    lng: parseFloat(c.longitude),
                    address: c.alamat,
                    hours: '08:00 - 16:00 WIB'
                };
            });

            let userLat = null, userLng = null;

            function calcDistance(lat1, lng1, lat2, lng2) {
                const R = 6371;
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLng = (lng2 - lng1) * Math.PI / 180;
                const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                          Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                          Math.sin(dLng/2) * Math.sin(dLng/2);
                return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            }

            function buildPopup(b) {
                let distHtml = '<span style="color:#5A7052;font-size:12px;">Mengambil lokasi Anda...</span>';
                if (userLat !== null) {
                    const km = calcDistance(userLat, userLng, b.lat, b.lng);
                    distHtml = '<span style="color:#3B6D11;font-weight:700;font-size:14px;">' + km.toFixed(1) + ' km</span><span style="color:#5A7052;font-size:12px;"> dari lokasi Anda</span>';
                }
                return '<div style="font-family:Inter,sans-serif;min-width:220px;">' +
                    '<div style="font-weight:700;font-size:14px;color:#1A2E0F;margin-bottom:8px;">' + b.name + '</div>' +
                    '<div style="display:flex;align-items:start;gap:6px;margin-bottom:6px;">' +
                        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#5A7052" stroke-width="2" style="flex-shrink:0;margin-top:2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>' +
                        '<span style="color:#5A7052;font-size:12px;">' + b.address + '</span>' +
                    '</div>' +
                    '<div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;">' +
                        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#5A7052" stroke-width="2" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' +
                        '<span style="color:#5A7052;font-size:12px;">' + b.hours + '</span>' +
                    '</div>' +
                    '<div style="background:#EAF3DE;border-radius:8px;padding:8px 10px;display:flex;align-items:center;gap:6px;">' +
                        '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B6D11" stroke-width="2" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>' +
                        distHtml +
                    '</div>' +
                '</div>';
            }

            // Add markers
            const markers = branches.map(b => {
                return L.marker([b.lat, b.lng], { icon: greenIcon })
                    .addTo(map)
                    .bindPopup(buildPopup(b));
            });

            // Get user location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(pos) {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;

                    // User marker
                    const userIcon = L.divIcon({
                        className: '',
                        html: '<div style="background:#3b82f6;width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 3px rgba(59,130,246,0.3);"></div>',
                        iconSize: [16, 16],
                        iconAnchor: [8, 8]
                    });
                    L.marker([userLat, userLng], { icon: userIcon }).addTo(map)
                        .bindPopup('<div style="font-family:Inter,sans-serif;font-weight:600;font-size:13px;color:#1A2E0F;">📍 Lokasi Anda</div>');

                    // Update all popups with distance
                    markers.forEach((marker, i) => {
                        marker.setPopupContent(buildPopup(branches[i]));
                    });
                });
            }
        });
        </script>

        <!-- Setoran Terbaru Table -->
        <div class="bg-white rounded-xl border border-app-border">
            <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
                <h3 class="text-sm font-bold text-text-main">Setoran Terbaru</h3>
                <a href="{{ route('user.setoran') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-app-border">
                            <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</th>
                            <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Material</th>
                            <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat</th>
                            <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nilai</th>
                            <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border">
                        @forelse($setoranTerbaru as $setoran)
                            <tr class="hover:bg-neutral transition">
                                <td class="px-5 py-3.5 text-text-sub">{{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-3.5 font-medium text-text-main">{{ $setoran->sampah ? $setoran->sampah->nama_sampah : 'Jenis Sampah' }}</td>
                                <td class="px-5 py-3.5 text-text-sub">{{ number_format($setoran->berat, 1, ',', '.') }} kg</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-text-main">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($setoran->status == 'diverifikasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                                    @elseif($setoran->status == 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-yellow-100 text-yellow-700">Proses</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-red-100 text-red-700">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-text-muted text-sm">Belum ada transaksi setoran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ===== AKTIVITAS PEMBELIAN ===== --}}
    <section>
        <!-- Section Title -->
        <div class="flex items-center gap-2 mb-6">
            <div class="w-1 h-6 bg-amber-400 rounded-full"></div>
            <h2 class="text-xl font-bold text-text-main">Aktivitas Pembelian</h2>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <!-- Card 1: Total Pembelian -->
            <div class="bg-white rounded-xl border border-app-border p-5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Pembelian</p>
                        <p class="text-2xl font-bold text-text-main">{{ $totalPembelian }}</p>
                        <p class="text-xs text-text-muted">Seluruh Transaksi</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Berat Dibeli -->
            <div class="bg-white rounded-xl border border-app-border p-5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat Dibeli</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-2xl font-bold text-text-main">{{ number_format($totalBeratPembelian, 1, ',', '.') }}</span>
                            <span class="text-sm font-medium text-text-sub">kg</span>
                        </div>
                        <p class="text-xs text-text-muted">Material Daur Ulang</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Pengeluaran -->
            <div class="bg-white rounded-xl border border-app-border p-5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Pengeluaran</p>
                        <p class="text-2xl font-bold text-text-main">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                        <p class="text-xs text-text-muted">Total Belanja Terbayar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pembelian Terbaru Table -->
        <div class="bg-white rounded-xl border border-app-border">
            <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
                <h3 class="text-sm font-bold text-text-main">Pembelian Terbaru</h3>
                <a href="{{ route('user.pembelian') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition">Kelola Pesanan</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-app-border">
                            <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Order ID</th>
                            <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Produk</th>
                            <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total</th>
                            <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border">
                        @forelse($pembelianTerbaru as $pembelian)
                            <tr class="hover:bg-neutral transition">
                                <td class="px-5 py-3.5 text-text-sub font-mono text-xs">#PM-{{ $pembelian->id }}</td>
                                <td class="px-5 py-3.5 font-medium text-text-main">{{ $pembelian->produkMarketplace ? $pembelian->produkMarketplace->nama_produk : 'Produk' }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-text-main">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($pembelian->status == 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-700">Selesai</span>
                                    @elseif($pembelian->status == 'dikonfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-blue-100 text-blue-700">Dikonfirmasi</span>
                                    @elseif($pembelian->status == 'dibayar')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-purple-100 text-purple-700">Dibayar</span>
                                    @elseif($pembelian->status == 'menunggu_pembayaran')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-yellow-100 text-yellow-700">Menunggu</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-red-100 text-red-700">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-text-muted text-sm">Belum ada transaksi pembelian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-user-layout>
