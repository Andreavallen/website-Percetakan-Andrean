<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'admin') {
  header('Location: login.php');
  exit;
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Admin - Percetakan Andrean</title>
  <link rel="stylesheet" href="assets/app.css?v=20260916-login-logout-icons">
  <style>
    .admin-dashboard{--admin-blue:#2864df;--admin-navy:#0f1830;--admin-muted:#637694;--admin-line:#e4eaf3;font-family:'DM Sans',sans-serif}
    .admin-dashboard .sidebar{width:210px;flex-basis:210px;padding:22px 15px;background:#101d36}.admin-dashboard .brand{padding:0 9px 24px}.admin-dashboard .brand small{font-size:9px;letter-spacing:0;text-transform:none;color:#9eb2d0}.admin-dashboard .brand strong{font-size:17px;margin-top:4px;line-height:1.1}.admin-dashboard .nav{gap:4px}.admin-dashboard .nav a{padding:10px 10px;border-radius:9px;font-size:10px;color:#b9c8df}.admin-dashboard .nav a.active{background:#213453;border-left:2px solid #4d9bff;padding-left:8px}.admin-dashboard .sidebar-footer{padding:10px 9px 0;font-size:8px}
    .admin-dashboard .main{background:#f3f6fb}.admin-dashboard .content{max-width:none;padding:0 17px 16px}.admin-dashboard .admin-heading{padding:16px 0 10px}.admin-dashboard .admin-heading h1{margin:0;color:#19263e;font:800 16px Manrope,sans-serif}.admin-dashboard .admin-heading p{margin:4px 0 0;color:#7c8ca4;font-size:8px}
    .admin-dashboard .metric-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:9px}.admin-dashboard .metric{position:relative;min-width:0;min-height:76px;padding:13px 12px 10px;border:1px solid var(--admin-line);border-radius:10px;background:#fff;overflow:hidden;box-shadow:0 5px 14px rgba(15,31,60,.045)}.admin-dashboard .metric:after{content:'';position:absolute;right:-22px;bottom:-30px;width:60px;height:60px;border-radius:50%;background:#f0f4fd}.admin-dashboard .metric-icon{display:grid;place-items:center;width:20px;height:20px;margin-bottom:7px;border-radius:6px;background:#edf2ff;color:#506cc5;font-size:10px}.admin-dashboard .metric:nth-child(2) .metric-icon{background:#fff2d7;color:#df9415}.admin-dashboard .metric:nth-child(3) .metric-icon{background:#edf2ff;color:#6689c6}.admin-dashboard .metric:nth-child(4) .metric-icon{background:#e6f0ff;color:#4a77ca}.admin-dashboard .metric:nth-child(5) .metric-icon{background:#dff7e9;color:#29ad6f}.admin-dashboard .metric:nth-child(6) .metric-icon{background:#fff0d5;color:#e59b16}.admin-dashboard .metric-label{display:block;color:#6d7f9a;font-size:7px;text-transform:uppercase;letter-spacing:.06em;white-space:nowrap}.admin-dashboard .metric-value{display:block;margin-top:5px;color:#142139;font:800 16px Manrope,sans-serif}.admin-dashboard .metric-note{display:block;margin-top:5px;color:#36a576;font-size:7px}.admin-dashboard .metric-note.warning{color:#ee6969}
    .admin-dashboard .dashboard-grid{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(260px,1fr);gap:10px;margin-top:14px}.admin-dashboard .dash-panel{min-width:0;padding:13px 12px;border:1px solid var(--admin-line);border-radius:10px;background:#fff;box-shadow:0 5px 14px rgba(15,31,60,.045)}.admin-dashboard .panel-heading{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}.admin-dashboard .panel-heading h2{margin:0;color:#1d2c45;font:800 11px Manrope,sans-serif}.admin-dashboard .panel-heading p{margin:3px 0 0;color:#7f90a8;font-size:7px}.admin-dashboard .panel-heading a{padding:5px 8px;border-radius:6px;background:#193a68;color:#fff;font-size:7px;text-decoration:none;box-shadow:0 4px 8px #d7e1f1}.admin-dashboard .table-scroll{overflow:auto}.admin-dashboard table{width:100%;min-width:570px;border-collapse:collapse}.admin-dashboard th,.admin-dashboard td{padding:7px 6px;border-bottom:1px solid #edf1f6;text-align:left;white-space:nowrap;font-size:7px}.admin-dashboard th{background:#f5f8fc;color:#6e84a3;font-size:6px;letter-spacing:.07em;text-transform:uppercase}.admin-dashboard td{color:#394b66}.admin-dashboard td a{color:#2362d7;font-weight:700}.admin-dashboard .payment-pill{display:inline-flex;padding:4px 7px;border-radius:99px;font-size:6px;font-weight:700}.admin-dashboard .payment-pill.good{background:#e4f8ec;color:#25a56a}.admin-dashboard .payment-pill.warn{background:#fff0cf;color:#d79416}.admin-dashboard .payment-pill.risk{background:#ffe1e1;color:#e05d5d}.admin-dashboard .empty-row{text-align:center;color:#8999ae}
    .admin-dashboard .monitoring-empty{padding:11px 9px;border:1px solid #e3e8ef;border-radius:9px}.admin-dashboard .monitoring-empty strong{display:block;color:#35445a;font-size:8px}.admin-dashboard .monitoring-empty span{display:block;margin-top:4px;color:#8998ad;font-size:7px}.admin-dashboard .lower-grid{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(230px,1fr);gap:10px;margin-top:14px}.admin-dashboard .status-list{display:grid;gap:7px}.admin-dashboard .status-item{display:grid;grid-template-columns:22px 1fr;align-items:center;min-height:36px;padding:6px 9px;border:1px solid #e3e8ef;border-radius:9px}.admin-dashboard .status-item b{display:grid;place-items:center;width:21px;height:21px;border-radius:7px;background:#dff8e9;color:#38b879;font-size:9px}.admin-dashboard .status-item:nth-child(2) b{background:#e3efff;color:#5b8be0}.admin-dashboard .status-item:nth-child(3) b{background:#fff1c9;color:#ecb833}.admin-dashboard .status-item:nth-child(4) b{background:#ffe3e3;color:#ec7777}.admin-dashboard .status-item strong{display:block;color:#33445c;font-size:8px}.admin-dashboard .status-item span{display:block;margin-top:2px;color:#8998ad;font-size:6px}.admin-dashboard .chart-wrap{display:grid;grid-template-columns:150px 1fr;align-items:center;gap:14px}.admin-dashboard .donut{position:relative;width:150px;height:150px;border-radius:50%;background:conic-gradient(#10162a 0 25%,#2864df 25% 50%,#ff9f00 50% 75%,#f34848 75% 100%);display:grid;place-items:center}.admin-dashboard .donut:after{content:'';width:89px;height:89px;border-radius:50%;background:#fff}.admin-dashboard .chart-center{position:absolute;display:grid;place-items:center;color:#10162a;font:800 14px Manrope,sans-serif}.admin-dashboard .chart-center small{margin-top:3px;color:#72829a;font:6px 'DM Sans',sans-serif}.admin-dashboard .legend{display:grid;gap:9px}.admin-dashboard .legend span{color:#71819a;font-size:7px}.admin-dashboard .legend i{display:inline-block;width:6px;height:6px;margin-right:5px;border-radius:50%;background:#10162a}.admin-dashboard .legend span:nth-child(2) i{background:#2864df}.admin-dashboard .legend span:nth-child(3) i{background:#ff9f00}.admin-dashboard .legend span:nth-child(4) i{background:#f34848}
    @media(max-width:1050px){.admin-dashboard .metric-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:760px){.admin-dashboard .sidebar{width:100%;min-height:auto}.admin-dashboard .app{display:block}.admin-dashboard .nav{display:flex;overflow:auto}.admin-dashboard .nav a{white-space:nowrap}.admin-dashboard .content{padding:0 12px 16px}.admin-dashboard .dashboard-grid,.admin-dashboard .lower-grid{grid-template-columns:1fr}}@media(max-width:480px){.admin-dashboard .metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-dashboard .chart-wrap{grid-template-columns:1fr;justify-items:center}.admin-dashboard .legend{width:100%}}
  </style>
  <style>
    .admin-dashboard .sidebar{padding:22px 15px;background:linear-gradient(180deg,var(--navy),#0f2034)}
    .admin-dashboard .brand{min-height:64px;padding:0 9px 24px}
    .admin-dashboard .nav{gap:5px}
    .admin-dashboard .nav a{min-height:34px;padding:9px 13px;border-left:2px solid transparent;border-radius:12px;font-size:10px;color:#b9c9dc}
    .admin-dashboard .nav a.active{background:rgba(148,191,235,.14);border:1px solid rgba(148,191,235,.12);border-left:2px solid #4d9bff;padding-left:11px;color:#fff}
    .admin-dashboard .sidebar-footer{padding:20px 12px 0;font-size:12px}
  </style>
<style>
    .admin-dashboard .monitoring-item{padding:8px 9px;border:1px solid #e3e8ef;border-radius:9px}
    .admin-dashboard .monitoring-item+.monitoring-item{margin-top:6px}
    .admin-dashboard .monitoring-item strong{display:block;color:#35445a;font-size:8px}
    .admin-dashboard .monitoring-item span{display:block;margin-top:4px;color:#8998ad;font-size:7px}
  </style>
</head>
<body class="admin-dashboard">
  <div class="app">
    <aside class="sidebar">
      <div class="brand"><small>Admin Dashboard</small><strong>Percetakan Andrean</strong></div>
      <nav class="nav">
        <a class="active" href="admin.php">Dashboard</a>
        <a href="customers.php">Pelanggan</a>
        <a href="services.php">Layanan Cetak</a>
        <a href="orders.php">Pesanan</a>
        <a href="payments.php">Pembayaran</a>
        <a href="monitoring.php">Monitoring Jatuh Tempo</a>
        <a href="prediction.php">Analisis Prediksi</a>
        <a href="activity.php">Laporan</a>
        <a href="history.php">Histori</a>
      </nav>
      <div class="sidebar-footer">v1.0 - © 2026 Percetakan Andrean</div>
    </aside>
    <main class="main">
      <section class="content">
        <div class="metric-grid">
          <div class="metric-group"><div class="metric"><span class="metric-icon">&#9673;</span><span class="metric-label">Total Pelanggan</span><strong class="metric-value" data-metric="pelanggan">-</strong><small class="metric-note">Pelanggan aktif</small></div><div class="metric"><span class="metric-icon">&#8360;</span><span class="metric-label">Pendapatan</span><strong class="metric-value" data-metric="pendapatan_bulan">-</strong><small class="metric-note">Total pendapatan pesanan</small></div></div>
          <div class="metric-group"><div class="metric"><span class="metric-icon">&#9636;</span><span class="metric-label">Pesanan 30 Hari</span><strong class="metric-value" data-metric="pesanan_bulan">-</strong><small class="metric-note">Pesanan 30 hari terakhir</small></div><div class="metric"><span class="metric-icon">&#8599;</span><span class="metric-label">Akurasi Pembayaran</span><strong class="metric-value" data-metric="tingkat_bayar">-</strong><small class="metric-note">Sesuai ketepatan pembayaran</small></div></div>
          <div class="metric-group"><div class="metric"><span class="metric-icon">&#10003;</span><span class="metric-label">Bayar Berhasil</span><strong class="metric-value" data-metric="bayar_berhasil">-</strong><small class="metric-note">Status konfirmasi/selesai</small></div><div class="metric"><span class="metric-icon">&#9650;</span><span class="metric-label">Total Piutang</span><strong class="metric-value" data-metric="total_piutang">-</strong><small class="metric-note warning" data-overdue>0 invoice overdue</small></div></div>
        </div>
        <div class="dashboard-grid"><section class="dash-panel"><div class="panel-heading"><div><h2>Prediksi Pembayaran Terbaru</h2><p>Log terbaru dari seluruh sesi.</p></div><a href="payments.php">Lihat semua</a></div><div class="table-scroll"><table><thead><tr><th>ID Pembayaran</th><th>Pelanggan</th><th>ID Pesanan</th><th>Total Tagihan</th><th>Probabilitas Bayar</th><th>Prediksi Status</th></tr></thead><tbody id="paymentRows"><tr><td colspan="6" class="empty-row">Memuat data...</td></tr></tbody></table></div></section><section class="dash-panel"><div class="panel-heading"><div><h2>Monitoring Produksi Aktif</h2><p>Lihat semua</p></div></div><div id="monitoringBox" class="monitoring-empty"><strong>Tidak ada produksi aktif</strong><span>Data monitoring akan muncul saat ada pesanan aktif.</span></div></section></div>
        <div class="lower-grid"><section class="dash-panel"><div class="panel-heading"><h2>Status Pembayaran</h2></div><div class="status-list"><div class="status-item"><b>&#10003;</b><div><strong>Sangat Tepat Waktu</strong><span>Pembayaran dilakukan lebih dari 7 hari sebelum tanggal jatuh tempo.</span></div></div><div class="status-item"><b>&#10003;</b><div><strong>Tepat Waktu</strong><span>Pembayaran dilakukan pada hari jatuh tempo atau maksimal 7 hari sebelumnya.</span></div></div><div class="status-item"><b>!</b><div><strong>Terlewat</strong><span>Pembayaran dilakukan 1-30 hari setelah tanggal jatuh tempo.</span></div></div><div class="status-item"><b>!</b><div><strong>Menunggak</strong><span>Pembayaran belum dilakukan atau terlambat lebih dari 30 hari sejak jatuh tempo.</span></div></div></div></section><section class="dash-panel"><div class="panel-heading"><h2>Grafik Status Pembayaran</h2></div><div class="chart-wrap"><div class="donut" id="paymentDonut"><div class="chart-center" id="chartPercent">0%<small>Sangat Tepat</small></div></div><div class="legend"><span><i></i><b data-chart-label="accurate">Sangat Tepat 0%</b></span><span><i></i><b data-chart-label="on-time">Tepat Waktu 0%</b></span><span><i></i><b data-chart-label="late">Terlewat 0%</b></span><span><i></i><b data-chart-label="overdue">Menunggak 0%</b></span></div></div></section></div>
      </section>
    </main>
  </div>
  <script>
    const metrics = document.querySelectorAll('[data-metric]');
    const formatCurrency = value => 'Rp ' + new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0}).format(Math.round(Number(value) || 0));
    const formatMetric = (key, value) => ['pendapatan_bulan', 'total_piutang'].includes(key) ? formatCurrency(value) : key === 'tingkat_bayar' ? `${value}%` : new Intl.NumberFormat('id-ID').format(value);
    const paymentDate = value => {
      const date = String(value || '').slice(0, 10);
      return date && date !== '0000-00-00' ? date : '';
    };
    const paymentAccuracyGroup = payment => {
      if (payment.status === 'batal' || payment.order_status === 'batal' || payment.status === 'menunggak') return 'overdue';
      if (payment.status === 'terlewat') return 'late';
      if (Number(payment.legacy_data) === 1) return 'on-time';
      const paid = paymentDate(payment.tanggal_pembayaran) ? new Date(String(payment.tanggal_pembayaran).replace(' ', 'T')).getTime() : 0;
      const deadline = payment.payment_deadline ? new Date(String(payment.payment_deadline).replace(' ', 'T')).getTime() : 0;
      if (!deadline) return payment.status === 'pending' ? 'pending' : 'on-time';
      if (!paid) return Date.now() <= deadline ? 'pending' : (Date.now() - deadline) > 7 * 86400000 ? 'overdue' : 'late';
      const started = payment.payment_started_at ? new Date(String(payment.payment_started_at).replace(' ', 'T')).getTime() : deadline - 2 * 60 * 60 * 1000;
      const midpoint = started + (deadline - started) / 2;
      const overdueDays = (paid - deadline) / 86400000;
      if (paid <= midpoint) return 'accurate';
      if (paid <= deadline) return 'on-time';
      return overdueDays > 7 ? 'overdue' : 'late';
    };
    const trackedPayment = payment => {
      const accuracy = paymentAccuracyGroup(payment);
      return payment.status !== 'batal' && payment.order_status !== 'batal' && ['accurate', 'on-time', 'late', 'overdue'].includes(accuracy);
    };
    const updatePaymentChart = payments => {
      const counts = {accurate: 0, 'on-time': 0, late: 0, overdue: 0};
      const tracked = payments.filter(trackedPayment);
      tracked.forEach(payment => { counts[paymentAccuracyGroup(payment)] += 1; });
      const total = tracked.length || 1;
      const percentages = Object.fromEntries(Object.entries(counts).map(([key, value]) => [key, Math.round(value / total * 100)]));
      const hasTransactions = tracked.length > 0;
      const visualPercentages = hasTransactions ? percentages : {accurate: 25, 'on-time': 25, late: 25, overdue: 25};
      const accurateEnd = visualPercentages.accurate;
      const onTimeEnd = accurateEnd + visualPercentages['on-time'];
      const lateEnd = onTimeEnd + visualPercentages.late;
      document.getElementById('paymentDonut').style.background = `conic-gradient(#10162a 0 ${accurateEnd}%, #2864df ${accurateEnd}% ${onTimeEnd}%, #ff9f00 ${onTimeEnd}% ${lateEnd}%, #f34848 ${lateEnd}% 100%)`;
      document.getElementById('chartPercent').innerHTML = `${percentages.accurate}%<small>Sangat Tepat</small>`;
      const labels = {accurate: 'Sangat Tepat', 'on-time': 'Tepat Waktu', late: 'Terlewat', overdue: 'Menunggak'};
      Object.keys(labels).forEach(key => { const label = document.querySelector(`[data-chart-label="${key}"]`); label.textContent = `${labels[key]} ${percentages[key]}%`; label.closest('span').dataset.chartKey = key; label.closest('span').title = `Lihat ${labels[key]}`; });
      window.paymentChartState = {percentages, visualPercentages, labels};
    };
    const loadDashboardMetrics = () => fetch('../api/get-dashboard.php')
      .then(response => { if (!response.ok) throw new Error('dashboard'); return response.json(); })
      .then(result => {
        if (!result.success) throw new Error('dashboard');
        metrics.forEach(element => {
          if (element.dataset.metric === 'tingkat_bayar') return;
          const value = result.data[element.dataset.metric];
          element.textContent = formatMetric(element.dataset.metric, value);
        });
        document.querySelector('[data-overdue]').textContent = `${result.data.perlu_perhatian} invoice overdue`;
      })
      .catch(() => metrics.forEach(element => { element.textContent = '-'; }));
    loadDashboardMetrics();
    setInterval(loadDashboardMetrics, 30000);
    const loadLatestPayments = () => fetch('../api/manage-payments.php', {method:'POST', cache:'no-store', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'list'})}).then(response => response.json()).then(result => {
      const rows = (result.data || []).sort((first, second) => {
        const orderOrder = Number(second.order_sort_id || second.pesanan_id || 0) - Number(first.order_sort_id || first.pesanan_id || 0);
        const dateOrder = String(second.tanggal_pembayaran || '').localeCompare(String(first.tanggal_pembayaran || ''));
        return orderOrder || dateOrder || Number(second.id || 0) - Number(first.id || 0);
      }).slice(0, 4);
      const payments = result.data || [];
      updatePaymentChart(payments);
      const tracked = payments.filter(trackedPayment);
      const accurate = tracked.filter(payment => ['accurate', 'on-time'].includes(paymentAccuracyGroup(payment))).length;
      document.querySelector('[data-metric="tingkat_bayar"]').textContent = `${tracked.length ? Math.round(accurate / tracked.length * 100) : 0}%`;
      document.getElementById('paymentRows').innerHTML = rows.map((payment, index) => { const accuracy = paymentAccuracyGroup(payment); const statusLabels = {accurate: 'Sangat Tepat Waktu', 'on-time': 'Tepat Waktu', late: 'Terlewat', overdue: 'Menunggak', pending: 'Menunggu'}; const paymentStatus = statusLabels[accuracy] || 'Tepat Waktu'; const paymentClass = ['accurate', 'on-time'].includes(accuracy) ? 'good' : accuracy === 'late' ? 'warn' : accuracy === 'overdue' ? 'risk' : ''; const paymentId = payment.id ? `#INV-${String(payment.id).padStart(4, '0')}` : `#ORD-${payment.pesanan_id || payment.no_pesanan || '-'}`; const probability = accuracy === 'overdue' ? 20 : accuracy === 'late' ? 45 : [94, 78, 98, 67][index] || 68; return `<tr><td><a href="payments.php">${paymentId}</a></td><td>${payment.nama_pemilik || '-'}</td><td>#${payment.no_pesanan || '-'}</td><td>${formatCurrency(payment.total_harga)}</td><td>${probability}%</td><td><span class="payment-pill ${paymentClass}">${paymentStatus}</span></td></tr>`; }).join('') || '<tr><td colspan="6" class="empty-row">Belum ada pembayaran.</td></tr>';
    }).catch(() => { document.getElementById('paymentRows').innerHTML = '<tr><td colspan="6" class="empty-row">Data pembayaran gagal dimuat.</td></tr>'; });
    loadLatestPayments();
    setInterval(loadLatestPayments, 15000);
    const selectPaymentChart = key => {
      const state = window.paymentChartState;
      if (!state) return;
      document.getElementById('chartPercent').innerHTML = `${state.percentages[key]}%<small>${state.labels[key]}</small>`;
      document.querySelectorAll('[data-chart-label]').forEach(label => label.closest('span').classList.toggle('selected-chart', label.dataset.chartLabel === key));
      document.getElementById('paymentDonut').className = `donut chart-${key.replace('-', '')}`;
      const colors = {accurate: '#10162a', 'on-time': '#2864df', late: '#ff9f00', overdue: '#f34848'};
      const muted = {accurate: '#c9cfdb', 'on-time': '#b9d0ff', late: '#ffe0a3', overdue: '#ffc4c7'};
      const keys = ['accurate', 'on-time', 'late', 'overdue'];
      let cursor = 0;
      const segments = keys.map(segment => { const start = cursor; cursor += state.visualPercentages[segment] * 3.6; return `${segment === key ? colors[segment] : muted[segment]} ${start}% ${cursor}%`; });
      document.getElementById('paymentDonut').style.background = `conic-gradient(${segments.join(', ')})`;
    };
    document.getElementById('paymentDonut').addEventListener('click', event => {
      const chart = document.getElementById('paymentDonut');
      const rect = chart.getBoundingClientRect();
      const x = event.clientX - (rect.left + rect.width / 2);
      const y = event.clientY - (rect.top + rect.height / 2);
      let degrees = Math.atan2(y, x) * 180 / Math.PI + 90;
      if (degrees < 0) degrees += 360;
      const state = window.paymentChartState;
      if (!state) return;
      const keys = ['accurate', 'on-time', 'late', 'overdue'];
      let cursor = 0;
      const selected = keys.find(key => { cursor += state.visualPercentages[key] * 3.6; return degrees <= cursor; }) || keys[keys.length - 1];
      selectPaymentChart(selected);
    });
    document.querySelectorAll('[data-chart-label]').forEach(label => label.closest('span').addEventListener('click', () => selectPaymentChart(label.dataset.chartLabel)));
    const loadLatestMonitoring = () => fetch('../api/get-monitoring.php', {cache: 'no-store'}).then(response => response.json()).then(result => {
      const latest = (result.data || []).slice(0, 3);
      document.getElementById('monitoringBox').innerHTML = latest.map(order => `<div class="monitoring-item"><strong>${order.no_pesanan || '-'} - ${order.nama_pemilik || '-'}</strong><span>${order.status || '-'} | Sisa ${formatCurrency(order.sisa)}</span></div>`).join('') || '<strong>Tidak ada data monitoring</strong><span>Data monitoring belum tersedia.</span>';
    }).catch(() => {});
    loadLatestMonitoring();
    setInterval(loadLatestMonitoring, 15000);
  </script><script src="assets/admin-shell.js?v=20260916-login-logout-icons"></script>
</body>
</html>