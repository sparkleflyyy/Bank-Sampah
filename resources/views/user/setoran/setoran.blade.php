<x-user-layout>
    <x-slot name="header">Riwayat Setoran Saya</x-slot>

    {{-- ===== FILTER BAR ===== --}}
    <form method="GET" action="{{ route('user.setoran') }}" class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <!-- Bulan -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Bulan</label>
                <div class="relative">
                    <select name="bulan" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option value="">Semua</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $namaBulan)
                            <option value="{{ $i + 1 }}" {{ request('bulan') == ($i + 1) ? 'selected' : '' }}>{{ $namaBulan }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Tahun -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Tahun</label>
                <div class="relative">
                    <select name="tahun" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 cursor-pointer pr-10">
                        <option value="">Semua</option>
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Jenis Sampah -->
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
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Cari Transaksi -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Cari Transaksi</label>
                <div class="relative">
                    <div class="absolute left-3.5 top-1/2 transform -translate-y-1/2 pointer-events-none">
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="ID atau nama sampah..." class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm text-text-main placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"/>
                </div>
            </div>

            <!-- Filter Button -->
            <div>
                <button type="submit" class="w-full py-2.5 px-6 bg-primary hover:bg-primary-dark text-white font-semibold rounded-btn transition duration-200 shadow-sm hover:shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filter
                </button>
            </div>
        </div>
    </form>

    {{-- ===== DETAIL SETORAN ===== --}}
    <div class="bg-white rounded-xl border border-app-border">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <div>
                <h3 class="text-base font-bold text-text-main">Detail Setoran</h3>
                <p class="text-xs text-text-muted mt-0.5">Menampilkan {{ $setoranList->firstItem() ?? 0 }}-{{ $setoranList->lastItem() ?? 0 }} dari {{ $setoranList->total() }} data setoran</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-app-border rounded-btn text-sm font-medium text-text-main hover:bg-neutral transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Cetak Halaman
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-app-border">
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat (Kg)</th>
                        <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Harga/Kg</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</th>
                        <th class="text-right px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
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
                            <td class="px-5 py-3.5 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $sCfg['bg'] }} {{ $sCfg['text'] }}">{{ $sCfg['label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-text-muted">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                <p class="font-semibold">Belum ada data setoran</p>
                                <p class="text-xs mt-1">Setoran Anda akan muncul di sini setelah dicatat oleh admin cabang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($setoranList->hasPages())
            <div class="px-5 py-3 border-t border-app-border">
                {{ $setoranList->links() }}
            </div>
        @endif
    </div>

</x-user-layout>
