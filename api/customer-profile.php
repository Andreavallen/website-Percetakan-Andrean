<?php

declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId < 1 || !in_array($_SESSION['role'] ?? '', ['user', 'admin'], true)) {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Silakan login sebagai pelanggan.']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$action = (string)($data['action'] ?? $_GET['action'] ?? 'get');

if ($action === 'get') {
  $stmt = $conn->prepare('SELECT u.username, u.email AS user_email, u.nama_lengkap, u.no_telepon AS user_phone, p.nama_pemilik, p.nama_perusahaan, p.email AS customer_email, p.no_telepon AS customer_phone, p.alamat, p.kota, p.provinsi, p.kode_pos FROM users u LEFT JOIN pelanggan p ON p.user_id = u.id WHERE u.id = ? LIMIT 1');
  $stmt->bind_param('i', $userId);
  $stmt->execute();
  $profile = $stmt->get_result()->fetch_assoc();
  if (!$profile) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Profil tidak ditemukan.']);
    exit;
  }
  echo json_encode(['success' => true, 'data' => $profile]);
  exit;
}

if ($action === 'update') {
  $username = trim((string)($data['username'] ?? ''));
  $email = trim((string)($data['email'] ?? ''));
  $name = trim((string)($data['nama_lengkap'] ?? ''));
  $phone = trim((string)($data['no_telepon'] ?? ''));
  $company = trim((string)($data['nama_perusahaan'] ?? ''));
  $address = trim((string)($data['alamat'] ?? ''));
  $city = trim((string)($data['kota'] ?? ''));
  $province = trim((string)($data['provinsi'] ?? ''));
  $postal = trim((string)($data['kode_pos'] ?? ''));
  $currentPassword = (string)($data['password_lama'] ?? '');
  $password = (string)($data['password'] ?? '');

  if ($username === '' || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Username, nama, dan email wajib valid.']);
    exit;
  }
  if ($password !== '' && strlen($password) < 8) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Password baru minimal 8 karakter.']);
    exit;
  }
  if ($password !== '') {
    $current = $conn->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
    $current->bind_param('i', $userId);
    $current->execute();
    $currentHash = (string)($current->get_result()->fetch_assoc()['password'] ?? '');
    if ($currentPassword === '' || !password_verify($currentPassword, $currentHash)) {
      http_response_code(422);
      echo json_encode(['success' => false, 'message' => 'Password lama tidak sesuai.']);
      exit;
    }
  }

  $duplicate = $conn->prepare('SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ? LIMIT 1');
  $duplicate->bind_param('ssi', $username, $email, $userId);
  $duplicate->execute();
  if ($duplicate->get_result()->fetch_assoc()) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Username atau email sudah digunakan.']);
    exit;
  }

  $conn->begin_transaction();
  try {
    if ($password !== '') {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $user = $conn->prepare('UPDATE users SET username = ?, email = ?, password = ?, nama_lengkap = ?, no_telepon = ? WHERE id = ?');
      $user->bind_param('sssssi', $username, $email, $hash, $name, $phone, $userId);
    } else {
      $user = $conn->prepare('UPDATE users SET username = ?, email = ?, nama_lengkap = ?, no_telepon = ? WHERE id = ?');
      $user->bind_param('ssssi', $username, $email, $name, $phone, $userId);
    }
    $user->execute();

    $customer = $conn->prepare('UPDATE pelanggan SET nama_pemilik = ?, nama_perusahaan = ?, email = ?, no_telepon = ?, alamat = ?, kota = ?, provinsi = ?, kode_pos = ? WHERE user_id = ?');
    $customer->bind_param('ssssssssi', $name, $company, $email, $phone, $address, $city, $province, $postal, $userId);
    $customer->execute();
    $conn->commit();

    $_SESSION['nama_lengkap'] = $name;
    echo json_encode(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
  } catch (Throwable $error) {
    $conn->rollback();
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Profil gagal diperbarui.']);
  }
  exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
