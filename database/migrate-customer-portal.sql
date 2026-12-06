USE percetakan_andrean_v2;

ALTER TABLE produk
  MODIFY COLUMN gambar VARCHAR(255) NULL;

ALTER TABLE users
  MODIFY COLUMN password VARCHAR(60) NOT NULL;

ALTER TABLE produk
  ADD COLUMN IF NOT EXISTS durasi VARCHAR(100) NULL AFTER deskripsi;

ALTER TABLE pesanan
  ADD COLUMN IF NOT EXISTS payment_deadline DATETIME NULL AFTER catatan,
  ADD COLUMN IF NOT EXISTS payment_method ENUM('transfer', 'cash', 'ewallet') NULL AFTER payment_deadline,
  ADD COLUMN IF NOT EXISTS payment_bank VARCHAR(50) NULL AFTER payment_method,
  ADD COLUMN IF NOT EXISTS payment_ewallet JSON NULL AFTER payment_bank;

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  user_name VARCHAR(150) NOT NULL,
  action_text VARCHAR(255) NOT NULL,
  category ENUM('Pesanan', 'Produksi', 'Pembayaran', 'Pelanggan', 'Akun', 'Sistem') NOT NULL DEFAULT 'Sistem',
  status ENUM('Berhasil', 'Gagal') NOT NULL DEFAULT 'Berhasil',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_user_v2 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_activity_created_v2 (created_at),
  INDEX idx_activity_category_v2 (category)
) ENGINE=InnoDB;
