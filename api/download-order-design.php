<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId < 1) {
    http_response_code(400);
    exit('Pesanan tidak valid.');
}

$stmt = $conn->prepare('SELECT desain_file, desain_nama_asli, desain_tipe FROM pesanan WHERE id=? LIMIT 1');
$stmt->bind_param('i', $orderId);
$stmt->execute();
$file = $stmt->get_result()->fetch_assoc();
$storedName = basename((string)($file['desain_file'] ?? ''));
$path = __DIR__ . '/../public/uploads/order-designs/' . $storedName;
if (!$file || $storedName === '' || !is_file($path)) {
    http_response_code(404);
    exit('File desain tidak ditemukan.');
}

$downloadName = preg_replace('/[\r\n"]+/', '_', basename((string)($file['desain_nama_asli'] ?? 'desain-pesanan')));
$mimeType = in_array((string)($file['desain_tipe'] ?? ''), ['image/jpeg', 'image/png', 'application/pdf'], true)
    ? (string)$file['desain_tipe']
    : 'application/octet-stream';
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . (string)filesize($path));
header('Content-Disposition: attachment; filename="' . addslashes($downloadName ?: 'desain-pesanan') . '"');
readfile($path);
