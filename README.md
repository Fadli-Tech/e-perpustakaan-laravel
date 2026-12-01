# Sistem Informasi E-Perpustakaan Kampus & Modul Praktikum Pemrograman Web 2

Aplikasi web berbasis **Laravel** yang dikembangkan sebagai proyek praktikum mata kuliah **Pemrograman Web 2**. Proyek ini mencakup pengelolaan autentikasi multi-role, REST API katalog buku, *Quality Assurance* (*error handling* `try-catch`, halaman 404 kustom, *automated testing* PHPUnit), pelaporan dokumen PDF & Excel/CSV, serta manajemen kode menggunakan Git & GitHub.

## Identitas Pembuat

* **Nama Lengkap:** Fadli Dzil Ikhrom Rodi
* **NIM:** 231011400736
* **Kelas:** 07TPLP017
* **Program Studi:** Teknik Informatika — Universitas Pamulang

## Daftar Fitur Utama

1. **Portal Navigasi Terpadu (`/`):** Halaman menu utama untuk mengakses seluruh modul E-Perpustakaan Kampus.
2. **Autentikasi & Otorisasi Multi-Role (`/perpus/login` & `/perpus/register`):** Registrasi, login, logout, dan proteksi hak akses menggunakan Middleware `CekRole` untuk role **Pustakawan** (`/perpus/kelola-buku`) dan **Anggota** (`/perpus/pinjam-buku`).
3. **RESTful API Katalog Buku (`/api/buku` & `/perpus/katalog-api`):** Endpoint CRUD JSON terhubung ke database MySQL (`bukus`) lengkap dengan halaman Web Client berbasis JavaScript *Fetch API*.
4. **Quality Assurance & Error Handling (`/uji-proyek`):** Validasi stok buku, penanganan *exception* input tidak valid menggunakan `try-catch`, pencatatan log (`Log::error`), halaman `404.blade.php` kustom, debugging `dd()`, dan *Automated Feature Testing* (`ProyekPerpustakaanTest`).
5. **Laporan Inventaris Buku (`/perpus/laporan`):** Filter status ketersediaan stok dinamis, pratinjau & unduh dokumen PDF resmi (`barryvdh/laravel-dompdf`), ekspor Excel/CSV (*UTF-8 BOM*), serta cetak langsung (`@media print`).

## Cara Menjalankan Proyek di Komputer Lokal

1. Kloning repositori ini ke folder server lokal (Laragon/XAMPP):
   ```bash
   git clone [https://github.com/Fadli-Tech/e-perpustakaan-laravel.git](https://github.com/Fadli-Tech/e-perpustakaan-laravel.git)
   cd e-perpustakaan-laravel
   ```
2. Instal dependensi PHP menggunakan Composer:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `db_pemrograman_web2` di Laragon/HeidiSQL dan sesuaikan konfigurasi `DB_*` pada file `.env`.
5. Jalankan migrasi tabel database:
   ```bash
   php artisan migrate
   ```
6. Jalankan pengujian otomatis (opsional) dan nyalakan server lokal Laravel:
   ```bash
   php artisan test --filter ProyekPerpustakaanTest
   php artisan serve
   ```
7. Buka browser dan akses **`http://127.0.0.1:8000`**.