# RuangTemu — Sistem Booking Ruang Meeting & Coworking (PHP & Laravel 11)

Aplikasi web reservasi ruang rapat, studio kreatif, dan private pod berbasis **PHP 8.2+** dan **Laravel 11** dengan Eloquent ORM, validasi form server-side, filter kategori ruangan, perhitungan tarif otomatis, dan manajemen pembatalan jadwal.

## Fitur Utama
- **Katalog Ruangan & Filter Kategori**: Meeting, Studio, Private Pod, dan Event.
- **Reservasi Instan**: Validasi form, kode booking otomatis (`RT-XXXXXX`), dan kalkulasi total tarif per jam di server.
- **Live Booking Log**: Pantau riwayat reservasi aktif serta pembatalan jadwal langsung dari dashboard.
- **Automated Feature Test**: Dilengkapi PHPUnit test untuk halaman utama & pembuatan reservasi.

## Tech Stack
- **PHP 8.2+** & **Laravel 11**
- **Blade Templates** + **Tailwind CSS**
- **SQLite / MySQL / PostgreSQL** (via Laravel Migrations & Seeders)

## Cara Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.
