<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
$result = $conn->query("SELECT p.id,p.kode_produk,p.nama_produk,p.kategori,p.deskripsi,p.durasi,p.harga,p.stok,p.status_stok,p.satuan,p.gambar,COALESCE(r.rating_average,0) AS rating_average,COALESCE(r.rating_count,0) AS rating_count FROM produk p LEFT JOIN (SELECT produk_id,AVG(rating_bintang) AS rating_average,COUNT(*) AS rating_count FROM (SELECT produk_id,rating_bintang FROM detail_pesanan WHERE rating_bintang BETWEEN 1 AND 5 UNION ALL SELECT produk_id,rating_bintang FROM ulasan_produk) ratings GROUP BY produk_id) r ON r.produk_id=p.id ORDER BY p.kode_produk ASC,p.id ASC");
$rows = [];
while ($row = $result->fetch_assoc()) $rows[] = $row;
echo json_encode(['success' => true, 'data' => $rows]);
