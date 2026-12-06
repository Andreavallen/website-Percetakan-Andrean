# Percetakan Andrean V2

Versi baru aplikasi percetakan dengan relasi database yang jelas. Aplikasi lama di folder `percetakan-andrean` tidak diubah.

## Setup

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Import `database/schema.sql` melalui phpMyAdmin.
3. Buka `http://localhost/percetakan-andrean-v2/public/`.
4. Akun admin awal: `admin` / `password123`.

Untuk database yang sudah berjalan, jalankan `database/migrate-product-ratings.sql` dan `database/migrate-short-order-numbers.sql` satu kali melalui phpMyAdmin. Migration nomor pesanan memperbarui ID lama menjadi format `ORD-<ID pesanan>`; pesanan baru memakai format yang sama.

## Relasi inti

- `users` menyimpan akun login.
- `pelanggan` menyimpan profil pelanggan; `user_id` boleh kosong untuk hasil import CSV.
- Registrasi user membuat satu baris di `users` dan satu baris di `pelanggan` dalam transaksi yang sama.
- Pesanan wajib terkait ke `pelanggan`.
- Detail pesanan menghubungkan pesanan dengan produk.
- Pembayaran menghubungkan pembayaran dengan pesanan dan user pencatat.
