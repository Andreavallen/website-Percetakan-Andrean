<?php session_start();
if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Riwayat Pembayaran - Portal Pelanggan</title>
    <link rel="stylesheet" href="assets/app.css?v=20260909-12">
    <link rel="stylesheet" href="assets/pagination.css">
    <style>
        .table {
            width: 100%;
            border-collapse: collapse
        }

        .table th,
        .table td {
            padding: 13px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            white-space: nowrap
        }

        .table th {
            color: var(--muted);
            font-size: 11px
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px
        }

        @media(max-width:650px) {
            .summary {
                grid-template-columns: 1fr
            }
        }

        .history-page .content { max-width:none; padding-top:0 }
        .history-hero { position:relative; overflow:hidden; display:flex; justify-content:space-between; align-items:center; gap:16px; padding:18px 16px; margin-bottom:12px; border-radius:14px; background:linear-gradient(110deg,#111d3b 0%,#172e69 60%,#2563eb 100%); color:#fff; box-shadow:0 12px 24px rgba(15,23,42,.13) }
        .history-hero::after { content:''; position:absolute; right:-30px; bottom:-110px; width:230px; height:230px; border:28px solid rgba(255,255,255,.1); border-radius:50% }
        .history-hero > * { position:relative; z-index:1 }
        .history-hero small { color:#93c5fd; font-size:8px; font-weight:800; letter-spacing:.12em; text-transform:uppercase }
        .history-hero h2 { margin:3px 0 4px; font:800 19px Manrope }
        .history-hero p { margin:0; color:rgba(255,255,255,.76); font-size:9px }
        .history-hero-actions { display:flex; gap:8px }
        .history-hero-actions a { padding:7px 11px; border:1px solid rgba(255,255,255,.35); border-radius:8px; background:#fff; color:#2563eb; font-size:9px; font-weight:700; text-decoration:none }
        .history-hero-actions a:last-child { background:transparent; color:#fff }
        .history-summary { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin-bottom:12px }
        .history-summary .card { min-height:58px; padding:13px; border-left:3px solid #2563eb; border-radius:11px; box-shadow:0 9px 22px rgba(15,23,42,.055); cursor:pointer; transition:background .2s ease,color .2s ease,border-color .2s ease,box-shadow .2s ease }
        .history-summary .card:focus-visible { outline:2px solid #2e6ee0; outline-offset:3px }
        .history-summary .card.is-active { border-color:#173c68; background:#173c68; box-shadow:0 12px 24px rgba(23,60,104,.24); color:#fff }
        .history-summary .card.is-active .card-label,
        .history-summary .card.is-active .card-value { color:#fff }
        .history-summary .card:last-child { border-left-color:#f0a429 }
        .history-summary .card-label { font-size:8px; text-transform:uppercase }
        .history-summary .card-value { margin-top:4px; font-size:16px }
        .history-filters { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:9px }
        .history-filters input,.history-filters select { padding:8px 10px; border:1px solid #dbe5f0; border-radius:7px; background:#fff; color:#102a43; font:9px 'DM Sans',sans-serif }
        .history-filters .history-action { margin-left:auto; padding:8px 11px; border:0; border-radius:7px; background:#2563eb; color:#fff; font-size:9px; cursor:pointer }
        .history-table-panel { overflow:auto; padding:12px; border-radius:12px; background:#fff; box-shadow:0 9px 22px rgba(15,23,42,.055) }
        .history-table th,.history-table td { padding:9px 8px; font-size:8px }
        .history-table th { background:#f4f8fc; color:#66809a; font-size:7px; letter-spacing:.08em; text-transform:uppercase }
        .history-table td:first-child { color:#2563eb; font-weight:700 }
        .history-status { display:inline-flex; padding:4px 7px; border-radius:99px; background:#dcfce7; color:#16834b; font-size:7px; font-weight:700 }
        .history-status.pending { background:#fff3cd; color:#b7791f }
        .history-status.gagal { background:#fee2e2; color:#b42318 }
        .invoice-action { padding:0; border:0; background:transparent; color:#2563eb; font:700 8px 'DM Sans',sans-serif; text-decoration:underline; cursor:pointer }
        .history-footer { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:12px }
        .history-note { min-height:108px; padding:18px; border-radius:12px; background:#fff; box-shadow:0 9px 22px rgba(15,23,42,.055); color:#52677c; font-size:16px; line-height:1.25 }
        .history-note strong { display:block; margin-bottom:8px; color:#102a43; font-size:17px; line-height:1.2 }
        .history-note a { display:inline-block; margin-top:15px; color:#128c50; font-size:15px; font-weight:700; text-decoration:none }
        .history-note a:hover { text-decoration:underline }
        .security-modal { position:fixed; inset:0; z-index:50; display:none; place-items:center; padding:20px; background:rgba(15,23,42,.58); backdrop-filter:blur(6px) }
        .security-modal.open { display:grid }
        .security-dialog { width:min(545px,100%); overflow:hidden; border-radius:17px; background:#fff; box-shadow:0 28px 80px rgba(15,23,42,.25) }
        .security-dialog-header { display:flex; justify-content:space-between; gap:16px; align-items:flex-start; padding:20px; border-bottom:1px solid #e2e8f0; background:linear-gradient(135deg,#e9fbf6,#f8fcff) }
        .security-dialog-header small { display:block; margin-bottom:5px; color:#15966b; font-size:9px; font-weight:800; letter-spacing:.13em; text-transform:uppercase }
        .security-dialog-header h2 { margin:0; color:#102a43; font:800 20px Manrope }
        .security-close { width:30px; height:30px; border:0; border-radius:9px; background:#fff; color:#607385; font-size:20px; cursor:pointer }
        .security-dialog-body { padding:20px }
        .security-intro { margin:0 0 13px; color:#607385; font-size:11px; line-height:1.55 }
        .security-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px }
        .security-item { min-height:92px; padding:12px; border:1px solid #e2e8f0; border-radius:12px; background:#fff }
        .security-item b { display:grid; place-items:center; width:28px; height:28px; margin-bottom:8px; border-radius:9px; background:#e8faf4; color:#15966b; font-size:14px }
        .security-item strong { display:block; margin-bottom:4px; color:#102a43; font-size:11px }
        .security-item span { display:block; color:#607385; font-size:9px; line-height:1.45 }
        .security-tip { margin-top:12px; padding:12px; border-radius:11px; background:#f6f9fc; color:#607385; font-size:10px; line-height:1.45 }
        .security-tip strong { color:#102a43 }
        .security-dialog-footer { display:flex; justify-content:flex-end; padding:0 20px 20px }
        .security-understood { padding:9px 13px; border:0; border-radius:9px; background:#2563eb; color:#fff; font-size:10px; font-weight:700; cursor:pointer }
        .invoice-modal { position:fixed; inset:0; z-index:60; display:none; place-items:center; padding:18px; background:rgba(15,32,52,.58); backdrop-filter:blur(6px) }
        .invoice-modal.open { display:grid }
        .invoice-dialog { width:min(620px,100%); max-height:calc(100vh - 36px); overflow:auto; border-radius:20px; background:#fff; box-shadow:0 28px 80px rgba(15,23,42,.28) }
        .invoice-header { display:flex; justify-content:space-between; gap:16px; padding:22px 24px; background:linear-gradient(120deg,#10294d,#2563eb); color:#fff }
        .invoice-header small { display:block; color:#bfdbfe; font-size:9px; font-weight:800; letter-spacing:.12em; text-transform:uppercase }
        .invoice-header h2 { margin:5px 0 0; font:800 22px Manrope }
        .invoice-close { width:32px; height:32px; border:0; border-radius:9px; background:rgba(255,255,255,.16); color:#fff; font-size:20px; cursor:pointer }
        .invoice-body { padding:20px 24px }
        .invoice-brand { display:flex; justify-content:space-between; gap:20px; padding-bottom:17px; border-bottom:1px solid #e5ebf3 }
        .invoice-brand-logo { width:58px; height:42px; margin-bottom:7px; object-fit:contain; object-position:left center }
        .invoice-print-logo { display:none }
        .invoice-brand strong { display:block; color:#172f50; font:800 16px Manrope }
        .invoice-brand span { display:block; margin-top:4px; color:#71829e; font-size:9px }
        .invoice-meta { text-align:right; color:#71829e; font-size:9px; line-height:1.6 }
        .invoice-meta strong { display:block; color:#2563eb; font-size:11px }
        .invoice-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; margin-top:17px }
        .invoice-item { padding:12px; border:1px solid #e1e8f1; border-radius:11px; background:#f8fafc }
        .invoice-item span { display:block; color:#71829e; font-size:8px; text-transform:uppercase; letter-spacing:.06em }
        .invoice-item strong { display:block; margin-top:5px; color:#1c2d46; font-size:11px; overflow-wrap:anywhere }
        .invoice-total { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-top:14px; padding:15px; border-radius:12px; background:#edf5ff }
        .invoice-total span { color:#607895; font-size:10px }
        .invoice-total strong { color:#1456c5; font:800 18px Manrope }
        .invoice-footer { display:flex; justify-content:flex-end; gap:8px; padding:0 24px 22px }
        .invoice-footer button { padding:9px 13px; border:1px solid #d7e1ec; border-radius:9px; background:#fff; color:#29415f; font-size:10px; font-weight:700; cursor:pointer }
        .invoice-footer .invoice-print { border-color:#2563eb; background:#2563eb; color:#fff }
        @media(max-width:520px) { .invoice-grid { grid-template-columns:1fr } .invoice-brand { flex-direction:column } .invoice-meta { text-align:left } }
        @media print { body:has(.invoice-modal.open) > *:not(.invoice-modal) { display:none!important } body:has(.invoice-modal.open) .invoice-modal { position:static; display:block; padding:0; background:#fff } body:has(.invoice-modal.open) .invoice-dialog { width:100%; max-height:none; box-shadow:none } body:has(.invoice-modal.open) .invoice-close,body:has(.invoice-modal.open) .invoice-footer { display:none!important } body:has(.invoice-modal.open) .invoice-print-logo { display:block; width:110px; height:70px; margin-bottom:8px; object-fit:contain; object-position:left center } }
        .history-print-brand { display:none }
        @media(max-width:560px) { .security-grid { grid-template-columns:1fr } }
        @media(max-width:650px) { .history-hero { align-items:flex-start; flex-direction:column } .history-hero-actions { width:100% } .history-summary,.history-footer { grid-template-columns:1fr } .history-filters .history-action { margin-left:0 } }
        @media print { @page { margin:14mm } html,body { background:#fff!important } .portal,.portal .main,.history-page,.history-page .content { display:block!important; width:100%!important; min-width:0!important; margin:0!important; padding:0!important } body:has(.invoice-modal.open) .portal { display:none!important } .portal .sidebar,.portal .customer-shared-topbar,.history-hero,.history-filters,.history-footer,.pagination,.security-modal,.invoice-modal:not(.open) { display:none!important } .history-print-brand { display:flex; align-items:center; gap:14px; padding:0 0 14px; margin-bottom:16px; border-bottom:2px solid #173c68 } .history-print-brand img { display:block!important; width:76px; height:52px; object-fit:contain } .history-print-brand strong { display:block; color:#173c68; font:800 20px Arial,sans-serif } .history-print-brand span { display:block; margin-top:4px; color:#71829e; font:11px Arial,sans-serif } .history-summary { display:grid!important; grid-template-columns:repeat(2,1fr)!important; margin-bottom:16px!important; box-shadow:none!important } .history-summary .card { box-shadow:none!important; border:1px solid #dbe5f0!important } .history-table-panel { overflow:visible!important; padding:0!important; border:1px solid #dbe5f0; box-shadow:none!important } .history-table { width:100%!important; color:#000 } .history-table th,.history-table td { color:#000!important; font-size:9px!important } }
    </style>
</head>

<body>
    <div class="portal">
        <aside class="sidebar">
            <div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div>
            <nav class="nav"><a href="customer-dashboard.php">Dashboard</a><a href="customer-services.php">Layanan</a><a href="customer-orders.php">Pesanan Saya</a><a href="customer-payments.php">Pembayaran</a><a class="active" href="customer-payment-history.php">Riwayat Pembayaran</a></nav>
        </aside>
        <main class="main history-page">
            <?php include __DIR__ . '/customer-header.php'; ?>
            <section class="content">
                <div class="history-print-brand"><img src="../gambar/logo.png" alt="Logo Percetakan Andrean"><div><strong>Percetakan Andrean</strong><span>Riwayat Pembayaran Pelanggan</span></div></div>
                <div class="history-hero"><div><small>Riwayat transaksi</small><h2>Riwayat Pembayaran</h2><p>Kelola pengeluaran, tagihan, dan top-up saldo Anda dalam satu tempat.</p></div><div class="history-hero-actions"><a href="customer-payments.php" id="historyPayNow">Bayar Sekarang</a><a href="customer-payments.php">Metode Pembayaran</a></div></div>
                <div class="history-summary"><div class="card" tabindex="0" role="button"><span class="card-label">Pembayaran Berhasil Bulan Ini</span><strong id="total" class="card-value">Rp 0</strong></div><div class="card" tabindex="0" role="button"><span class="card-label">Menunggu Pembayaran</span><strong id="pending" class="card-value">Rp 0</strong></div></div>
                <div class="history-filters"><input id="historyFrom" type="date"><span>-</span><input id="historyTo" type="date"><select id="historyStatus"><option value="semua">Semua Status</option><option value="selesai">Berhasil</option><option value="pending">Menunggu</option><option value="terlewat">Terlewat</option><option value="menunggak">Menunggak</option><option value="batal">Batal</option><option value="gagal">Gagal</option></select><button class="history-action" id="historyPrint" type="button">Ekspor PDF</button></div>
                <div class="history-table-panel"><table class="table history-table"><thead><tr><th>ID Transaksi</th><th>Tanggal</th><th>Layanan / Deskripsi</th><th>Nominal</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="rows"></tbody></table><div class="pagination" id="pagination"></div></div>
                <div class="history-footer"><div class="history-note"><strong>Butuh bantuan transaksi?</strong>Jika Anda mengalami kendala dalam pembayaran atau top-up, hubungi tim finance kami.<a href="https://wa.me/62858888131348?text=Halo%20Finance%20Percetakan%20Andrean%2C%20saya%20ingin%20menanyakan%20transaksi%20pembayaran." target="_blank" rel="noopener noreferrer">Hubungi Finance Kami via WhatsApp &rarr;</a></div><div class="history-note"><strong>Keamanan Terjamin</strong>Setiap transaksi dilindungi oleh enkripsi dan standar keamanan yang berlaku.<a href="customer-payments.php">Pelajari Keamanan &rarr;</a></div></div>
            </section>
        </main>
    </div>
    <div class="security-modal" id="securityModal" role="dialog" aria-modal="true" aria-labelledby="securityTitle"><div class="security-dialog"><header class="security-dialog-header"><div><small>Percetakan Andrean</small><h2 id="securityTitle">Keamanan Terjamin</h2></div><button class="security-close" type="button" id="securityClose" aria-label="Tutup">&times;</button></header><div class="security-dialog-body"><p class="security-intro">Kami menjaga informasi pelanggan dan setiap transaksi agar pengalaman mencetak tetap nyaman, jelas, dan terpercaya.</p><div class="security-grid"><div class="security-item"><b>✓</b><strong>Data terlindungi</strong><span>Informasi akun dan detail pesanan dijaga dengan akses yang aman.</span></div><div class="security-item"><b>▣</b><strong>Pembayaran aman</strong><span>Setiap proses pembayaran dipantau dan dicatat sesuai status transaksi.</span></div><div class="security-item"><b>◉</b><strong>Privasi pelanggan</strong><span>Data Anda hanya digunakan untuk layanan, pesanan, dan dukungan yang diperlukan.</span></div><div class="security-item"><b>?</b><strong>Bantuan finance</strong><span>Tim finance siap membantu jika ada kendala atau transaksi yang perlu dikonfirmasi.</span></div></div><div class="security-tip"><strong>Tips keamanan:</strong> jangan membagikan kata sandi, kode OTP, atau bukti pembayaran kepada pihak yang tidak dikenal.</div></div><footer class="security-dialog-footer"><button class="security-understood" type="button" id="securityUnderstood">Mengerti</button></footer></div></div>
    <div class="invoice-modal" id="invoiceModal" role="dialog" aria-modal="true" aria-labelledby="invoiceTitle"><div class="invoice-dialog"><header class="invoice-header"><div><small>Invoice pembayaran</small><h2 id="invoiceTitle">Detail Transaksi</h2></div><button class="invoice-close" type="button" id="invoiceClose" aria-label="Tutup">&times;</button></header><div class="invoice-body"><div class="invoice-brand"><div><img class="invoice-print-logo" src="../gambar/logo.png" alt="Logo Percetakan Andrean"><strong>Percetakan Andrean</strong><span>Invoice resmi pembayaran pelanggan</span></div><div class="invoice-meta"><strong id="invoiceNumber">-</strong><span id="invoiceDate">-</span></div></div><div class="invoice-grid"><div class="invoice-item"><span>Layanan / Deskripsi</span><strong id="invoiceService">-</strong></div><div class="invoice-item"><span>Status</span><strong id="invoiceStatus">-</strong></div><div class="invoice-item"><span>Metode Pembayaran</span><strong id="invoiceMethod">-</strong></div><div class="invoice-item"><span>Nomor Referensi</span><strong id="invoiceReference">-</strong></div></div><div class="invoice-total"><span>Total pembayaran</span><strong id="invoiceAmount">Rp 0</strong></div></div><footer class="invoice-footer"><button type="button" id="invoiceCloseText">Tutup</button><button class="invoice-print" type="button" id="invoicePrint">Cetak Invoice</button></footer></div></div>
    <style>.history-empty-notice{position:fixed;inset:0;z-index:80;display:grid;visibility:hidden;place-items:center;padding:18px;background:rgba(9,27,48,.42);backdrop-filter:blur(7px);opacity:0;pointer-events:none;transition:opacity .2s ease,visibility .2s ease}.history-empty-notice.open{visibility:visible;opacity:1;pointer-events:auto}.history-empty-box{width:min(360px,100%);padding:28px 24px 22px;border:1px solid rgba(255,255,255,.85);border-radius:20px;background:#fff;text-align:center;box-shadow:0 24px 70px rgba(7,27,52,.25);transform:translateY(10px) scale(.98);transition:transform .2s ease}.history-empty-notice.open .history-empty-box{transform:translateY(0) scale(1)}.history-empty-icon{display:grid;place-items:center;width:58px;height:58px;margin:0 auto 15px;border-radius:18px;background:#eaf2ff;color:#2864df;font-size:25px;font-weight:800}.history-empty-box h3{margin:0;color:#183552;font:800 18px Manrope,sans-serif}.history-empty-box p{margin:8px 0 20px;color:#71829e;font-size:11px;line-height:1.5}.history-empty-box button{padding:10px 24px;border:0;border-radius:9px;background:linear-gradient(100deg,#173b6c,#2864df);color:#fff;font-size:11px;font-weight:700;cursor:pointer}</style><div class="history-empty-notice" id="historyEmptyNotice" role="dialog" aria-modal="true"><div class="history-empty-box"><div class="history-empty-icon">OK</div><h3>Tidak Ada Tagihan</h3><p>Semua pesanan Anda sudah lunas. Belum ada pembayaran yang perlu dilakukan saat ini.</p><button type="button" id="historyEmptyClose">Tutup</button></div></div>
    <script src="assets/pagination.js?v=20260930-compact-pages"></script>
    <script>
        let paymentRows = [];
        const money = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        const paymentStatusLabel = status => ({selesai: 'Berhasil', pending: 'Menunggu', terlewat: 'Terlewat', menunggak: 'Menunggak', batal: 'Batal', gagal: 'Gagal'})[status] || status || '-';
        const historyAmount = item => item.id === null ? item.total_harga : item.jumlah_bayar;
        const renderPaymentRow = x => `<tr><td>${x.no_pesanan}</td><td>${x.tanggal_pembayaran || '-'}</td><td>${x.no_pesanan || 'Transaksi pembayaran'}</td><td>${money(historyAmount(x))}</td><td>${x.bank || x.metode_pembayaran || '-'}</td><td><span class="history-status ${x.status}">${paymentStatusLabel(x.status)}</span></td><td><button class="invoice-action" type="button" onclick="openInvoiceById(${x.id === null ? 'null' : x.id})">Invoice</button></td></tr>`;
        const historySummaryCards = document.querySelectorAll('.history-summary .card');
        historySummaryCards.forEach(card => {
            const toggleActive = () => {
                const wasActive = card.classList.contains('is-active');
                historySummaryCards.forEach(activeCard => activeCard.classList.remove('is-active'));
                if (!wasActive) card.classList.add('is-active');
            };
            card.addEventListener('click', toggleActive);
            card.addEventListener('keydown', event => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                toggleActive();
            });
        });
        const invoiceModal = document.getElementById('invoiceModal');
        function openInvoiceById(id) {
            const payment = paymentRows.find(item => Number(item.id) === Number(id));
            if (!payment) return;
            document.getElementById('invoiceNumber').textContent = `INV-${String(payment.id).padStart(5, '0')}`;
            document.getElementById('invoiceDate').textContent = payment.tanggal_pembayaran || '-';
            document.getElementById('invoiceService').textContent = payment.no_pesanan || 'Transaksi pembayaran';
            document.getElementById('invoiceStatus').textContent = paymentStatusLabel(payment.status);
            document.getElementById('invoiceMethod').textContent = payment.bank || payment.metode_pembayaran || '-';
            document.getElementById('invoiceReference').textContent = payment.nomor_referensi || 'Tidak ada';
            document.getElementById('invoiceAmount').textContent = money(historyAmount(payment));
            invoiceModal.classList.add('open');
        }
        function closeInvoice() { invoiceModal.classList.remove('open'); }
        document.getElementById('invoiceClose').addEventListener('click', closeInvoice);
        document.getElementById('invoiceCloseText').addEventListener('click', closeInvoice);
        invoiceModal.addEventListener('click', event => { if (event.target === invoiceModal) closeInvoice(); });
        document.getElementById('invoicePrint').addEventListener('click', () => window.print());
        function renderHistory() {
            const from = document.getElementById('historyFrom').value;
            const to = document.getElementById('historyTo').value;
            const status = document.getElementById('historyStatus').value;
            const filtered = paymentRows.filter(item => (!from || item.tanggal_pembayaran >= from) && (!to || item.tanggal_pembayaran <= to) && (status === 'semua' || item.status === status));
            renderPaginated(filtered, renderPaymentRow, document.getElementById('rows'), document.getElementById('pagination'), 10);
        }
        fetch('../api/customer-payments.php?action=list').then(r => r.json()).then(data => {
            paymentRows = data.data || [];
            const sum = items => items.reduce((value, item) => value + Number(historyAmount(item) || 0), 0);
            document.getElementById('total').textContent = money(sum(paymentRows.filter(x => x.status === 'selesai')));
            document.getElementById('pending').textContent = money(sum(paymentRows.filter(x => x.status === 'pending')));
            renderHistory();
        });
        ['historyFrom','historyTo','historyStatus'].forEach(id => document.getElementById(id).addEventListener('change', renderHistory));
        document.getElementById('historyPrint').addEventListener('click', () => { const title = document.title; const from = document.getElementById('historyFrom').value; const to = document.getElementById('historyTo').value; const status = document.getElementById('historyStatus').value; const filtered = paymentRows.filter(item => (!from || item.tanggal_pembayaran >= from) && (!to || item.tanggal_pembayaran <= to) && (status === 'semua' || item.status === status)); document.getElementById('rows').innerHTML = filtered.map(renderPaymentRow).join('') || '<tr><td colspan="7">Belum ada data pembayaran.</td></tr>'; document.getElementById('pagination').innerHTML = ''; document.title = 'Riwayat-Pembayaran'; window.print(); window.setTimeout(() => { document.title = title; renderHistory(); }, 500); });
        const securityModal = document.getElementById('securityModal');
        function closeSecurity() { securityModal.classList.remove('open'); }
        document.querySelector('.history-note:nth-child(2) a').addEventListener('click', event => { event.preventDefault(); securityModal.classList.add('open'); });
        document.getElementById('securityClose').addEventListener('click', closeSecurity);
        document.getElementById('securityUnderstood').addEventListener('click', closeSecurity);
        securityModal.addEventListener('click', event => { if (event.target === securityModal) closeSecurity(); });
        const historyPayNow = document.getElementById('historyPayNow');
        const historyEmptyNotice = document.getElementById('historyEmptyNotice');
        const closeHistoryEmpty = () => historyEmptyNotice.classList.remove('open');
        document.getElementById('historyEmptyClose').addEventListener('click', closeHistoryEmpty);
        historyEmptyNotice.addEventListener('click', event => { if (event.target === historyEmptyNotice) closeHistoryEmpty(); });
        document.addEventListener('keydown', event => { if (event.key === 'Escape') closeHistoryEmpty(); });
        historyPayNow.addEventListener('click', async event => {
            event.preventDefault();
            try {
                const response = await fetch('../api/customer-orders.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'list'}) });
                const result = await response.json();
                const payableOrder = (result.data || []).find(item => !['selesai', 'batal'].includes(item.status) && Number(item.sisa || 0) > 0);
                if (payableOrder) { window.location.href = 'customer-payments.php'; return; }
            } catch (error) {}
            historyEmptyNotice.classList.add('open');
        });
    </script>
</body>

</html>