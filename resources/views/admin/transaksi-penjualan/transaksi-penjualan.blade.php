<x-admin-layout>
    <x-slot name="header">Transaksi Penjualan</x-slot>

    <div x-data="{
        tab: 'menunggu',
        selectedOrder: 1,
        orders: [
            { id: 1, code: '#ORD-8821', time: '10:45 WIB', date: '04 Mei 2025', name: 'Budi Santoso', type: 'Nasabah Platinum', phone: '081234567890', items: [{name:'Plastik PET',qty:'12.5 kg',price:3000,subtotal:37500}], berat: '12.5', total: 37500, status: 'menunggu' },
            { id: 2, code: '#ORD-8822', time: '11:02 WIB', date: '04 Mei 2025', name: 'Siti Aminah', type: 'Nasabah Reguler', phone: '082198765432', items: [{name:'Kertas HVS',qty:'25.0 kg',price:1500,subtotal:37500},{name:'Kardus Bekas',qty:'20.0 kg',price:2500,subtotal:50000}], berat: '45.0', total: 112500, status: 'menunggu' },
            { id: 3, code: '#ORD-8823', time: '11:15 WIB', date: '04 Mei 2025', name: 'Iwan Fals', type: 'Nasabah Gold', phone: '085311223344', items: [{name:'Logam/Besi',qty:'8.2 kg',price:20000,subtotal:164000}], berat: '8.2', total: 164000, status: 'menunggu' }
        ],
        get selected() { return this.orders.find(o => o.id === this.selectedOrder) || this.orders[0]; },
        fmt(n) { return new Intl.NumberFormat('id-ID').format(n); }
    }">

    {{-- ===== STATUS TABS ===== --}}
    <div class="mb-6">
        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-3">Status Transaksi</p>
        <div class="flex gap-2">
            <button @click="tab='menunggu'" :class="tab==='menunggu' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Menunggu</button>
            <button @click="tab='diproses'" :class="tab==='diproses' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Diproses</button>
            <button @click="tab='selesai'" :class="tab==='selesai' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Selesai</button>
            <button @click="tab='dibatalkan'" :class="tab==='dibatalkan' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Dibatalkan</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ===== LEFT: TABEL ANTREAN ===== --}}
        <div class="lg:col-span-3">
            <!-- TODO: Replace with database query filtered by status -->
            <div class="bg-white rounded-xl border border-app-border">
                <div class="flex items-center justify-between px-5 py-4 border-b border-app-border">
                    <h3 class="text-base font-bold text-text-main">Antrean Penjualan Terbaru</h3>
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[11px] font-bold rounded-full">12 Menunggu Konfirmasi</span>
                </div>

                {{-- Search --}}
                <div class="px-5 py-3 border-b border-app-border">
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" placeholder="Cari ID Order atau User..." class="w-full pl-9 pr-4 py-2 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-app-border">
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Order ID</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">User</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Total Bayar</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-app-border">
                            <template x-for="order in orders" :key="order.id">
                                <tr class="hover:bg-neutral transition cursor-pointer" :class="selectedOrder === order.id ? 'bg-tertiary border-l-2 border-l-primary' : ''" @click="selectedOrder = order.id">
                                    <td class="px-5 py-3.5">
                                        <p class="font-mono text-xs font-semibold text-text-main" x-text="order.code"></p>
                                        <p class="text-[11px] text-text-muted" x-text="order.time"></p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-medium text-text-main text-sm" x-text="order.name"></p>
                                        <p class="text-[11px] text-text-muted" x-text="order.type"></p>
                                    </td>
                                    <td class="px-5 py-3.5 text-text-sub text-sm" x-text="order.items.map(i => i.name).join(', ')"></td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-semibold text-text-main" x-text="order.berat"></span>
                                        <span class="text-text-muted text-xs">kg</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-primary" x-text="'Rp ' + fmt(order.total)"></td>
                                    <td class="px-5 py-3.5 text-center" @click.stop>
                                        <button class="px-3 py-1.5 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Konfirmasi</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT: DETAIL PANEL ===== --}}
        <!-- TODO: Populate from selected order data -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-app-border sticky top-24">
                {{-- Header --}}
                <div class="px-5 py-4 border-b border-app-border">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="text-base font-bold text-text-main">Detail Pesanan</h3>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-700">Menunggu</span>
                    </div>
                    <p class="text-xs text-text-muted"><span x-text="selected.code"></span> • <span x-text="selected.name"></span></p>
                </div>

                <div class="p-5 space-y-5">
                    {{-- Info Pembeli --}}
                    <div>
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Informasi Pembeli</p>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">Nama</span>
                                <span class="text-xs font-semibold text-text-main" x-text="selected.name"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">Tipe</span>
                                <span class="text-xs font-semibold text-text-main" x-text="selected.type"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">No. HP</span>
                                <span class="text-xs font-semibold text-text-main" x-text="selected.phone"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">Tanggal Order</span>
                                <span class="text-xs font-semibold text-text-main" x-text="selected.date"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">Waktu</span>
                                <span class="text-xs font-semibold text-text-main" x-text="selected.time"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-text-muted">Pengambilan</span>
                                <span class="text-xs font-semibold text-primary">Ambil di Cabang</span>
                            </div>
                        </div>
                    </div>

                    {{-- Material Detail Table --}}
                    <div>
                        <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Detail Material</p>
                        <div class="border border-app-border rounded-lg overflow-hidden">
                            <table class="w-full text-xs">
                                <thead><tr class="bg-neutral border-b border-app-border">
                                    <th class="text-left px-3 py-2 font-semibold text-text-muted">Material</th>
                                    <th class="text-right px-3 py-2 font-semibold text-text-muted">Berat</th>
                                    <th class="text-right px-3 py-2 font-semibold text-text-muted">Harga/kg</th>
                                    <th class="text-right px-3 py-2 font-semibold text-text-muted">Subtotal</th>
                                </tr></thead>
                                <tbody class="divide-y divide-app-border">
                                    <template x-for="item in selected.items" :key="item.name">
                                        <tr>
                                            <td class="px-3 py-2 text-text-main" x-text="item.name"></td>
                                            <td class="px-3 py-2 text-right text-text-sub" x-text="item.qty"></td>
                                            <td class="px-3 py-2 text-right text-text-sub" x-text="'Rp ' + fmt(item.price)"></td>
                                            <td class="px-3 py-2 text-right font-semibold text-text-main" x-text="'Rp ' + fmt(item.subtotal)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                                <tfoot><tr class="bg-neutral border-t border-app-border font-bold text-xs">
                                    <td class="px-3 py-2" colspan="3">Total Pembayaran</td>
                                    <td class="px-3 py-2 text-right text-primary" x-text="'Rp ' + fmt(selected.total)"></td>
                                </tr></tfoot>
                            </table>
                        </div>
                        <p class="text-[10px] text-text-muted mt-1.5">*Sudah termasuk pajak & biaya layanan</p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button class="py-2.5 border border-app-border rounded-btn text-sm font-semibold text-text-sub hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition">Tolak</button>
                        <button class="py-2.5 bg-primary hover:bg-primary-dark text-white rounded-btn text-sm font-semibold transition shadow-sm">Proses Sekarang</button>
                    </div>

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
                                    <p class="text-[11px] text-text-muted" x-text="selected.time + ' • Oleh Nasabah'"></p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-gray-300 flex-shrink-0 mt-0.5"></div>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-text-muted">Validasi Material</p>
                                    <p class="text-[11px] text-text-muted">Menunggu Tindakan...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
</x-admin-layout>
