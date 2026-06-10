<x-user-layout>
    <x-slot name="header">Riwayat Setoran Saya</x-slot>

    <div x-data="{ openDetail: false, selected: null }">

    {{-- ===== FILTER BAR ===== --}}
    <form method="GET" action="{{ route('user.setoran') }}" class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Bulan</label>
                <div class="relative">
                    <select name="bulan" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option value="">Semua</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $namaBulan)
                            <option value="{{ $i + 1 }}" {{ request('bulan') == ($i + 1) ? 'selected' : '' }}>{{ $namaBulan }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Tahun</label>
                <div class="relative">
                    <select name="tahun" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option value="">Semua</option>
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
                <div class="relative">
                    <select name="jenis_sampah" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option value="">Semua Jenis</option>
                        <option value="plastik" {{ request('jenis_sampah') === 'plastik' ? 'selected' : '' }}>Plastik</option>
                        <option value="kertas" {{ request('jenis_sampah') === 'kertas' ? 'selected' : '' }}>Kertas</option>
                        <option value="logam" {{ request('jenis_sampah') === 'logam' ? 'selected' : '' }}>Logam</option>
                        <option value="kaca" {{ request('jenis_sampah') === 'kaca' ? 'selected' : '' }}>Kaca</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></div>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Cari Transaksi</label>
                <div class="relative">
                    <div class="absolute left-3.5 top-1/2 transform -translate-y-1/2 pointer-events-none"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="ID atau nama sampah..." class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm text-text-main placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"/>
                </div>
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-6 bg-primary hover:bg-primary-dark text-white font-semibold rounded-btn transition duration-200 shadow-sm hover:shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filter
                </button>
            </div>
        </div>
    </form>

    {{-- ===== DETAIL SETORAN TABLE ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="px-5 py-4 border-b border-app-border">
            <h3 class="text-base font-bold text-text-main">Detail Setoran</h3>
            <p class="text-xs text-text-muted mt-0.5">Menampilkan {{ $setoranList->firstItem() ?? 0 }}-{{ $setoranList->lastItem() ?? 0 }} dari {{ $setoranList->total() }} data setoran</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat (Kg)</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Harga/Kg</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                        <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border">
                    @forelse($setoranList as $setoran)
                        @php
                            $jenisColor = [
                                'plastik' => ['bg' => 'bg-green-100',  'text' => 'text-green-700'],
                                'kertas'  => ['bg' => 'bg-amber-100',  'text' => 'text-amber-700'],
                                'logam'   => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
                                'kaca'    => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
                            ];
                            $jCfg = $jenisColor[$setoran->sampah->jenis_sampah ?? ''] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                            $statusCfg = [
                                'pending'      => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'Proses'],
                                'diverifikasi' => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'label' => 'Selesai'],
                                'ditolak'      => ['bg' => 'bg-red-100',    'text' => 'text-red-700',    'label' => 'Ditolak'],
                            ];
                            $sCfg = $statusCfg[$setoran->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'label' => ucfirst($setoran->status)];
                        @endphp
                        <tr class="hover:bg-neutral transition">
                            <td class="px-5 py-3.5 text-text-sub">
                                {{ $setoran->tanggal_setoran instanceof \Carbon\Carbon ? $setoran->tanggal_setoran->translatedFormat('d M Y') : \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $jCfg['bg'] }} {{ $jCfg['text'] }}">{{ ucfirst($setoran->sampah->jenis_sampah ?? '-') }}</span>
                                <p class="text-[11px] text-text-muted mt-0.5">{{ $setoran->sampah->nama_sampah ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-text-sub">{{ number_format($setoran->berat, 1) }} kg</td>
                            <td class="px-5 py-3.5 text-text-sub">Rp {{ number_format($setoran->sampah->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-primary">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $sCfg['bg'] }} {{ $sCfg['text'] }}">{{ $sCfg['label'] }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <button @click="selected = {{ $setoran->id }}; openDetail = true" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-primary" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-text-muted">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                <p class="font-semibold">Belum ada data setoran</p>
                                <p class="text-xs mt-1">Setoran Anda akan muncul di sini setelah dicatat oleh admin cabang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($setoranList->hasPages())
            <div class="px-5 py-3 border-t border-app-border">
                {{ $setoranList->links() }}
            </div>
        @endif
    </div>

    {{-- Print-only styles --}}
    <style>
        @media print {
            @page { margin: 0; }
            body { margin: 0; }
            body * { visibility: hidden !important; }
            #setoran-print-area, #setoran-print-area * { visibility: visible !important; }
            #setoran-print-area {
                position: absolute; left: 0; top: 0; width: 100%;
                background: white !important; padding: 40px !important;
                font-size: 12px !important;
            }
            .no-print { display: none !important; }
        }
        .setoran-watermark {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 72px; font-weight: 900; color: rgba(34,139,34,0.07);
            white-space: nowrap; pointer-events: none; z-index: 0;
            letter-spacing: 12px; text-transform: uppercase;
        }
    </style>

    {{-- ===== SLIDE-OVER DETAIL PANEL ===== --}}
    @foreach($setoranList as $setoran)
    @php
        $sColors = ['pending'=>'bg-yellow-100 text-yellow-700','diverifikasi'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700'];
        $sLabels = ['pending'=>'Proses','diverifikasi'=>'Selesai','ditolak'=>'Ditolak'];
    @endphp
    <template x-if="selected === {{ $setoran->id }}">
        <div>
            <div x-show="openDetail"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                 class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto"
                 @keydown.escape.window="openDetail = false">
                <div class="p-6">
                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-base font-bold text-text-main">Detail Transaksi Setoran</h3>
                        <button @click="openDetail = false" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </div>
                    <div class="border-b border-app-border mb-5"></div>

                    {{-- Info Transaksi --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Transaksi</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs mb-5">
                        <div class="bg-neutral rounded-lg border border-app-border p-3">
                            <span class="text-text-muted block mb-0.5">ID Transaksi</span>
                            <span class="font-bold text-text-main">#TRX-{{ str_pad($setoran->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="bg-neutral rounded-lg border border-app-border p-3">
                            <span class="text-text-muted block mb-0.5">Berat</span>
                            <span class="font-semibold text-text-sub">{{ number_format($setoran->berat, 1, ',', '.') }} Kg</span>
                        </div>
                        <div class="bg-neutral rounded-lg border border-app-border p-3">
                            <span class="text-text-muted block mb-0.5">Harga/Kg</span>
                            <span class="font-semibold text-text-sub">Rp {{ number_format($setoran->sampah->harga_per_kg ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="bg-neutral rounded-lg border border-app-border p-3">
                            <span class="text-text-muted block mb-0.5">Total Nilai</span>
                            <span class="font-bold text-primary">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Detail Info --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Detail Setoran</p>
                    <div class="border border-app-border rounded-lg p-4 bg-neutral space-y-2 mb-5">
                        <div class="flex justify-between text-xs"><span class="text-text-muted">Tanggal Setoran</span><span class="font-semibold text-text-main">{{ $setoran->tanggal_setoran instanceof \Carbon\Carbon ? $setoran->tanggal_setoran->translatedFormat('d F Y') : \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('d F Y') }}</span></div>
                        <div class="flex justify-between text-xs"><span class="text-text-muted">Waktu Input</span><span class="font-semibold text-text-main">{{ $setoran->created_at->format('H:i') }} WIB</span></div>
                        <div class="flex justify-between text-xs"><span class="text-text-muted">Cabang</span><span class="font-semibold text-text-main">{{ $setoran->cabang->nama_cabang ?? '-' }}</span></div>
                        <div class="flex justify-between text-xs"><span class="text-text-muted">Jenis Sampah</span><span class="font-semibold text-text-main">{{ ucfirst($setoran->sampah->jenis_sampah ?? '-') }}</span></div>
                        <div class="flex justify-between text-xs"><span class="text-text-muted">Nama Sampah</span><span class="font-semibold text-text-main">{{ $setoran->sampah->nama_sampah ?? '-' }}</span></div>
                    </div>

                    {{-- Status --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Status Setoran</p>
                    @if($setoran->status === 'pending')
                    <div class="flex items-center gap-2 bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2 mb-5">
                        <div class="w-5 h-5 rounded-full bg-yellow-400 flex items-center justify-center flex-shrink-0"><div class="w-2 h-2 bg-white rounded-full"></div></div>
                        <div><p class="text-xs font-bold text-yellow-700">Menunggu Verifikasi</p><p class="text-[10px] text-yellow-600">Setoran sedang ditinjau oleh admin cabang.</p></div>
                    </div>
                    @elseif($setoran->status === 'diverifikasi')
                    <div class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2 mb-5">
                        <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0"><svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
                        <div><p class="text-xs font-bold text-green-700">Terverifikasi</p><p class="text-[10px] text-green-600">Saldo Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }} telah ditambahkan.</p></div>
                    </div>
                    @elseif($setoran->status === 'ditolak')
                    <div class="flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg px-3 py-2 mb-5">
                        <div class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0"><svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></div>
                        <div><p class="text-xs font-bold text-red-600">Ditolak</p><p class="text-[10px] text-red-500">Silakan hubungi cabang untuk informasi.</p></div>
                    </div>
                    @endif

                    {{-- Cetak Button --}}
                    <div class="pt-4 border-t border-app-border flex gap-2">
                        <button @click="openDetail = false" class="flex-1 py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition">Tutup</button>
                        <button type="button" onclick="printSetoran({{ $setoran->id }})" class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m0 0a48.159 48.159 0 018.5 0m0 0V4.5A2.25 2.25 0 0013.5 2.25h-3A2.25 2.25 0 008.25 4.5v3.284"/></svg>
                            Cetak Laporan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- Hidden Invoice Template --}}
    <div id="setoran-invoice-{{ $setoran->id }}" class="hidden">
        <div style="position:relative; max-width:700px; margin:0 auto; padding:40px; font-family:'Segoe UI',Arial,sans-serif; color:#1a1a1a;">
            <div class="setoran-watermark">BANK SAMPAH</div>
            {{-- Header --}}
            <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:3px solid #228B22; padding-bottom:20px; margin-bottom:25px;">
                <div>
                    <h1 style="margin:0; font-size:24px; font-weight:800; color:#228B22;">BANK SAMPAH</h1>
                    <p style="margin:4px 0 0; font-size:12px; color:#666;">{{ $setoran->cabang->nama_cabang ?? '-' }} — {{ $setoran->cabang->kota ?? '' }}</p>
                </div>
                <div style="text-align:right;">
                    <h2 style="margin:0; font-size:20px; font-weight:700; color:#333;">LAPORAN SETORAN</h2>
                    <p style="margin:4px 0 0; font-size:12px; color:#666;">#TRX-{{ str_pad($setoran->id, 3, '0', STR_PAD_LEFT) }}</p>
                    <p style="margin:2px 0 0; font-size:11px; color:#999;">{{ $setoran->tanggal_setoran instanceof \Carbon\Carbon ? $setoran->tanggal_setoran->translatedFormat('d F Y') : \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('d F Y') }}</p>
                </div>
            </div>
            {{-- Nasabah Info --}}
            <div style="margin-bottom:20px;">
                <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 6px;">Informasi Nasabah</p>
                <p style="margin:0; font-size:13px;"><strong>{{ Auth::user()->name }}</strong></p>
                <p style="margin:2px 0; font-size:12px; color:#555;">{{ Auth::user()->email }}</p>
            </div>
            {{-- Table --}}
            <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:12px;">
                <thead>
                    <tr style="background:#f0f7f0;">
                        <th style="text-align:left; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Jenis Sampah</th>
                        <th style="text-align:center; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Berat (Kg)</th>
                        <th style="text-align:right; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Harga/Kg</th>
                        <th style="text-align:right; padding:10px 12px; border:1px solid #ddd; font-weight:700;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding:10px 12px; border:1px solid #ddd;">{{ $setoran->sampah->nama_sampah ?? '-' }} ({{ ucfirst($setoran->sampah->jenis_sampah ?? '-') }})</td>
                        <td style="padding:10px 12px; border:1px solid #ddd; text-align:center;">{{ number_format($setoran->berat, 1) }}</td>
                        <td style="padding:10px 12px; border:1px solid #ddd; text-align:right;">Rp {{ number_format($setoran->sampah->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                        <td style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:700;">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="background:#f0f7f0;">
                        <td colspan="3" style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:700;">Total Nilai Setoran</td>
                        <td style="padding:10px 12px; border:1px solid #ddd; text-align:right; font-weight:800; color:#228B22; font-size:14px;">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
            {{-- Status --}}
            <div style="display:flex; gap:20px; margin-bottom:20px;">
                <div style="flex:1;">
                    <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 4px;">Status</p>
                    <p style="margin:0; font-size:13px; font-weight:700;">{{ $sLabels[$setoran->status] ?? ucfirst($setoran->status) }}</p>
                </div>
                <div style="flex:1;">
                    <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 4px;">Cabang</p>
                    <p style="margin:0; font-size:13px; font-weight:700;">{{ $setoran->cabang->nama_cabang ?? '-' }}</p>
                </div>
                <div style="flex:1;">
                    <p style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin:0 0 4px;">Waktu Input</p>
                    <p style="margin:0; font-size:13px; font-weight:700;">{{ $setoran->created_at->format('H:i') }} WIB</p>
                </div>
            </div>
            {{-- Footer --}}
            <div style="border-top:2px solid #228B22; padding-top:15px; text-align:center;">
                <p style="margin:0; font-size:11px; color:#999;">Terima kasih telah menyetorkan sampah Anda. Dokumen ini dicetak secara otomatis.</p>
                <p style="margin:4px 0 0; font-size:10px; color:#bbb;">Dicetak pada: <span class="print-date"></span></p>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Overlay --}}
    <div x-show="openDetail" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-30 z-30" @click="openDetail = false" style="display:none;"></div>

    </div>

    {{-- Hidden print area --}}
    <div id="setoran-print-area" class="hidden"></div>

    <script>
    function printSetoran(id) {
        const src = document.getElementById('setoran-invoice-' + id);
        const printArea = document.getElementById('setoran-print-area');
        if (!src) return;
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
