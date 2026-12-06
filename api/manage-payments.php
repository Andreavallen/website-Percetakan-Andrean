<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); echo json_encode(['success'=>false]); exit; }
$data=json_decode(file_get_contents('php://input'),true)?:[];$action=(string)($data['action']??'list');
if($action==='list'){$sql="SELECT b.id,b.pesanan_id,b.jumlah_bayar,b.metode_pembayaran,CASE WHEN p.status='batal' THEN 'batal' ELSE b.status END AS status,b.bank,b.nomor_referensi,b.tanggal_pembayaran,CASE WHEN b.tanggal_pembayaran='0000-00-00' OR b.created_at='0000-00-00 00:00:00' THEN 1 ELSE 0 END AS legacy_data,p.no_pesanan,p.tanggal_pesan,p.created_at,p.id AS order_sort_id,p.status AS order_status,p.total_harga,p.tanggal_jatuh_tempo,p.payment_deadline,p.updated_at AS payment_started_at,c.nama_pemilik,c.no_telepon AS telepon FROM pembayaran b JOIN pesanan p ON p.id=b.pesanan_id JOIN pelanggan c ON c.id=p.pelanggan_id
UNION ALL
SELECT NULL AS id,p.id AS pesanan_id,0 AS jumlah_bayar,p.payment_method AS metode_pembayaran,'pending' AS status,p.payment_bank AS bank,'' AS nomor_referensi,NULL AS tanggal_pembayaran,0 AS legacy_data,p.no_pesanan,p.tanggal_pesan,p.created_at,p.id AS order_sort_id,p.status AS order_status,p.total_harga,p.tanggal_jatuh_tempo,p.payment_deadline,p.updated_at AS payment_started_at,c.nama_pemilik,c.no_telepon AS telepon FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE p.status<>'batal' AND NOT EXISTS (SELECT 1 FROM pembayaran b0 WHERE b0.pesanan_id=p.id) AND (p.payment_deadline IS NULL OR p.payment_deadline>NOW())
UNION ALL
SELECT NULL AS id,p.id AS pesanan_id,0 AS jumlah_bayar,p.payment_method AS metode_pembayaran,CASE WHEN DATEDIFF(NOW(),p.payment_deadline)>7 THEN 'menunggak' ELSE 'terlewat' END AS status,p.payment_bank AS bank,'' AS nomor_referensi,NULL AS tanggal_pembayaran,0 AS legacy_data,p.no_pesanan,p.tanggal_pesan,p.created_at,p.id AS order_sort_id,p.status AS order_status,p.total_harga,p.tanggal_jatuh_tempo,p.payment_deadline,p.updated_at AS payment_started_at,c.nama_pemilik,c.no_telepon AS telepon FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE p.status<>'batal' AND COALESCE((SELECT SUM(b2.jumlah_bayar) FROM pembayaran b2 WHERE b2.pesanan_id=p.id AND b2.status IN ('konfirmasi','selesai')),0)<p.total_harga AND p.payment_deadline IS NOT NULL AND p.payment_deadline<=NOW()
UNION ALL
SELECT NULL AS id,p.id AS pesanan_id,0 AS jumlah_bayar,p.payment_method AS metode_pembayaran,'batal' AS status,p.payment_bank AS bank,'' AS nomor_referensi,NULL AS tanggal_pembayaran,0 AS legacy_data,p.no_pesanan,p.tanggal_pesan,p.created_at,p.id AS order_sort_id,p.status AS order_status,p.total_harga,p.tanggal_jatuh_tempo,p.payment_deadline,p.updated_at AS payment_started_at,c.nama_pemilik,c.no_telepon AS telepon FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id WHERE p.status='batal' AND NOT EXISTS (SELECT 1 FROM pembayaran b3 WHERE b3.pesanan_id=p.id)
ORDER BY order_sort_id DESC, tanggal_pembayaran DESC, id DESC";$result=$conn->query($sql);$rows=[];while($row=$result->fetch_assoc())$rows[]=$row;echo json_encode(['success'=>true,'data'=>$rows]);exit;}
if($action==='create'){$order=(int)($data['pesanan_id']??0);$amount=max(0,(float)($data['jumlah_bayar']??0));$method=(string)($data['metode_pembayaran']??'transfer');$status=(string)($data['status']??'selesai');$bank=trim((string)($data['bank']??''));$reference=trim((string)($data['nomor_referensi']??''));if($order<1||$amount<=0){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Pesanan dan jumlah pembayaran wajib valid.']);exit;}$stmt=$conn->prepare('INSERT INTO pembayaran (pesanan_id,user_id,jumlah_bayar,metode_pembayaran,status,bank,nomor_referensi) VALUES (?,?,?,?,?,?,?)');$user=(int)$_SESSION['user_id'];$stmt->bind_param('iidssss',$order,$user,$amount,$method,$status,$bank,$reference);$stmt->execute();record_activity($conn,$user,(string)($_SESSION['nama_lengkap']??'Admin'),'Mencatat pembayaran pesanan #'.$order,'Pembayaran');echo json_encode(['success'=>true,'message'=>'Pembayaran tersimpan.']);exit;}
if ($action === 'verify-customer-payment') {
	$id = (int)($data['payment_id'] ?? 0);
	if ($id < 1) {
		http_response_code(422);
		echo json_encode(['success' => false, 'message' => 'ID pembayaran tidak valid.']);
		exit;
	}

	$conn->begin_transaction();
	try {
		$stmt = $conn->prepare('SELECT b.id,b.pesanan_id,b.status,b.midtrans_order_id,b.jumlah_bayar,p.no_pesanan,c.user_id FROM pembayaran b JOIN pesanan p ON p.id=b.pesanan_id JOIN pelanggan c ON c.id=p.pelanggan_id WHERE b.id=? LIMIT 1 FOR UPDATE');
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$payment = $stmt->get_result()->fetch_assoc();

		if (!$payment || $payment['status'] !== 'pending') {
			$conn->rollback();
			http_response_code(409);
			echo json_encode(['success' => false, 'message' => 'Pembayaran tidak ditemukan atau sudah diproses.']);
			exit;
		}
		if (!empty($payment['midtrans_order_id'])) {
			$conn->rollback();
			http_response_code(409);
			echo json_encode(['success' => false, 'message' => 'Pembayaran ini diperbarui otomatis oleh Midtrans.']);
			exit;
		}

		$update = $conn->prepare("UPDATE pembayaran SET status='selesai',tanggal_pembayaran=CURDATE() WHERE id=? AND status='pending'");
		$update->bind_param('i', $id);
		$update->execute();
		if ($update->affected_rows !== 1) {
			$conn->rollback();
			http_response_code(409);
			echo json_encode(['success' => false, 'message' => 'Status pembayaran berubah. Muat ulang daftar lalu coba lagi.']);
			exit;
		}

		$customerId = (int)($payment['user_id'] ?? 0);
		if ($customerId > 0) {
			$title = 'Pembayaran berhasil diverifikasi';
			$amount = 'Rp ' . number_format((float)$payment['jumlah_bayar'], 0, ',', '.');
			$message = 'Pembayaran ' . $amount . ' untuk pesanan ' . $payment['no_pesanan'] . ' telah berhasil diverifikasi oleh admin.';
			$notification = $conn->prepare('INSERT INTO notifications (user_id,order_id,type,title,message) VALUES (?,?,\'payment_verified\',?,?)');
			$notification->bind_param('iiss', $customerId, $payment['pesanan_id'], $title, $message);
			$notification->execute();
		}

		$user = (int)$_SESSION['user_id'];
		record_activity($conn, $user, (string)($_SESSION['nama_lengkap'] ?? 'Admin'), 'Memverifikasi pembayaran #' . $id . ' untuk pesanan #' . $payment['pesanan_id'], 'Pembayaran');
		$conn->commit();
		echo json_encode(['success' => true, 'message' => 'Pembayaran berhasil diverifikasi.']);
	} catch (Throwable $error) {
		$conn->rollback();
		http_response_code(500);
		echo json_encode(['success' => false, 'message' => 'Verifikasi pembayaran gagal diproses.']);
	}
	exit;
}
if($action==='status'){$id=(int)($data['id']??0);$status=(string)($data['status']??'pending');$stmt=$conn->prepare('UPDATE pembayaran SET status=? WHERE id=?');$stmt->bind_param('si',$status,$id);$stmt->execute();record_activity($conn,(int)$_SESSION['user_id'],(string)($_SESSION['nama_lengkap']??'Admin'),'Mengubah status pembayaran #'.$id.' menjadi '.$status,'Pembayaran');echo json_encode(['success'=>true]);exit;}
http_response_code(400);echo json_encode(['success'=>false,'message'=>'Aksi tidak dikenal.']);
