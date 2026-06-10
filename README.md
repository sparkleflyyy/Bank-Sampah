# ♻️ Bank Sampah Digital (Tubes SiWeb)

**Bank Sampah Digital** adalah platform berbasis web yang dirancang untuk mendigitalisasi pengelolaan sampah, pencatatan transaksi setoran sampah, manajemen stok daur ulang cabang, hingga transaksi jual-beli produk daur ulang melalui modul marketplace terintegrasi. 

Aplikasi ini ditujukan untuk memenuhi tugas besar mata kuliah Pemrograman Berbasis Web (SiWeb).

---

## 🌟 Fitur Utama & Pembagian Role

Sistem ini memiliki 3 level otentikasi pengguna (Role) dengan hak akses yang terisolasi:

### 1. 👑 Super Admin (Admin Pusat)
* **Dashboard Utama**: Analitik ringkasan transaksi, grafik setoran, total saldo nasabah, dan performa semua cabang secara real-time.
* **Manajemen Cabang**: Pendaftaran, pembaruan, dan penonaktifan unit cabang bank sampah di berbagai wilayah.
* **Manajemen Pengguna**: Mengelola akun Admin Cabang dan Nasabah secara terpusat.
* **Manajemen Master Data**: Pengaturan jenis sampah standar dan nilai harga per kilogram (Kg).

### 2. 🏪 Admin Cabang
* **Verifikasi Setoran**: Mencatat dan memverifikasi pengajuan setoran sampah dari nasabah. Verifikasi setoran otomatis menambahkan saldo ke akun nasabah dan menambah stok sampah di gudang cabang.
* **Manajemen Produk Daur Ulang**: Mengonversi sampah mentah menjadi produk daur ulang siap beli (butiran plastik, kertas koran cacah, logam bekas, dll).
* **Transaksi Penjualan (Pesanan Masuk)**: Mengelola pesanan produk dari nasabah, memverifikasi bukti transfer pembayaran, memproses status (Diproses -> Dikonfirmasi -> Selesai / Ditolak), dan mengurangi stok produk secara otomatis.

### 3. 👤 Nasabah / Pengepul
* **Keamanan Akun Premium**: Login & Registrasi yang dilengkapi dengan sistem **Lupa Password via Verifikasi OTP Email** dengan validasi password bermotif regex ketat (min 8 karakter, wajib memiliki huruf kapital, angka, dan karakter spesial).
* **Riwayat Setoran Sampah**: Menampilkan riwayat penyetoran lengkap dengan panel detail **Slide-Over** interaktif dari sisi kanan (seperti tampilan admin cabang).
* **Marketplace Daur Ulang**: Membeli produk hasil olahan sampah dari berbagai cabang dengan filter kategori, rentang harga, lokasi cabang, pencarian dinamis, dan kalkulator checkout otomatis.
* **Riwayat Pembelian & Invoice**: 
  - Melacak status pengemasan barang melalui timeline interaktif.
  - Menampilkan thumbnail bukti pembayaran yang dapat di-zoom via modal.
  - Mencetak lembar bukti transaksi berupa **Invoice Cetak Resmi** yang dilengkapi dengan watermark transparan hijau bertuliskan **BANK SAMPAH**.

---

## 💻 Tech Stack & Pustaka

* **Framework Backend**: Laravel (PHP >= 8.1)
* **Framework Frontend**: Tailwind CSS, Alpine.js, Vanilla JS (Blade Templates)
* **Database**: MySQL
* **Otentikasi Tambahan**: Google Socialite SSO (Google Login), reCAPTCHA v2 (Perlindungan Anti-Bot)
* **Pengujian**: PHPUnit Automated Testing

---

## ⚙️ Panduan Instalasi & Konfigurasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal:

### 1. Persiapan Awal
Pastikan Anda sudah menginstal **PHP >= 8.1**, **Composer**, **Node.js & NPM**, serta **XAMPP / Laragon** (untuk MySQL).

```bash
# Clone repository
git clone https://github.com/sparkleflyyy/Bank-Sampah.git

# Masuk ke direktori proyek
cd Bank-Sampah
```

### 2. Instalasi Dependency
Instal semua pustaka PHP dan aset frontend yang diperlukan:
```bash
# Instal dependency Composer (PHP)
composer install

# Instal dependency NPM (JS/CSS)
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env` dan konfigurasikan koneksi database Anda:
```bash
cp .env.example .env
```
Buka file `.env` baru Anda, lalu ubah baris database berikut:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
*Jangan lupa menggenerate application key baru:*
```bash
php artisan key:generate
```

### 4. Migrasi Database & Seeder
Buat database baru di phpMyAdmin/MySQL Client Anda dengan nama yang sesuai di `.env`, lalu jalankan migrasi beserta data dummy (seeder):
```bash
php artisan migrate:fresh --seed
```

### 5. Hubungkan Storage Link
Untuk membuat bukti pembayaran dan gambar produk dapat diakses oleh browser, buat tautan simbolis ke folder penyimpanan publik:
```bash
php artisan storage:link
```

### 6. Menjalankan Aplikasi
Jalankan server lokal Laravel dan bundler aset Vite:
```bash
# Jalankan Local Server Laravel (berjalan di http://127.0.0.1:8000)
php artisan serve

# Jalankan Vite HMR Server (di terminal terpisah)
npm run dev
```

---

## 🔑 Akun Uji Coba Default (Dummy Accounts)

Gunakan kredensial berikut untuk melakukan login dan menguji sistem:

| Role | Email | Password |
|---|---|---|
| **Super Admin** | `admin@banksampah.id` | `password` |
| **Admin Cabang** | `bandung.central@banksampah.id` | `password` |
| **Nasabah** | `nasabah@banksampah.id` | `password` |

---

## 📄 Lisensi
Proyek ini dilisensikan di bawah [MIT License](LICENSE).
