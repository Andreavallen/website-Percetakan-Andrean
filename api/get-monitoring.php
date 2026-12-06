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

function monitoringDate(?string $value): ?DateTimeImmutable
{
	if (!$value || substr($value, 0, 10) === '0000-00-00') {
		return null;
	}
	try {
		return new DateTimeImmutable($value);
	} catch (Throwable $error) {
		return null;
	}
}

$sql = "SELECT
	p.id,
	p.no_pesanan,
	p.status,
	p.tanggal_jatuh_tempo,
	p.payment_deadline,
	p.updated_at AS payment_started_at,
	p.total_harga,
	c.nama_pemilik,
	c.no_telepon AS telepon,
	MIN(CASE WHEN b.status IN ('pending', 'konfirmasi', 'selesai') THEN b.tanggal_pembayaran END) AS pembayaran_pertama,
	MAX(CASE WHEN b.status IN ('pending', 'konfirmasi', 'selesai') THEN b.tanggal_pembayaran END) AS pembayaran_terakhir,
	COALESCE(SUM(CASE WHEN b.status IN ('pending', 'konfirmasi', 'selesai') THEN 1 ELSE 0 END), 0) AS jumlah_transaksi_pembayaran,
	COALESCE(SUM(CASE WHEN b.status IN ('konfirmasi', 'selesai') THEN b.jumlah_bayar ELSE 0 END), 0) AS terbayar
FROM pesanan p
JOIN pelanggan c ON c.id = p.pelanggan_id
LEFT JOIN pembayaran b ON b.pesanan_id = p.id
GROUP BY p.id
ORDER BY p.id DESC";
$result = $conn->query($sql);
if (!$result) {
	http_response_code(500);
	echo json_encode(['success' => false, 'message' => 'Data monitoring gagal dimuat.', 'error' => $conn->error]);
	exit;
}
$rows = [];
while ($row = $result->fetch_assoc()) {
	$row['sisa'] = max(0, (float)$row['total_harga'] - (float)$row['terbayar']);
	$paymentDeadline = monitoringDate($row['payment_deadline']);
	$paymentStarted = monitoringDate($row['payment_started_at']);
	$firstPayment = monitoringDate($row['pembayaran_pertama']);
	$hasPaymentTransaction = (int)$row['jumlah_transaksi_pembayaran'] > 0;
	$row['status_pembayaran'] = null;
	$row['hari_terlambat_bayar'] = 0;
	$now = new DateTimeImmutable('now');
	$deadline = monitoringDate($row['tanggal_jatuh_tempo']);
	$hasOutstandingBalance = $row['sisa'] > 0;

	if ($row['status'] === 'batal') {
		$row['status_pembayaran'] = 'Menunggak';
	} elseif ($paymentDeadline) {
		$reference = $firstPayment ?: ($hasOutstandingBalance ? $now : null);
		if ($reference) {
			$startTimestamp = $paymentStarted?->getTimestamp() ?? ($paymentDeadline->getTimestamp() - 2 * 3600);
			$midpoint = $startTimestamp + (int)floor(($paymentDeadline->getTimestamp() - $startTimestamp) / 2);
			if ($reference->getTimestamp() <= $midpoint) {
				$row['status_pembayaran'] = 'Sangat Tepat Waktu';
			} elseif ($reference <= $paymentDeadline) {
				$row['status_pembayaran'] = 'Tepat Waktu';
			} else {
				$lateDays = (int)ceil(($reference->getTimestamp() - $paymentDeadline->getTimestamp()) / 86400);
				$row['hari_terlambat_bayar'] = max(0, $lateDays);
				$row['status_pembayaran'] = $lateDays <= 7 ? 'Terlewat' : 'Menunggak';
			}
		}
	}
	if (!$row['status_pembayaran'] && $firstPayment && $deadline) {
		$productionMidpoint = $deadline->modify('-7 days');
		if ($firstPayment <= $productionMidpoint) {
			$row['status_pembayaran'] = 'Sangat Tepat Waktu';
		} elseif ($firstPayment <= $deadline) {
			$row['status_pembayaran'] = 'Tepat Waktu';
		} else {
			$lateDays = (int)ceil(($firstPayment->getTimestamp() - $deadline->getTimestamp()) / 86400);
			$row['hari_terlambat_bayar'] = max(0, $lateDays);
			$row['status_pembayaran'] = $lateDays <= 7 ? 'Terlewat' : 'Menunggak';
		}
	}
	if (!$row['status_pembayaran'] && $hasOutstandingBalance && $deadline && $now > $deadline) {
		$lateDays = (int)ceil(($now->getTimestamp() - $deadline->getTimestamp()) / 86400);
		$row['hari_terlambat_bayar'] = max(0, $lateDays);
		$row['status_pembayaran'] = $lateDays <= 7 ? 'Terlewat' : 'Menunggak';
	}
	if (!$row['status_pembayaran'] && ($firstPayment || $hasPaymentTransaction)) {
		$row['status_pembayaran'] = 'Tepat Waktu';
	}
	if (!$row['status_pembayaran'] && $hasOutstandingBalance) {
		$row['status_pembayaran'] = 'Tepat Waktu';
	}
	$row['selisih_hari'] = $deadline ? (int)$now->diff($deadline)->format('%r%a') : null;
	$row['risiko'] = $row['sisa'] > 0 && $row['selisih_hari'] !== null && $row['selisih_hari'] < 0 ? 'Terlambat' : 'Normal';
	$rows[] = $row;
}

echo json_encode(['success' => true, 'data' => $rows]);
