# Cinematix

## Deskripsi Aplikasi
**Cinematix** adalah aplikasi web sistem pemesanan tiket bioskop berbasis **Laravel** yang memudahkan pengguna untuk melihat daftar film yang sedang tayang, melakukan pencarian berdasarkan judul atau genre, serta memesan tiket sesuai jadwal dan studio yang tersedia. Bagi admin, aplikasi ini menyediakan manajemen data Film, Studio, Jadwal Tayang, dan Pemesanan Tiket.

## Fitur Utama
- **Autentikasi & Otorisasi**: Login, Registrasi, dan pembatasan hak akses berbasis role (`admin` dan `user`) menggunakan `AdminMiddleware`.
- **Beranda & Pencarian Film**: Menampilkan katalog film yang sedang tayang dengan fitur pencarian judul dan filter genre.
- **CRUD Film** *(Admin)*: Tambah, lihat, ubah, dan hapus data film beserta pencarian.
- **CRUD Studio** *(Admin)*: Tambah, lihat, ubah, dan hapus data studio beserta kapasitas kursi.
- **CRUD Jadwal Tayang** *(Admin)*: Pengelolaan jadwal film per studio, tanggal, jam, harga tiket, serta pemantauan sisa kursi.
- **CRUD Pemesanan Tiket** *(User & Admin)*: Pemesanan tiket berdasarkan jadwal yang tersedia, perhitungan total harga otomatis, validasi sisa kursi, serta pengelolaan status pemesanan (`pending`, `dibayar`, `dibatalkan`).
- **Keamanan & Validasi**: Validasi input server-side di setiap form serta proteksi CSRF (`@csrf`).

## Teknologi yang Digunakan
- **Backend**: PHP & Laravel Framework
- **Frontend**: Blade Template, Bootstrap 5.3.3, Bootstrap Icons, Custom CSS
- **Database**: SQLite / MySQL (Eloquent ORM & Migrations)
- **Autentikasi**: Laravel Breeze

## Cara Menjalankan Aplikasi
1. Clone repository ini:
   ```bash
   git clone <url-repository-github>
   cd cinematix-main
   ```
2. Install dependency PHP dan Node.js:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Salin file konfigurasi environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Atur koneksi database pada file `.env` (atau gunakan SQLite default), lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
   Akun admin default dari seeder:
   - Email: `admin@cinematix.test`
   - Password: `password`
5. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
6. Buka aplikasi melalui browser di `http://127.0.0.1:8000`.

## Nama Anggota Kelompok
1. **[Nama Lengkap Anggota 1]** — NIM: `[NIM Anggota 1]` — Kelas: `[Kelas]`
2. **[Rizal Nurfazri]** — NIM: `[10124456]]` — Kelas: `[IF-5]`
