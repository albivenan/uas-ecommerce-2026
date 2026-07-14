# Jati Furniture Web

Aplikasi e-commerce dan company profile lengkap untuk **Jati Furniture**. Proyek ini dikembangkan menggunakan framework PHP Laravel untuk memberikan pengalaman berbelanja furnitur secara online yang mulus bagi pelanggan, serta sistem manajemen toko (dashboard) yang komprehensif bagi admin.

## 🚀 Fitur Utama

Aplikasi ini dibagi menjadi dua bagian utama: **Halaman Pelanggan (Frontend)** dan **Panel Admin (Backend)**.

### 🛍️ Halaman Pelanggan (Customer Facing)
- **Katalog Produk:** Pelanggan dapat menelusuri produk furnitur yang dibagi ke dalam berbagai kategori.
- **Keranjang Belanja (Cart):** Fitur untuk menambah, mengubah, atau menghapus produk dari keranjang sebelum proses pembayaran.
- **Proses Checkout & Pembayaran:** Terintegrasi dengan sistem pembayaran pihak ketiga (Payment Gateway) yang aman dengan adanya fitur Payment Callback/Webhook.
- **Manajemen Akun:** Pelanggan dapat membuat akun, login, dan melihat profil serta histori pesanan mereka.
- **Ulasan Produk (Review):** Pelanggan dapat meninggalkan ulasan dan rating pada produk yang telah dibeli.
- **Kustomisasi Tema:** Opsi tema tampilan yang dapat disesuaikan untuk kenyamanan pelanggan.

### 🔐 Panel Admin (Dashboard)
- **Manajemen Produk:** Admin dapat menambah, mengubah, atau menghapus data produk, harga, dan gambar.
- **Manajemen Kategori:** Pengaturan struktur kategori furnitur.
- **Manajemen Pesanan (Order):** Melacak dan memperbarui status pesanan dari pelanggan, mulai dari masuk hingga pengiriman selesai.
- **Manajemen Pelanggan:** Melihat dan mengelola data pengguna/pelanggan yang terdaftar.
- **Laporan Keuangan:** Fitur untuk melihat ringkasan penjualan, pendapatan, dan statistik keuangan toko.
- **Analisis Data Cerdas (AI Analysis):** Fitur analitik terintegrasi untuk memberikan ringkasan (insight) cerdas terhadap performa penjualan produk dan interaksi pelanggan.
- **Manajemen Tema:** Admin dapat mengatur tampilan halaman depan toko melalui panel pengaturan tema.

## 🛠️ Persyaratan Sistem

- PHP (Versi 8.x atau yang kompatibel dengan versi Laravel yang digunakan)
- Composer
- Database MySQL / MariaDB
- Node.js & NPM (Untuk kompilasi aset Tailwind/Vite/Mix)
- Ekstensi PHP wajib: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON.

## 📦 Cara Instalasi (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di komputer lokal (localhost):

1. **Clone/Ekstrak Proyek:**
   Buka terminal atau command prompt, arahkan ke direktori server lokal (misal `htdocs` atau `www`), lalu salin proyek ini.

2. **Instalasi Dependensi PHP:**
   Jalankan perintah berikut untuk mengunduh semua paket pihak ketiga Laravel.
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Salin file konfigurasi contoh untuk membuat environment lokal Anda.
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur informasi koneksi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeder:**
   Jalankan migrasi untuk membuat tabel-tabel pada database. Jika ada seeder untuk data dummy (seperti akun admin default atau kategori awal), jalankan juga.
   ```bash
   php artisan migrate --seed
   ```

6. **Instalasi Dependensi Frontend:**
   Unduh paket Node.js yang dibutuhkan untuk tampilan web.
   ```bash
   npm install
   ```
   Lalu kompilasi aset CSS dan JavaScript:
   ```bash
   npm run dev
   ```

7. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi Anda kini bisa diakses melalui web browser pada URL: `http://localhost:8000`.

## 📜 Hak Cipta & Lisensi

Proyek aplikasi **Jati Furniture Web** ini merupakan milik penuh dari pemilik proyek. Seluruh hak pengembangan, modifikasi, dan penggunaan komersial berada di tangan pemilik. Proyek ini dibangun tanpa batasan royalti pada fungsionalitas dan tidak memerlukan atribusi kepemilikan kepada pihak manapun (selain dari pengakuan teknis atas penggunaan framework open-source seperti Laravel).
