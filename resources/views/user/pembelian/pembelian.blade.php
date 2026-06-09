<x-user-layout>
    <x-slot name="header">Riwayat Pembelian Saya</x-slot>

    {{-- Print-only invoice styles --}}
    <style>
        @media print {
            @page { margin: 0; }
            body { margin: 0; }
            body * { visibility: hidden !important; }
            #invoice-print-area, #invoice-print-area * { visibility: visible !important; }
            #invoice-print-area {
                position: absolute; left: 0; top: 0; width: 100%;
                background: white !important; padding: 40px !important;
                font-size: 12px !important;
            }
            .no-print { display: none !important; }
        }
        .invoice-watermark {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 72px; font-weight: 900; color: rgba(34,139,34,0.07);
            white-space: nowrap; pointer-events: none; z-index: 0;
            letter-spacing: 12px; text-transform: uppercase;
        }
    </style>

    <div x-data="{ activeFilter: 'semua', imageModal: false, imageUrl: '' }">
        {{-- Header --}}
        <div class="mb-6">
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-1">Ringkasan Aktivitas</p>
            <h2 class="text-xl font-bold text-text-main">Riwayat Pembelian Saya</h2>
        </div>

        {{-- Status Filter --}}
        <div class="mb-6">
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Status</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['semua' => 'Semua', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $val => $label)
                <button type="button" @click="activeFilter = '{{ $val }}'"
                    :class="activeFilter === '{{ $val }}' ? 'bg-primary text-white' : 'bg-white text-text-sub border border-app-border hover:bg-neutral'"
                    class="px-4 py-2 rounded-btn text-xs font-bold transition duration-200">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif

        {{-- Transaction List --}}
        <div class="space-y-4 mb-6">
            @forelse($pesananList as $pesanan)
                @php
                    $uiFilter = 'diproses';
                    if ($pesanan->status === 'selesai') $uiFilter = 'selesai';
                    elseif ($pesanan->status === 'ditolak') $uiFilter = 'dibatalkan';

                    $badgeCfg = [
                        'menunggu_pembayaran' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'Diproses'],
                        'dibayar' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Sudah Dibayar'],
                        'dikonfirmasi' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700', 'label' => 'Dikonfirmasi'],
                        'selesai' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'Selesai'],
                        'ditolak' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'label' => 'Ditolak'],
                    ][$pesanan->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'label' => ucfirst($pesanan->status)];

                    $jenisSampah = $pesanan->produkMarketplace->jenis_sampah ?? 'plastik';
                    $iconBg = ['plastik'=>'bg-green-50 text-green-600','kertas'=>'bg-teal-50 text-teal-600','logam'=>'bg-amber-50 text-amber-600','kaca'=>'bg-sky-50 text-sky-600'][$jenisSampah] ?? 'bg-gray-50 text-gray-600';

                    $buktiUrl = null;
                    if ($pesanan->bukti_pembayaran) {
                        $buktiUrl = str_starts_with($pesanan->bukti_pembayaran, 'bukti_pembayaran/')
                            ? asset('storage/' . $pesanan->bukti_pembayaran)
                            : (file_exists(public_path('storage/bukti_pembayaran/' . $pesanan->bukti_pembayaran))
                                ? asset('storage/bukti_pembayaran/' . $pesanan->bukti_pembayaran)
                                : asset('storage/' . $pesanan->bukti_pembayaran));
                    }
                @endphp

                <div x-show="activeFilter === 'semua' || activeFilter === '{{ $uiFilter }}'"
                     x-data="{ open: false }"
                     class="bg-white rounded-xl border border-app-border overflow-hidden transition duration-200">

                    {{-- Card Header --}}
                    <div class="px-5 py-4 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl {{ $iconBg }} flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold text-text-main line-clamp-1">{{ $pesanan->produkMarketplace->nama_produk ?? 'Produk Terhapus' }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold tracking-wider uppercase {{ $badgeCfg['bg'] }} {{ $badgeCfg['text'] }} flex-shrink-0">{{ $badgeCfg['label'] }}</span>
                            </div>
                            <div class="flex items-center gap-4 text-[11px] text-text-muted">
                                <span>{{ $pesanan->cabang->nama_cabang ?? '-' }}</span>
                                <span>•</span>
                                <span>{{ $pesanan->created_at->translatedFormat('d M Y') }}</span>
                                <span>•</span>
                                <span class="font-bold text-text-main">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <button @click="open = !open" type="button" class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1 flex-shrink-0">
                            Detail
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </div>

                    {{-- Expandable Detail --}}
                    <div x-show="open" x-collapse>
                        <div class="px-5 pb-5">
                            <div class="border border-app-border rounded-lg p-5 bg-neutral">
                                <div class="space-y-5">

                                    {{-- Section 1: Order Info --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Pembelian</p>
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                            <div class="bg-white rounded-lg border border-app-border p-3">
                                                <span class="text-text-muted block mb-0.5">ID Pesanan</span>
                                                <span class="font-bold text-text-main">#ORD-{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <div class="bg-white rounded-lg border border-app-border p-3">
                                                <span class="text-text-muted block mb-0.5">Jumlah Berat</span>
                                                <span class="font-semibold text-text-sub">{{ number_format($pesanan->jumlah_kg, 1) }} Kg</span>
                                            </div>
                                            <div class="bg-white rounded-lg border border-app-border p-3">
                                                <span class="text-text-muted block mb-0.5">Harga Satuan</span>
                                                <span class="font-semibold text-text-sub">Rp {{ number_format($pesanan->produkMarketplace->harga ?? 0, 0, ',', '.') }}/Kg</span>
                                            </div>
                                            <div class="bg-white rounded-lg border border-app-border p-3">
                                                <span class="text-text-muted block mb-0.5">Total Bayar</span>
                                                <span class="font-bold text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        @if($pesanan->catatan)
                                        <div class="mt-3 bg-white rounded-lg border border-app-border p-3 text-xs">
                                            <span class="text-text-muted">Catatan:</span>
                                            <span class="font-semibold text-text-sub ml-1">{{ $pesanan->catatan }}</span>
                                        </div>
                                        @endif
                                    </div>

                                    {{-- Section 2: Bukti Pembayaran --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Bukti Pembayaran</p>
                                        @if($buktiUrl)
                                        <div @click="imageUrl = '{{ $buktiUrl }}'; imageModal = true" class="inline-block cursor-pointer border border-app-border rounded-lg overflow-hidden bg-white hover:shadow-md transition group">
                                            <img src="{{ $buktiUrl }}" alt="Bukti Pembayaran" class="h-36 object-contain group-hover:scale-105 transition duration-200"/>
                                            <div class="text-center py-1.5 bg-neutral border-t border-app-border">
                                                <span class="text-[10px] text-primary font-semibold">Klik untuk memperbesar</span>
                                            </div>
                                        </div>
                                        @else
                                        <div class="inline-block border border-dashed border-app-border rounded-lg px-6 py-4 text-center bg-white">
                                            <p class="text-xs text-text-muted">Belum ada bukti pembayaran</p>
                                        </div>
                                        @endif
                                    </div>

                                    {{-- Section 3: Status Timeline --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Status Pesanan</p>
                                        <div class="flex items-start gap-3 flex-wrap">
                                            @if($pesanan->status === 'ditolak')
                                            <div class="flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                                                <div class="w-4 h-4 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0"><svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></div>
                                                <div><p class="text-xs font-bold text-red-600">Pesanan Ditolak</p><p class="text-[10px] text-red-500">Ditolak oleh admin cabang.</p></div>
                                            </div>
                                            @else
                                                @php
                                                    $steps = [
                                                        ['label'=>'Pesanan Dibuat','desc'=>'Dicatat di sistem.','active'=>true,'done'=>false],
                                                        ['label'=>'Pembayaran Terverifikasi','desc'=>'Bukti diverifikasi.','active'=>in_array($pesanan->status,['dibayar','dikonfirmasi','selesai']),'done'=>false],
                                                        ['label'=>'Dikonfirmasi','desc'=>'Admin memproses.','active'=>in_array($pesanan->status,['dikonfirmasi','selesai']),'done'=>false],
                                                        ['label'=>'Selesai','desc'=>'Produk diterima.','active'=>$pesanan->status==='selesai','done'=>$pesanan->status==='selesai'],
                                                    ];
                                                @endphp
                                                @foreach($steps as $i => $step)
                                                <div class="flex items-center gap-2">
                                                    @if($step['done'])
                                                    <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0"><svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
                                                    @elseif($step['active'])
                                                    <div class="w-5 h-5 rounded-full bg-primary flex items-center justify-center flex-shrink-0"><div class="w-2 h-2 bg-white rounded-full"></div></div>
                                                    @else
                                                    <div class="w-5 h-5 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0"><div class="w-2 h-2 bg-gray-400 rounded-full"></div></div>
                                                    @endif
                                                    <span class="text-xs {{ $step['active'] ? 'font-bold text-text-main' : 'text-text-muted' }}">{{ $step['label'] }}</span>
                                                    @if(!$loop->last)
                                                    <svg class="w-3 h-3 text-gray-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                                    @endif
                                                </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                {{-- Print Invoice Button --}}
                                <div class="mt-4 pt-4 border-t border-app-border flex justify-end">
                                    <button type="button" onclick="printInvoice({{ $pesanan->id }})" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m0 0a48.159 48.159 0 018.5 0m0 0V4.5A2.25 2.25 0 0013.5 2.25h-3A2.25 2.25 0 008.25 4.5v3.284"/></svg>
                                        Cetak Invoice
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hidden Invoice Template --}}
                <div id="invoice-{{ $pesanan->id }}" class="hidden">
                    <div style="position:relative; max-width:700px; margin:0 auto; padding:40px; font-family:'Segoe UI',Arial,sans-serif; color:#1a1a1a;">
                        <div class="invoice-watermark">BANK SAMPAH</div>
                        {{-- Invoice Header --}}
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:3px solid #228B22; padding-bottom:20px; margin-bottom:25px;">
                            <div>
                                <h1 style="margin:0; font-size:24px; font-weight:800; color:#228B22;">BANK SAMPAH</h1>
                                <p style="margin:4px 0 0; font-size:12px; color:#666;">{{ $pesanan->cabang->nama_cabang ?? '-' }} — {{ $pesanan->cabang->kota ?? '' }}</p>
                            </div>
                            <div style="text-align:right;">
                                <h2 style="margin:0; font-size:20px; font-weight:700; color:#333;">INVOICE</h2>
                                <p style="margin:4px 0 0; font-size:12px; color:#666;">#ORD-{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p style="margin:2px 0 0; font-size:11px; color:#999;">{{ $pesanan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        {{-- Buyer Info --}}
                        <div style="margin-bottom:20px;">
                            <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 6px;">Informasi Pembeli</p>
                            <p style="margin:0; font-size:13px;"><strong>{{ Auth::user()->name }}</strong></p>
                            <p style="margin:2px 0; font-size:12px; color:#555;">{{ Auth::user()->email }}</p>
                        </div>
                        {{-- Product Table --}}
                        <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:12px;">
                            <thead>
                                <tr style="background:#f0f7f0;">
                                    <th style="text-align:left; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Produk</th>
                                    <th style="text-align:center; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Berat (Kg)</th>
                                    <th style="text-align:right; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Harga/Kg</th>
                                    <th style="text-align:right; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:10px 12px; border:1px solid #ddd;">{{ $pesanan->produkMarketplace->nama_produk ?? '-' }}</td>
                                    <td style="padding:10px 12px; border:1px solid #ddd; text-align:center;">{{ number_format($pesanan->jumlah_kg, 1) }}</td>
                                    <td style="padding:10px 12px; border:1px solid #ddd; text-align:right;">Rp {{ number_format($pesanan->produkMarketplace->harga ?? 0, 0, ',', '.') }}</td>
                                    <td style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:700;">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background:#f0f7f0;">
                                    <td colspan="3" style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:700;">Total Pembayaran</td>
                                    <td style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:800; color:#228B22; font-size:14px;">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                        {{-- Status & Catatan --}}
                        <div style="display:flex; gap:20px; margin-bottom:20px;">
                            <div style="flex:1;">
                                <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 4px;">Status</p>
                                <p style="margin:0; font-size:13px; font-weight:700;">{{ $badgeCfg['label'] }}</p>
                            </div>
                            @if($pesanan->catatan)
                            <div style="flex:2;">
                                <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 4px;">Catatan</p>
                                <p style="margin:0; font-size:12px; color:#555;">{{ $pesanan->catatan }}</p>
                            </div>
                            @endif
                        </div>
                        @if($buktiUrl)
                        <div style="margin-bottom:20px;">
                            <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 8px;">Bukti Pembayaran</p>
                            <img src="{{ $buktiUrl }}" style="max-height:180px; border:1px solid #ddd; border-radius:6px;" alt="Bukti"/>
                        </div>
                        @endif
                        {{-- Footer --}}
                        <div style="border-top:2px solid #228B22; padding-top:15px; text-align:center;">
                            <p style="margin:0; font-size:11px; color:#999;">Terima kasih telah berbelanja di Bank Sampah. Dokumen ini dicetak secara otomatis.</p>
                            <p style="margin:4px 0 0; font-size:10px; color:#bbb;">Dicetak pada: <span class="print-date"></span></p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-app-border p-12 text-center text-text-muted">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <p class="font-bold text-text-main">Belum ada riwayat pembelian</p>
                    <p class="text-xs mt-1">Anda belum melakukan pembelian produk di marketplace.</p>
                    <a href="{{ route('user.marketplace') }}" class="mt-4 inline-block px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Belanja Sekarang</a>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($pesananList->hasPages())
        <div class="mb-6">{{ $pesananList->links() }}</div>
        @endif

        {{-- Image Modal --}}
        <div x-show="imageModal" x-cloak @click.self="imageModal = false" @keydown.escape.window="imageModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" style="display:none;">
            <div class="relative max-w-2xl w-full bg-white rounded-xl shadow-2xl overflow-hidden">
                <button @click="imageModal = false" class="absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 hover:bg-white rounded-full flex items-center justify-center shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <img :src="imageUrl" alt="Bukti Pembayaran" class="w-full max-h-[80vh] object-contain"/>
            </div>
        </div>
    </div>

    {{-- Hidden print area --}}
    <div id="invoice-print-area" class="hidden"></div>

    <script>
    function printInvoice(id) {
        const src = document.getElementById('invoice-' + id);
        const printArea = document.getElementById('invoice-print-area');
        if (!src) return;
        // Set date
        const clone = src.cloneNode(true);
        clone.querySelectorAll('.print-date').forEach(el => {
            el.textContent = new Date().toLocaleString('id-ID', {dateStyle:'long', timeStyle:'short'});
        });
        printArea.innerHTML = clone.innerHTML;
        printArea.classList.remove('hidden');
        setTimeout(() => { window.print(); printArea.classList.add('hidden'); }, 300);
    }
    </script>
</x-user-layout>
