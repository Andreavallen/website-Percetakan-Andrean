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

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'File CSV belum dipilih atau tidak valid.']);
  exit;
}

$handle = fopen($_FILES['file']['tmp_name'], 'rb');
$header = $handle ? fgetcsv($handle) : false;
if (!$header) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'CSV kosong.']);
  exit;
}

$header = array_map(static fn($value) => strtolower(trim((string)$value)), $header);
$required = ['nama_pemilik'];
if (array_diff($required, $header)) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Kolom wajib: nama_pemilik.']);
  exit;
}

$indexes = array_flip($header);
$insert = $conn->prepare('INSERT INTO pelanggan (nama_pemilik, nama_perusahaan, email, no_telepon, alamat, kota, provinsi, kode_pos, tipe_pelanggan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
$imported = 0;
$conn->begin_transaction();
try {
  while (($row = fgetcsv($handle)) !== false) {
    $name = trim((string)($row[$indexes['nama_pemilik']] ?? ''));
    if ($name === '') continue;
    $company = trim((string)($row[$indexes['nama_perusahaan']] ?? ''));
    $email = trim((string)($row[$indexes['email']] ?? ''));
    $phone = trim((string)($row[$indexes['no_telepon']] ?? ''));
    $address = trim((string)($row[$indexes['alamat']] ?? ''));
    $city = trim((string)($row[$indexes['kota']] ?? ''));
    $province = trim((string)($row[$indexes['provinsi']] ?? ''));
    $postal = trim((string)($row[$indexes['kode_pos']] ?? ''));
    $type = trim((string)($row[$indexes['tipe_pelanggan']] ?? 'individu'));
    if (!in_array($type, ['individu', 'perusahaan', 'reseller'], true)) $type = 'individu';
    $insert->bind_param('sssssssss', $name, $company, $email, $phone, $address, $city, $province, $postal, $type);
    $insert->execute();
    $imported++;
  }
  $conn->commit();
  echo json_encode(['success' => true, 'imported' => $imported]);
} catch (Throwable $error) {
  $conn->rollback();
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Import dibatalkan: data CSV tidak valid.']);
}
