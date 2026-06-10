# CLAUDE.MD — Panduan Pengembangan Bank Sampah Digital

## 1. Tentang Project

**Bank Sampah Digital** adalah aplikasi web pengelolaan bank sampah berbasis Laravel yang menghubungkan nasabah, admin cabang, dan super admin dalam ekosistem daur ulang. Aplikasi ini dibangun sebagai Tugas Besar mata kuliah Sistem Web (SiWEB).

Fitur utama meliputi:

- Autentikasi multi-role (Super Admin, Admin Cabang, Nasabah)
- Manajemen cabang bank sampah dengan peta lokasi
- Pencatatan setoran sampah dari nasabah
- Manajemen stok sampah per cabang
- Marketplace penjualan sampah mentah
- Dashboard analitik dan laporan

---

## 2. Tech Stack

| Teknologi       | Versi           | Kegunaan                                                                      |
| --------------- | --------------- | ----------------------------------------------------------------------------- |
| **Laravel**     | 12.x            | Framework backend utama (routing, controller, Eloquent ORM, Blade templating) |
| **PHP**         | 8.2+            | Bahasa server-side                                                            |
| **MySQL**       | 8.x (via XAMPP) | Database relasional                                                           |
| **TailwindCSS** | 4.x (via Vite)  | Utility-first CSS framework untuk styling                                     |
| **Alpine.js**   | 3.x             | Micro-framework JS untuk interaksi ringan (dropdown, modal, toggle)           |
| **Chart.js**    | 4.x (CDN)       | Library grafik/chart pada dashboard dan laporan                               |
| **Leaflet.js**  | 1.9.4 (CDN)     | Library peta interaktif untuk lokasi cabang                                   |
| **Vite**        | 6.x             | Build tool untuk asset bundling (CSS/JS)                                      |
| **XAMPP**       | -               | Local development server (Apache + MySQL)                                     |

---

## 3. Design System

### Warna (didefinisikan di `tailwind.config.js`)

```
primary        : #3B6D11   — Hijau utama (tombol, aksen, sidebar aktif)
primary-dark   : #1A2E0F   — Hijau gelap (sidebar bg, header card)
secondary      : #5A7052   — Hijau medium (teks pendukung)
tertiary       : #EAF3DE   — Hijau sangat muda (badge bg, highlight)
neutral        : #F5F5F0   — Abu-abu hangat (body bg, hover state)
app-border     : #E8E5DB   — Border default
text-main      : #1A2E0F   — Teks utama
text-sub       : #4A5043   — Teks sekunder
text-muted     : #8A8A7A   — Teks tersier / placeholder
```

### Tipografi

- Font: **Inter** (Google Fonts)
- Ukuran mengikuti skala Tailwind (text-xs sampai text-3xl)

### Komponen UI

- Rounded corners: `rounded-xl` (card), `rounded-btn` (button, custom 10px)
- Shadow: Minimal, prefer border `border-app-border`
- Badge status: Rounded-full dengan warna kontekstual
- Icon: Heroicons (inline SVG, stroke style, 24x24)

### Layout per Role

- **Super Admin**: Sidebar hijau gelap + content area putih (`layouts/superadmin.blade.php`)
- **Admin Cabang**: Sidebar hijau gelap + content area putih (`layouts/admin.blade.php`)
- **Nasabah (User)**: Sidebar hijau gelap + content area putih (`layouts/user.blade.php`)
- **Auth (Login/Register)**: Split layout 2 kolom (`layouts/guest.blade.php`)

---

## 4. Struktur Folder

