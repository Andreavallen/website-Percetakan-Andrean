CREATE DATABASE IF NOT EXISTS percetakan_andrean_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE percetakan_andrean_v2;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(60) NOT NULL,
  nama_lengkap VARCHAR(150) NOT NULL,
  no_telepon VARCHAR(20) NULL,
  role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role_status (role, status)
) ENGINE=InnoDB;

CREATE TABLE pelanggan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL UNIQUE,
  nama_pemilik VARCHAR(150) NOT NULL,
  nama_perusahaan VARCHAR(150) NULL,
  email VARCHAR(190) NULL,
  no_telepon VARCHAR(20) NULL,
  alamat TEXT NULL,
  kota VARCHAR(100) NULL,
  provinsi VARCHAR(100) NULL,
  kode_pos VARCHAR(10) NULL,
  tipe_pelanggan ENUM('individu', 'perusahaan', 'reseller') NOT NULL DEFAULT 'individu',
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pelanggan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_pelanggan_nama (nama_pemilik),
  INDEX idx_pelanggan_status (status)
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_produk VARCHAR(50) NOT NULL UNIQUE,
  nama_produk VARCHAR(150) NOT NULL,
  kategori VARCHAR(100) NULL,
  deskripsi TEXT NULL,
  durasi VARCHAR(100) NULL,
  harga DECIMAL(15,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  status_stok ENUM('masih', 'habis') NOT NULL DEFAULT 'masih',
  satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
  gambar VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_pesanan VARCHAR(50) NOT NULL UNIQUE,
  pelanggan_id INT UNSIGNED NOT NULL,
  status ENUM('antrian', 'printing', 'finishing', 'ready', 'dikirim', 'selesai', 'batal') NOT NULL DEFAULT 'antrian',
  tanggal_pesan DATE NOT NULL DEFAULT (CURRENT_DATE),
  tanggal_jatuh_tempo DATE NULL,
  total_harga DECIMAL(15,2) NOT NULL DEFAULT 0,
  catatan TEXT NULL,
  teks_desain TEXT NULL,
  desain_file VARCHAR(255) NULL,
  desain_nama_asli VARCHAR(255) NULL,
  desain_tipe VARCHAR(100) NULL,
  payment_deadline DATETIME NULL,
  payment_method ENUM('transfer', 'cash', 'ewallet') NULL,
  payment_bank VARCHAR(50) NULL,
  payment_ewallet JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_pesanan_pelanggan_status (pelanggan_id, status)
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT UNSIGNED NOT NULL,
  produk_id INT UNSIGNED NULL,
  ukuran VARCHAR(100) NULL,
  jumlah INT NOT NULL DEFAULT 1,
  harga_satuan DECIMAL(15,2) NOT NULL DEFAULT 0,
  subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
  catatan TEXT NULL,
  rating_bintang TINYINT UNSIGNED NULL,
  ulasan TEXT NULL,
  CONSTRAINT fk_detail_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ulasan_produk (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  produk_id INT UNSIGNED NOT NULL,
  pelanggan_id INT UNSIGNED NOT NULL,
  rating_bintang TINYINT UNSIGNED NOT NULL,
  ulasan TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ulasan_produk_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ulasan_produk_pelanggan FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY uq_ulasan_produk_pelanggan (produk_id, pelanggan_id),
  INDEX idx_ulasan_produk_rating (produk_id, rating_bintang)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  jumlah_bayar DECIMAL(15,2) NOT NULL DEFAULT 0,
  metode_pembayaran ENUM('transfer', 'cash', 'cek', 'kartu_kredit', 'ewallet') NOT NULL DEFAULT 'transfer',
  status ENUM('pending', 'konfirmasi', 'selesai', 'gagal') NOT NULL DEFAULT 'pending',
  bank VARCHAR(50) NULL,
  nomor_referensi VARCHAR(100) NULL,
  bukti_pembayaran VARCHAR(255) NULL,
  tanggal_pembayaran DATE NOT NULL DEFAULT (CURRENT_DATE),
  catatan TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pembayaran_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pembayaran_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  user_name VARCHAR(150) NOT NULL,
  action_text VARCHAR(255) NOT NULL,
  category ENUM('Pesanan', 'Produksi', 'Pembayaran', 'Pelanggan', 'Akun', 'Sistem') NOT NULL DEFAULT 'Sistem',
  status ENUM('Berhasil', 'Gagal') NOT NULL DEFAULT 'Berhasil',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_activity_created (created_at),
  INDEX idx_activity_category (category)
) ENGINE=InnoDB;

INSERT INTO users (username, email, password, nama_lengkap, role)
VALUES ('admin', 'admin@percetakan.local', '$2y$10$ta21uu9MIwUSiUq/J4vWK.rjNYBqKowalwStnJ6BrAY9LiKMuC0LC', 'Admin Andrean', 'admin');

INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok)
VALUES ('PRD-0001', 'Produk Contoh', 'Umum', 125000, 100);
