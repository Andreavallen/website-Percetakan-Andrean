<?php

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

$start = trim((string)($_GET['start'] ?? ''));
$end = trim((string)($_GET['end'] ?? ''));
$conditions = [];
if ($start !== '') {
    $conditions[] = "p.tanggal_pesan >= '" . $conn->real_escape_string($start) . "'";
}
if ($end !== '') {
    $conditions[] = "p.tanggal_pesan <= '" . $conn->real_escape_string($end) . "'";
}
$where = $conditions ? implode(' AND ', $conditions) : '1=1';

$summaryWhere = $conditions ? implode(' AND ', array_merge($conditions, ["p.status <> 'batal'"])) : "p.status <> 'batal'";
$summary = $conn->query("SELECT COALESCE(SUM(p.total_harga),0) AS revenue, COUNT(*) AS orders, COUNT(DISTINCT p.pelanggan_id) AS customers, COALESCE(SUM(CASE WHEN p.status IN ('ready','dikirim','selesai') THEN 1 ELSE 0 END),0) AS efficient FROM pesanan p WHERE $summaryWhere")->fetch_assoc();
$products = [];
$result = $conn->query("SELECT COALESCE(pr.nama_produk,'Produk Lainnya') AS name, COALESCE(pr.kategori,'Lainnya') AS category, COUNT(DISTINCT p.id) AS orders, COALESCE(SUM(d.jumlah),0) AS quantity, COALESCE(SUM(d.subtotal),0) AS revenue, MAX(p.id) AS latest_order_id FROM pesanan p LEFT JOIN detail_pesanan d ON d.pesanan_id=p.id LEFT JOIN produk pr ON pr.id=d.produk_id WHERE $where GROUP BY d.produk_id, pr.nama_produk, pr.kategori ORDER BY latest_order_id DESC, revenue DESC");
while ($row = $result->fetch_assoc()) $products[] = $row;
$categories = [];
$result = $conn->query("SELECT COALESCE(pr.kategori,'Lainnya') AS name, COUNT(DISTINCT p.id) AS orders FROM pesanan p LEFT JOIN detail_pesanan d ON d.pesanan_id=p.id LEFT JOIN produk pr ON pr.id=d.produk_id WHERE $where GROUP BY COALESCE(pr.kategori,'Lainnya') ORDER BY orders DESC");
while ($row = $result->fetch_assoc()) $categories[] = $row;
$summary['efficiency'] = $summary['orders'] ? round(((float)$summary['efficient'] / (int)$summary['orders']) * 100, 1) : 0;
echo json_encode(['success' => true, 'data' => ['summary' => $summary, 'products' => $products, 'categories' => $categories]]);
