<x-admin-layout>
    <x-slot name="header">Pesanan Masuk</x-slot>

    <div x-data="{
        tab: '{{ request('status', 'menunggu') }}',
        selectedPesanan: null,
        fmt(n) { return new Intl.NumberFormat('id-ID').format(n); }
    }">

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ===== STATUS TABS ===== --}}
    <div class="mb-6">
        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Status Pesanan</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.penjualan', ['status' => '']) }}" @click="tab='menunggu'" :class="tab==='menunggu' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Menunggu <span class="ml-1 text-xs opacity-70">({{ $countMenunggu }})</span></a>
            <a href="{{ route('admin.penjualan', ['status' => 'dikonfirmasi']) }}" @click="tab='dikonfirmasi'" :class="tab==='dikonfirmasi' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Dikonfirmasi <span class="ml-1 text-xs opacity-70">({{ $countDikonfirmasi }})</span></a>
            <a href="{{ route('admin.penjualan', ['status' => 'selesai']) }}" @click="tab='selesai'" :class="tab==='selesai' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Selesai <span class="ml-1 text-xs opacity-70">({{ $countSelesai }})</span></a>
            <a href="{{ route('admin.penjualan', ['status' => 'ditolak']) }}" @click="tab='ditolak'" :class="tab==='ditolak' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Ditolak <span class="ml-1 text-xs opacity-70">({{ $countDitolak }})</span></a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ===== LEFT: TABEL PESANAN ===== --}}
        <div class="lg:col-span-3">
            <div class="bg-white rounded-xl border border-app-border">
                <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
                    <h3 class="text-base font-bold text-text-main">Daftar Pesanan Masuk</h3>
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[11px] font-bold rounded-full">{{ $countMenunggu }} Menunggu</span>
                </div>

                {{-- Search --}}
                <div class="px-5 py-3 border-b border-app-border">
                    <form action="{{ route('admin.penjualan') }}" method="GET">
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pembeli..." class="w-full pl-9 pr-4 py-2 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                        </div>
                    </form>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-app-border">
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Order</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Pembeli</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Produk</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-app-border">
                            @forelse($pesananList as $pesanan)
                                <tr class="hover:bg-neutral transition cursor-pointer" :class="selectedPesanan === {{ $pesanan->id }} ? 'bg-tertiary border-l-2 border-l-primary' : ''" @click="selectedPesanan = {{ $pesanan->id }}">
                                    <td class="px-5 py-3.5">
                                        <p class="font-mono text-xs font-semibold text-text-main">#ORD-{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</p>
                                        <p class="text-[11px] text-text-muted">{{ $pesanan->created_at->format('d M Y') }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-medium text-text-main text-sm">{{ $pesanan->user->name ?? 'User Dihapus' }}</p>
                                        <p class="text-[11px] text-text-muted">{{ $pesanan->user->email ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-text-sub text-sm">{{ $pesanan->produkMarketplace->nama_produk ?? '-' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-semibold text-text-main">{{ number_format($pesanan->jumlah_kg, 1, ',', '.') }}</span>
                                        <span class="text-text-muted text-xs">kg</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @php
                                            $statusClass = match($pesanan->status) {
                                                'menunggu_pembayaran' => 'bg-gray-100 text-gray-600',
                                                'dibayar' => 'bg-amber-100 text-amber-700',
                                                'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                                'selesai' => 'bg-green-100 text-green-700',
                                                'ditolak' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                            $statusLabel = match($pesanan->status) {
                                                'menunggu_pembayaran' => 'Diproses',
                                                'dibayar' => 'Dibayar',
                                                'dikonfirmasi' => 'Dikonfirmasi',
                                                'selesai' => 'Selesai',
                                                'ditolak' => 'Ditolak',
                                                default => $pesanan->status,
                                            };
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-text-muted text-sm">Belum ada pesanan masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($pesananList->hasPages())
                    <div class="px-5 py-3 border-t border-app-border">
                        {{ $pesananList->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- ===== RIGHT: DETAIL PANEL ===== --}}
        <div class="lg:col-span-2">
            @foreach($pesananList as $pesanan)
                <div x-show="selectedPesanan === {{ $pesanan->id }}" x-cloak class="bg-white rounded-xl border border-app-border sticky top-24">
                    {{-- Header --}}
                    <div class="px-5 py-4 border-b border-app-border">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-base font-bold text-text-main">Detail Pesanan</h3>
                            @php
                                $detailStatusClass = match($pesanan->status) {
                                    'menunggu_pembayaran' => 'bg-gray-100 text-gray-600',
                                    'dibayar' => 'bg-amber-100 text-amber-700',
                                    'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                $detailStatusLabel = match($pesanan->status) {
                                    'menunggu_pembayaran' => 'Diproses',
                                    'dibayar' => 'Dibayar',
                                    'dikonfirmasi' => 'Dikonfirmasi',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak',
                                    default => $pesanan->status,
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $detailStatusClass }}">{{ $detailStatusLabel }}</span>
                        </div>
                        <p class="text-xs text-text-muted">#ORD-{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }} • {{ $pesanan->user->name ?? 'User Dihapus' }}</p>
                    </div>

                    <div class="p-5 space-y-5">
                        {{-- Info Pembeli --}}
                        <div>
                            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Informasi Pembeli</p>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-text-muted">Nama</span>
                                    <span class="text-xs font-semibold text-text-main">{{ $pesanan->user->name ?? '-' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-text-muted">Email</span>
                                    <span class="text-xs font-semibold text-text-main">{{ $pesanan->user->email ?? '-' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-text-muted">Tanggal Order</span>
                                    <span class="text-xs font-semibold text-text-main">{{ $pesanan->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-text-muted">Waktu</span>
                                    <span class="text-xs font-semibold text-text-main">{{ $pesanan->created_at->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>

                        {{-- Material Detail Table --}}
                        <div>
                            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Detail Material</p>
                            <div class="border border-app-border rounded-lg overflow-hidden">
                                <table class="w-full text-xs">
                                    <thead><tr class="bg-neutral border-b border-app-border">
                                        <th class="text-left px-3 py-2 font-semibold text-text-muted">Produk</th>
                                        <th class="text-right px-3 py-2 font-semibold text-text-muted">Berat</th>
                                        <th class="text-right px-3 py-2 font-semibold text-text-muted">Harga/kg</th>
                                        <th class="text-right px-3 py-2 font-semibold text-text-muted">Subtotal</th>
                                    </tr></thead>
                                    <tbody class="divide-y divide-app-border">
                                        <tr>
                                            <td class="px-3 py-2 text-text-main">{{ $pesanan->produkMarketplace->nama_produk ?? '-' }}</td>
                                            <td class="px-3 py-2 text-right text-text-sub">{{ number_format($pesanan->jumlah_kg, 1, ',', '.') }} kg</td>
                                            <td class="px-3 py-2 text-right text-text-sub">Rp {{ number_format($pesanan->produkMarketplace->harga ?? 0, 0, ',', '.') }}</td>
                                            <td class="px-3 py-2 text-right font-semibold text-text-main">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot><tr class="bg-neutral border-t border-app-border font-bold text-xs">
                                        <td class="px-3 py-2" colspan="3">Total Pembayaran</td>
                                        <td class="px-3 py-2 text-right text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                    </tr></tfoot>
                                </table>
                            </div>
                        </div>

                        {{-- Bukti Pembayaran --}}
                        @if($pesanan->bukti_pembayaran)
                            @php
                                $buktiUrl = str_starts_with($pesanan->bukti_pembayaran, 'bukti_pembayaran/') 
                                    ? asset('storage/' . $pesanan->bukti_pembayaran)
                                    : (file_exists(public_path('storage/bukti_pembayaran/' . $pesanan->bukti_pembayaran)) 
                                        ? asset('storage/bukti_pembayaran/' . $pesanan->bukti_pembayaran)
                                        : asset('storage/' . $pesanan->bukti_pembayaran));
                            @endphp
                            <div>
                                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Bukti Pembayaran</p>
                                <div class="border border-app-border rounded-lg overflow-hidden group/image relative">
                                    <a href="{{ $buktiUrl }}" target="_blank" title="Klik untuk memperbesar gambar">
                                        <img src="{{ $buktiUrl }}" alt="Bukti Pembayaran" class="w-full max-h-48 object-contain bg-neutral hover:opacity-95 transition cursor-pointer"/>
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- Catatan --}}
                        @if($pesanan->catatan)
                            <div>
                                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Catatan Pembeli</p>
                                <p class="text-xs text-text-sub bg-neutral p-3 rounded-lg">{{ $pesanan->catatan }}</p>
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        @if(in_array($pesanan->status, ['menunggu_pembayaran', 'dibayar']))
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pesanan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="w-full py-2.5 border border-app-border rounded-btn text-sm font-semibold text-text-sub hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition">Tolak</button>
                                </form>
                                <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST" onsubmit="return confirm('Konfirmasi pesanan ini? Stok akan dikurangi.')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dikonfirmasi">
                                    <button type="submit" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white rounded-btn text-sm font-semibold transition shadow-sm">Konfirmasi</button>
                                </form>
                            </div>
                        @elseif($pesanan->status === 'dikonfirmasi')
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pesanan ini? Stok akan dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="w-full py-2.5 border border-app-border rounded-btn text-sm font-semibold text-text-sub hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition">Tolak</button>
                                </form>
                                <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST" onsubmit="return confirm('Selesaikan pesanan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-btn text-sm font-semibold transition shadow-sm">Selesaikan</button>
                                </form>
                            </div>
                        @else
                            <div class="pt-2">
                                @php
                                    $finalLabel = match($pesanan->status) {
                                        'selesai' => 'Pesanan Selesai',
                                        'ditolak' => 'Pesanan Ditolak',
                                        default => $pesanan->status,
                                    };
                                    $finalClass = match($pesanan->status) {
                                        'selesai' => 'text-green-600 bg-green-50 border-green-200',
                                        'ditolak' => 'text-red-600 bg-red-50 border-red-200',
                                        default => 'text-gray-600 bg-gray-50 border-gray-200',
                                    };
                                @endphp
                                <div class="py-2.5 border {{ $finalClass }} rounded-btn text-sm font-semibold text-center">{{ $finalLabel }}</div>
                            </div>
                        @endif

                        {{-- Log Aktivitas --}}
                        <div class="pt-3 border-t border-app-border">
                            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Log Aktivitas</p>
                            <div class="space-y-3">
                                <div class="flex gap-3">
                                    <div class="flex flex-col items-center">
                                        <div class="w-2.5 h-2.5 rounded-full bg-primary flex-shrink-0 mt-0.5"></div>
                                        <div class="w-px flex-1 bg-app-border"></div>
                                    </div>
                                    <div class="pb-3">
                                        <p class="text-xs font-semibold text-text-main">Pesanan Dibuat</p>
                                        <p class="text-[11px] text-text-muted">{{ $pesanan->created_at->format('H:i') }} WIB • {{ $pesanan->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                                @if(in_array($pesanan->status, ['dikonfirmasi', 'selesai', 'ditolak']))
                                    <div class="flex gap-3">
                                        <div class="flex flex-col items-center">
                                            <div class="w-2.5 h-2.5 rounded-full {{ $pesanan->status === 'ditolak' ? 'bg-red-400' : 'bg-primary' }} flex-shrink-0 mt-0.5"></div>
                                            <div class="w-px flex-1 bg-app-border"></div>
                                        </div>
                                        <div class="pb-3">
                                            <p class="text-xs font-semibold text-text-main">
                                                @if($pesanan->status === 'ditolak') Pesanan Ditolak
                                                @elseif($pesanan->status === 'dikonfirmasi') Pesanan Dikonfirmasi
                                                @else Pesanan Diselesaikan
                                                @endif
                                            </p>
                                            <p class="text-[11px] text-text-muted">{{ $pesanan->updated_at->format('H:i') }} WIB • {{ $pesanan->updated_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex gap-3">
                                        <div class="flex flex-col items-center">
                                            <div class="w-2.5 h-2.5 rounded-full bg-gray-300 flex-shrink-0 mt-0.5"></div>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-text-muted">Validasi Pembayaran</p>
                                            <p class="text-[11px] text-text-muted">Menunggu Tindakan...</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Default panel when nothing is selected --}}
            <div x-show="selectedPesanan === null" class="bg-white rounded-xl border border-app-border sticky top-24">
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-text-muted/30 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                    <p class="text-sm text-text-muted">Pilih pesanan dari tabel untuk melihat detail</p>
                </div>
            </div>
        </div>

    </div>
    </div>
</x-admin-layout>
