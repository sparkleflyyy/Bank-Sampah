<x-admin-layout>
    <x-slot name="header">Marketplace</x-slot>

    <div x-data="{
        showCreate: false,
        tab: 'aktif',
        photos: [],
        maxPhotos: 3,
        addPhoto(e) {
            const files = e.target.files;
            for (let i = 0; i < files.length && this.photos.length < this.maxPhotos; i++) {
                const reader = new FileReader();
                reader.onload = (ev) => { this.photos.push(ev.target.result); };
                reader.readAsDataURL(files[i]);
            }
            e.target.value = '';
        },
        removePhoto(idx) { this.photos.splice(idx, 1); }
    }">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-text-main">Listing Penjualan Sampah</h2>
            <p class="text-sm text-text-muted mt-1">Kelola stok sampah untuk dijual ke industri/pengepul</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-3 py-2 bg-tertiary rounded-lg border border-primary/20">
                <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase">Total Stok Tersedia</p>
                <p class="text-lg font-bold text-primary">2,450.5 Kg</p>
            </div>
            <button @click="showCreate = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Buat Listing
            </button>
        </div>
    </div>

    {{-- ===== STATUS TABS ===== --}}
    <div class="flex gap-2 mb-6">
        <button @click="tab='aktif'" :class="tab==='aktif' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Aktif <span class="ml-1 text-xs opacity-70">(12)</span></button>
        <button @click="tab='proses'" :class="tab==='proses' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Proses <span class="ml-1 text-xs opacity-70">(4)</span></button>
        <button @click="tab='terjual'" :class="tab==='terjual' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Terjual <span class="ml-1 text-xs opacity-70">(85)</span></button>
        <button @click="tab='ditutup'" :class="tab==='ditutup' ? 'bg-white border-primary text-primary shadow-sm' : 'border-app-border text-text-sub hover:bg-white'" class="px-4 py-2 text-sm font-semibold border rounded-btn transition">Ditutup <span class="ml-1 text-xs opacity-70">(2)</span></button>
    </div>

    {{-- ===== LISTING CARDS ===== --}}
    <!-- TODO: Replace with database query -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        {{-- Card 1 --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition group">
            <div class="relative h-44 bg-neutral overflow-hidden">
                <img src="{{ asset('images/listings/plastik-pet.png') }}" alt="PET Bening" class="w-full h-full object-cover group-hover:scale-105 transition duration-300"/>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-700 shadow-sm">Aktif</span>
            </div>
            <div class="p-4">
                <h4 class="font-bold text-text-main mb-0.5">PET Bening (Grade A)</h4>
                <p class="text-[11px] text-text-muted mb-3">ID Listing: #LS-99231</p>
                <div class="flex items-baseline gap-1 mb-3">
                    <span class="text-2xl font-bold text-text-main">450.0</span>
                    <span class="text-sm text-text-sub">Kg</span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3 bg-neutral rounded-lg mb-3">
                    <span class="text-xs text-text-muted">Estimasi Nilai:</span>
                    <span class="text-sm font-bold text-primary">Rp 2.475.000</span>
                </div>
                <div class="flex gap-2">
                    <button class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 border border-app-border rounded-btn text-xs font-semibold text-text-sub hover:bg-neutral transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit
                    </button>
                    <button class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 border border-red-200 rounded-btn text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        {{-- Card 2 --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition group">
            <div class="relative h-44 bg-neutral overflow-hidden">
                <img src="{{ asset('images/listings/kardus.png') }}" alt="Kardus Campur" class="w-full h-full object-cover group-hover:scale-105 transition duration-300"/>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-700 shadow-sm">Proses</span>
            </div>
            <div class="p-4">
                <h4 class="font-bold text-text-main mb-0.5">Kardus Campur</h4>
                <p class="text-[11px] text-text-muted mb-3">ID Listing: #LS-99228</p>
                <div class="flex items-baseline gap-1 mb-3">
                    <span class="text-2xl font-bold text-text-main">1,200.5</span>
                    <span class="text-sm text-text-sub">Kg</span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3 bg-neutral rounded-lg mb-3">
                    <span class="text-xs text-text-muted">Harga Deal:</span>
                    <span class="text-sm font-bold text-primary">Rp 3.121.300</span>
                </div>
                <div class="flex items-center justify-center gap-1.5 py-2 text-xs text-text-muted">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Sedang Negosiasi
                </div>
            </div>
        </div>
        {{-- Card 3 --}}
        <div class="bg-white rounded-xl border border-app-border overflow-hidden hover:shadow-md transition group">
            <div class="relative h-44 bg-neutral overflow-hidden">
                <img src="{{ asset('images/listings/logam-besi.png') }}" alt="Besi Scrap" class="w-full h-full object-cover group-hover:scale-105 transition duration-300"/>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-700 shadow-sm">Aktif</span>
            </div>
            <div class="p-4">
                <h4 class="font-bold text-text-main mb-0.5">Besi Scrap (Heavy)</h4>
                <p class="text-[11px] text-text-muted mb-3">ID Listing: #LS-99235</p>
                <div class="flex items-baseline gap-1 mb-3">
                    <span class="text-2xl font-bold text-text-main">85.2</span>
                    <span class="text-sm text-text-sub">Kg</span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3 bg-neutral rounded-lg mb-3">
                    <span class="text-xs text-text-muted">Estimasi Nilai:</span>
                    <span class="text-sm font-bold text-primary">Rp 1.022.400</span>
                </div>
                <div class="flex gap-2">
                    <button class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 border border-app-border rounded-btn text-xs font-semibold text-text-sub hover:bg-neutral transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit
                    </button>
                    <button class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 border border-red-200 rounded-btn text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SLIDE-OVER: BUAT LISTING BARU ===== --}}
    <!-- TODO: Wire up form submission and file upload to controller -->
    <div x-show="showCreate" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 overflow-y-auto" @keydown.escape.window="showCreate = false" style="display:none;">
        <div class="p-6">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-base font-bold text-text-main">Buat Listing Baru</h3>
                <button @click="showCreate = false; photos = []" class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <p class="text-xs text-text-muted mb-6">Publikasikan stok sampah ke pembeli industri</p>

            <form class="space-y-5">
                {{-- Jenis Material --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Jenis Material</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer"><input type="radio" name="jenis" value="plastik" class="hidden peer" checked/><div class="peer-checked:border-primary peer-checked:bg-tertiary border border-app-border rounded-lg p-3 text-center transition"><svg class="w-5 h-5 mx-auto mb-1 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg><p class="text-xs font-semibold text-text-main">Plastik PET</p><p class="text-[10px] text-text-muted">Stok: 120Kg</p></div></label>
                        <label class="cursor-pointer"><input type="radio" name="jenis" value="kertas" class="hidden peer"/><div class="peer-checked:border-primary peer-checked:bg-tertiary border border-app-border rounded-lg p-3 text-center transition"><svg class="w-5 h-5 mx-auto mb-1 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg><p class="text-xs font-semibold text-text-main">Kertas/Kardus</p><p class="text-[10px] text-text-muted">Stok: 850Kg</p></div></label>
                        <label class="cursor-pointer"><input type="radio" name="jenis" value="logam" class="hidden peer"/><div class="peer-checked:border-primary peer-checked:bg-tertiary border border-app-border rounded-lg p-3 text-center transition"><svg class="w-5 h-5 mx-auto mb-1 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z"/></svg><p class="text-xs font-semibold text-text-main">Logam/Besi</p><p class="text-[10px] text-text-muted">Stok: 85Kg</p></div></label>
                        <label class="cursor-pointer"><input type="radio" name="jenis" value="kaca" class="hidden peer"/><div class="peer-checked:border-primary peer-checked:bg-tertiary border border-app-border rounded-lg p-3 text-center transition"><svg class="w-5 h-5 mx-auto mb-1 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg><p class="text-xs font-semibold text-text-main">Kaca</p><p class="text-[10px] text-text-muted">Stok: 45Kg</p></div></label>
                    </div>
                </div>

                {{-- Foto Produk --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Foto Produk <span class="text-text-muted font-normal">(Maks. 3)</span></label>
                    <div class="flex gap-2 flex-wrap">
                        <template x-for="(photo, idx) in photos" :key="idx">
                            <div class="relative w-20 h-20 rounded-lg overflow-hidden border border-app-border group">
                                <img :src="photo" class="w-full h-full object-cover"/>
                                <button type="button" @click="removePhoto(idx)" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                        <label x-show="photos.length < maxPhotos" class="w-20 h-20 rounded-lg border-2 border-dashed border-app-border hover:border-primary hover:bg-tertiary flex flex-col items-center justify-center cursor-pointer transition">
                            <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                            <span class="text-[9px] text-text-muted mt-0.5">Tambah</span>
                            <input type="file" accept="image/*" multiple class="hidden" @change="addPhoto($event)"/>
                        </label>
                    </div>
                </div>

                {{-- Judul Listing --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Judul Listing</label>
                    <input type="text" placeholder="PET Bening Grade A - Batch Sept" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>

                {{-- Berat --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Berat Listing (Kg)</label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.1" value="0.0" class="flex-1 bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                        <span class="px-3 py-2 bg-tertiary text-primary text-xs font-bold rounded-btn border border-primary/20">MAX: 120.5</span>
                    </div>
                    <p class="text-[10px] text-text-muted mt-1">*Berat tidak boleh melebihi stok gudang saat ini</p>
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Harga Per Kg (Rp)</label>
                    <input type="number" value="5500" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Catatan Kondisi</label>
                    <textarea rows="3" placeholder="Sebutkan tingkat kebersihan atau pengemasan..." class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition resize-none"></textarea>
                </div>

                {{-- Validasi --}}
                <div class="p-3 bg-tertiary rounded-lg flex items-start gap-2">
                    <svg class="w-4 h-4 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-xs font-semibold text-primary">Validasi Stok Otomatis</p>
                        <p class="text-[11px] text-text-sub mt-0.5">Sistem akan memvalidasi stok gudang secara otomatis sebelum listing dipublikasikan.</p>
                    </div>
                </div>

                {{-- Buttons --}}
                <button type="button" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">
                    Publikasikan Sekarang
                </button>
                <button type="button" @click="showCreate = false; photos = []" class="w-full py-2 text-sm font-semibold text-text-sub hover:text-text-main transition text-center">
                    Simpan ke Draft
                </button>
            </form>
        </div>
    </div>
    {{-- Overlay --}}
    <div x-show="showCreate" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-30 z-30" @click="showCreate = false; photos = []" style="display:none;"></div>

    </div>
</x-admin-layout>
