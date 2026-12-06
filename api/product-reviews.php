<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../config/db.php';

$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
if (!$productId || $productId < 1) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => 'Produk tidak valid.']);
  exit;
}

$stmt = $conn->prepare("SELECT reviews.rating,reviews.ulasan,reviews.nama_pelanggan,DATE_FORMAT(reviews.created_at,'%Y-%m-%d') AS tanggal FROM (SELECT d.produk_id,d.rating_bintang AS rating,COALESCE(d.ulasan,'') COLLATE utf8mb4_unicode_ci AS ulasan,COALESCE(NULLIF(TRIM(u.nama_lengkap),''),NULLIF(TRIM(c.nama_pemilik),''),'Pelanggan') COLLATE utf8mb4_unicode_ci AS nama_pelanggan,p.created_at,d.id AS review_id FROM detail_pesanan d JOIN pesanan p ON p.id=d.pesanan_id JOIN pelanggan c ON c.id=p.pelanggan_id LEFT JOIN users u ON u.id=c.user_id WHERE d.rating_bintang BETWEEN 1 AND 5 UNION ALL SELECT r.produk_id,r.rating_bintang AS rating,r.ulasan COLLATE utf8mb4_unicode_ci AS ulasan,COALESCE(NULLIF(TRIM(u.nama_lengkap),''),NULLIF(TRIM(c.nama_pemilik),''),'Pelanggan') COLLATE utf8mb4_unicode_ci AS nama_pelanggan,r.created_at,r.id AS review_id FROM ulasan_produk r JOIN pelanggan c ON c.id=r.pelanggan_id LEFT JOIN users u ON u.id=c.user_id) reviews WHERE reviews.produk_id=? ORDER BY reviews.created_at DESC,reviews.review_id DESC");
$stmt->bind_param('i', $productId);
$stmt->execute();
$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}

echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);