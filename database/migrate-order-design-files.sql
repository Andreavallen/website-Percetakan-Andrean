ALTER TABLE pesanan
  ADD COLUMN teks_desain TEXT NULL AFTER catatan,
  ADD COLUMN desain_file VARCHAR(255) NULL AFTER teks_desain,
  ADD COLUMN desain_nama_asli VARCHAR(255) NULL AFTER desain_file,
  ADD COLUMN desain_tipe VARCHAR(100) NULL AFTER desain_nama_asli;