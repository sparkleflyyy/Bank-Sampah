{{-- Shared form fields for Create & Edit listing --}}
@php $isEdit = ($mode ?? 'create') === 'edit'; @endphp

{{-- Jenis Sampah (Dropdown dari Manajemen Stok) --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Sampah</label>
    <div class="relative">
        <select
            @if($isEdit)
                x-model="editSelectedSampahId"
            @else
                x-model="selectedSampahId"
            @endif
            @change="$el.form.querySelector('[name=jenis_sampah]').value = {{ $isEdit ? 'editSelectedJenis' : 'selectedJenis' }}"
            class="w-full appearance-none bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition cursor-pointer pr-10"
            required
        >
            <option value="">Pilih jenis sampah...</option>
            <template x-for="s in sampahList" :key="s.id">
                <option :value="s.id" x-text="s.nama"></option>
            </template>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </div>
    </div>
    {{-- Hidden input: mengirim jenis_sampah (kategori) ke backend --}}
    <input type="hidden" name="jenis_sampah"
        @if($isEdit)
            :value="editSelectedJenis"
        @else
            :value="selectedJenis"
        @endif
    />

    {{-- Stok Info --}}
    <div class="mt-2"
        x-show="{{ $isEdit ? 'editSelectedSampahId' : 'selectedSampahId' }}"
        x-transition>
        <div class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm"
            :class="{{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }} && parseFloat({{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }}.stok) > 0
                ? 'bg-green-50 border border-green-200'
                : 'bg-red-50 border border-red-200'">
            <template x-if="{{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }} && parseFloat({{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }}.stok) > 0">
                <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </template>
            <template x-if="{{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }} && parseFloat({{ $isEdit ? 'editSelectedSampah' : 'selectedSampah' }}.stok) <= 0">
                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </template>
            <span :class="parseFloat({{ $isEdit ? 'editMaxStok' : 'maxStok' }}) > 0 ? 'text-green-700 font-semibold' : 'text-red-600 font-semibold'"
                x-text="'Stok tersedia: ' + {{ $isEdit ? 'editMaxStok' : 'maxStok' }} + ' Kg'"></span>
        </div>
    </div>
    @error('jenis_sampah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Foto Produk --}}
<div>
    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Foto Produk <span class="text-text-muted font-normal">({{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Opsional' }})</span></label>
    
    @if($isEdit)
        <div class="mb-3 flex flex-wrap gap-2" x-show="existingImages.length > 0">
            <template x-for="(img, index) in existingImages" :key="index">
                <div class="relative group">
                    <img :src="'/storage/' + img" class="w-20 h-20 object-cover rounded-lg border border-app-border" />
                    <button type="button" @click="removeExistingImage(index)" class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-red-600 shadow-sm" title="Hapus foto">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <input type="hidden" name="existing_gambar[]" :value="img">
                </div>
            </template>
        </div>
    @endif

    <input type="file" name="gambar[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm text-text-sub file:mr-3 file:py-2 file:px-4 file:rounded-btn file:border-0 file:text-sm file:font-semibold file:bg-tertiary file:text-primary hover:file:bg-primary/10 transition"/>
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
            :max="{{ $isEdit ? 'editMaxStok' : 'maxStok' }}"
            @if($isEdit) x-bind:value="editData.stok_tersedia" @else value="{{ old('stok_tersedia') }}" @endif
        />
        <span class="px-3 py-2 bg-tertiary text-primary text-xs font-bold rounded-btn border border-primary/20"
            x-text="'MAX: ' + {{ $isEdit ? 'editMaxStok' : 'maxStok' }} + ' Kg'"></span>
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
