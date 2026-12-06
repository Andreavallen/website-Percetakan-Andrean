<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../config/db.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId < 1 || ($_SESSION['role'] ?? '') !== 'user') {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Silakan login sebagai pelanggan.']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
$rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
$review = trim((string)($data['ulasan'] ?? ''));
if (!$productId || $productId < 1 || !$rating || $rating < 1 || $rating > 5 || $review === '') {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Produk, rating 1–5, dan ulasan wajib diisi.']);
  exit;
}

$customerStmt = $conn->prepare('SELECT id FROM pelanggan WHERE user_id=? LIMIT 1');
$customerStmt->bind_param('i', $userId);
$customerStmt->execute();
$customer = $customerStmt->get_result()->fetch_assoc();
if (!$customer) {
  http_response_code(409);
  echo json_encode(['success' => false, 'message' => 'Profil pelanggan belum tersedia.']);
  exit;
}
$customerId = (int)$customer['id'];

$productStmt = $conn->prepare('SELECT id FROM produk WHERE id=? LIMIT 1');
$productStmt->bind_param('i', $productId);
$productStmt->execute();
if (!$productStmt->get_result()->fetch_assoc()) {
  http_response_code(404);
  echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan.']);
  exit;
}

$reviewStmt = $conn->prepare('INSERT INTO ulasan_produk (produk_id,pelanggan_id,rating_bintang,ulasan) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE rating_bintang=VALUES(rating_bintang),ulasan=VALUES(ulasan),created_at=CURRENT_TIMESTAMP');
$reviewStmt->bind_param('iiis', $productId, $customerId, $rating, $review);
$reviewStmt->execute();

$ratingStmt = $conn->prepare('SELECT ROUND(AVG(rating_bintang),1) AS rating_average,COUNT(*) AS rating_count FROM (SELECT rating_bintang FROM detail_pesanan WHERE produk_id=? AND rating_bintang BETWEEN 1 AND 5 UNION ALL SELECT rating_bintang FROM ulasan_produk WHERE produk_id=?) ratings');
$ratingStmt->bind_param('ii', $productId, $productId);
$ratingStmt->execute();
$ratingStats = $ratingStmt->get_result()->fetch_assoc() ?: ['rating_average' => 0, 'rating_count' => 0];

echo json_encode([
  'success' => true,
  'message' => 'Rating dan ulasan berhasil disimpan.',
  'rating_average' => (float)$ratingStats['rating_average'],
  'rating_count' => (int)$ratingStats['rating_count'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
