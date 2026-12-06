<?php
session_start();
if (!in_array($_SESSION['role'] ?? '', ['user', 'admin'], true)) {
  header('Location: login.php');
  exit;
}
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profil - Portal Pelanggan</title>
  <link rel="stylesheet" href="assets/app.css?v=20260909-12">
  <style>
    .profile-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:18px}.profile-form label{display:grid;gap:6px;color:var(--muted);font-size:12px;font-weight:700}.profile-form input,.profile-form textarea{width:100%;padding:11px;border:1px solid var(--line);border-radius:9px;font:inherit;color:var(--ink)}.profile-form textarea{min-height:90px;resize:vertical}.profile-form .full{grid-column:1/-1}.profile-form button{grid-column:1/-1;width:max-content;padding:11px 16px;border:0;border-radius:9px;background:var(--navy);color:#fff;cursor:pointer}.profile-message{grid-column:1/-1;min-height:20px;color:var(--muted)}@media(max-width:650px){.profile-form{grid-template-columns:1fr}.profile-form .full{grid-column:auto}.profile-form button{width:100%}}
  </style>
</head>
<body>
  <div class="portal">
    <aside class="sidebar"><div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div><nav class="nav"><a href="customer-dashboard.php">Dashboard</a><a href="customer-services.php">Layanan</a><a href="customer-orders.php">Pesanan Saya</a><a href="customer-payments.php">Pembayaran</a><a href="customer-payment-history.php">Riwayat Pembayaran</a><a class="active" href="profile.php">Profil</a></nav></aside>
    <main class="main">
      <?php include __DIR__ . '/customer-header.php'; ?>
      <section class="content"><div class="panel"><p class="eyebrow">Akun pelanggan</p><h2>Profil Saya</h2><form id="profileForm" class="profile-form"><label>Username<input name="username" required></label><label>Email<input name="email" type="email" required></label><label>Nama lengkap<input name="nama_lengkap" required></label><label>No. telepon<input name="no_telepon"></label><label>Nama perusahaan<input name="nama_perusahaan"></label><label>Kode pos<input name="kode_pos"></label><label>Kota<input name="kota"></label><label>Provinsi<input name="provinsi"></label><label class="full">Alamat<textarea name="alamat"></textarea></label><label>Password baru <span>(kosongkan jika tidak diubah)</span><input name="password" type="password" minlength="8"></label><span class="profile-message" id="message"></span><button type="submit">Simpan perubahan</button></form></div></section>
    </main>
  </div>
  <script>
    const form = document.getElementById('profileForm');
    const message = document.getElementById('message');
    const isAdmin = <?= json_encode(($_SESSION['role'] ?? '') === 'admin') ?>;
    if (isAdmin) {
      document.body.classList.add('admin-dashboard');
      document.querySelector('.portal').classList.replace('portal', 'app');
      ['nama_perusahaan', 'kode_pos', 'kota', 'provinsi', 'alamat'].forEach(field => form.elements[field]?.closest('label')?.remove());
      document.querySelector('.eyebrow').textContent = 'Akun admin';
      document.querySelector('.content h2').textContent = 'Profil Admin';
      document.querySelector('.sidebar').innerHTML = '<div class="brand"><small>Admin Dashboard</small><strong>Percetakan Andrean</strong></div><nav class="nav"><a href="admin.php">Dashboard</a><a href="customers.php">Pelanggan</a><a href="services.php">Layanan Cetak</a><a href="orders.php">Pesanan</a><a href="payments.php">Pembayaran</a><a href="monitoring.php">Monitoring Jatuh Tempo</a><a href="prediction.php">Analisis Prediksi</a><a href="activity.php">Laporan</a><a href="history.php">Histori</a><a class="active" href="profile.php">Profil</a></nav><div class="sidebar-footer">v1.0 - © 2026 Percetakan Andrean</div>';
    }
    const fields = ['username','email','nama_lengkap','no_telepon','nama_perusahaan','kode_pos','kota','provinsi','alamat'];
    fetch('../api/customer-profile.php?action=get').then(response => response.json()).then(result => {
      if (!result.success) throw new Error(result.message);
      const data = result.data;
      fields.forEach(field => { if (form.elements[field]) form.elements[field].value = data[field] || data[`user_${field}`] || data[`customer_${field}`] || ''; });
    }).catch(error => { message.textContent = error.message || 'Profil gagal dimuat.'; });
    const newPasswordLabel = form.elements.password.closest('label');
    const oldPasswordLabel = document.createElement('label');
    oldPasswordLabel.innerHTML = 'Password lama<input name="password_lama" type="password" autocomplete="current-password">';
    newPasswordLabel.parentElement.insertBefore(oldPasswordLabel, newPasswordLabel);
    [form.elements.password_lama, form.elements.password].forEach(passwordInput => {
      const passwordField = document.createElement('span');
      passwordField.className = 'password-field';
      const passwordToggle = document.createElement('button');
      passwordToggle.type = 'button';
      passwordToggle.className = 'password-toggle';
      passwordToggle.setAttribute('aria-label', 'Tampilkan password');
      passwordToggle.textContent = '\u{1F441}';
      passwordInput.parentElement.insertBefore(passwordField, passwordInput);
      passwordField.append(passwordInput, passwordToggle);
      passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
      });
    });
    form.onsubmit = async event => {
      event.preventDefault();
      message.textContent = 'Menyimpan...';
      const result = await (await fetch('../api/customer-profile.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'update', ...Object.fromEntries(new FormData(form))})})).json();
      message.textContent = result.message || '';
      if (result.success) form.elements.password.value = '';
    };
  </script>
</body>
</html>
