<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId < 1 || ($_SESSION['role'] ?? '') !== 'user') {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Silakan login sebagai pelanggan.']);
  exit;
}

$customerStmt = $conn->prepare('SELECT id FROM pelanggan WHERE user_id = ? LIMIT 1');
$customerStmt->bind_param('i', $userId);
$customerStmt->execute();
$customer = $customerStmt->get_result()->fetch_assoc();
if (!$customer) {
  http_response_code(409);
  echo json_encode(['success' => false, 'message' => 'Profil pelanggan belum tersedia.']);
  exit;
}
$customerId = (int)$customer['id'];
$data = $_POST ?: (json_decode(file_get_contents('php://input'), true) ?: []);
$action = (string)($data['action'] ?? 'list');

if ($action === 'list') {
  $stmt = $conn->prepare("SELECT p.id,p.no_pesanan,p.status,p.tanggal_pesan,p.tanggal_jatuh_tempo,COALESCE(p.payment_deadline,DATE_ADD(p.created_at,INTERVAL 1 DAY)) AS payment_deadline,p.payment_method,p.payment_bank,p.total_harga,p.catatan,p.teks_desain,p.desain_file,p.desain_nama_asli,p.desain_tipe,GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS produk,GROUP_CONCAT(d.jumlah SEPARATOR ', ') AS jumlah,COALESCE((SELECT SUM(b.jumlah_bayar) FROM pembayaran b WHERE b.pesanan_id=p.id AND b.status IN ('konfirmasi','selesai')),0) AS terbayar,GREATEST(p.total_harga-COALESCE((SELECT SUM(b2.jumlah_bayar) FROM pembayaran b2 WHERE b2.pesanan_id=p.id AND b2.status IN ('konfirmasi','selesai')),0),0) AS sisa FROM pesanan p LEFT JOIN detail_pesanan d ON d.pesanan_id=p.id LEFT JOIN produk pr ON pr.id=d.produk_id WHERE p.pelanggan_id=? GROUP BY p.id ORDER BY p.id DESC");
  $stmt->bind_param('i', $customerId);
  $stmt->execute();
  $rows = [];
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) $rows[] = $row;
  echo json_encode(['success' => true, 'data' => $rows]);
  exit;
}

if ($action === 'detail') {
  $orderId = (int)($data['id'] ?? 0);
    $stmt = $conn->prepare("SELECT p.id,p.no_pesanan,p.status,p.tanggal_pesan,p.tanggal_jatuh_tempo,p.total_harga,p.catatan,p.teks_desain,p.desain_file,p.desain_nama_asli,p.desain_tipe,GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS produk,SUM(d.jumlah) AS jumlah,GROUP_CONCAT(NULLIF(d.ukuran, '') SEPARATOR ', ') AS ukuran FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id LEFT JOIN detail_pesanan d ON d.pesanan_id=p.id LEFT JOIN produk pr ON pr.id=d.produk_id WHERE p.id=? AND c.user_id=? GROUP BY p.id LIMIT 1");
  $stmt->bind_param('ii', $orderId, $userId);
  $stmt->execute();
  $order = $stmt->get_result()->fetch_assoc();
  if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Detail pesanan tidak ditemukan.']);
    exit;
  }
  echo json_encode(['success' => true, 'data' => $order]);
  exit;
}

if ($action === 'update-specification') {
  $orderId = (int)($data['id'] ?? 0);
  $notes = trim((string)($data['catatan'] ?? ''));
  if ($orderId < 1) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'ID pesanan tidak valid.']);
    exit;
  }
  $stmt = $conn->prepare('UPDATE pesanan SET catatan=? WHERE id=? AND pelanggan_id=? AND status NOT IN (\'selesai\', \'batal\')');
  $stmt->bind_param('sii', $notes, $orderId, $customerId);
  $stmt->execute();
  if ($stmt->affected_rows < 1) {
    $checkStmt = $conn->prepare('SELECT id FROM pesanan WHERE id=? AND pelanggan_id=? AND status NOT IN (\'selesai\', \'batal\') LIMIT 1');
    $checkStmt->bind_param('ii', $orderId, $customerId);
    $checkStmt->execute();
    if (!$checkStmt->get_result()->fetch_assoc()) {
      http_response_code(422);
      echo json_encode(['success' => false, 'message' => 'Spesifikasi tidak dapat diubah pada pesanan ini.']);
      exit;
    }
  }
  $detailStmt = $conn->prepare('UPDATE detail_pesanan SET catatan=? WHERE pesanan_id=?');
  $detailStmt->bind_param('si', $notes, $orderId);
  $detailStmt->execute();
  record_activity($conn, $userId, (string)($_SESSION['nama_lengkap'] ?? 'Pelanggan'), 'Mengubah spesifikasi pesanan #' . $orderId, 'Pesanan');
  echo json_encode(['success' => true, 'message' => 'Spesifikasi pesanan berhasil disimpan.']);
  exit;
}

