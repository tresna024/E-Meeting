# E-Meeting

Aplikasi web untuk mengelola ruangan rapat, pengajuan pemesanan, persetujuan administrator, dan jadwal resmi. Aturan produk ada di [PRD.md](PRD.md); panduan UI ada di [DESIGN.md](DESIGN.md).

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, dan database yang didukung Laravel. SQLite menjadi koneksi pengembangan bawaan.

1. Pasang dependency PHP: `composer install`
2. Siapkan `.env` dari `.env.example`, atur koneksi database, lalu jalankan `php artisan key:generate`.
3. Jalankan migrasi dan data awal ruangan: `php artisan migrate --seed`
4. Jalankan aplikasi: `php artisan serve`

Jika menggunakan SQLite, pastikan file database yang ditentukan di `.env` sudah dibuat sebelum menjalankan migrasi.

## Akun

Tidak ada registrasi publik. Buat akun secara internal lewat prompt aman:

```text
php artisan meeting:account-create --role=admin
php artisan meeting:account-create --role=user
```

Perintah meminta nama, username, dan kata sandi; kata sandi minimal 12 karakter. Akun admin tidak dibuat otomatis oleh seeder. Halaman login tersedia di `/meeting-ui/admin/login` dan `/meeting-ui/user/login`.

## Validasi

Jalankan pengujian dengan `php artisan test`. Pengujian workflow menggunakan SQLite in-memory.
