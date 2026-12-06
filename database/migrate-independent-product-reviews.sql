USE percetakan_andrean_v2;

CREATE TABLE IF NOT EXISTS ulasan_produk (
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
