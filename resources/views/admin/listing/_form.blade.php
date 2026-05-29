{{-- Shared form fields for Create & Edit listing --}}
@php $isEdit = ($mode ?? 'create') === 'edit'; @endphp

{{-- Jenis Material --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Material</label>
    <div class="grid grid-cols-2 gap-2">
        @php
            $jenisOptions = [
                'plastik' => ['label' => 'Plastik', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                'kertas' => ['label' => 'Kertas/Kardus', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                'logam' => ['label' => 'Logam/Besi', 'icon' => 'M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z'],
                'kaca' => ['label' => 'Kaca', 'icon' => 'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5'],
            ];
        @endphp
        @foreach($jenisOptions as $key => $option)
            <label class="cursor-pointer">
                <input type="radio" name="jenis_sampah" value="{{ $key }}" class="hidden peer"
                    @if($isEdit)
                        x-bind:checked="editData.jenis_sampah === '{{ $key }}'"
                        @change="editSelectedJenis = '{{ $key }}'"
                    @else
                        @if($key === 'plastik') checked @endif
                        @change="selectedJenis = '{{ $key }}'"
                    @endif
                />
                <div class="peer-checked:border-primary peer-checked:bg-tertiary border border-app-border rounded-lg p-3 text-center transition">
                    <svg class="w-5 h-5 mx-auto mb-1 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $option['icon'] }}"/></svg>
                    <p class="text-xs font-semibold text-text-main">{{ $option['label'] }}</p>
                    <p class="text-[10px] text-text-muted">Stok: {{ number_format($stokPerJenis[$key] ?? 0, 1, ',', '.') }}Kg</p>
                </div>
            </label>
        @endforeach
    </div>
</div>

{{-- Foto Produk --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Foto Produk <span class="text-text-muted font-normal">({{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Opsional' }})</span></label>
    <input type="file" name="gambar" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm text-text-sub file:mr-3 file:py-2 file:px-4 file:rounded-btn file:border-0 file:text-sm file:font-semibold file:bg-tertiary file:text-primary hover:file:bg-primary/10 transition"/>
</div>

{{-- Judul Listing --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Judul Listing</label>
    <input type="text" name="nama_produk" placeholder="PET Bening Grade A - Batch Sept"
        class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
        required
        @if($isEdit) x-bind:value="editData.nama_produk" @else value="{{ old('nama_produk') }}" @endif
    />
    @error('nama_produk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Berat --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Berat Listing (Kg)</label>
    <div class="flex items-center gap-2">
        <input type="number" name="stok_tersedia" step="0.1" min="0.1" placeholder="0.0"
            class="flex-1 bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
            required
            @if($isEdit) x-bind:value="editData.stok_tersedia" @else value="{{ old('stok_tersedia') }}" @endif
        />
        <span class="px-3 py-2 bg-tertiary text-primary text-xs font-bold rounded-btn border border-primary/20"
            x-text="'MAX: ' + {{ $isEdit ? 'editMaxStok' : 'maxStok' }}"></span>
    </div>
    <p class="text-[10px] text-text-muted mt-1">*Berat tidak boleh melebihi stok gudang saat ini</p>
    @error('stok_tersedia') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Harga --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Harga Per Kg (Rp)</label>
    <input type="number" name="harga" min="1" placeholder="5500"
        class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
        required
        @if($isEdit) x-bind:value="editData.harga" @else value="{{ old('harga') }}" @endif
    />
    @error('harga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Deskripsi --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Deskripsi Produk</label>
    <textarea name="deskripsi" rows="3" placeholder="Sebutkan tingkat kebersihan atau pengemasan..."
        class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition resize-none"
        @if($isEdit) x-text="editData.deskripsi" @endif>{{ $isEdit ? '' : old('deskripsi') }}</textarea>
    @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Validasi Info --}}
<div class="p-3 bg-tertiary rounded-lg flex items-start gap-2">
    <svg class="w-4 h-4 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <div>
        <p class="text-xs font-semibold text-primary">Validasi Stok Otomatis</p>
        <p class="text-[11px] text-text-sub mt-0.5">Sistem akan memvalidasi stok gudang secara otomatis sebelum listing dipublikasikan.</p>
    </div>
</div>

{{-- Buttons --}}
<button type="submit" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">
    {{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan Sekarang' }}
</button>
<button type="button" @click="{{ $isEdit ? 'showEdit = false' : 'showCreate = false' }}" class="w-full py-2 text-sm font-semibold text-text-sub hover:text-text-main transition text-center">
    Batal
</button>
