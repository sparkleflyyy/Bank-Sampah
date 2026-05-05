<x-admin-layout>
    <x-slot name="header">Input Transaksi Setoran</x-slot>

    <!-- TODO: Wire up form submission to controller -->
    <form x-data="{
        rows: [
            { jenis: 'Botol Plastik PET', berat: 12.5, harga: 3500 },
            { jenis: 'Kardus Bekas', berat: 5.0, harga: 2000 }
        ],
        addRow() { this.rows.push({ jenis: '', berat: 0, harga: 0 }) },
        removeRow(i) { if(this.rows.length > 1) this.rows.splice(i, 1) },
        subtotal(r) { return r.berat * r.harga },
        get totalBerat() { return this.rows.reduce((s,r) => s + parseFloat(r.berat || 0), 0) },
        get totalNilai() { return this.rows.reduce((s,r) => s + this.subtotal(r), 0) },
        fmt(n) { return new Intl.NumberFormat('id-ID').format(n) }
    }">

        {{-- ===== DATA USER ===== --}}
        <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Data User</p>
                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full uppercase tracking-wider">Wajib Diisi</span>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Search + Date --}}
                <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-2">Cari Nasabah</label>
                        <div class="relative">
                            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" placeholder="Nama atau ID Nasabah..." class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-2">Tanggal Setoran</label>
                        <div class="relative">
                            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                            </div>
                            <input type="date" value="2023-10-27" class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                        </div>
                    </div>
                </div>
                {{-- Nasabah Terpilih Card --}}
                <!-- TODO: Populate from search result -->
                <div class="bg-primary-dark rounded-xl p-4 text-white">
                    <p class="text-[10px] font-semibold text-white text-opacity-60 uppercase tracking-wider mb-1">Nasabah Terpilih</p>
                    <p class="text-lg font-bold">Budi Santoso</p>
                    <p class="text-xs text-white text-opacity-70 mt-0.5">ID: NSB-2023-0892</p>
                    <div class="flex items-center justify-between mt-3 pt-2 border-t border-white border-opacity-20">
                        <span class="text-xs text-white text-opacity-60">Total Poin</span>
                        <span class="text-sm font-bold">12.450 Poin</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== DETAIL SAMPAH ===== --}}
        <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Detail Sampah</p>
                <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:text-primary-dark transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tambah Baris
                </button>
            </div>
            {{-- Table Header --}}
            <div class="grid grid-cols-12 gap-3 px-2 mb-2">
                <div class="col-span-4 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Jenis Sampah</div>
                <div class="col-span-2 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Berat (Kg)</div>
                <div class="col-span-2 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Harga/Kg</div>
                <div class="col-span-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Subtotal</div>
                <div class="col-span-1"></div>
            </div>
            {{-- Rows --}}
            <template x-for="(row, idx) in rows" :key="idx">
                <div class="grid grid-cols-12 gap-3 items-center px-2 py-2 border-t border-app-border">
                    <div class="col-span-4">
                        <select x-model="row.jenis" @change="row.harga = row.jenis==='Botol Plastik PET' ? 3500 : row.jenis==='Kardus Bekas' ? 2000 : row.jenis==='Kertas HVS' ? 1500 : row.jenis==='Logam/Besi' ? 8000 : row.jenis==='Kaca' ? 1000 : 0" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition cursor-pointer">
                            <option value="">Pilih jenis...</option>
                            <option value="Botol Plastik PET">Botol Plastik PET</option>
                            <option value="Kardus Bekas">Kardus Bekas</option>
                            <option value="Kertas HVS">Kertas HVS</option>
                            <option value="Logam/Besi">Logam/Besi</option>
                            <option value="Kaca">Kaca</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <input type="number" step="0.1" min="0" x-model.number="row.berat" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                    </div>
                    <div class="col-span-2 text-sm text-text-sub px-1" x-text="'Rp ' + fmt(row.harga)"></div>
                    <div class="col-span-3 text-sm font-semibold text-primary px-1" x-text="'Rp ' + fmt(subtotal(row))"></div>
                    <div class="col-span-1 text-center">
                        <button type="button" @click="removeRow(idx)" x-show="rows.length > 1" class="text-text-muted hover:text-red-500 transition p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- ===== BOTTOM: CATATAN + RINGKASAN ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Catatan --}}
            <div>
                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Catatan Tambahan</p>
                <textarea rows="4" placeholder="Tambahkan catatan jika ada (misal: kondisi sampah basah)..." class="w-full bg-white border border-app-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition resize-none"></textarea>
            </div>
            {{-- Ringkasan --}}
            <div class="bg-white rounded-xl border border-app-border p-5">
                <p class="text-sm font-bold text-text-main uppercase tracking-wider mb-4">Ringkasan Setoran</p>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-text-sub">Total Berat</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-2xl font-bold text-text-main" x-text="fmt(totalBerat)"></span>
                            <span class="text-sm text-text-sub">Kg</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-app-border">
                        <span class="text-sm text-text-sub">Total Nilai (Rp)</span>
                        <span class="text-2xl font-bold text-primary" x-text="fmt(totalNilai)"></span>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-tertiary rounded-lg flex items-start gap-2">
                    <svg class="w-4 h-4 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs text-text-sub">Poin akan otomatis ditambahkan ke saldo nasabah setelah transaksi berhasil disimpan.</p>
                </div>
            </div>
        </div>

        {{-- ===== FOOTER ACTIONS ===== --}}
        <div class="flex justify-end gap-3 pb-4">
            <a href="{{ route('admin.setoran') }}" class="px-6 py-2.5 text-sm font-semibold text-text-sub hover:text-text-main transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Simpan Transaksi
            </button>
        </div>
    </form>
</x-admin-layout>
