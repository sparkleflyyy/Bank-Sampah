<x-admin-layout>
    <x-slot name="header">Setoran Sampah</x-slot>

    <div x-data="{ openDetail: false, selected: null }">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="mb-4 p-4 bg-blue-100 border border-blue-300 text-blue-700 rounded-xl text-sm font-medium">{{ session('info') }}</div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-text-main">Riwayat Setoran Sampah</h2>
            <p class="text-sm text-text-muted mt-1">Daftar seluruh transaksi setoran sampah di cabang ini</p>
        </div>
        <a href="{{ route('admin.setoran.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah Setoran
        </a>
    </div>

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Setoran</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">{{ number_format($totalSetoran) }}</span><span class="text-sm text-text-sub">transaksi</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Berat</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">{{ number_format($totalBerat, 0, ',', '.') }}</span><span class="text-sm text-text-sub">kg</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">Rp {{ number_format($totalNilai, 0, ',', '.') }}</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Nasabah Aktif</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">{{ $totalNasabah }}</span><span class="text-sm text-text-sub">orang</span></div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.setoran') }}" class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
                <select name="jenis_sampah" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm pr-8 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                    <option value="">Semua</option>
                    @foreach($sampahList as $sampah)
                        <option value="{{ $sampah->id }}" {{ request('jenis_sampah') == $sampah->id ? 'selected' : '' }}>{{ $sampah->nama_sampah }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Cari Nasabah</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama nasabah..." class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition">Filter</button>
            </div>
            <div>
                <a href="{{ route('admin.setoran') }}" class="block w-full py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition text-center">Reset</a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-text-main">Daftar Transaksi</h3>
                <span class="px-2 py-0.5 bg-tertiary text-primary text-xs font-bold rounded-full">{{ $setoranList->total() }} transaksi</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-app-border">
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase w-12">No</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Tanggal</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nama Nasabah</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat</th>
                    <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</th>
                    <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                    <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-app-border">
                    @forelse($setoranList as $index => $setoran)
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'diverifikasi' => 'bg-green-100 text-green-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                        ];
                        $statusLabel = [
                            'pending' => 'Pending',
                            'diverifikasi' => 'Diverifikasi',
                            'ditolak' => 'Ditolak',
                        ];
                        $initials = collect(explode(' ', $setoran->user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        $avatarColors = ['bg-primary', 'bg-amber-500', 'bg-teal-500', 'bg-secondary', 'bg-blue-500', 'bg-rose-500'];
                        $avatarColor = $avatarColors[$setoran->user->id % count($avatarColors)];
                        $jenisColors = [
                            'plastik' => 'bg-amber-100 text-amber-700',
                            'kertas' => 'bg-blue-100 text-blue-700',
                            'logam' => 'bg-gray-100 text-gray-700',
                            'kaca' => 'bg-teal-100 text-teal-700',
                        ];
                    @endphp
                    <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-neutral' }} hover:bg-tertiary transition cursor-pointer"
                        @click="selected = {{ $setoran->id }}; openDetail = true">
                        <td class="px-5 py-3.5 text-text-muted">{{ $setoranList->firstItem() + $index }}</td>
                        <td class="px-5 py-3.5 text-text-sub">{{ $setoran->tanggal_setoran->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full {{ $avatarColor }} flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0">{{ $initials }}</div>
                                <span class="font-medium text-text-main">{{ $setoran->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $jenisColors[$setoran->sampah->jenis_sampah] ?? 'bg-neutral text-text-muted' }}">{{ $setoran->sampah->nama_sampah }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ number_format($setoran->berat, 1, ',', '.') }} kg</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $statusColors[$setoran->status] }}">{{ $statusLabel[$setoran->status] }}</span></td>
                        <td class="px-5 py-3.5 text-center" @click.stop>
                            <div class="flex items-center justify-center gap-1">
                                <button @click="selected = {{ $setoran->id }}; openDetail = true" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-primary" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                @if($setoran->status === 'pending')
                                <form method="POST" action="{{ route('admin.setoran.status', $setoran) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="diverifikasi">
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-green-50 transition text-text-muted hover:text-green-600" title="Verifikasi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.setoran.status', $setoran) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 transition text-text-muted hover:text-red-600" title="Tolak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-text-muted">
                            <p class="text-sm">Belum ada data transaksi setoran.</p>
                            <a href="{{ route('admin.setoran.create') }}" class="text-primary font-semibold text-sm hover:underline mt-1 inline-block">+ Tambah Setoran Pertama</a>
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

    {{-- Slide-over Detail Panel --}}
    @foreach($setoranList as $setoran)
    <template x-if="selected === {{ $setoran->id }}">
        <div>
            <div x-show="openDetail" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto" @keydown.escape.window="openDetail = false">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-base font-bold text-text-main">Detail Transaksi Setoran</h3>
                        <button @click="openDetail = false" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </div>
                    <div class="border-b border-app-border mb-5"></div>

                    {{-- Info Transaksi --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Transaksi</p>
                    <div class="space-y-2 mb-5">
                        <div class="flex justify-between"><span class="text-xs text-text-muted">ID Transaksi</span><span class="text-xs font-semibold text-text-main">#TRX-{{ str_pad($setoran->id, 3, '0', STR_PAD_LEFT) }}</span></div>
                        <div class="flex justify-between"><span class="text-xs text-text-muted">Tanggal</span><span class="text-xs font-semibold text-text-main">{{ $setoran->tanggal_setoran->translatedFormat('d F Y') }}</span></div>
                        <div class="flex justify-between"><span class="text-xs text-text-muted">Waktu Input</span><span class="text-xs font-semibold text-text-main">{{ $setoran->created_at->format('H:i') }} WIB</span></div>
                        @php
                            $sColors = ['pending'=>'bg-yellow-100 text-yellow-700','diverifikasi'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700'];
                            $sLabels = ['pending'=>'Pending','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak'];
                        @endphp
                        <div class="flex justify-between items-center"><span class="text-xs text-text-muted">Status</span><span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $sColors[$setoran->status] }}">{{ $sLabels[$setoran->status] }}</span></div>
                    </div>

                    {{-- Data Nasabah --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Data Nasabah</p>
                    @php $init = collect(explode(' ', $setoran->user->name))->map(fn($w)=>strtoupper(substr($w,0,1)))->take(2)->join(''); @endphp
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold">{{ $init }}</div>
                        <div><p class="text-sm font-semibold text-text-main">{{ $setoran->user->name }}</p><p class="text-xs text-text-muted">{{ $setoran->user->phone ?? '-' }}</p></div>
                    </div>
                    <p class="text-xs text-text-muted mb-5">Saldo: Rp {{ number_format($setoran->user->saldo, 0, ',', '.') }}</p>

                    {{-- Detail Sampah --}}
                    <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Detail Sampah</p>
                    <div class="border border-app-border rounded-lg overflow-hidden mb-5">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-neutral border-b border-app-border">
                                <th class="text-left px-3 py-2 font-semibold text-text-muted">Jenis</th>
                                <th class="text-right px-3 py-2 font-semibold text-text-muted">Berat</th>
                                <th class="text-right px-3 py-2 font-semibold text-text-muted">Harga/kg</th>
                                <th class="text-right px-3 py-2 font-semibold text-text-muted">Subtotal</th>
                            </tr></thead>
                            <tbody>
                                <tr>
                                    <td class="px-3 py-2">{{ $setoran->sampah->nama_sampah }}</td>
                                    <td class="px-3 py-2 text-right">{{ number_format($setoran->berat, 1, ',', '.') }} kg</td>
                                    <td class="px-3 py-2 text-right">Rp {{ number_format($setoran->sampah->harga_per_kg, 0, ',', '.') }}</td>
                                    <td class="px-3 py-2 text-right">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                            <tfoot><tr class="bg-neutral border-t border-app-border font-bold">
                                <td class="px-3 py-2">Total</td><td class="px-3 py-2 text-right">{{ number_format($setoran->berat, 1, ',', '.') }} kg</td><td class="px-3 py-2"></td><td class="px-3 py-2 text-right text-primary">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                            </tr></tfoot>
                        </table>
                    </div>

                    {{-- Actions --}}
                    <div class="space-y-2">
                        <button @click="openDetail = false" class="block w-full py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </template>
    @endforeach
    {{-- Overlay --}}
    <div x-show="openDetail" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-30 z-30" @click="openDetail = false" style="display:none;"></div>

    </div>
</x-admin-layout>
