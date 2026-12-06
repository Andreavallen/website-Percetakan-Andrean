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
$result = $conn->query('SELECT p.id, p.user_id, p.nama_pemilik, p.nama_perusahaan, p.email, p.no_telepon, p.alamat, p.kota, p.tipe_pelanggan, p.status, p.created_at, u.username FROM pelanggan p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.nama_pemilik ASC, p.id ASC');
$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}
echo json_encode(['success' => true, 'data' => $data]);
