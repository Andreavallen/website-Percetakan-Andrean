<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/activity.php';

$loggedOutName = trim((string)($_SESSION['nama_lengkap'] ?? 'Pengguna')) ?: 'Pengguna';
if (!empty($_SESSION['user_id'])) {
	record_activity($conn, (int)$_SESSION['user_id'], (string)($_SESSION['nama_lengkap'] ?? 'Pengguna'), 'Logout dari sistem', 'Akun');
}

session_destroy();
?><!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="refresh" content="4;url=../public/login.php">
	<title>Sampai Jumpa - Percetakan Andrean</title>
	<style>
		:root { color-scheme: light; font-family: "DM Sans", "Segoe UI", sans-serif; background: #eef4fb; color: #172a46; }
		* { box-sizing: border-box; }
		body { min-height: 100vh; margin: 0; display: grid; place-items: center; overflow: hidden; background: radial-gradient(circle at 12% 10%, #dbeafe 0, transparent 32%), linear-gradient(135deg, #f8fbff 0%, #eaf1f9 100%); }
		.logout-page { position: relative; width: min(92vw, 470px); padding: 42px 34px 36px; border: 1px solid rgba(255,255,255,.9); border-radius: 24px; background: rgba(255,255,255,.88); box-shadow: 0 24px 70px rgba(30,64,110,.16); text-align: center; animation: appear .45s ease-out both; }
		.logout-page::before { content: ""; position: absolute; left: 50%; top: -66px; width: 150px; height: 150px; transform: translateX(-50%); border-radius: 50%; background: #dceaff; opacity: .7; z-index: -1; }
		.logout-icon { display: grid; place-items: center; width: 76px; height: 76px; margin: 0 auto 22px; border-radius: 24px; background: linear-gradient(145deg, #2563eb, #173c86); color: #fff; font-size: 34px; box-shadow: 0 14px 24px rgba(37,99,235,.25); }
		.logout-page small { color: #6380a6; font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
		h1 { margin: 9px 0 10px; color: #172a46; font-size: 28px; letter-spacing: -.02em; }
		p { margin: 0 auto; max-width: 330px; color: #71839d; font-size: 14px; line-height: 1.6; }
		.logout-progress { height: 5px; margin: 28px 0 22px; overflow: hidden; border-radius: 99px; background: #e5edf7; }
		.logout-progress span { display: block; width: 100%; height: 100%; transform-origin: left; border-radius: inherit; background: linear-gradient(90deg, #2563eb, #60a5fa); animation: progress 4s linear both; }
		.login-link { display: inline-flex; justify-content: center; align-items: center; min-width: 150px; padding: 11px 18px; border-radius: 10px; background: #173c86; color: #fff; font-size: 12px; font-weight: 800; text-decoration: none; transition: transform .2s ease, background .2s ease; }
		.login-link:hover { transform: translateY(-2px); background: #2563eb; }
		@keyframes appear { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
		@keyframes progress { from { transform: scaleX(0); } to { transform: scaleX(1); } }
		@media (max-width: 480px) { .logout-page { padding: 34px 24px 28px; } h1 { font-size: 24px; } }
	</style>
</head>
<body>
	<main class="logout-page">
		<div class="logout-icon" aria-hidden="true">&#10003;</div>
		<small>Sesi Berakhir</small>
		<h1>Sampai jumpa, <?= htmlspecialchars($loggedOutName, ENT_QUOTES, 'UTF-8') ?></h1>
		<p>Anda telah keluar dengan aman dari Portal Percetakan Andrean.</p>
		<div class="logout-progress" aria-hidden="true"><span></span></div>
		<a class="login-link" href="../public/login.php">Masuk kembali</a>
	</main>
</body>
</html>
