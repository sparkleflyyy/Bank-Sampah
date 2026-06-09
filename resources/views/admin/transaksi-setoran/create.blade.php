<x-admin-layout>
    <x-slot name="header">Input Transaksi Setoran</x-slot>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.setoran.store') }}"
        x-data="{
            nasabahId: '{{ old('user_id', '') }}',
            nasabahList: @js($nasabahList->map(fn($n) => ['id' => $n->id, 'name' => $n->name, 'email' => $n->email, 'phone' => $n->phone, 'saldo' => $n->saldo])),
            sampahList: @js($sampahList->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama_sampah, 'jenis' => $s->jenis_sampah, 'harga' => $s->harga_per_kg])),
            rows: [{ sampah_id: '', berat: 0, harga: 0 }],
            addRow() { this.rows.push({ sampah_id: '', berat: 0, harga: 0 }) },
            removeRow(i) { if(this.rows.length > 1) this.rows.splice(i, 1) },
            updateHarga(row) {
                let s = this.sampahList.find(x => x.id == row.sampah_id);
                row.harga = s ? parseFloat(s.harga) : 0;
            },
            subtotal(r) { return parseFloat(r.berat || 0) * parseFloat(r.harga || 0) },
            get totalBerat() { return this.rows.reduce((s,r) => s + parseFloat(r.berat || 0), 0) },
            get totalNilai() { return this.rows.reduce((s,r) => s + this.subtotal(r), 0) },
            get selectedNasabah() { return this.nasabahList.find(n => n.id == this.nasabahId) },
            fmt(n) { return new Intl.NumberFormat('id-ID').format(n) }
        }">
        @csrf

        {{-- ===== DATA USER ===== --}}
        <div class="bg-white rounded-xl border border-app-border p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[11px] font-semibold text-text-muted tracking-wider uppercase">Data User</p>
                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full uppercase tracking-wider">Wajib Diisi</span>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Select Nasabah + Date --}}
                <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div x-data="{
                        searchQuery: '',
                        showDropdown: false,
                        get filteredNasabah() {
                            if (!this.searchQuery || this.searchQuery.length < 1) return [];
                            const q = this.searchQuery.toLowerCase();
                            return nasabahList.filter(n => n.email && n.email.toLowerCase().includes(q)).slice(0, 5);
                        },
                        selectNasabah(n) {
                            nasabahId = n.id.toString();
                            this.searchQuery = n.email;
                            this.showDropdown = false;
                        },
                        clearSelection() {
                            nasabahId = '';
                            this.searchQuery = '';
                        }
                    }" @click.outside="showDropdown = false" class="relative">
                        <label class="block text-xs font-semibold text-text-main mb-2">Cari Nasabah (Email)</label>
                        <div class="relative">
                            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text"
                                x-model="searchQuery"
                                @focus="showDropdown = true"
                                @input="showDropdown = true; if(!searchQuery) clearSelection()"
                                placeholder="Ketik email nasabah..."
                                autocomplete="off"
                                class="w-full pl-10 pr-10 py-2.5 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                            <button type="button" x-show="searchQuery" @click="clearSelection()" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-muted hover:text-red-500 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <input type="hidden" name="user_id" :value="nasabahId" required/>
                        {{-- Dropdown Rekomendasi --}}
                        <div x-show="showDropdown && filteredNasabah.length > 0" x-transition
                            class="absolute z-20 w-full mt-1 bg-white border border-app-border rounded-xl shadow-lg overflow-hidden">
                            <template x-for="n in filteredNasabah" :key="n.id">
                                <button type="button" @click="selectNasabah(n)"
                                    class="w-full px-4 py-3 text-left hover:bg-tertiary transition flex items-center gap-3 border-b border-app-border last:border-b-0">
                                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0"
                                        x-text="n.name.split(' ').map(w => w[0]).slice(0,2).join('').toUpperCase()"></div>
                                    <div>
                                        <p class="text-sm font-medium text-text-main" x-text="n.name"></p>
                                        <p class="text-xs text-text-muted" x-text="n.email"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                        {{-- Pesan tidak ditemukan --}}
                        <div x-show="showDropdown && searchQuery.length >= 2 && filteredNasabah.length === 0" x-transition
                            class="absolute z-20 w-full mt-1 bg-white border border-app-border rounded-xl shadow-lg p-4 text-center">
                            <p class="text-sm text-text-muted">Nasabah tidak ditemukan</p>
                        </div>
                        @error('user_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-main mb-2">Tanggal Setoran</label>
                        <div class="relative">
                            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                            </div>
                            <input type="date" name="tanggal_setoran" value="{{ old('tanggal_setoran', date('Y-m-d')) }}" class="w-full pl-10 pr-4 py-2.5 bg-neutral border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition" required/>
                        </div>
                        @error('tanggal_setoran')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                {{-- Nasabah Terpilih Card --}}
                <div class="bg-primary-dark rounded-xl p-4 text-white">
                    <p class="text-[10px] font-semibold text-white text-opacity-60 uppercase tracking-wider mb-1">Nasabah Terpilih</p>
                    <template x-if="selectedNasabah">
                        <div>
                            <p class="text-lg font-bold" x-text="selectedNasabah.name"></p>
                            <p class="text-xs text-white text-opacity-70 mt-0.5" x-text="selectedNasabah.phone || 'Telepon belum diisi'"></p>
                            <div class="flex items-center justify-between mt-3 pt-2 border-t border-white border-opacity-20">
                                <span class="text-xs text-white text-opacity-60">Saldo Saat Ini</span>
                                <span class="text-sm font-bold" x-text="'Rp ' + fmt(selectedNasabah.saldo)"></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!selectedNasabah">
                        <p class="text-sm text-white text-opacity-50 mt-2">Pilih nasabah terlebih dahulu</p>
                    </template>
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
                        <select :name="'items['+idx+'][sampah_id]'" x-model="row.sampah_id" @change="updateHarga(row)" class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition cursor-pointer" required>
                            <option value="">Pilih jenis...</option>
                            <template x-for="s in sampahList" :key="s.id">
                                <option :value="s.id" x-text="s.nama"></option>
                            </template>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <input type="number" step="0.1" min="0.1" :name="'items['+idx+'][berat]'" x-model.number="row.berat" class="w-full bg-neutral border border-app-border rounded-btn px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition" required/>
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
                <textarea name="catatan" rows="4" placeholder="Tambahkan catatan jika ada (misal: kondisi sampah basah)..." class="w-full bg-white border border-app-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition resize-none">{{ old('catatan') }}</textarea>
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
                    <p class="text-xs text-text-sub">Saldo akan otomatis ditambahkan ke nasabah setelah transaksi berhasil disimpan.</p>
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
