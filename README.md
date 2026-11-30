# Boolock

Aplikasi pemesanan lapangan olahraga berbasis Laravel 13, Bootstrap 5, dan MySQL.

## Fitur

- Registrasi, login, dan logout untuk customer.
- Role admin dan customer dengan halaman yang dibatasi sesuai akses.
- Pengelolaan lapangan, jam operasional, booking, pembayaran, ulasan, dan pengaturan oleh admin.
- Customer dapat membuat booking, mengirim bukti pembayaran, dan memberi ulasan.
- Validasi jadwal dan harga booking dilakukan di server.

## Template tampilan

Dashboard admin/customer dan halaman autentikasi menggunakan SB Admin v7.0.4 dari Start Bootstrap. Aset runtime berada di `public/templateBoolock/dist`; lisensinya MIT dan disertakan dalam folder template.

## Persiapan lokal

Persyaratan: PHP 8.3+, Composer, Node.js/npm, dan MySQL.

```bash
composer install
cp .env.example .env
```

Atur koneksi database di `.env` (`DB_DATABASE=boolock` beserta kredensial MySQL), lalu jalankan:

```bash
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Database `boolock` harus sudah memiliki skema tabel bisnis yang digunakan aplikasi. Migrasi di repo hanya menangani tabel pendukung Laravel dan tidak membuat ulang skema bisnis. File `.env` lokal dan kredensial database tidak boleh diunggah ke GitHub.

Untuk membuat akun admin pertama secara interaktif:

```bash
php artisan app:create-admin-user
```

## Pengujian

```bash
php artisan test --compact
```

Pengujian menggunakan SQLite in-memory dan tidak mengubah database MySQL.
