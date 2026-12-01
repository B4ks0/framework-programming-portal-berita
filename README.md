# Portal Berita — Praktikum Pertemuan 11

Aplikasi login khusus admin dengan Laravel 12, Fortify, Spatie Permission, Tailwind CSS 4, FlyonUI, dan Alpine.js.

## Menjalankan di komputer lokal

1. Siapkan PHP 8.2.12 atau lebih baru dengan PDO MySQL, Composer 2, Node.js 22.12 atau lebih baru, dan MySQL atau MariaDB.
2. Jalankan MySQL, lalu buat database melalui phpMyAdmin atau jalankan SQL berikut.

   ```sql
   CREATE DATABASE db_blog_berita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Ekstrak ZIP, buka terminal di folder `blog-berita`, dan jalankan `composer install`. Salin `.env.example` menjadi `.env` dengan `copy .env.example .env` di Command Prompt atau `cp .env.example .env` di Linux/macOS.
4. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan konfigurasi lokal.
5. Jalankan perintah ini.

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

6. Buka http://127.0.0.1:8000/login. ZIP menyertakan aset yang sudah dibangun. Jika mengubah CSS atau JavaScript, jalankan `npm ci --include=dev` sekali, lalu `npm run build` untuk memperbarui aset atau `npm run dev` selama pengembangan.

## Akun praktikum

| Email | Kata sandi | Hasil |
| --- | --- | --- |
| `admin@blog.test` | `password` | Masuk ke `/admin/dashboard`. |
| `user@blog.test` | `password` | Ditolak karena tidak memiliki peran admin. |

Kedua akun di atas adalah akun demo lokal. Seeder membuat akun yang belum ada dan menetapkan peran admin. Tabel `roles` dan `model_has_roles` dapat dibuka di phpMyAdmin setelah migrasi dan seeder selesai.

Warna tema disetel di `resources/css/app.css`. Nilai akhir `--color-primary` adalah merah `oklch(58.6% 0.253 17.585)`.
