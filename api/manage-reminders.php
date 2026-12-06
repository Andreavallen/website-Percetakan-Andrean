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

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$orderId = (int)($data['order_id'] ?? 0);
$status = trim((string)($data['status'] ?? ''));
if ($orderId < 1 || !in_array($status, ['Terlewat', 'Menunggak'], true)) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Pesanan dan status pengingat tidak valid.']);
  exit;
}

$conn->query("CREATE TABLE IF NOT EXISTS notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  order_id INT UNSIGNED NULL,
  type VARCHAR(40) NOT NULL DEFAULT 'payment_reminder',
  title VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notifications_user (user_id, is_read, created_at),
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_order FOREIGN KEY (order_id) REFERENCES pesanan(id) ON DELETE SET NULL
) ENGINE=InnoDB");

$orderStmt = $conn->prepare('SELECT p.no_pesanan, p.total_harga, c.user_id, c.nama_pemilik FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE p.id=? LIMIT 1');
$orderStmt->bind_param('i', $orderId);
$orderStmt->execute();
$order = $orderStmt->get_result()->fetch_assoc();
if (!$order || (int)$order['user_id'] < 1) {
  http_response_code(404);
  echo json_encode(['success' => false, 'message' => 'Akun pelanggan untuk pesanan ini tidak ditemukan.']);
  exit;
}

$title = 'Pengingat pembayaran ' . $status;
$message = 'Pesanan ' . $order['no_pesanan'] . ' berstatus ' . strtolower($status) . '. Mohon segera menyelesaikan pembayaran sebesar Rp ' . number_format((float)$order['total_harga'], 0, ',', '.') . '.';
$insert = $conn->prepare('INSERT INTO notifications (user_id, order_id, type, title, message) VALUES (?, ?, \'payment_reminder\', ?, ?)');
$userId = (int)$order['user_id'];
$insert->bind_param('iiss', $userId, $orderId, $title, $message);
if (!$insert->execute()) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Pengingat gagal disimpan.']);
  exit;
}

echo json_encode(['success' => true, 'message' => 'Pengingat berhasil dikirim ke pelanggan.']);