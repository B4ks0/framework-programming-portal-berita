# Portal Berita — Praktikum Pertemuan 13

Aplikasi login khusus admin dengan Laravel 12, Fortify, Spatie Permission, Tailwind CSS 4, FlyonUI, dan Alpine.js.

## Menjalankan di komputer lokal

1. Siapkan PHP 8.2.12 atau lebih baru dengan PDO MySQL, Composer 2, Node.js 22.12 atau lebih baru, dan MySQL atau MariaDB.
2. Jalankan MySQL, lalu buat database melalui phpMyAdmin atau jalankan SQL berikut.

   ```sql
   CREATE DATABASE db_blog_berita_p13 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Kloning repository atau ekstrak ZIP. Buka terminal di direktori proyek dan jalankan `composer install`. Salin `.env.example` menjadi `.env` dengan `copy .env.example .env` di Command Prompt atau `cp .env.example .env` di Linux/macOS.
4. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan konfigurasi lokal.
5. Jika `public/build/manifest.json` belum tersedia, jalankan `npm ci --include=dev` dan `npm run build`.
6. Siapkan database, tautkan penyimpanan gambar, dan jalankan aplikasi.

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

7. Buka http://127.0.0.1:8000/ untuk beranda atau http://127.0.0.1:8000/login untuk login admin.

Praktikum 13 meneruskan dashboard CRUD dengan beranda publik, slider 3 detik, daftar kategori, dan detail berita. Seeder menyiapkan sembilan artikel fiktif bergambar.

Beranda publik tersedia di http://127.0.0.1:8000/. Hanya berita berstatus terbit yang tampil di halaman pengunjung.

## Akun praktikum

| Email | Kata sandi | Hasil |
| --- | --- | --- |
| `admin@blog.test` | `password` | Masuk ke `/admin/dashboard`. |
| `user@blog.test` | `password` | Ditolak karena tidak memiliki peran admin. |

Kedua akun di atas adalah akun demo lokal. Seeder membuat akun yang belum ada dan menetapkan peran admin. Tabel `roles` dan `model_has_roles` dapat dibuka di phpMyAdmin setelah migrasi dan seeder selesai.

Warna tema disetel di `resources/css/app.css`. Nilai akhir `--color-primary` adalah merah `oklch(58.6% 0.253 17.585)`.

Jalankan `php artisan test` untuk pengujian. Tes memakai SQLite dalam memori dan memerlukan ekstensi PHP PDO SQLite.
