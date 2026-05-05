<x-admin-layout>
    <x-slot name="header">Setoran Sampah</x-slot>

    <div x-data="{ openDetail: false, selected: null }">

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

    <!-- TODO: Replace metric values with controller data -->
    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Setoran</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">24</span><span class="text-sm text-text-sub">transaksi</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Berat</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">1,340</span><span class="text-sm text-text-sub">kg</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Nilai</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">Rp 2.450.000</span></div>
        </div>
        <div class="bg-white rounded-xl border border-app-border p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center"><svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg></div>
            </div>
            <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Nasabah Aktif</p>
            <div class="flex items-baseline gap-1 mt-1"><span class="text-2xl font-bold text-text-main">18</span><span class="text-sm text-text-sub">orang</span></div>
        </div>
    </div>

    <!-- TODO: Wire up filter to controller query -->
    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Dari Tanggal</label>
                <input type="date" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Sampai Tanggal</label>
                <input type="date" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
                <select class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm pr-8 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                    <option>Semua</option><option>Kertas</option><option>Plastik PET</option><option>Plastik HDPE</option><option>Logam/Besi</option><option>Kaca</option><option>Kardus</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Cari Nasabah</label>
                <input type="text" placeholder="Cari nama nasabah..." class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
            </div>
            <div>
                <button class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition">Filter</button>
            </div>
            <div>
                <button class="w-full py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition">Reset</button>
            </div>
        </div>
    </div>

    <!-- TODO: Replace table rows with foreach from controller -->
    {{-- Table --}}
    <div class="bg-white rounded-xl border border-app-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-app-border gap-3">
            <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-text-main">Daftar Transaksi</h3>
                <span class="px-2 py-0.5 bg-tertiary text-primary text-xs font-bold rounded-full">24 transaksi</span>
            </div>
            <div class="flex gap-2">
                <button class="px-3 py-1.5 border border-app-border text-text-sub text-xs font-medium rounded-btn hover:bg-neutral transition">Ekspor PDF</button>
                <button class="px-3 py-1.5 border border-app-border text-text-sub text-xs font-medium rounded-btn hover:bg-neutral transition">Ekspor Excel</button>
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
                    @php $tableRows = [
                        ['no'=>1,'tgl'=>'12 Jan 2025','name'=>'Hafizhah Nisrina','init'=>'HN','color'=>'bg-primary','types'=>['Kertas','Plastik PET'],'weight'=>'45 kg','value'=>'Rp 87.500','status'=>'Selesai','sColor'=>'bg-green-100 text-green-700'],
                        ['no'=>2,'tgl'=>'13 Jan 2025','name'=>'Riyan Nurizqy','init'=>'RN','color'=>'bg-amber-500','types'=>['Logam/Besi'],'weight'=>'28 kg','value'=>'Rp 140.000','status'=>'Selesai','sColor'=>'bg-green-100 text-green-700'],
                        ['no'=>3,'tgl'=>'14 Jan 2025','name'=>'Irmawati','init'=>'IR','color'=>'bg-teal-500','types'=>['Kaca','Kardus'],'weight'=>'33 kg','value'=>'Rp 49.500','status'=>'Pending','sColor'=>'bg-yellow-100 text-yellow-700'],
                        ['no'=>4,'tgl'=>'15 Jan 2025','name'=>'Septia Kamalia','init'=>'SK','color'=>'bg-secondary','types'=>['Plastik HDPE'],'weight'=>'17 kg','value'=>'Rp 34.000','status'=>'Selesai','sColor'=>'bg-green-100 text-green-700'],
                        ['no'=>5,'tgl'=>'16 Jan 2025','name'=>'Hafizhah Nisrina','init'=>'HN','color'=>'bg-primary','types'=>['Kertas'],'weight'=>'52 kg','value'=>'Rp 104.000','status'=>'Dibatalkan','sColor'=>'bg-red-100 text-red-700'],
                    ]; @endphp
                    @foreach($tableRows as $r)
                    <tr class="{{ $r['no'] % 2 === 0 ? 'bg-neutral' : 'bg-white' }} hover:bg-tertiary transition cursor-pointer" @click="selected = {{ $r['no'] }}; openDetail = true">
                        <td class="px-5 py-3.5 text-text-muted">{{ $r['no'] }}</td>
                        <td class="px-5 py-3.5 text-text-sub">{{ $r['tgl'] }}</td>
                        <td class="px-5 py-3.5"><div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-full {{ $r['color'] }} flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0">{{ $r['init'] }}</div><span class="font-medium text-text-main">{{ $r['name'] }}</span></div></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-1 flex-wrap">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $r['types'][0] === 'Kertas' ? 'bg-blue-100 text-blue-700' : ($r['types'][0] === 'Plastik PET' || $r['types'][0] === 'Plastik HDPE' ? 'bg-amber-100 text-amber-700' : ($r['types'][0] === 'Logam/Besi' ? 'bg-gray-100 text-gray-700' : ($r['types'][0] === 'Kaca' ? 'bg-teal-100 text-teal-700' : 'bg-green-100 text-green-700'))) }}">{{ $r['types'][0] }}</span>
                                @if(count($r['types']) > 1)<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-neutral text-text-muted">+{{ count($r['types'])-1 }} lagi</span>@endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-text-main">{{ $r['weight'] }}</td>
                        <td class="px-5 py-3.5 font-semibold text-primary">{{ $r['value'] }}</td>
                        <td class="px-5 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $r['sColor'] }}">{{ $r['status'] }}</span></td>
                        <td class="px-5 py-3.5 text-center" @click.stop>
                            <div class="flex items-center justify-center gap-1">
                                <button @click="selected = {{ $r['no'] }}; openDetail = true" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                <button class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-amber-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-3 border-t border-app-border gap-2">
            <p class="text-xs text-text-muted">Menampilkan 1-5 dari 24 data</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-primary text-white">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">3</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- TODO: Populate detail panel from selected row data -->
    {{-- Slide-over Detail Panel --}}
    <div x-show="openDetail" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto" @click.away="openDetail = false" @keydown.escape.window="openDetail = false" style="display:none;">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-text-main">Detail Transaksi Setoran</h3>
                <button @click="openDetail = false" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="border-b border-app-border mb-5"></div>

            {{-- Info Transaksi --}}
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Transaksi</p>
            <div class="space-y-2 mb-5">
                <div class="flex justify-between"><span class="text-xs text-text-muted">ID Transaksi</span><span class="text-xs font-semibold text-text-main">#TRX-001</span></div>
                <div class="flex justify-between"><span class="text-xs text-text-muted">Tanggal</span><span class="text-xs font-semibold text-text-main">12 Januari 2025</span></div>
                <div class="flex justify-between"><span class="text-xs text-text-muted">Waktu</span><span class="text-xs font-semibold text-text-main">10:32 WIB</span></div>
                <div class="flex justify-between items-center"><span class="text-xs text-text-muted">Status</span><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700">Selesai</span></div>
            </div>

            {{-- Data Nasabah --}}
            <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Data Nasabah</p>
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold">HN</div>
                <div><p class="text-sm font-semibold text-text-main">Hafizhah Nisrina</p><p class="text-xs text-text-muted">081234567890</p></div>
            </div>
            <p class="text-xs text-text-muted mb-5">Cabang Bandung Utara</p>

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
                    <tbody class="divide-y divide-app-border">
                        <tr><td class="px-3 py-2">Kertas</td><td class="px-3 py-2 text-right">30 kg</td><td class="px-3 py-2 text-right">Rp 1.500</td><td class="px-3 py-2 text-right">Rp 45.000</td></tr>
                        <tr><td class="px-3 py-2">Plastik PET</td><td class="px-3 py-2 text-right">15 kg</td><td class="px-3 py-2 text-right">Rp 2.833</td><td class="px-3 py-2 text-right">Rp 42.500</td></tr>
                    </tbody>
                    <tfoot><tr class="bg-neutral border-t border-app-border font-bold">
                        <td class="px-3 py-2">Total</td><td class="px-3 py-2 text-right">45 kg</td><td class="px-3 py-2"></td><td class="px-3 py-2 text-right text-primary">Rp 87.500</td>
                    </tr></tfoot>
                </table>
            </div>

            {{-- Actions --}}
            <div class="space-y-2">
                <a href="#" class="block w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition text-center">Edit Transaksi</a>
                <button @click="openDetail = false" class="block w-full py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition">Tutup</button>
            </div>
        </div>
    </div>
    {{-- Overlay --}}
    <div x-show="openDetail" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-30 z-30" @click="openDetail = false" style="display:none;"></div>

    </div>
</x-admin-layout>
