<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';
$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId < 1 || ($_SESSION['role'] ?? '') !== 'user') { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Silakan login sebagai pelanggan.']); exit; }
$data = json_decode(file_get_contents('php://input'), true) ?: [];
$action = (string)($data['action'] ?? $_GET['action'] ?? 'list');
if ($action === 'list') {
  $stmt = $conn->prepare("SELECT b.id,b.jumlah_bayar,b.metode_pembayaran,CASE WHEN p.status='batal' THEN 'batal' ELSE b.status END AS status,b.bank,b.nomor_referensi,b.tanggal_pembayaran,p.no_pesanan,p.status AS order_status,p.total_harga FROM pembayaran b JOIN pesanan p ON p.id=b.pesanan_id JOIN pelanggan c ON c.id=p.pelanggan_id WHERE c.user_id=? UNION ALL SELECT NULL AS id,0 AS jumlah_bayar,p.payment_method AS metode_pembayaran,'pending' AS status,p.payment_bank AS bank,'' AS nomor_referensi,NULL AS tanggal_pembayaran,p.no_pesanan,p.status AS order_status,p.total_harga FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE c.user_id=? AND p.status<>'batal' AND NOT EXISTS (SELECT 1 FROM pembayaran b0 WHERE b0.pesanan_id=p.id) AND (p.payment_deadline IS NULL OR p.payment_deadline>NOW()) UNION ALL SELECT NULL AS id,0 AS jumlah_bayar,p.payment_method AS metode_pembayaran,CASE WHEN p.status='batal' THEN 'batal' WHEN DATEDIFF(NOW(),p.payment_deadline)>7 THEN 'menunggak' ELSE 'terlewat' END AS status,p.payment_bank AS bank,'' AS nomor_referensi,NULL AS tanggal_pembayaran,p.no_pesanan,p.status AS order_status,p.total_harga FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE c.user_id=? AND ((p.status='batal' AND NOT EXISTS (SELECT 1 FROM pembayaran b3 WHERE b3.pesanan_id=p.id)) OR (p.status<>'batal' AND COALESCE((SELECT SUM(b4.jumlah_bayar) FROM pembayaran b4 WHERE b4.pesanan_id=p.id AND b4.status IN ('konfirmasi','selesai')),0)<p.total_harga AND p.payment_deadline IS NOT NULL AND p.payment_deadline<NOW())) ORDER BY tanggal_pembayaran DESC, id DESC");
  $stmt->bind_param('iii', $userId, $userId, $userId); $stmt->execute(); $rows=[]; $result=$stmt->get_result(); while($row=$result->fetch_assoc()) $rows[]=$row;
  echo json_encode(['success'=>true,'data'=>$rows]); exit;
}
if ($action === 'create') {
  $orderNo=trim((string)($data['no_pesanan']??'')); $amount=max(0,(float)($data['jumlah_bayar']??0)); $method=(string)($data['metode_pembayaran']??'transfer'); $bank=trim((string)($data['bank']??'')); $reference=trim((string)($data['nomor_referensi']??''));
  if($orderNo===''||$amount<=0){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Pesanan dan jumlah pembayaran wajib diisi.']);exit;}
  if(!in_array($method,['transfer','cash','ewallet'],true)){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Metode pembayaran tidak tersedia.']);exit;}
    $stmt=$conn->prepare("SELECT p.id,p.status,p.total_harga,p.payment_method,p.payment_bank,p.payment_deadline,COALESCE((SELECT SUM(b.jumlah_bayar) FROM pembayaran b WHERE b.pesanan_id=p.id AND b.status IN ('konfirmasi','selesai')),0) AS terbayar FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE p.no_pesanan=? AND c.user_id=? LIMIT 1");$stmt->bind_param('si',$orderNo,$userId);$stmt->execute();$order=$stmt->get_result()->fetch_assoc();
  if(!$order){http_response_code(404);echo json_encode(['success'=>false,'message'=>'Pesanan tidak ditemukan.']);exit;}
    if (!empty($order['payment_method'])) $method=(string)$order['payment_method'];
    if (!empty($order['payment_bank'])) $bank=(string)$order['payment_bank'];
  $remaining=max(0,(float)$order['total_harga']-(float)$order['terbayar']);
  if(in_array($order['status'],['selesai','batal'],true)||$remaining<=0){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Pesanan ini sudah lunas atau tidak dapat dibayar.']);exit;}
  if($amount>$remaining){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Jumlah pembayaran melebihi sisa tagihan.']);exit;}
  $insert=$conn->prepare("INSERT INTO pembayaran (pesanan_id,user_id,jumlah_bayar,metode_pembayaran,status,bank,nomor_referensi) VALUES (?,?,?,?,'pending',?,?)");$insert->bind_param('iidsss',$order['id'],$userId,$amount,$method,$bank,$reference);$insert->execute();record_activity($conn,$userId,(string)($_SESSION['nama_lengkap']??'Pelanggan'),'Mencatat pembayaran pesanan '.$orderNo,'Pembayaran');echo json_encode(['success'=>true,'message'=>'Pembayaran dikirim untuk konfirmasi.']);exit;
}
http_response_code(400); echo json_encode(['success'=>false,'message'=>'Aksi tidak dikenal.']);