```
Bank-Sampah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php              → Login, register, OTP, reset password
│   │   │   ├── AdminDashboardController.php     → Controller utama admin cabang (setoran, stok, marketplace, laporan)
│   │   │   ├── ProfileController.php            → (legacy, tidak aktif digunakan)
│   │   │   ├── UserDashboardController.php      → (legacy, tidak aktif digunakan)
│   │   │   ├── Admin/
│   │   │   │   └── DashboardController.php      → (duplikat, perlu di-cleanup)
│   │   │   ├── SuperAdmin/
│   │   │   │   ├── DashboardController.php      → Dashboard, akun, laporan superadmin
│   │   │   │   └── CabangController.php         → CRUD cabang bank sampah
│   │   │   └── User/
│   │   │       └── DashboardController.php      → Controller utama nasabah (masih statis)
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php               → Proteksi route berdasarkan role user
│   │   └── Requests/                            → (belum digunakan, untuk form request)
│   ├── Models/
│   │   ├── User.php                             → Model user (role, cabang, saldo, relasi pesanan & setoran)
│   │   ├── Cabang.php                           → Model cabang (termasuk nomor_rekening & nama_bank)
│   │   ├── Sampah.php                           → Model jenis sampah & stok per cabang
│   │   ├── TransaksiSetoran.php                 → Model setoran sampah dari nasabah
│   │   ├── PesananMarketplace.php               → Model pesanan marketplace (ex transaksi_penjualan)
│   │   ├── ProdukMarketplace.php                → Model listing produk marketplace (termasuk jenis_sampah)
│   │   └── LogAktivitas.php                     → Model log aktivitas (perubahan stok, kategori baru)
│   ├── Providers/
│   │   └── AppServiceProvider.php               → Service provider utama
│   └── View/
│       └── Components/                          → Blade component classes (layout wrappers)
├── database/
│   ├── migrations/                              → Skema tabel database (sudah di-migrate)
│   │   ├── ... (migration awal tabel utama)
│   │   ├── add_saldo_to_users_table             → Kolom saldo nasabah
│   │   ├── add_rekening_fields_to_cabang_table   → Kolom nomor_rekening & nama_bank di cabang
│   │   ├── rename_transaksi_penjualan_to_pesanan_marketplace → Refaktor tabel penjualan
│   │   ├── add_jenis_sampah_in_produk_marketplace → Kolom jenis_sampah di listing produk
│   │   └── modify_status_enum_produk_marketplace  → Status: tersedia, proses, terjual, ditutup
│   ├── seeders/
│   │   ├── DatabaseSeeder.php                   → Entry point seeder
│   │   └── SuperAdminSeeder.php                 → Seeder akun super admin + cabang dummy
│   └── factories/                               → (belum digunakan)
├── resources/
│   ├── css/
│   │   └── app.css                              → Entry point Tailwind + custom utilities
│   ├── js/
│   │   └── app.js                               → Entry point Alpine.js
│   └── views/
│       ├── layouts/                             → Layout master per role
│       ├── components/                          → Blade components reusable (badge, card, dll)
│       ├── login-regis/                         → Halaman auth (login, register, OTP, forgot)
│       ├── superadmin/                          → Semua view role super admin (dinamis)
│       │   ├── dashboard.blade.php
│       │   ├── cabang/cabang.blade.php
│       │   ├── akun/akun.blade.php
│       │   ├── laporan/laporan.blade.php
│       │   └── profile/profile.blade.php
│       ├── admin/                               → Semua view role admin cabang (dinamis)
│       │   ├── dashboard.blade.php              → Dashboard dinamis (metrics, chart, transaksi terbaru)
│       │   ├── transaksi-setoran/               → List setoran + form create (multi-item)
│       │   ├── stok/                            → Manajemen stok (CRUD kategori, update manual)
│       │   ├── transaksi-penjualan/             → Pesanan masuk marketplace (verifikasi pembayaran)
│       │   ├── listing/                         → CRUD listing produk marketplace
│       │   ├── laporan/                         → Laporan cabang (filter periode, chart, tabel)
│       │   └── profil/                          → Edit profil & password
│       └── user/                                → Semua view role nasabah (masih statis)
│           ├── dashboard.blade.php
│           ├── setoran/
│           ├── pembelian/
│           ├── marketplace/
│           └── profil/
├── routes/
│   └── web.php                                  → Semua route aplikasi (grouped per role)
├── public/
│   ├── build/                                   → Hasil build Vite (CSS/JS compiled)
│   ├── images/                                  → Asset gambar statis
│   └── storage -> storage/app/public            → Symlink untuk upload gambar listing
└── config/                                      → Konfigurasi Laravel (timezone: Asia/Jakarta)
```

