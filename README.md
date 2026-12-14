# Ruang Stok — aplikasi inventaris Laravel

Aplikasi inventaris sederhana untuk mengelola **produk**, **supplier**, dan **transaksi stok masuk/keluar**. Dibuat dengan Laravel 12 dan Blade, dengan antarmuka berbahasa Indonesia.

## Kebutuhan

- PHP 8.2 atau lebih baru beserta ekstensi Laravel umum (`pdo_sqlite` untuk konfigurasi bawaan SQLite, atau `pdo_mysql` untuk MySQL)
- Composer
- Database SQLite atau MySQL

## Menjalankan aplikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
# SQLite (bawaan): siapkan file database jika belum tersedia
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Seeder menyediakan contoh supplier, produk, dan saldo awal yang dicatat sebagai transaksi.

### Menggunakan MySQL

Atur koneksi di `.env`, misalnya:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_stok
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `ruang_stok` sudah dibuat, lalu jalankan `php artisan migrate --seed`.

## Fitur

- Dashboard dengan jumlah produk, unit stok, supplier, dan produk di bawah batas minimum.
- CRUD produk dengan SKU unik, supplier terkait, harga modal, dan batas minimum stok.
- CRUD supplier dengan informasi kontak.
- Pencatatan transaksi stok **masuk** dan **keluar**, pencarian/filter riwayat.
- Stok diperbarui di dalam transaksi database; stok keluar yang melebihi saldo ditolak.
- Produk yang sudah memiliki riwayat transaksi tidak bisa dihapus, untuk menjaga integritas ledger.
- Validasi server-side, CSRF Laravel, parameter query terikat Eloquent, dan escaping Blade.

## Skema database

1. `suppliers`: nama, kontak, email, telepon, alamat.
2. `products`: supplier opsional, SKU, nama, deskripsi, stok, harga modal, batas minimum.
3. `transactions`: produk, supplier opsional, jenis (`in`/`out`), kuantitas, harga/unit, referensi, catatan, tanggal transaksi.

Relasi: satu supplier dapat memasok banyak produk dan tercantum pada banyak transaksi; satu produk memiliki banyak transaksi. Supplier boleh dihapus tanpa menghapus produk/ledger (relasi supplier menjadi `NULL`); produk dengan riwayat transaksi dibatasi agar tidak dihapus.

## Pemeriksaan

```bash
php artisan test
```

## Catatan operasional

- Aplikasi ini adalah starter admin tanpa autentikasi/otorisasi pengguna. Sebelum dipasang di internet atau digunakan banyak pengguna, tambahkan login, role/permission, dan kebijakan akses sesuai kebutuhan.
- Jangan commit `.env` atau kredensial database. Gunakan `.env.example` sebagai template.
- Transaksi stok dibuat sebagai catatan ledger; perubahan atau pembatalan transaksi historis sebaiknya dilakukan melalui mekanisme penyesuaian yang juga mencatat audit, bukan mengubah stok secara langsung.
