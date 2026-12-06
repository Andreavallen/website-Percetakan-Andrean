<?php

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId < 1 || ($_SESSION['role'] ?? '') !== 'user') {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Silakan login sebagai pelanggan.']);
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
  INDEX idx_notifications_user (user_id, is_read, created_at)
) ENGINE=InnoDB");

$action = (string)($_GET['action'] ?? 'list');
if ($action === 'read') {
  $stmt = $conn->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?');
  $stmt->bind_param('i', $userId);
  $stmt->execute();
  echo json_encode(['success' => true]);
  exit;
}

$stmt = $conn->prepare('SELECT n.id,n.order_id,n.title,n.message,n.is_read,n.created_at,p.no_pesanan FROM notifications n LEFT JOIN pesanan p ON p.id=n.order_id WHERE n.user_id=? ORDER BY n.created_at DESC, n.id DESC LIMIT 20');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$rows = [];
$unread = 0;
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
  $unread += (int)!$row['is_read'];
}
$activityStmt = $conn->prepare("SELECT id, action_text, category, created_at FROM activity_logs WHERE user_id=? AND category IN ('Akun','Pesanan','Pembayaran') ORDER BY created_at DESC, id DESC LIMIT 20");
$activityStmt->bind_param('i', $userId);
$activityStmt->execute();
$activityResult = $activityStmt->get_result();
while ($activity = $activityResult->fetch_assoc()) {
  $action = (string)$activity['action_text'];
  $title = preg_match('/login/i', $action) ? 'Login berhasil' : (preg_match('/logout/i', $action) ? 'Logout' : (preg_match('/bayar|pembayaran/i', $action) ? 'Pembayaran' : (preg_match('/batal/i', $action) ? 'Pesanan dibatalkan' : 'Pesanan')));
  $rows[] = ['id' => 'activity-' . $activity['id'], 'order_id' => null, 'title' => $title, 'message' => $action, 'is_read' => 1, 'created_at' => $activity['created_at']];
}
usort($rows, static function (array $first, array $second): int {
  return strcmp((string)($second['created_at'] ?? ''), (string)($first['created_at'] ?? ''));
});
$rows = array_slice($rows, 0, 6);
echo json_encode(['success' => true, 'data' => $rows, 'unread' => $unread]);