---

## 5. Aturan Code (Clean Code)

### Penamaan

- **Controller**: PascalCase, suffix `Controller` → `CabangController.php`
- **Model**: PascalCase, singular → `Cabang.php`, `TransaksiSetoran.php`
- **View**: kebab-case untuk folder, snake_case untuk file → `transaksi-setoran/transaksi-setoran.blade.php`
- **Route name**: dot notation grouped → `superadmin.cabang.store`
- **Migration**: snake_case deskriptif → `create_cabang_table.php`
- **Variable PHP**: camelCase → `$totalNasabah`, `$cabangList`

### Prinsip

- Setiap method controller **maksimal 1 tanggung jawab** (index, store, update, destroy)
- Gunakan **Eloquent ORM** untuk query, hindari raw SQL kecuali untuk aggregate kompleks
- Validasi input **selalu di controller** menggunakan `$request->validate()`
- Gunakan **route model binding** untuk parameter URL → `Route::patch('/cabang/{cabang}/toggle', ...)`
- Jangan hardcode URL, gunakan `route('nama.route')` di Blade
- Semua teks UI dalam **Bahasa Indonesia**
- Preserve semua **komentar dan docstring** yang sudah ada saat mengedit file

### Blade Template

- Gunakan **layout component** (`<x-superadmin-layout>`, `<x-admin-layout>`, `<x-user-layout>`)
- Interaksi ringan (toggle, dropdown, tab) pakai **Alpine.js** (`x-data`, `x-show`, `@click`)
- Hindari inline `<style>`, semua styling via **class Tailwind**
- Chart/peta diinisialisasi di `<script>` bagian bawah view, dalam `DOMContentLoaded`

### Database

- Semua tabel menggunakan **`timestamps()`** (created_at, updated_at)
- Foreign key menggunakan **`constrained()->cascadeOnDelete()`**
- Enum status disimpan di migration, bukan di PHP constant
- Nama tabel: **snake_case, singular** → `cabang`, `transaksi_setoran`, `sampah`

---

## 6. Instruksi untuk AI Assistant

### WAJIB: Tanya dulu sebelum eksekusi jika:

- Prompt ambigu atau bisa diinterpretasikan lebih dari 1 cara
- Perubahan melibatkan **struktur database** (migration baru, ubah kolom)
- Perubahan melibatkan **lebih dari 3 file** sekaligus
- Diminta membuat fitur baru yang **belum pernah didiskusikan** alurnya
- Ada potensi **breaking change** terhadap fitur yang sudah berjalan

### JANGAN lakukan tanpa konfirmasi:

- Menghapus file atau tabel database
- Mengubah alur autentikasi / middleware
- Install package/dependency baru
- Merge atau push ke branch Git

### SELALU lakukan:

- Jelaskan **apa yang akan dikerjakan** sebelum menulis kode
- Berikan **deskripsi commit** setelah selesai mengerjakan fitur
- Clear cache Laravel (`view:clear`, `route:clear`) setelah perubahan besar
- Verifikasi route terdaftar dengan `php artisan route:list`

---

## 7. Fitur yang Sudah Berjalan (Dinamis / Terkoneksi DB)

### Autentikasi

- [x] Login dengan validasi role & status akun (serta panjang password min 8 karakter)
- [x] Register nasabah baru (dengan validasi password minimal 8 karakter, huruf kapital, angka, dan spesial karakter)
- [x] Lupa password via OTP email (dan reset password dengan validasi password ketat)
- [x] Verifikasi OTP & reset password
- [x] Redirect berdasarkan role setelah login
- [x] Middleware proteksi route per role (`RoleMiddleware`)
- [x] Logout

