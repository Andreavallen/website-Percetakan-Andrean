<?php

declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$username = trim((string)($data['username'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$name = trim((string)($data['nama_lengkap'] ?? ''));
$phone = trim((string)($data['no_telepon'] ?? ''));
$password = (string)($data['password'] ?? '');
$role = (string)($data['role'] ?? 'user');

if (!in_array($role, ['admin', 'user'], true)) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Role akun tidak valid.']);
  exit;
}

if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '' || strlen($password) < 8) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Data pendaftaran tidak valid. Password minimal 8 karakter.']);
  exit;
}

$conn->begin_transaction();
try {
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $user = $conn->prepare('INSERT INTO users (username, email, password, nama_lengkap, no_telepon, role) VALUES (?, ?, ?, ?, ?, ?)');
  $user->bind_param('ssssss', $username, $email, $hash, $name, $phone, $role);
  $user->execute();
  $userId = $conn->insert_id;

  if ($role === 'user') {
    $customer = $conn->prepare('INSERT INTO pelanggan (user_id, nama_pemilik, email, no_telepon) VALUES (?, ?, ?, ?)');
    $customer->bind_param('isss', $userId, $name, $email, $phone);
    $customer->execute();
  }

  $conn->commit();
  record_activity($conn, $userId, $name, 'Registrasi akun berhasil', 'Akun');
  echo json_encode(['success' => true, 'message' => $role === 'admin' ? 'Akun admin berhasil dibuat.' : 'Akun dan profil pelanggan berhasil dibuat.']);
} catch (Throwable $error) {
  $conn->rollback();
  http_response_code(409);
  echo json_encode(['success' => false, 'message' => 'Username atau email sudah digunakan.']);
}
