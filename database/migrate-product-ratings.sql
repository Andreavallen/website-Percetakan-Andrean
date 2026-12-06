USE percetakan_andrean_v2;

ALTER TABLE detail_pesanan
  ADD COLUMN rating_bintang TINYINT UNSIGNED NULL AFTER catatan,
  ADD COLUMN ulasan TEXT NULL AFTER rating_bintang;