### Super Admin

- [x] Dashboard: 4 metric card dinamis, chart tren setoran 6 bulan, doughnut komposisi sampah, top 5 cabang, aktivitas terbaru, peta lokasi cabang (Leaflet.js)
- [x] Kelola Cabang: CRUD cabang + buat akun admin cabang otomatis, search, filter kota/status, pagination, toggle status aktif/nonaktif
- [x] Kelola Akun: List user (nasabah & admin cabang), search, filter role, panel detail, assign cabang (khusus nasabah), bekukan/aktifkan akun
- [x] Laporan: Filter cabang & periode (bulan ini/3/6/12 bulan), tabel rekapitulasi paginated, grand total, chart bar & doughnut dinamis
- [x] Profile: Edit nama, email, telepon, ubah password (dengan validasi password minimal 8 karakter, huruf kapital, angka, dan spesial karakter)

### Admin Cabang (Dinamis / Terkoneksi DB)

- [x] Dashboard: 4 metric card (total setoran kg, nasabah aktif, pendapatan penjualan, saldo nasabah), chart tren setoran 6 bulan, doughnut komposisi sampah, 5 transaksi terbaru
- [x] Transaksi Setoran: List setoran dengan search, filter status/jenis/tanggal, pagination. Form create multi-item (beberapa jenis sampah per setoran). Auto-kalkulasi total nilai, auto-update stok cabang dan saldo nasabah. Ubah status (verifikasi/tolak) dengan rollback saldo & stok
- [x] Manajemen Stok: List stok per jenis sampah dengan search & filter kategori. Tambah kategori/jenis sampah baru. Update stok manual (tambah/kurang) dengan validasi batas, update harga per kg, dan pencatatan log aktivitas
- [x] Pesanan Masuk Marketplace: List pesanan dari pembeli dengan filter status & search. Metric count per status (menunggu, dikonfirmasi, selesai, ditolak). Verifikasi bukti pembayaran dan ubah status pesanan. Auto-update stok listing & stok fisik cabang saat konfirmasi/tolak
- [x] Listing Marketplace: CRUD produk listing (nama, jenis sampah, harga, stok, deskripsi, gambar). Validasi stok listing tidak melebihi stok fisik gudang. Tutup/buka kembali listing. Count per status (tersedia, proses, terjual, ditutup)
- [x] Laporan Cabang: Filter periode (bulan ini, 3 bulan, 6 bulan, 1 tahun). 4 metric card rekapitulasi. Chart tren setoran bulanan & doughnut komposisi sampah. Tabel setoran paginated dengan grand total
- [x] Profil: Edit nama + ubah password (dengan validasi password minimal 8 karakter, huruf kapital, angka, dan spesial karakter)

### Nasabah / User (Dinamis / Terkoneksi DB)

- [x] Dashboard: 6 metric card dinamis (setoran & pembelian), tabel setoran & pembelian terbaru, peta lokasi cabang dinamis (Leaflet.js)
- [x] Riwayat Setoran: List setoran pribadi, filter pencarian, filter jenis sampah, filter periode bulan/tahun, pagination, cetak halaman
- [ ] Marketplace: List produk, detail produk, checkout & upload bukti transfer (UI Statis — Belum Terkoneksi DB)
- [ ] Riwayat Pembelian: Pelacakan status pesanan & bukti pembayaran (UI Statis — Belum Terkoneksi DB)
- [x] Profil: Edit nama, telepon, alamat + ubah password (dengan validasi password minimal 8 karakter, huruf kapital, angka, dan spesial karakter)

---

<!-- ## 8. Testing

