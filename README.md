# Modul 11 – REST API Blog Post dengan Laravel (Bagian E)

Zip ini berisi berkas-berkas hasil Langkah 6–44 Modul 11. Isinya ditimpakan
(overlay) ke proyek Laravel baru, bukan proyek lengkap (tanpa `vendor/`).

## Cara memakai (Windows + XAMPP)

1. Nyalakan **Apache** dan **MySQL** di XAMPP. Buka http://localhost/phpmyadmin,
   buat database `blog_laravel` (collation `utf8mb4_unicode_ci`).
2. Buat proyek Laravel baru (ganti `nim` dengan NIM Anda):

       composer create-project laravel/laravel praktikum_laravel_nim
       cd praktikum_laravel_nim

3. Pasang API + Sanctum (jawab `yes` jika ditanya migration):

       php artisan install:api

4. Salin **seluruh isi** folder `modul11_laravel` dari zip ini ke root
   `praktikum_laravel_nim`, timpa berkas yang sudah ada (`routes/api.php`,
   `bootstrap/app.php`). Folder `setup/` ikut tersalin.
5. Terapkan perubahan `User.php` dan `.env`:

       php setup/apply.php

6. Jalankan migration (membuat tabel `posts` + kolom file):

       php artisan migrate

7. Jalankan server:

       php artisan serve

8. Periksa route (harus 10 route):

       php artisan route:list --path=api

9. Uji di Postman sesuai Langkah 15–16, 20, 25, 30, 33, 39–41 pada modul.

Folder `setup/` boleh dihapus setelah langkah 5.
