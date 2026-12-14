# Perpustakaan Umum

Sistem informasi manajemen perpustakaan berbasis web dengan Laravel. Antarmuka menggunakan bahasa Indonesia, sedangkan nama class, tabel, dan kolom menggunakan bahasa Inggris.

## Teknologi

- PHP 8.3+ dan Laravel 13
- MySQL 8 (utf8mb4) dengan database `perpustakaan_umum`
- Blade, Tailwind CSS 4, Lucide, Vite
- PHPUnit 12

> **Penting:** dependensi proyek ini membutuhkan PHP **8.3 atau lebih baru**. Jika `php -v` masih menampilkan PHP 8.2 (misalnya dari XAMPP lama), arahkan terminal ke PHP 8.3 terlebih dahulu. Pada mesin ini PHP 8.3 tersedia di `C:\laragon\bin\php\php.exe`; jika `php` default masih 8.2, ganti `php` dengan path tersebut pada semua perintah di bawah ini (misalnya `C:\laragon\bin\php\php.exe artisan serve`).

## Persyaratan

- PHP 8.3+ dengan ekstensi `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `gd`, `zip`, dan `intl`
- Composer 2
- Node.js 20+ dan NPM
- MySQL 8 yang sedang berjalan

## Instalasi

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat database MySQL terlebih dahulu:

```sql
CREATE DATABASE perpustakaan_umum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan kredensial database di `.env`, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Bangun aset frontend dan jalankan server:

```bash
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Pada Windows, bila PHP default masih 8.2, jalankan `serve.bat` (klik dua kali atau dari terminal). Skrip tersebut otomatis memakai PHP 8.3 dari Laragon bila tersedia:

```bat
serve.bat
```

Untuk pengembangan dengan hot reload, jalankan server melalui `serve.bat` lalu `npm run dev` di terminal terpisah. Perintah `composer run dev` juga tersedia asalkan Composer dijalankan dengan PHP 8.3.

## Akun Demo

Akun demo hanya dibuat pada lingkungan `local`/`testing`. Kata sandi dapat diatur melalui `SEED_ADMIN_PASSWORD`, `SEED_PETUGAS_PASSWORD`, dan `SEED_ANGGOTA_PASSWORD` di `.env`. Jika variabel tersebut kosong, seeder memakai kata sandi cadangan `password123`.

| Peran | Surel | Kata sandi bawaan |
|---|---|---|
| Admin | `admin@perpustakaan.id` | `password123` |
| Petugas | `petugas@perpustakaan.id` | `password123` |
| Anggota | `anggota@perpustakaan.id` | `password123` |

## Pengujian

```bash
php artisan test
```

Tes memakai SQLite `:memory:` sehingga tidak mengubah database MySQL lokal.

## Perintah Berguna

```bash
php artisan optimize:clear   # bersihkan cache konfigurasi, route, dan view
npm run build                # bangun ulang aset produksi
php artisan storage:link     # tautkan storage publik (dibutuhkan untuk unggahan cover)
```

## Struktur Utama

```text
app/Http/Controllers/Auth   autentikasi, logout, dan ganti kata sandi sementara
app/Http/Middleware         middleware peran dan kewajiban ganti kata sandi
app/Models                  Role dan User
database/migrations         skema tabel
database/seeders            peran, akun demo
resources/views             layout, halaman publik, area anggota, panel
routes/web.php              route publik dan autentikasi
```

## Pemecahan Masalah

- **`Composer detected issues in your platform ... PHP >= 8.3.0`** — gunakan PHP 8.3+, misalnya `C:\laragon\bin\php\php.exe artisan serve`, atau letakkan folder PHP 8.3 sebelum PHP lama pada `PATH`.
- **`Vite manifest not found`** — jalankan `npm install && npm run build`, atau `npm run dev` saat pengembangan.
- **`SQLSTATE[HY000] [1049] Unknown database`** — buat database `perpustakaan_umum` seperti pada langkah instalasi.
- **Aset atau ikon tidak tampil** — pastikan `npm run build` berhasil dan folder `public/build` ada.