if ($action === 'cancel') {
  $orderId = (int)($data['id'] ?? 0);
  if ($orderId < 1) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'ID pesanan tidak valid.']);
    exit;
  }

  $checkStmt = $conn->prepare('SELECT id, status FROM pesanan WHERE id = ? AND pelanggan_id = ? LIMIT 1');
  $checkStmt->bind_param('ii', $orderId, $customerId);
  $checkStmt->execute();
  $order = $checkStmt->get_result()->fetch_assoc();
  if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
    exit;
  }
  if (in_array($order['status'], ['selesai', 'batal'], true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Pesanan ini sudah tidak bisa dibatalkan.']);
    exit;
  }

  $stmt = $conn->prepare('UPDATE pesanan SET status = ? WHERE id = ? AND pelanggan_id = ?');
  $newStatus = 'batal';
  $stmt->bind_param('sii', $newStatus, $orderId, $customerId);
  $stmt->execute();

  if ($stmt->affected_rows < 1) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Pesanan gagal dibatalkan.']);
    exit;
  }

  record_activity($conn, $userId, (string)($_SESSION['nama_lengkap'] ?? 'Pelanggan'), 'Membatalkan pesanan #' . $orderId, 'Pesanan');
  echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibatalkan.']);
  exit;
}

if ($action === 'create') {
  $productId = (int)($data['produk_id'] ?? 0);
  $quantity = max(1, (int)($data['jumlah'] ?? 1));
  $size = trim((string)($data['ukuran'] ?? ''));
  $notes = trim((string)($data['catatan'] ?? ''));
  $designText = trim((string)($data['teks_stempel'] ?? ''));
  $ratingValue = (int)($data['rating_bintang'] ?? 0);
  $rating = $ratingValue >= 1 && $ratingValue <= 5 ? $ratingValue : 0;
  $review = trim((string)($data['ulasan'] ?? ''));
  $productMetaStmt = $conn->prepare('SELECT nama_produk,kategori FROM produk WHERE id=? AND status_stok=\'masih\' LIMIT 1');
  $productMetaStmt->bind_param('i', $productId);
  $productMetaStmt->execute();
  $productMeta = $productMetaStmt->get_result()->fetch_assoc() ?: [];
  $productText = strtolower((string)($productMeta['nama_produk'] ?? '') . ' ' . (string)($productMeta['kategori'] ?? ''));
  $isDateStamp = strpos($productText, 'tanggal') !== false;
  $isNota = strpos($productText, 'nota') !== false;
  $isBusinessCard = strpos($productText, 'kartu nama') !== false || strpos($productText, 'business card') !== false;
  $isStamp = $isDateStamp || strpos($productText, 'stempel') !== false || strpos($productText, 'trodat') !== false;
  $specifications = [];
  if ($isDateStamp && trim((string)($data['format_tanggal'] ?? '')) !== '') $specifications[] = 'Format tanggal: ' . trim((string)$data['format_tanggal']);
  if ($isStamp && trim((string)($data['jenis_stempel'] ?? '')) !== '') $specifications[] = 'Jenis stempel: ' . trim((string)$data['jenis_stempel']);
  $businessCardShape = trim((string)($data['bentuk_isi'] ?? ''));
  if ($isBusinessCard && in_array($businessCardShape, ['Persegi Panjang', 'Rounded Corner', 'Kotak', 'Oval', 'Die Cut', 'Lipat', 'Vertikal', 'Horizontal'], true)) $specifications[] = 'Bentuk: ' . $businessCardShape;
  if ($isNota) {
    if (trim((string)($data['nomorasi'] ?? '')) !== '') $specifications[] = 'Nomorasi: ' . trim((string)$data['nomorasi']);
    if (trim((string)($data['porforasi'] ?? '')) !== '') $specifications[] = 'Perforasi: ' . trim((string)$data['porforasi']);
  }
  if ($specifications) $notes = trim($notes . ($notes !== '' ? "\n" : '') . implode("\n", $specifications));
  $designFile = $_FILES['desain'] ?? null;
  $storedDesignName = null;
  $originalDesignName = null;
  $designMimeType = null;
  if ($designFile && $designFile['error'] !== UPLOAD_ERR_NO_FILE) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'cdr', 'ai', 'psd'];
    $extension = strtolower(pathinfo((string)$designFile['name'], PATHINFO_EXTENSION));
    if ($designFile['error'] !== UPLOAD_ERR_OK || !in_array($extension, $allowedExtensions, true) || (int)$designFile['size'] > 15 * 1024 * 1024) {
      http_response_code(422);
      echo json_encode(['success' => false, 'message' => 'File desain tidak valid atau melebihi ukuran maksimal 15 MB.']);
      exit;
    }
    $uploadDirectory = __DIR__ . '/../public/uploads/order-designs';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
      http_response_code(500);
      echo json_encode(['success' => false, 'message' => 'Folder upload tidak dapat dibuat.']);
      exit;
    }
    $storedDesignName = 'desain-' . date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
    $originalDesignName = basename((string)$designFile['name']);
    $designMimeType = (string)($designFile['type'] ?? 'application/octet-stream');
    if (!move_uploaded_file($designFile['tmp_name'], $uploadDirectory . '/' . $storedDesignName)) {
      http_response_code(500);
      echo json_encode(['success' => false, 'message' => 'File desain gagal disimpan.']);
      exit;
    }
  }
  $productStmt = $conn->prepare('SELECT harga FROM produk WHERE id=? AND status_stok=\'masih\' LIMIT 1');
  $productStmt->bind_param('i', $productId);
  $productStmt->execute();
  $product = $productStmt->get_result()->fetch_assoc();
  if (!$product) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Layanan tidak tersedia.']);
    exit;
  }
  $price = (float)$product['harga'];
  $total = $price * $quantity;
  $orderNumber = 'TMP-' . bin2hex(random_bytes(16));
  $conn->begin_transaction();
  try {
    $orderStmt = $conn->prepare('INSERT INTO pesanan (no_pesanan,pelanggan_id,total_harga,catatan,teks_desain,desain_file,desain_nama_asli,desain_tipe,payment_deadline) VALUES (?,?,?,?,?,?,?,?,DATE_ADD(NOW(), INTERVAL 1 DAY))');
    $orderStmt->bind_param('sidsssss', $orderNumber, $customerId, $total, $notes, $designText, $storedDesignName, $originalDesignName, $designMimeType);
    $orderStmt->execute();
    $orderId = $conn->insert_id;
    $orderNumber = 'ORD-' . $orderId;
    $numberStmt = $conn->prepare('UPDATE pesanan SET no_pesanan=? WHERE id=?');
    $numberStmt->bind_param('si', $orderNumber, $orderId);
    $numberStmt->execute();
    $detailStmt = $conn->prepare('INSERT INTO detail_pesanan (pesanan_id,produk_id,ukuran,jumlah,harga_satuan,subtotal,catatan,rating_bintang,ulasan) VALUES (?,?,?,?,?,?,?,NULLIF(?,0),?)');
    $detailStmt->bind_param('iisiddsis', $orderId, $productId, $size, $quantity, $price, $total, $notes, $rating, $review);
    $detailStmt->execute();
    $conn->commit();
    record_activity($conn, $userId, (string)($_SESSION['nama_lengkap'] ?? 'Pelanggan'), 'Membuat pesanan ' . $orderNumber, 'Pesanan');
    $ratingStmt = $conn->prepare('SELECT ROUND(AVG(rating_bintang),1) AS rating_average,COUNT(*) AS rating_count FROM (SELECT rating_bintang FROM detail_pesanan WHERE produk_id=? AND rating_bintang BETWEEN 1 AND 5 UNION ALL SELECT rating_bintang FROM ulasan_produk WHERE produk_id=?) ratings');
    $ratingStmt->bind_param('ii', $productId, $productId);
    $ratingStmt->execute();
    $ratingStats = $ratingStmt->get_result()->fetch_assoc() ?: ['rating_average' => 0, 'rating_count' => 0];
    echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibuat.', 'order_id' => $orderNumber, 'rating_average' => (float)$ratingStats['rating_average'], 'rating_count' => (int)$ratingStats['rating_count']]);
  } catch (Throwable $error) {
    $conn->rollback();
    if ($storedDesignName) @unlink(__DIR__ . '/../public/uploads/order-designs/' . $storedDesignName);
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Pesanan gagal dibuat.']);
  }
  exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
