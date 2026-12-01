# Sistem Informasi E-Perpustakaan Kampus (Laravel)

## Deskripsi Singkat
Aplikasi web **E-Perpustakaan Kampus** dibangun menggunakan framework **Laravel** dan database **MySQL (Laragon)** sebagai proyek mandiri mata kuliah Pemrograman Web 2. Modul utama yang dikembangkan meliputi:
- **Autentikasi & Otorisasi Multi-Role (Pertemuan 14):** Registrasi, Login, Logout, dan pembatasan hak akses Middleware `CekRole` untuk role **Pustakawan** dan **Anggota** (`/perpus/register`, `/perpus/login`, `/perpus/dashboard`, `/perpus/kelola-buku`, `/perpus/pinjam-buku`).
- **RESTful API Katalog Buku (Pertemuan 15):** Endpoint CRUD JSON `/api/buku` terhubung ke tabel MySQL `bukus` serta Web Client berbasis JavaScript Fetch API (`/perpus/katalog-api`).
- **Quality Assurance, Error Handling & Automated Testing (Pertemuan 16):** Penanganan exception `try-catch`, pencatatan `Log::error()`, halaman kustom `404`, debugging `dd()`, serta Feature Test otomatis `ProyekPerpustakaanTest` (`/uji-proyek`).
- **Pelaporan & Export Data (Pertemuan 17):** Laporan inventaris buku dengan filter status stok, Export PDF resmi (`barryvdh/laravel-dompdf`), Export Excel/CSV (UTF-8 BOM), dan cetak langsung `@media print` (`/perpus/laporan`).

## Identitas Pembuat
- **Nama Lengkap:** Fadli Dzil Ikhrom Rodi
- **NIM:** 231011400736
- **Kelas:** 07TPLP017
- **Program Studi:** Teknik Informatika — Universitas Pamulang

## Cara Menjalankan Proyek
1. Clone repositori ini:
   ```bash
   git clone [https://github.com/USERNAME_GITHUB_KAMU/e-perpustakaan-laravel.git](https://github.com/USERNAME_GITHUB_KAMU/e-perpustakaan-laravel.git)
   cd e-perpustakaan-laravel
   ```
2. Instal dependensi PHP melalui Composer:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `db_pemrograman_web2` di Laragon/HeidiSQL dan sesuaikan konfigurasi `DB_*` di file `.env`.
5. Jalankan migrasi tabel database:
   ```bash
   php artisan migrate
   ```
6. Jalankan server lokal Laravel lalu buka `http://127.0.0.1:8000`:
   ```bash
   php artisan serve
   ```