Testing dilakukan **manual via browser**:
- Jalankan server: `php artisan serve`
- Buka: `http://127.0.0.1:8000`
- Login menggunakan akun seeder:
  - **Super Admin**: `riyannurizqy@gmail.com`
  - **Admin Cabang**: akun yang dibuat saat tambah cabang
  - **Nasabah**: akun yang didaftarkan via register

Checklist testing per fitur:
1. Buka halaman → pastikan tidak ada error 500
2. Cek data tampil dari database (bukan hardcoded)
3. Coba form input → pastikan validasi jalan & data tersimpan
4. Cek flash message sukses/error muncul
5. Test search, filter, pagination jika ada
6. Pastikan middleware role bekerja (nasabah tidak bisa akses /superadmin, dll)

--- -->

## 7. Cara Menjalankan Project

```bash
# Clone & install
git clone <repo-url>
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi .env (sesuaikan DB)
# DB_DATABASE=bank_sampah
# DB_USERNAME=root
# DB_PASSWORD=

# Migrate & seed
php artisan migrate --seed

# Build assets & jalankan
npm run build
php artisan serve
```

---

## 9. Git Branching Strategy

```
main <- production ready
 └── dev <- branch utama development, semua fitur merge ke sini
      ├── feature/login-regis                    [Merged] Autentikasi & registrasi
      ├── feature/superadmin-foundation          [Merged] Fondasi super admin
      ├── feature/ui-superadmin                  [Merged] UI super admin
      ├── feature/superadmin-kelola-cabang       [Merged] CRUD cabang
      ├── feature/superadmin-kelola-akun         [Merged] Manajemen akun
      ├── feature/superadmin-dashboard-laporan   [Merged] Dashboard & laporan superadmin
      ├── feature/admin-setoran                  [Merged] Pencatatan setoran nasabah
      ├── feature/admin-stok                     [Merged] Manajemen stok & log aktivitas
      ├── feature/admin-marketplace              [Merged] Listing produk & pesanan masuk
      ├── feature/admin-dashboard-laporan        [Merged] Dashboard & laporan cabang
      ├── feature/user-dynamic                   [Merged] Dashboard nasabah, setoran, profil
      ├── feature/user-marketplace               [Belum] Marketplace, checkout, pembelian
      └── fixing/bugs                            [Belum] Tahap akhir
```

Format commit: `feat(scope): deskripsi singkat dalam bahasa Indonesia`
Contoh: `feat(superadmin): implement dynamic dashboard metrics and interactive branches map`

---

## 10. Skema Database Terkini

### Tabel Utama
| Tabel | Kolom Penting | Keterangan |
|-------|---------------|------------|
| `users` | id, name, email, password, role (super_admin/admin_cabang/nasabah), cabang_id, status, **saldo** | Saldo nasabah bertambah dari setoran |
| `cabang` | id, nama_cabang, kota, alamat, latitude, longitude, status, **nama_bank**, **nomor_rekening** | Rekening untuk pembayaran marketplace |
| `sampah` | id, cabang_id, nama_sampah, jenis_sampah (plastik/kertas/logam/kaca), harga_per_kg, stok | Stok per jenis per cabang |
| `transaksi_setoran` | id, user_id, sampah_id, cabang_id, berat, total_nilai, status (pending/diverifikasi/ditolak), tanggal_setoran | Auto-update saldo & stok |
| `pesanan_marketplace` | id, cabang_id, **produk_marketplace_id**, user_id, jumlah_kg, total_harga, **bukti_pembayaran**, **status** (menunggu_pembayaran/dibayar/dikonfirmasi/selesai/ditolak), **catatan** | Ex-transaksi_penjualan, direname & dimodifikasi |
| `produk_marketplace` | id, cabang_id, **jenis_sampah**, nama_produk, deskripsi, harga, stok_tersedia, gambar, **status** (tersedia/proses/terjual/ditutup) | Listing marketplace cabang |
| `log_aktivitas` | id, cabang_id, user_id, tipe, deskripsi | Catatan perubahan stok manual |
