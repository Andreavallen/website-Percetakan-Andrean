<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); echo json_encode(['success'=>false]); exit; }
$customers=[];$result=$conn->query("SELECT id,nama_pemilik FROM pelanggan WHERE status='aktif' ORDER BY nama_pemilik");while($row=$result->fetch_assoc())$customers[]=$row;
$products=[];$result=$conn->query("SELECT id,nama_produk,harga FROM produk WHERE status_stok='masih' ORDER BY nama_produk");while($row=$result->fetch_assoc())$products[]=$row;
echo json_encode(['success'=>true,'customers'=>$customers,'products'=>$products]);
