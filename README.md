# Bank Sampah Digital

Aplikasi Bank Sampah Digital adalah platform berbasis web yang dirancang untuk mendigitalisasi seluruh alur pengelolaan sampah. Sistem ini memfasilitasi pencatatan transaksi setoran sampah, manajemen stok daur ulang pada tingkat cabang, hingga transaksi jual-beli produk daur ulang melalui modul marketplace yang terintegrasi.

Proyek ini dibangun untuk memenuhi tugas besar mata kuliah Pemrograman Berbasis Web (SiWeb).

---

## Fitur Utama dan Hak Akses Pengguna

Sistem memiliki tiga tingkat otentikasi pengguna dengan hak akses yang terisolasi secara aman:

### 1. Super Admin (Admin Pusat)
* **Dashboard Analitik**: Menyediakan ringkasan transaksi, grafik setoran, akumulasi saldo nasabah, serta performa seluruh cabang secara real-time.
* **Manajemen Cabang**: Mengelola pendaftaran, pembaruan data, dan status operasional unit cabang bank sampah di berbagai wilayah.
* **Manajemen Pengguna**: Mengontrol akun Admin Cabang dan Nasabah secara terpusat.
* **Manajemen Master Data**: Mengatur jenis sampah standar beserta nilai harga konversi per kilogram (kg).

### 2. Admin Cabang
* **Verifikasi Setoran**: Mencatat dan memverifikasi pengajuan setoran sampah dari nasabah. Verifikasi ini secara otomatis menambah saldo nasabah dan memperbarui stok sampah di gudang cabang terkait.
* **Manajemen Produk Daur Ulang**: Mengonversi sampah mentah menjadi produk daur ulang siap jual seperti butiran plastik, kertas koran cacah, logam bekas, dan material lainnya.
* **Transaksi Penjualan**: Mengelola pesanan produk dari nasabah, memverifikasi bukti transfer pembayaran, memperbarui status pesanan (Diproses, Dikonfirmasi, Selesai, atau Ditolak), dan melakukan penyesuaian stok produk secara otomatis.

### 3. Nasabah / Pengepul
* **Otentikasi dan Keamanan**: Fitur pendaftaran dan masuk log yang dilengkapi dengan sistem pemulihan kata sandi melalui verifikasi OTP email, serta validasi kekuatan kata sandi yang ketat (minimal 8 karakter dengan kombinasi huruf kapital, angka, dan karakter spesial).
* **Riwayat Setoran**: Memantau riwayat penyetoran lengkap dengan panel detail interaktif menggunakan antarmuka slide-over.
* **Marketplace Daur Ulang**: Membeli produk hasil olahan sampah dari berbagai cabang dengan dukungan filter kategori, rentang harga, lokasi cabang, pencarian dinamis, dan kalkulator checkout.
* **Pelacakan Transaksi dan Invoice**: 
  * Memantau status pengiriman barang melalui lini masa interaktif.
  * Menampilkan bukti pembayaran dengan fitur perbesaran gambar (modal zoom).
  * Mencetak lembar bukti transaksi berupa invoice resmi dengan watermark identitas Bank Sampah.

---

## Teknologi dan Pustaka

Sistem dikembangkan menggunakan spesifikasi teknologi berikut:

* **Backend**: Laravel (PHP versi 8.1 ke atas)
* **Frontend**: Tailwind CSS, Alpine.js, Vanilla Javascript (Blade Templates)
* **Database**: MySQL
* **Integrasi Pihak Ketiga**: Google Socialite SSO (Google Login), reCAPTCHA v2 (Perlindungan Anti-Bot)
* **Pengujian**: PHPUnit Automated Testing

---

## Panduan Instalasi dan Konfigurasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di lingkungan lokal:

### 1. Persiapan Awal
Pastikan lingkungan pengembangan Anda telah terpasang PHP (minimal versi 8.1), Composer, Node.js, NPM, serta server MySQL (seperti XAMPP atau Laragon).

```bash
# Salin repositori ke direktori lokal
git clone https://github.com/sparkleflyyy/Bank-Sampah.git

# Masuk ke direktori proyek
cd Bank-Sampah
```

### 2. Pemasangan Dependensi
Pasang seluruh pustaka backend dan frontend yang dibutuhkan:
```bash
# Memasang dependensi PHP via Composer
composer install

# Memasang dependensi Node.js via NPM
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin file konfigurasi contoh dan sesuaikan dengan pengaturan database Anda:
```bash
cp .env.example .env
```

Buka file `.env` dan sesuaikan parameter koneksi database berikut:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

Generate kunci aplikasi baru dengan perintah berikut:
```bash
php artisan key:generate
```

### 4. Migrasi Database dan Seeder
Buat database baru di server MySQL Anda, kemudian jalankan migrasi tabel beserta pengisian data uji coba awal (seeder):
```bash
php artisan migrate:fresh --seed
```

### 5. Konfigurasi Penyimpanan (Storage Link)
Buat tautan simbolis agar bukti pembayaran dan gambar produk dapat diakses secara publik oleh browser:
```bash
php artisan storage:link
```

### 6. Menjalankan Aplikasi
Jalankan server pengembangan Laravel dan kompilasi aset frontend secara bersamaan:
```bash
# Menjalankan server lokal Laravel (berjalan pada http://127.0.0.1:8000)
php artisan serve

# Menjalankan Vite HMR server (pada terminal terpisah)
npm run dev
```

---

## Akun Uji Coba Default

Gunakan kredensial berikut untuk menguji fitur pada masing-masing peran:

| Peran (Role) | Alamat Email | Kata Sandi |
|---|---|---|
| Super Admin | admin@banksampah.id | @Password123 |
| Admin Cabang | bandung.central@banksampah.id | @Password123 |
| Nasabah | nasabah@banksampah.id | @Password123 |

---

## Lisensi

Proyek ini dilisensikan di bawah ketentuan [MIT License](LICENSE).
