<?php

declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';
$data = json_decode(file_get_contents('php://input'), true) ?: [];
$login = trim((string)($data['login'] ?? ''));
$password = (string)($data['password'] ?? '');
$stmt = $conn->prepare("SELECT id, password, role, nama_lengkap FROM users WHERE (username = ? OR email = ?) AND status = 'aktif' LIMIT 1");
if (!$stmt) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Tabel users belum siap. Import database/schema.sql terlebih dahulu.']);
  exit;
}
$stmt->bind_param('ss', $login, $login);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user || !password_verify($password, $user['password'])) {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Login tidak valid.']);
  exit;
}
if (!in_array($user['role'], ['admin', 'user'], true)) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Role akun tidak valid.']);
  exit;
}
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
record_activity($conn, (int)$user['id'], (string)$user['nama_lengkap'], 'Login ke sistem', 'Akun');
echo json_encode(['success' => true, 'role' => $user['role']]);
