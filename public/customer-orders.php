<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Pesanan Saya - Portal Pelanggan</title>
    <link rel="stylesheet" href="assets/app.css?v=20261005-order-id">
    <link rel="stylesheet" href="assets/pagination.css">
    <style>
        .table {
            width: 100%;
            border-collapse: collapse
        }

        .table th,
        .table td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            white-space: nowrap
        }

        .table th {
            color: var(--muted);
            font-size: 11px
        }

        .pay-button {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700
        }

        .orders-page .content { max-width: none; padding-top: 0 }
        .orders-hero { position: relative; overflow: hidden; padding: 18px 16px; margin-bottom: 12px; border-radius: 14px; background: linear-gradient(110deg,#111d3b 0%,#172e69 60%,#2563eb 100%); color:#fff; box-shadow:0 12px 24px rgba(15,23,42,.13) }
        .orders-hero::after { content:''; position:absolute; right:-30px; bottom:-110px; width:230px; height:230px; border:28px solid rgba(255,255,255,.1); border-radius:50% }
        .orders-hero > * { position:relative; z-index:1 }
        .orders-hero small { color:#93c5fd; font-size:8px; font-weight:800; letter-spacing:.12em; text-transform:uppercase }
        .orders-hero h2 { margin:3px 0 4px; font:800 19px Manrope }
        .orders-hero p { margin:0; color:rgba(255,255,255,.76); font-size:9px }
        .orders-toolbar,.order-tabs { display:flex; align-items:center; gap:7px; flex-wrap:wrap; padding:7px; margin-bottom:12px; border-radius:10px; background:#fff; box-shadow:0 8px 18px rgba(15,23,42,.05) }
        .order-tabs button,.orders-toolbar button { padding:6px 11px; border:1px solid #dbe5f0; border-radius:7px; background:#fff; color:#2563eb; font-size:9px; cursor:pointer }
        .order-tabs button.active,.order-tabs button:hover { border-color:#102a43; background:#102a43; color:#fff }
        .orders-toolbar { justify-content:flex-end; margin-top:-52px; background:transparent; box-shadow:none }
        .export-menu { position:relative }
        .export-menu > button { background:#fff; color:#2563eb }
        .export-options { position:absolute; top:calc(100% + 6px); right:0; z-index:10; display:none; min-width:130px; padding:5px; border:1px solid #dbe5f0; border-radius:9px; background:#fff; box-shadow:0 12px 28px rgba(15,23,42,.14) }
        .export-options.open { display:grid }
        .export-options button { width:100%; border:0; background:#fff; color:#102a43; text-align:left }
        .export-options button:hover { background:#eff6ff; color:#2563eb }
        .order-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-bottom:12px }
        .order-summary-card { padding:13px; border:1px solid rgba(148,163,184,.12); border-radius:12px; background:#fff; box-shadow:0 9px 22px rgba(15,23,42,.055); cursor:pointer; transition:background .2s ease,color .2s ease,border-color .2s ease,box-shadow .2s ease }
        .order-summary-card:focus-visible { outline:2px solid #2e6ee0; outline-offset:3px }
        .order-summary-card.is-active { border-color:#173c68; background:#173c68; box-shadow:0 12px 24px rgba(23,60,104,.24); color:#fff }
        .order-summary-card.is-active span,
        .order-summary-card.is-active strong { color:#fff }
        .order-summary-card span { display:block; color:#66809a; font-size:8px }
        .order-summary-card strong { display:block; margin-top:4px; color:#102a43; font:800 16px Manrope }
        .orders-list { overflow:hidden; border-radius:12px; background:#fff; box-shadow:0 9px 22px rgba(15,23,42,.055) }
        .order-row { display:grid; grid-template-columns:1.1fr 2fr 1fr 1fr .7fr; align-items:center; gap:14px; min-height:72px; padding:12px 14px; border-bottom:1px solid #edf2f7; font-size:9px }
        .order-row:last-child { border-bottom:0 }
        .order-row strong { color:#2563eb; font-size:10px }
        .order-row small,.order-row span { display:block; margin-top:4px; color:#718096; font-size:8px }
        .order-status { display:inline-flex!important; width:max-content; padding:5px 8px; border-radius:99px; background:#e5efff; color:#2563eb!important; font-size:8px!important; font-weight:700 }
        .order-status.selesai { background:#dcfce7; color:#16834b!important }
        .order-status.batal { background:#fee2e2; color:#b42318!important }
        .order-status.payment-late { background:#fee2e2; color:#c62828!important; border:1px solid #f4b4b4 }
        .order-row .order-action { width:max-content; padding:0; border:0; background:transparent; color:#2563eb; font:inherit; font-size:9px; cursor:pointer }
        .order-row .order-actions-inline { display:flex; align-items:center; gap:8px; flex-wrap:wrap }
        .order-row .pay-button { width:max-content; padding:6px 9px; border:0; background:#2563eb; font-size:9px }
        @media(max-width:760px) { .order-row { grid-template-columns:1fr 1.5fr 1fr; gap:8px } .order-row > :nth-child(4),.order-row > :nth-child(5) { grid-column:auto } }
        @media(max-width:560px) { .order-summary { grid-template-columns:1fr } .orders-toolbar { margin-top:0; justify-content:flex-start } .orders-hero h2 { font-size:18px } }

        .payment-modal { position:fixed; inset:0; z-index:20; display:none; place-items:center; padding:20px; background:rgba(15,32,52,.48) }
        .payment-modal.open { display:grid }
        .payment-dialog { width:min(420px,100%); max-height:calc(100vh - 32px); overflow-y:auto; padding:18px; border-radius:16px; background:var(--surface); box-shadow:0 24px 60px rgba(15,23,42,.2) }
        .payment-dialog header { display:flex; justify-content:space-between; gap:16px; align-items:flex-start }
        .payment-dialog h2 { margin:0 0 5px; font:800 20px Manrope }
        .payment-close { border:0; background:transparent; color:var(--muted); font-size:24px; cursor:pointer }
        .payment-dialog form { display:grid; gap:12px; margin-top:18px }
        .payment-dialog input,.payment-dialog select,.payment-dialog button { width:100%; padding:11px; border:1px solid var(--line); border-radius:9px; font:inherit }
        .payment-dialog button { border:0; background:var(--navy); color:#fff; cursor:pointer; font-weight:700 }
        .payment-dialog header .payment-close { display:grid; flex:0 0 32px; place-items:center; width:32px; min-width:32px; height:32px; padding:0; border:0; border-radius:8px; background:#f1f5f9; color:#526681; font-size:20px; line-height:1; cursor:pointer }
        .payment-dialog header .payment-close:hover { background:#e4ebf3; color:#17345b }
        .payment-message { min-height:20px; color:var(--muted); font-size:12px }
        .payment-summary {
            display:block;
            margin:18px 0 16px;
            padding:16px 18px;
            border:2px solid #facc15;
            border-radius:12px;
            background:linear-gradient(180deg,#fffdf2 0%,#fff7cf 100%);
            box-shadow:0 10px 22px rgba(250,204,21,.18), inset 0 1px 0 rgba(255,255,255,.9);
            color:#1f2937;
            font-size:14px;
            font-weight:700;
            line-height:1.6;
        }
        .payment-summary strong { color:#111827; }
        .payment-summary .payment-summary-sub { display:block; margin-top:6px; font-size:13px; font-weight:600; color:#475569; }
        .payment-summary .payment-summary-time { display:block; margin-top:4px; font-size:13px; font-weight:600; color:#475569; }
        .payment-channel-info { display:grid; gap:7px; padding:10px; border:1px solid #dbe5f0; border-radius:10px; background:#f8fafc; color:#526681; font-size:10px; line-height:1.45 }
        .payment-channel-info strong { color:#17304e; font-size:11px }
        .payment-qr-scroll { max-height:140px; overflow-y:auto; border:1px solid #dbe5f0; border-radius:8px; background:#fff; scrollbar-width:thin }
        .payment-channel-info img { display:block; width:120px; max-width:100%; height:auto; max-height:none; margin:auto; object-fit:contain; border:0; border-radius:8px; background:#fff }
        .payment-channel-info small { color:#71829e; font-size:9px }
        .payment-download-link { display:inline-flex; justify-content:center; align-items:center; width:max-content; padding:7px 10px; border-radius:8px; background:#eaf2ff; color:#17304e; font-size:9px; font-weight:700; text-decoration:none }
        .payment-download-link:hover { background:#dfeaff }
        .order-detail-modal { position:fixed; inset:0; z-index:25; display:none; place-items:center; padding:18px; background:rgba(15,32,52,.48) }
        .order-detail-modal.open { display:grid; opacity:1; visibility:visible }
        .order-detail-dialog { width:min(540px,100%); max-height:calc(100vh - 36px); overflow:auto; border-radius:18px; background:#fff; box-shadow:0 24px 60px rgba(15,23,42,.2) }
        .order-detail-dialog header { display:flex; justify-content:space-between; align-items:flex-start; padding:18px 20px 14px; border-bottom:1px solid #e5ebf3 }
        .order-detail-dialog h2 { margin:0; color:#17243d; font:800 18px Manrope }
        .order-detail-dialog header small { display:block; max-width:min(190px,60vw); margin-top:5px; overflow:hidden; color:#60728d; font-size:10px; text-overflow:ellipsis; white-space:nowrap }
        .order-detail-close { width:32px!important; height:32px; padding:0!important; border:0!important; border-radius:9px!important; background:#f1f3f6!important; color:#4e5e74!important; font-size:18px!important; cursor:pointer }
        .order-detail-content { display:grid; gap:12px; padding:16px 18px }
        .order-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px }
        .order-detail-card { min-width:0; padding:13px; border:1px solid #dfe5ec; border-radius:14px; background:#fbfcfe }
        .order-detail-card.full { grid-column:1/-1 }
        .order-detail-card span { display:block; color:#71829b; font-size:9px; font-weight:700 }
        .order-detail-card strong { display:block; margin-top:7px; color:#1c2940; font-size:11px; overflow-wrap:anywhere }
        .order-detail-status { display:inline-block!important; width:max-content; padding:7px 10px; border-radius:99px; background:#e5efff; color:#2563eb!important }
        .order-detail-progress { padding:14px; border:1px solid #dfe5ec; border-radius:14px; background:#fbfcfe }
        .order-detail-progress h3 { margin:0 0 13px; color:#71829b; font-size:9px }
        .order-progress-steps { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:5px }
        .order-progress-step { position:relative; display:grid; justify-items:center; gap:7px; color:#71829b; text-align:center; font-size:7px; text-transform:uppercase }
        .order-progress-step i { display:grid; place-items:center; width:27px; height:27px; border:1px solid #d7dee8; border-radius:50%; background:#fff; color:#8795a8; font-style:normal; font-size:10px; font-weight:800 }
        .order-progress-step.done i,.order-progress-step.current i { border-color:#2864df; background:#2864df; color:#fff }
        .order-progress-step.done,.order-progress-step.current { color:#4b6588 }
        .order-progress-step.cancelled i { border-color:#dc2626; background:#dc2626; color:#fff }
        .order-progress-step.cancelled { color:#b42318 }
        .order-detail-footer { display:flex; justify-content:flex-end; padding:12px 18px 18px; border-top:1px solid #e5ebf3 }
        .order-detail-footer button { padding:9px 16px; border:1px solid #d7dee8; border-radius:9px; background:#f8fafc; color:#33445c; font-size:10px; font-weight:700; cursor:pointer }
        @media(max-width:560px) { .order-detail-grid { grid-template-columns:1fr } .order-detail-card.full { grid-column:auto } .order-progress-steps { gap:2px } .order-progress-step { font-size:6px } }
        .print-brand { display:none }

        @media print {
            .portal .sidebar, .portal .customer-shared-topbar, .orders-hero, .orders-toolbar, .order-tabs, .order-summary, .pagination, .payment-modal, .order-detail-modal { display:none!important }
            .portal .main { margin:0!important; padding:0!important; width:100%!important }
            .orders-page .content { padding:0!important }
            .print-brand { display:flex; align-items:center; gap:14px; padding:0 0 14px; margin-bottom:16px; border-bottom:2px solid #173c68 }
            .print-brand img { width:76px; height:52px; object-fit:contain }
            .print-brand strong { display:block; color:#173c68; font:800 20px Arial,sans-serif }
            .print-brand span { display:block; margin-top:4px; color:#71829e; font:11px Arial,sans-serif }
            .orders-list { box-shadow:none!important; border:1px solid #dbe5f0 }
            .order-row { color:#000; break-inside:avoid }
            .order-row strong { color:#000 }
        }

        @media(max-width:650px) {
            .form {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <div class="portal">
        <aside class="sidebar">
            <div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div>
            <nav class="nav"><a href="customer-dashboard.php">Dashboard</a><a href="customer-services.php">Layanan</a><a class="active" href="customer-orders.php">Pesanan Saya</a><a href="customer-payments.php">Pembayaran</a><a href="customer-payment-history.php">Riwayat Pembayaran</a></nav>
        </aside>
        <main class="main orders-page">
            <?php include __DIR__ . '/customer-header.php'; ?>
            <section class="content">
                <div class="print-brand"><img src="../gambar/logo.png" alt="Logo Percetakan Andrean"><div><strong>Percetakan Andrean</strong><span>Daftar Pesanan Pelanggan</span></div></div>
                <div class="orders-hero"><small>Manajemen pesanan</small><h2>Pesanan Saya</h2><p>Kelola pesanan cetakan Anda, cek status, dan lihat detail secara cepat.</p></div>
                <div class="orders-toolbar"><button type="button">+ Tambah Pesanan</button><button type="button">Filter</button><div class="export-menu"><button id="exportToggle" type="button">Ekspor ▾</button><div class="export-options" id="exportOptions"><button id="printOrders" type="button">Print</button><button id="pdfOrders" type="button">PDF</button></div></div></div>
                <div class="order-tabs"><button class="active" type="button" data-status="semua">Semua Pesanan</button><button type="button" data-status="proses">Dalam Proses</button><button type="button" data-status="selesai">Selesai</button><button type="button" data-status="batal">Dibatalkan</button></div>
                <div class="order-summary"><div class="order-summary-card" tabindex="0" role="button"><span id="activeLabel">Pesanan Aktif</span><strong id="activeCount">0</strong></div><div class="order-summary-card" tabindex="0" role="button"><span id="pendingLabel">Menunggu Pembayaran</span><strong id="pendingCount">0</strong></div><div class="order-summary-card" tabindex="0" role="button"><span id="doneLabel">Pesanan Selesai</span><strong id="doneCount">0</strong></div></div>
                <div class="orders-list" id="rows"></div><div class="pagination" id="pagination"></div>
            </section>
        </main>
    </div>
    <div class="order-detail-modal" id="orderDetailModal" role="dialog" aria-modal="true" aria-labelledby="orderDetailTitle"><div class="order-detail-dialog"><header><div><h2 id="orderDetailTitle">Detail Pesanan</h2><small id="orderDetailNumber">#-</small></div><button class="order-detail-close" type="button" id="closeOrderDetail" aria-label="Tutup">×</button></header><div class="order-detail-content"><div class="order-detail-grid"><div class="order-detail-card"><span>Pesanan</span><strong id="orderDetailProduct">-</strong></div><div class="order-detail-card"><span>Status</span><strong class="order-detail-status" id="orderDetailStatus">-</strong></div><div class="order-detail-card"><span>Tanggal Pesan</span><strong id="orderDetailDate">-</strong></div><div class="order-detail-card"><span>Harga</span><strong id="orderDetailPrice">Rp 0</strong></div><div class="order-detail-card full"><span>Spesifikasi</span><strong id="orderDetailSpecification">-</strong></div><div class="order-detail-card full"><span>Estimasi Selesai</span><strong id="orderDetailDueDate">-</strong></div></div><div class="order-detail-progress"><h3>Progress</h3><div class="order-progress-steps" id="orderDetailProgress"></div></div></div><div class="order-detail-footer"><button type="button" id="closeOrderDetailText">Tutup</button></div></div></div>
    <div class="payment-modal" id="paymentModal" role="dialog" aria-modal="true"><div class="payment-dialog"><header><div><p class="eyebrow">Pembayaran</p><h2 id="paymentTitle">Bayar pesanan</h2></div><button class="payment-close" type="button" id="closePayment">&times;</button></header><div class="payment-summary" id="paymentBalance" aria-live="polite"></div><form id="paymentForm"><input type="hidden" name="no_pesanan" id="paymentOrder"><input type="hidden" name="order_id" id="paymentOrderId"><input name="jumlah_bayar" id="paymentAmount" type="text" inputmode="numeric" pattern="[0-9,.]*" min="1" required placeholder="Jumlah pembayaran"><select name="metode_pembayaran" id="paymentMethodCustomer"><option value="transfer">Transfer</option><option value="cash">Cash</option><option value="ewallet">E-Wallet</option></select><div class="payment-channel-info" id="paymentChannelInfo"></div><select name="bank" id="paymentBankCustomer"><option value="BCA">BCA</option><option value="BRI">BRI</option></select><input name="nomor_referensi" placeholder="Keterangan / Catatan"><span class="payment-message" id="paymentMessage"></span><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:4px;"><button type="button" id="cancelPaymentSubmit" style="background:#eef2f7;color:#1f2b3d;border:1px solid #d9e2ee;">Batal pesan</button><button type="submit">Kirim pembayaran</button></div></form></div></div>
    <script src="assets/pagination.js?v=20260930-compact-pages"></script>
    <script src="assets/payment-feedback.js?v=20260930-2"></script>
    <script>
        const paymentModal = document.getElementById('paymentModal');
        const paymentForm = document.getElementById('paymentForm');
        const paymentAmount = document.getElementById('paymentAmount');
        const paymentMessage = document.getElementById('paymentMessage');
        let orderRows = [];
        let activeFilter = 'semua';
        const orderDetailModal = document.getElementById('orderDetailModal');
        const orderStatuses = ['antrian', 'printing', 'finishing', 'ready', 'dikirim', 'selesai', 'batal'];
        const orderStatusLabels = {antrian:'Menunggu', printing:'Proses Produksi', finishing:'Finishing', ready:'Siap Diambil', dikirim:'Dikirim', selesai:'Selesai', batal:'Batal'};
        const orderSummaryCards = document.querySelectorAll('.order-summary .order-summary-card');
        orderSummaryCards.forEach(card => {
            const toggleActive = () => {
                const wasActive = card.classList.contains('is-active');
                orderSummaryCards.forEach(activeCard => activeCard.classList.remove('is-active'));
                if (!wasActive) card.classList.add('is-active');
            };
            card.addEventListener('click', toggleActive);
            card.addEventListener('keydown', event => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                toggleActive();
            });
        });
        function formatOrderDate(value) { if (!value) return '-'; const date = new Date(`${value}T00:00:00`); return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}); }
        function openOrderDetail(order) {
            document.getElementById('orderDetailTitle').textContent = 'Detail Pesanan';
            const fullOrderNumber = `#${order.no_pesanan || '-'}`;
            const orderNumberElement = document.getElementById('orderDetailNumber');
            orderNumberElement.textContent = fullOrderNumber;
            orderNumberElement.title = fullOrderNumber;
            orderNumberElement.setAttribute('aria-label', fullOrderNumber);
            document.getElementById('orderDetailProduct').textContent = order.produk || 'Pesanan cetak';
            document.getElementById('orderDetailStatus').textContent = orderStatusLabels[order.status] || order.status || '-';
            document.getElementById('orderDetailDate').textContent = formatOrderDate(order.tanggal_pesan);
            document.getElementById('orderDetailPrice').textContent = `Rp ${Number(order.total_harga || 0).toLocaleString('id-ID')}`;
            document.getElementById('orderDetailSpecification').textContent = `${order.ukuran || 'Ukuran sesuai pesanan'}, Qty: ${Number(order.jumlah || 1).toLocaleString('id-ID')} ${order.satuan || 'pcs'}${order.catatan ? `, Catatan: ${order.catatan}` : ''}`;
            document.getElementById('orderDetailDueDate').textContent = order.tanggal_jatuh_tempo ? formatOrderDate(order.tanggal_jatuh_tempo) : 'Menunggu konfirmasi admin';
            const currentIndex = order.status === 'batal' ? -1 : Math.max(0, orderStatuses.indexOf(order.status));
            document.getElementById('orderDetailProgress').innerHTML = orderStatuses.map((status, index) => `<div class="order-progress-step ${index < currentIndex ? 'done' : ''} ${index === currentIndex ? 'current' : ''} ${status === 'batal' && order.status === 'batal' ? 'cancelled' : ''}"><i>${status === 'batal' ? '×' : index + 1}</i><span>${orderStatusLabels[status]}</span></div>`).join('');
            orderDetailModal.classList.add('open');
        }
        async function openOrderDetailById(id) {
            const summary = orderRows.find(item => Number(item.id) === Number(id));
            if (!summary) return;
            openOrderDetail(summary);
            try {
                const response = await fetch('../api/customer-orders.php', {method:'POST', cache:'no-store', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'detail', id})});
                const result = await response.json();
                if (result.success) openOrderDetail({...summary, ...result.data});
            } catch (error) {
            }
        }
        function closeOrderDetail() { orderDetailModal.classList.remove('open'); }
        document.getElementById('closeOrderDetail').addEventListener('click', closeOrderDetail);
        document.getElementById('closeOrderDetailText').addEventListener('click', closeOrderDetail);
        orderDetailModal.addEventListener('click', event => { if (event.target === orderDetailModal) closeOrderDetail(); });
        const exportToggle = document.getElementById('exportToggle');
        const exportOptions = document.getElementById('exportOptions');
        exportToggle.addEventListener('click', event => { event.stopPropagation(); exportOptions.classList.toggle('open'); });
        document.addEventListener('click', event => { if (!event.target.closest('.export-menu')) exportOptions.classList.remove('open'); });
        function printOrders(asPdf = false) { exportOptions.classList.remove('open'); const previousTitle = document.title; if (asPdf) document.title = 'Pesanan-Saya'; window.print(); window.setTimeout(() => { document.title = previousTitle; }, 500); }
        document.getElementById('printOrders').addEventListener('click', () => printOrders(false));
        document.getElementById('pdfOrders').addEventListener('click', () => printOrders(true));
        function updatePaymentChannelInfo() { const method = document.getElementById('paymentMethodCustomer').value; const bankField = document.getElementById('paymentBankCustomer'); const bank = bankField.value.toUpperCase(); const info = document.getElementById('paymentChannelInfo'); bankField.style.display = method === 'transfer' ? '' : 'none'; if (method === 'transfer') { const selectedBank = bank === 'BRI' ? 'BRI' : 'BCA'; bankField.value = selectedBank; const qrUrl = `../gambar/${selectedBank}.jpeg`; info.innerHTML = `<strong>Transfer ${selectedBank}</strong><small>Silakan scan QR pembayaran sesuai bank yang dipilih.</small><div class="payment-qr-scroll"><img src="${qrUrl}" alt="QR ${selectedBank}"></div><a class="payment-download-link" href="${qrUrl}" download="QR-${selectedBank}.jpeg">Download QR ${selectedBank}</a>`; } else if (method === 'ewallet') { bankField.value = ''; info.innerHTML = '<strong>E-Wallet sesuai admin</strong><small>GoPay a/n Eko Susilo</small><small>Nomor: 085888131348</small>'; } else { bankField.value = ''; info.innerHTML = '<strong>Pembayaran Cash</strong><small>Silakan lakukan pembayaran tunai langsung kepada admin.</small>'; } }
        let paymentCountdownTimer = null;
        let activePaymentDeadline = null;
        function parseNumericAmount(value) {
            const digits = String(value ?? '').replace(/[^\d]/g, '');
            return digits ? Number(digits) : 0;
        }
        function formatNumericAmount(value) {
            const digits = String(value ?? '').replace(/[^\d]/g, '');
            if (!digits) return '';
            return Number(digits).toLocaleString('id-ID');
        }
        function updatePaymentBalanceSummary() {
            const balance = document.getElementById('paymentBalance');
            if (!balance) return;
            const totalDue = Number(paymentAmount.dataset.totalAmount || 0);
            const enteredPayment = parseNumericAmount(paymentAmount.value || 0);
            const remaining = Math.max(totalDue - enteredPayment, 0);
            const remainingText = enteredPayment > 0 && enteredPayment < totalDue ? `<span class="payment-summary-sub">Sisa belum dibayar: <strong>Rp ${remaining.toLocaleString('id-ID')}</strong></span>` : '';
            balance.innerHTML = `<span>Total pembayaran: <strong>Rp ${totalDue.toLocaleString('id-ID')}</strong></span>${remainingText}`;
            balance.style.color = '';
        }
        function updatePaymentCountdown(deadline) {
            const balance = document.getElementById('paymentBalance');
            const activeDeadline = deadline || activePaymentDeadline;
            const deadlineDate = new Date(String(activeDeadline || '').replace(' ', 'T'));
            const totalDue = Number(paymentAmount.dataset.totalAmount || 0);
            if (!activeDeadline || Number.isNaN(deadlineDate.getTime())) {
                updatePaymentBalanceSummary();
                if (balance) {
                    balance.innerHTML = `<span>Total pembayaran: <strong>Rp ${totalDue.toLocaleString('id-ID')}</strong></span>`;
                }
                return;
            }
            const remaining = deadlineDate.getTime() - Date.now();
            if (remaining <= 0) {
                clearInterval(paymentCountdownTimer);
                paymentCountdownTimer = null;
                if (balance) {
                    balance.innerHTML = '<span>Waktu pembayaran telah berakhir</span>';
                    balance.style.color = '#c62828';
                }
                return;
            }
            const totalSeconds = Math.floor(remaining / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor(totalSeconds % 86400 / 3600);
            const minutes = Math.floor(totalSeconds % 3600 / 60);
            const seconds = totalSeconds % 60;
            const timeText = `${days ? `${days}h ` : ''}${String(hours).padStart(2, '0')}j ${String(minutes).padStart(2, '0')}m ${String(seconds).padStart(2, '0')}d`;
            if (balance) {
                const enteredPayment = parseNumericAmount(paymentAmount.value || 0);
                const remainingBalance = Math.max(totalDue - enteredPayment, 0);
                const remainingText = enteredPayment > 0 && enteredPayment < totalDue ? `<span class="payment-summary-sub">Sisa belum dibayar: <strong>Rp ${remainingBalance.toLocaleString('id-ID')}</strong></span>` : '';
                balance.innerHTML = `<span>Total pembayaran: <strong>Rp ${totalDue.toLocaleString('id-ID')}</strong></span>${remainingText}<span class="payment-summary-time">Sisa waktu bayar: <strong>${timeText}</strong></span>`;
                balance.style.color = remaining < 3600000 ? '#c62828' : '';
            }
        }
        function openPayment(order) {
            activePaymentDeadline = order.payment_deadline || null;
            const maxAmount = Number(order.sisa || 0);
            document.getElementById('paymentTitle').textContent = `Bayar ${order.no_pesanan}`;
            document.getElementById('paymentOrder').value = order.no_pesanan;
            document.getElementById('paymentOrderId').value = order.id;
            paymentAmount.min = '1';
            paymentAmount.step = '1000';
            paymentAmount.dataset.maxAmount = String(maxAmount);
            paymentAmount.dataset.totalAmount = String(maxAmount);
            paymentAmount.value = formatNumericAmount(maxAmount);
            paymentAmount.title = `Nominal bisa diubah sesuai kebutuhan, maksimal Rp ${maxAmount.toLocaleString('id-ID')}`;
            const method = document.getElementById('paymentMethodCustomer');
            const bank = document.getElementById('paymentBankCustomer');
            method.value = order.payment_method || 'transfer';
            bank.value = order.payment_bank || 'BCA';
            method.disabled = false;
            bank.readOnly = false;
            updatePaymentChannelInfo();
            paymentMessage.textContent = '';
            paymentModal.classList.add('open');
            clearInterval(paymentCountdownTimer);
            if (activePaymentDeadline) {
                updatePaymentCountdown(activePaymentDeadline);
                paymentCountdownTimer = setInterval(() => updatePaymentCountdown(activePaymentDeadline), 1000);
            } else {
                updatePaymentBalanceSummary();
            }
        }
        function openPaymentById(id) { const order = orderRows.find(item => Number(item.id) === Number(id)); if (order) openPayment(order); }
        function closePayment() { activePaymentDeadline = null; paymentModal.classList.remove('open'); clearInterval(paymentCountdownTimer); paymentCountdownTimer = null; paymentForm.reset(); document.getElementById('paymentMethodCustomer').disabled = false; document.getElementById('paymentBankCustomer').readOnly = false; }
        document.getElementById('closePayment').addEventListener('click', closePayment);
        document.getElementById('cancelPaymentSubmit').addEventListener('click', async () => {
            const orderId = Number(document.getElementById('paymentOrderId').value || 0);
            if (!orderId) {
                closePayment();
                return;
            }
            try {
                const response = await fetch('../api/customer-orders.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'cancel', id: orderId })
                });
                const result = await response.json();
                if (result.success) {
                    closePayment();
                    await loadOrders();
                    return;
                }
                alert(result.message || 'Pesanan gagal dibatalkan.');
            } catch (error) {
                alert('Pesanan gagal dibatalkan.');
            }
            closePayment();
        });
        paymentModal.addEventListener('click', event => { if (event.target === paymentModal) closePayment(); });
        document.getElementById('paymentMethodCustomer').addEventListener('change', updatePaymentChannelInfo);
        document.getElementById('paymentBankCustomer').addEventListener('change', updatePaymentChannelInfo);
        async function loadOrders() {
            const data = await (await fetch('../api/customer-orders.php', {
                method: 'POST',
                cache: 'no-store',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'list'
                })
            })).json();
            orderRows = data.data || [];
            updateSummary();
            renderOrders();
            const requestedDetailId = new URLSearchParams(window.location.search).get('detail');
            if (requestedDetailId) openOrderDetailById(requestedDetailId);
        }
        function paymentAlert(order) { if (Number(order.sisa || 0) <= 0 || !order.payment_deadline) return ''; const lateDays = Math.floor((Date.now() - new Date(order.payment_deadline).getTime()) / 86400000); return lateDays > 0 ? (lateDays > 7 ? 'Menunggak' : 'Terlewat') : ''; }
        function filteredOrders() { return activeFilter === 'semua' ? orderRows : orderRows.filter(x => activeFilter === 'proses' ? !['selesai','batal'].includes(x.status) : x.status === activeFilter); }
        function updateSummary() {
            const filtered = filteredOrders();
            document.getElementById('activeLabel').textContent = 'Pesanan Aktif';
            document.getElementById('pendingLabel').textContent = 'Menunggu Pembayaran';
            document.getElementById('doneLabel').textContent = activeFilter === 'batal' ? 'Pesanan Dibatalkan' : 'Pesanan Selesai';
            document.getElementById('activeCount').textContent = filtered.filter(x => !['selesai', 'batal'].includes(x.status)).length;
            document.getElementById('pendingCount').textContent = filtered.filter(x => Number(x.sisa || 0) > 0 && !['selesai', 'batal'].includes(x.status)).length;
            document.getElementById('doneCount').textContent = (activeFilter === 'batal' ? filtered.filter(x => x.status === 'batal') : filtered.filter(x => x.status === 'selesai')).length;
        }
        function renderOrders() { const filtered = filteredOrders(); renderPaginated(filtered, x => { const alertStatus = paymentAlert(x); const paymentButton = Number(x.sisa) > 0 && !['selesai','batal'].includes(x.status) ? `<button class="pay-button" type="button" onclick="openPaymentById(${x.id})">Bayar</button>` : ''; return `<article class="order-row"><div><strong>#${x.no_pesanan}</strong><small>${x.tanggal_pesan || '-'}</small></div><div><strong>${x.produk || 'Pesanan cetak'}</strong><small>${x.jumlah || 1} pcs · ${x.catatan || 'Detail pesanan tersedia'}</small></div><div><span class="order-status ${alertStatus ? 'payment-late' : x.status}">${alertStatus || x.status}</span></div><div><strong>Rp ${Number(x.total_harga).toLocaleString('id-ID')}</strong><small>${alertStatus || (Number(x.sisa || 0) > 0 ? 'Belum lunas' : 'Lunas')}</small></div><div class="order-actions-inline">${paymentButton}<button class="order-action" type="button" onclick="openOrderDetailById(${x.id})">Lihat</button></div></article>`; }, document.getElementById('rows'), document.getElementById('pagination'), 10); }
        document.querySelectorAll('.order-tabs button').forEach(button => button.addEventListener('click', () => { activeFilter = button.dataset.status; document.querySelectorAll('.order-tabs button').forEach(item => item.classList.toggle('active', item === button)); updateSummary(); renderOrders(); }));
        paymentAmount.addEventListener('input', () => {
            const rawValue = paymentAmount.value.replace(/[^\d]/g, '');
            paymentAmount.value = rawValue ? Number(rawValue).toLocaleString('id-ID') : '';
            if (paymentAmount.dataset.totalAmount) {
                const totalDue = Number(paymentAmount.dataset.totalAmount || 0);
                const currentValue = parseNumericAmount(paymentAmount.value);
                const remaining = Math.max(totalDue - currentValue, 0);
                const balance = document.getElementById('paymentBalance');
                if (balance) {
                    const remainingText = currentValue > 0 && currentValue < totalDue ? `<span class="payment-summary-sub">Sisa belum dibayar: <strong>Rp ${remaining.toLocaleString('id-ID')}</strong></span>` : '';
                    balance.innerHTML = `<span>Total pembayaran: <strong>Rp ${totalDue.toLocaleString('id-ID')}</strong></span>${remainingText}`;
                }
            }
        });
        paymentForm.onsubmit = async event => {
            event.preventDefault();
            const nominal = parseNumericAmount(paymentAmount.value);
            const maxAmount = Number(paymentAmount.dataset.maxAmount || 0);
            if (!nominal || nominal <= 0) {
                paymentMessage.textContent = 'Nominal pembayaran harus lebih dari 0.';
                return;
            }
            if (maxAmount > 0 && nominal > maxAmount) {
                paymentMessage.textContent = `Nominal tidak boleh melebihi sisa tagihan Rp ${maxAmount.toLocaleString('id-ID')}.`;
                paymentAmount.value = formatNumericAmount(maxAmount);
                return;
            }
            const result = await (await fetch('../api/customer-payments.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'create',
                    ...Object.fromEntries(new FormData(event.target))
                })
            })).json();
            paymentMessage.textContent = result.message || '';
            if (result.success) { closePayment(); loadOrders(); }
        };
        loadOrders();
    </script>
</body>

</html>