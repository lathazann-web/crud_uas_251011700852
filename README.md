# Seduh Rasa: CRUD Data Produk Toko
UAS Rekayasa Web. NIM 251011700852. Laravel 12, Bootstrap 5, MySQL.

## Jalankan lokal (PHP 8.3+)
1. Buat database `db_uas_251011700852`.
2. `composer install` (jika belum ada folder vendor)
3. Salin `.env.example` ke `.env`, lalu `php artisan key:generate` (jika `.env` belum ada)
4. `php artisan migrate --seed` lalu `php artisan serve`
5. Login: admin / admin123

XAMPP: aktifkan `extension=gd` di php.ini untuk gambar PNG di PDF.

## Upload ke GitHub (repo public)
Buat repo kosong `crud_uas_251011700852` di github.com, lalu di folder proyek:

    git init
    git add .
    git commit -m "UAS Rekayasa Web"
    git branch -M main
    git remote add origin https://github.com/USERNAME/crud_uas_251011700852.git
    git push -u origin main

`.env` dan `vendor` otomatis tidak ikut (sudah ada di .gitignore).

## Deploy ke InfinityFree (gratis, PHP + MySQL)
1. Daftar di infinityfree.com, buat akun hosting dan subdomain.
2. Di control panel buat database MySQL. Catat host, nama database, username, password.
3. Buka phpMyAdmin, pilih database itu, Import `db_uas_251011700852.sql`.
4. Salin `.env.hosting.example` menjadi `.env.hosting`, isi data database, APP_URL (https://...), dan APP_KEY (salin dari `.env` lokal).
5. Upload seluruh isi proyek (termasuk `vendor` dan `.htaccess`) ke folder `htdocs` memakai FileZilla. Jangan upload `.env` lokal dan folder `.git`.
6. Di server, ganti nama `.env.hosting` menjadi `.env`. Hapus file bawaan di `htdocs` (mis. index2.html).
7. Buka website, coba login, tambah data dengan gambar, dan Export PDF.

Ribuan file di `vendor` membuat upload bisa lama. Mulai lebih awal.
