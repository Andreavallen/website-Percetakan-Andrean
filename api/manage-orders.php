<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses admin diperlukan.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$action = (string)($data['action'] ?? 'list');

if ($action === 'list') {
    $sql = "SELECT p.id,p.no_pesanan,p.status,p.tanggal_pesan,p.created_at,COALESCE(DATE(p.payment_deadline),p.tanggal_jatuh_tempo) AS tanggal_jatuh_tempo,p.payment_deadline,p.total_harga,p.catatan,p.teks_desain,p.desain_file,p.desain_nama_asli,p.desain_tipe,c.id AS pelanggan_id,c.nama_pemilik,c.email,c.no_telepon,c.alamat,SUM(d.jumlah) AS jumlah,GROUP_CONCAT(pr.nama_produk SEPARATOR '<br>') AS produk,GROUP_CONCAT(DISTINCT NULLIF(d.ukuran, '') SEPARATOR ', ') AS ukuran_detail,GROUP_CONCAT(DISTINCT NULLIF(d.catatan, '') SEPARATOR '<br>') AS detail_catatan FROM pesanan p JOIN pelanggan c ON c.id=p.pelanggan_id LEFT JOIN detail_pesanan d ON d.pesanan_id=p.id LEFT JOIN produk pr ON pr.id=d.produk_id GROUP BY p.id ORDER BY p.id DESC";
    $result = $conn->query($sql);
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'configure-payment') {
    $orderId = (int)($data['order_id'] ?? 0);
    $deadline = trim((string)($data['payment_deadline'] ?? ''));
    if ($orderId < 1 || $deadline === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Pesanan dan waktu pembayaran wajib diisi.']);
        exit;
    }
    $stmt = $conn->prepare("UPDATE pesanan SET payment_deadline=?, payment_method=NULL, payment_bank=NULL WHERE id=? AND status <> 'batal'");
    $stmt->bind_param('si', $deadline, $orderId);
    $stmt->execute();
    if ($stmt->affected_rows < 1) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Konfigurasi waktu pembayaran gagal disimpan.']);
        exit;
    }
    record_activity($conn, (int)$_SESSION['user_id'], (string)($_SESSION['nama_lengkap'] ?? 'Admin'), 'Mengatur waktu pembayaran pesanan #' . $orderId, 'Pembayaran');
    echo json_encode(['success' => true, 'message' => 'Waktu pembayaran berhasil disimpan.']);
    exit;
}

if ($action === 'status') {
    $id = (int)($data['id'] ?? 0);
    $status = (string)($data['status'] ?? '');
    $deadline = trim((string)($data['tanggal_jatuh_tempo'] ?? ''));
    $allowed = ['antrian', 'printing', 'finishing', 'ready', 'dikirim', 'selesai', 'batal'];
    if (!in_array($status, $allowed, true) || ($deadline !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline))) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Status atau tanggal deadline tidak valid.']);
        exit;
    }
    $stmt = $conn->prepare("UPDATE pesanan SET status=?, tanggal_jatuh_tempo=NULLIF(?, '') WHERE id=?");
    $stmt->bind_param('ssi', $status, $deadline, $id);
    $stmt->execute();
    record_activity($conn, (int)$_SESSION['user_id'], (string)($_SESSION['nama_lengkap'] ?? 'Admin'), 'Mengubah status/deadline pesanan #' . $id . ' menjadi ' . $status, 'Pesanan');
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'create') {
    $customer = (int)($data['pelanggan_id'] ?? 0);
    $product = (int)($data['produk_id'] ?? 0);
    $quantity = max(1, (int)($data['jumlah'] ?? 1));
    $date = trim((string)($data['tanggal_jatuh_tempo'] ?? ''));
    $notes = trim((string)($data['catatan'] ?? ''));
    $priceStmt = $conn->prepare('SELECT harga FROM produk WHERE id=?');
    $priceStmt->bind_param('i', $product);
    $priceStmt->execute();
    $price = (float)($priceStmt->get_result()->fetch_assoc()['harga'] ?? 0);
    if ($customer < 1 || $product < 1 || $price <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Pelanggan, produk, dan harga wajib valid.']);
        exit;
    }

    $temporaryNumber = 'TMP-' . bin2hex(random_bytes(16));
    $total = $price * $quantity;
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare('INSERT INTO pesanan (no_pesanan,pelanggan_id,tanggal_jatuh_tempo,total_harga,catatan,payment_deadline) VALUES (?,?,?,?,?,DATE_ADD(NOW(), INTERVAL 1 DAY))');
        $stmt->bind_param('sisds', $temporaryNumber, $customer, $date, $total, $notes);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $number = 'ORD-' . $orderId;
        $numberStmt = $conn->prepare('UPDATE pesanan SET no_pesanan=? WHERE id=?');
        $numberStmt->bind_param('si', $number, $orderId);
        $numberStmt->execute();

        $detail = $conn->prepare('INSERT INTO detail_pesanan (pesanan_id,produk_id,jumlah,harga_satuan,subtotal,catatan) VALUES (?,?,?,?,?,?)');
        $detail->bind_param('iiidds', $orderId, $product, $quantity, $price, $total, $notes);
        $detail->execute();
        $conn->commit();
        record_activity($conn, (int)$_SESSION['user_id'], (string)($_SESSION['nama_lengkap'] ?? 'Admin'), 'Membuat pesanan ' . $number, 'Pesanan');
        echo json_encode(['success' => true, 'message' => 'Pesanan dibuat.']);
    } catch (Throwable $error) {
        $conn->rollback();
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Pesanan gagal dibuat.']);
    }
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
