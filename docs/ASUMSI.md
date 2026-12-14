# Asumsi Implementasi — Perpustakaan Umum

Dokumen ini mencatat asumsi teknis dan penyesuaian desain terhadap `prd.md`.

## 1. Struktur Proyek & Environment
- Proyek Laravel 13 ditempatkan di folder `perpustakaan-umum/` sesuai perintah pada PRD Bagian 1 (`composer create-project laravel/laravel perpustakaan-umum "^13.0"`).
- `config/app.php` membaca `APP_TIMEZONE` (`Asia/Jakarta`) dan `APP_LOCALE=id`.
- Database utama dikonfigurasi untuk MySQL 8 (`perpustakaan_umum`), sedangkan `phpunit.xml` tetap memakai SQLite `:memory:` untuk isolasi dan kecepatan pengujian otomatis.
- Password akun demo pada seeder dibaca dari `.env` (`SEED_ADMIN_PASSWORD`, `SEED_PETUGAS_PASSWORD`, `SEED_ANGGOTA_PASSWORD`) dan hanya dijalankan pada lingkungan `local` / `testing`.

## 2. Penyesuaian `desain_login.html` terhadap PRD
Berdasarkan instruksi PRD Bagian 0 poin 4 & 7 (*jika desain bertentangan dengan PRD, ikuti PRD; jangan membuat tombol dekoratif atau halaman tanpa fungsi*):
1. **Subjudul kartu login:** Teks *"e-book"* pada `desain_login.html` dihapus karena layanan e-book berada di luar lingkup PRD (Bagian 2). Subjudul disesuaikan menjadi: *"Akses layanan peminjaman buku, riwayat transaksi, dan pengelolaan perpustakaan."*
2. **Judul & konteks portal:** Disesuaikan agar mencakup seluruh pengguna terdaftar (Admin, Petugas, dan Anggota) yang masuk melalui `/login` dan diarahkan otomatis sesuai perannya (FR-01).
3. **Tautan `Lupa kata sandi?`:** Dihapus karena reset kata sandi mandiri dan notifikasi email tidak termasuk dalam lingkup PRD. Pengguna yang lupa kata sandi dapat menghubungi petugas perpustakaan.
4. **Tautan `Daftar Gratis` (`/register`):** Atas permintaan pengguna, fitur pendaftaran mandiri untuk peran `anggota` ditambahkan pada route `GET /register` dan `POST /register` (terhubung dari tautan `Daftar Gratis` di halaman login). Pendaftaran otomatis membuat record `users` (peran `anggota` terkunci) dan `members` (`status = active`, `member_code` unik otomatis, masa berlaku 1 tahun), lalu mengarahkan ke `/anggota/dashboard`.
5. **Status error/sukses:** Pada `desain_login.html`, kotak error ditampilkan secara statis sebagai mockup. Di Blade, peringatan error hanya tampil saat validasi atau autentikasi gagal, dan status sukses tampil dari flash session (`status`).
6. **Build Aset:** CDN Tailwind & CDN Lucide pada mockup diganti dengan Tailwind CSS v4 (`@tailwindcss/vite`) dan paket `lucide` melalui Vite sesuai PRD Bagian 1.

## 3. Tahapan Pengerjaan Saat Ini
- Fokus awal adalah halaman `/login` beserta fondasi autentikasi FR-01 (tabel `roles`, `users`, validasi Form Request berbahasa Indonesia, rate limiting 5 percobaan per menit, penolakan akun nonaktif, pengalihan wajib ganti kata sandi sementara, redirect berdasarkan peran, dan logout).
- Route `/`, `/tentang`, `/anggota/dashboard`, `/panel/dashboard`, dan `/ganti-password` disediakan sebagai target fungsional minimal agar tidak ada tautan/redirect mati, dan akan dilengkapi pada tahap implementasi berikutnya.

## 4. Catatan Perbaikan
- Proyek wajib dijalankan dengan PHP 8.3+. Lingkungan pengembangan pada mesin ini memakai PHP 8.3 di `C:\laragon\bin\php\php.exe`; PHP 8.2 dari XAMPP tidak memenuhi kebutuhan dependensi.
- Bila `SEED_*_PASSWORD` kosong, seeder akun demo memakai kata sandi cadangan `password123` agar akun hasil seeding tetap dapat dipakai. Nilai contoh pada `.env.example` juga diisi `password123` untuk lingkungan lokal.
- Halaman error kustom `404`, `419`, dan `500` ditambahkan agar kegagalan tetap menampilkan antarmuka yang konsisten dengan desain aplikasi.

