okey # Rencana Implementasi Fitur — Admin Cabang & Nasabah

Dokumen ini memetakan rencana kerja terperinci untuk 6 branch pengembangan berikutnya. Rencana ini disusun secara logis berdasarkan aliran data (dataflow) dari sisi input (Admin Cabang) hingga sisi output (Nasabah & Laporan).

---

## 🌿 Tahap 1: Branch `feature/admin-setoran`

**Tujuan:** Mengaktifkan fitur pencatatan setoran sampah secara real-time dan dinamis dari nasabah di cabang terkait.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Routes (`routes/web.php`)**:
    - Tambah POST route: `Route::post('/setoran', [AdminDashboardController::class, 'storeSetoran'])->name('setoran.store');`
    - Tambah PATCH/POST route untuk verifikasi status: `Route::patch('/setoran/{setoran}/status', [AdminDashboardController::class, 'updateSetoranStatus'])->name('setoran.status');`
- **Controller (`app/Http/Controllers/AdminDashboardController.php`)**:
    - Modifikasi method `transaksiSetoran()`: Mengambil list data dari model `TransaksiSetoran` yang difilter berdasarkan `cabang_id` milik admin yang login (`auth()->user()->cabang_id`). Dilengkapi fitur pagination, filter status, dan search nama nasabah.
    - Modifikasi method `createSetoran()`: Mengambil data nasabah (`User::where('role', 'nasabah')->where('cabang_id', auth()->user()->cabang_id)->get()`) dan jenis sampah (`Sampah::where('cabang_id', auth()->user()->cabang_id)->get()`).
    - Tambah method baru `storeSetoran(Request $request)`:
        - Validasi form (nasabah_id, sampah_id, berat, tanggal_setoran).
        - Ambil harga per kg sampah dari tabel `sampah` berdasarkan `sampah_id`.
        - Hitung `total_nilai = berat * harga_per_kg`.
        - Simpan data setoran dengan status default `diverifikasi` (atau `pending` jika ingin diverifikasi admin terlebih dahulu).
        - **Trigger**: Tambah saldo pada user nasabah terkait (`user.saldo += total_nilai`) dan tambah stok di cabang (`sampah.stok += berat`).
- **Views**:
    - `resources/views/admin/transaksi-setoran/transaksi-setoran.blade.php`: Menghubungkan tabel statis dengan looping data dinamis `$setoranList`. Tampilkan nama nasabah, jenis sampah, berat, total nilai, status, dan tombol aksi.
    - `resources/views/admin/transaksi-setoran/create.blade.php`:
        - Integrasikan dropdown nasabah dan jenis sampah.
        - Tambahkan JavaScript/Alpine.js sederhana untuk menampilkan "Harga per Kg" dan "Perkiraan Total Nilai" secara dinamis di form saat jenis sampah dipilih dan berat diinput.

---

## 🌿 Tahap 2: Branch `feature/admin-stok`

**Tujuan:** Memberikan kontrol penuh bagi admin cabang untuk melihat ketersediaan stok sampah, menambahkan kategori jenis sampah baru, dan mengedit (tambah/kurang) stok secara manual dengan pencatatan log.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Routes (`routes/web.php`)**:
    - Tambah POST route: `Route::post('/stok', [AdminDashboardController::class, 'storeStokCategory'])->name('stok.store-category');`
    - Tambah PATCH route: `Route::patch('/stok/{sampah}/update', [AdminDashboardController::class, 'updateStokManual'])->name('stok.update-manual');`
- **Controller (`app/Http/Controllers/AdminDashboardController.php`)**:
    - Modifikasi method `stok()`: Mengambil list data dari model `Sampah` milik `cabang_id` admin yang login.
    - Tambah method `storeStokCategory(Request $request)`: Membuat jenis sampah baru di cabang tersebut (nama_sampah, jenis_sampah/kategori, harga_per_kg, stok awal = 0).
    - Tambah method `updateStokManual(Request $request, Sampah $sampah)`:
        - Input: jumlah_stok_baru (dalam kg), tipe (tambah/kurang), alasan perubahan.
        - Update kolom `stok` di model `Sampah`.
        - Simpan catatan ke tabel `log_aktivitas` (misal: _"Admin [Nama] mengubah stok Tutup Botol Plastik dari 10kg menjadi 15kg (Alasan: Pemilahan manual)"_).
- **Views**:
    - `resources/views/admin/stok/manajemen_stok.blade.php`:
        - Hubungkan tabel statis dengan looping `$stokList`.
        - Tambah Modal Form "Tambah Kategori Sampah Baru".
        - Tambah Modal Form "Update Stok Manual" (Tipe tambah/kurang, input kg, dan catatan).

---

## 🌿 Tahap 3: Branch `feature/admin-marketplace`

**Tujuan:** Mengelola listing etalase sampah yang siap dijual ke pengepul, serta memproses pesanan masuk dari pembeli.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Routes (`routes/web.php`)**:
    - Tambah CRUD route untuk listing: `Route::resource('marketplace-listing', ...)` atau route POST/PATCH manual.
    - Tambah PATCH route: `Route::patch('/pesanan-masuk/{pesanan}/status', [AdminDashboardController::class, 'updatePesananStatus'])->name('pesanan.status');`
