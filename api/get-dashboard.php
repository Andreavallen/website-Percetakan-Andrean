<?php

declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Akses admin diperlukan.']);
  exit;
}

$sql = "SELECT
  (SELECT COUNT(*) FROM pelanggan WHERE status = 'aktif') AS pelanggan,
  (SELECT COUNT(*) FROM pesanan WHERE status NOT IN ('selesai', 'batal')) AS pesanan_aktif,
  (SELECT COALESCE(SUM(jumlah_bayar), 0) FROM pembayaran WHERE status IN ('konfirmasi', 'selesai')) AS pembayaran,
  (SELECT COALESCE(SUM(p.total_harga), 0) FROM pesanan p WHERE p.status <> 'batal') AS pendapatan_bulan,
  (SELECT COUNT(*) FROM pesanan WHERE tanggal_pesan BETWEEN DATE_SUB(CURDATE(), INTERVAL 29 DAY) AND CURDATE()) AS pesanan_bulan,
  (SELECT COUNT(*) FROM pembayaran WHERE status IN ('konfirmasi', 'selesai')) AS bayar_berhasil,
  (SELECT ROUND(100 * SUM(CASE WHEN p.tanggal_jatuh_tempo IS NULL OR b.tanggal_pembayaran <= p.tanggal_jatuh_tempo THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0), 0) FROM pembayaran b JOIN pesanan p ON p.id = b.pesanan_id) AS tingkat_bayar,
  (SELECT COALESCE(SUM(GREATEST(0, ROUND(p.total_harga, 0) - ROUND(COALESCE((SELECT SUM(b.jumlah_bayar) FROM pembayaran b WHERE b.pesanan_id = p.id AND b.status IN ('konfirmasi', 'selesai')), 0), 0))), 0) FROM pesanan p WHERE p.status <> 'batal') AS total_piutang,
  (SELECT COUNT(*) FROM pesanan WHERE status NOT IN ('selesai', 'batal') AND tanggal_jatuh_tempo IS NOT NULL AND tanggal_jatuh_tempo < CURDATE()) AS perlu_perhatian";
$result = $conn->query($sql);

if (!$result) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Ringkasan dashboard gagal dimuat.']);
  exit;
}

$row = $result->fetch_assoc();
echo json_encode([
  'success' => true,
  'data' => [
    'pelanggan' => (int)$row['pelanggan'],
    'pesanan_aktif' => (int)$row['pesanan_aktif'],
    'pembayaran' => (float)$row['pembayaran'],
    'pendapatan_bulan' => (float)$row['pendapatan_bulan'],
    'pesanan_bulan' => (int)$row['pesanan_bulan'],
    'bayar_berhasil' => (int)$row['bayar_berhasil'],
    'tingkat_bayar' => (int)$row['tingkat_bayar'],
    'total_piutang' => (float)$row['total_piutang'],
    'perlu_perhatian' => (int)$row['perlu_perhatian'],
  ],
]);