- **Controller (`app/Http/Controllers/AdminDashboardController.php`)**:
    - Modifikasi method `listing()`: Menampilkan daftar produk marketplace milik cabang admin tersebut.
    - Tambah method `storeListing(Request $request)`:
        - Menginput produk baru ke `produk_marketplace` dengan gambar pendukung.
        - Validasi: Stok yang di-listing tidak boleh melebihi stok fisik di tabel `sampah`.
    - Modifikasi method `transaksiPenjualan()` (diubah fungsionalitasnya untuk menampilkan pesanan masuk):
        - Mengambil data dari tabel `pesanan_marketplace` yang statusnya masuk ke cabang admin tersebut.
    - Tambah method `updatePesananStatus(Request $request, PesananMarketplace $pesanan)`:
        - Mengubah status pesanan (`dikonfirmasi`, `selesai`, atau `ditolak`).
        - **Trigger**: Jika status diubah ke `dikonfirmasi`/`selesai`, kurangi stok di `produk_marketplace.stok_tersedia` dan stok fisik di `sampah.stok` secara otomatis.
- **Views**:
    - `resources/views/admin/listing/listing.blade.php`: Halaman kelola list produk cabang di marketplace.
    - `resources/views/admin/transaksi-penjualan/transaksi-penjualan.blade.php` (Ganti nama view atau sesuaikan): Halaman list pesanan masuk, panel detail verifikasi bukti transfer, dan aksi terima/tolak pesanan.

---

## 🌿 Tahap 4: Branch `feature/admin-dashboard-laporan`

**Tujuan:** Menampilkan visualisasi data performa cabang secara real-time dan mengekspor laporan bulanan.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Controller (`app/Http/Controllers/AdminDashboardController.php`)**:
    - Modifikasi method `index()` (Dashboard):
        - Hitung metric cards: Total Setoran (Kg), Total Nasabah Cabang, Total Pendapatan Penjualan (Rp), dan Sisa Saldo Nasabah di Cabang.
        - Query grafik setoran bulanan (6 bulan terakhir) khusus untuk cabang tersebut.
        - Query komposisi jenis sampah yang paling banyak disetor.
    - Modifikasi method `laporan()`:
        - Ambil data rekapitulasi setoran dan penjualan bulanan.
        - Sediakan filter tanggal/bulan.
- **Views**:
    - `resources/views/admin/dashboard.blade.php`: Dinamisasi metric cards, inisialisasi Chart.js untuk data dinamis cabang.
    - `resources/views/admin/laporan/laporan_cabang.blade.php`: Tabel rekap, filter periode, cetak PDF / print view.

---

## 🌿 Tahap 5: Branch `feature/user-dynamic`

**Tujuan:** Mengaktifkan dashboard nasabah untuk melacak riwayat transaksi setoran pribadi dan memperbarui profil/password.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Controller (`app/Http/Controllers/User/DashboardController.php`)**:
    - Modifikasi `index()`: Mengambil data saldo saat ini, total berat sampah disetor, total pesanan marketplace nasabah tersebut, serta peta lokasi cabang terdekat.
    - Modifikasi `setoran()`: Menampilkan tabel riwayat setoran milik nasabah yang sedang login (`auth()->id()`) lengkap dengan pagination dan status verifikasinya.
    - Modifikasi `profil()` & Tambah update method: Update data diri nasabah dan ubah password.
- **Views**:
    - `resources/views/user/dashboard.blade.php`: Tampilkan saldo, total setoran, inisialisasi Leaflet.js dengan data cabang dinamis (menarik info rekening dan lokasi dari database).
    - `resources/views/user/setoran/setoran.blade.php`: Loop data `$setoranList` dinamis nasabah.
    - `resources/views/user/profil/profil.blade.php`: Form edit profil dinamis.

---

## 🌿 Tahap 6: Branch `feature/user-marketplace`

**Tujuan:** Fitur belanja/pembelian produk mentah di marketplace oleh nasabah/pengepul, mengunggah bukti transfer, dan melacak status pesanan.

### 1. File yang Ditambahkan / Dimodifikasi:

- **Routes (`routes/web.php`)**:
    - Tambah POST route: `Route::post('/marketplace/checkout', [UserDashboardController::class, 'checkout'])->name('marketplace.checkout');`
- **Controller (`app/Http/Controllers/User/DashboardController.php`)**:
    - Modifikasi `marketplace()`: Mengambil list `produk_marketplace` yang berstatus `tersedia` (stok > 0), filter search & kategori.
    - Modifikasi `marketplaceDetail($id)`: Menampilkan detail produk, nama cabang pemilik produk, deskripsi, harga per kg, stok tersedia, serta nomor rekening/nama bank cabang tersebut.
    - Tambah method `checkout(Request $request)`:
        - Validasi jumlah kg pesanan (harus ≤ stok tersedia).
        - Hitung `total_harga = jumlah_kg * harga`.
        - Simpan data pesanan ke `pesanan_marketplace` dengan status `menunggu_pembayaran`.
        - Upload gambar bukti pembayaran.
    - Modifikasi `pembelian()`: Menampilkan list riwayat pesanan marketplace milik nasabah tersebut dengan status pelacakan pembayaran.
- **Views**:
    - `resources/views/user/marketplace/marketplace.blade.php`: Grid katalog produk dinamis.
    - `resources/views/user/marketplace/detail.blade.php`: Form pesan parsial (input kg), informasi transfer bank cabang, form upload bukti pembayaran (.jpg/.png).
    - `resources/views/user/pembelian/pembelian.blade.php`: List riwayat belanja nasabah, modal detail pesanan, dan status saat ini.
