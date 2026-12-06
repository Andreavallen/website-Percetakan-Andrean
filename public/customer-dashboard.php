<?php session_start();
if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
}
$customerName = trim((string)($_SESSION['nama_lengkap'] ?? 'Pelanggan')) ?: 'Pelanggan';
$customerInitials = strtoupper(substr($customerName, 0, 2));
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Pelanggan - Percetakan Andrean</title>
    <link rel="stylesheet" href="assets/app.css?v=20260909-12">
    <style>
        .portal {
            min-height: 100vh;
            display: flex
        }

        .portal .sidebar {
            width: 250px;
            flex: 0 0 250px
        }

        .portal .nav a.active {
            background: rgba(148, 191, 235, .14);
            color: #fff
        }

        .progress {
            height: 7px;
            background: #e7eef6;
            border-radius: 99px;
            overflow: hidden
        }

        .progress i {
            display: block;
            height: 100%;
            width: 45%;
            background: #2563eb
        }

        .order-list {
            display: grid;
            gap: 10px;
            margin-top: 18px
        }

        .order {
            padding: 15px;
            border: 1px solid var(--line);
            border-radius: 13px;
            display: flex;
            justify-content: space-between;
            gap: 16px
        }

        .order small {
            display: block;
            color: var(--muted);
            margin-top: 4px
        }

        .pill {
            padding: 5px 9px;
            border-radius: 99px;
            background: #e0edff;
            color: #1d4ed8;
            font-size: 12px
        }

        .portal .main {
            min-width: 0
        }

        .dashboard-page .content {
            max-width: none
        }

        .dashboard-stat {
            cursor: pointer;
            transition: background .2s ease, color .2s ease, border-color .2s ease, box-shadow .2s ease
        }

        .dashboard-stat:focus-visible {
            outline: 2px solid #2e6ee0;
            outline-offset: 3px
        }

        .dashboard-stat.is-active {
            border-color: #173c68;
            background: #173c68;
            box-shadow: 0 12px 24px rgba(23, 60, 104, .24);
            color: #fff
        }

        .dashboard-stat.is-active b,
        .dashboard-stat.is-active span,
        .dashboard-stat.is-active strong,
        .dashboard-stat.is-active small {
            color: #fff
        }

        .production-row.cancelled b {
            color: #dc2626
        }

        .production-row.cancelled em {
            background: #dc2626
        }

        .production-row span {
            min-width: 0;
            overflow-wrap: anywhere
        }

        .production-row span small {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 8px
        }

        @media(max-width:700px) {
            .portal {
                display: block
            }

            .portal .sidebar {
                width: 100%;
                min-height: auto
            }
        }
    </style>
</head>

<body>
    <div class="portal">
        <aside class="sidebar customer-sidebar">
            <div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div>
            <nav class="nav"><a class="active" href="customer-dashboard.php">Dashboard</a><a href="customer-services.php">Layanan</a><a href="customer-orders.php">Pesanan Saya</a><a href="customer-payments.php">Pembayaran</a><a href="customer-payment-history.php">Riwayat Pembayaran</a></nav>
        </aside>
        <main class="main dashboard-main">
            <header class="topbar customer-shared-topbar">
                <label class="dashboard-search"><span>⌕</span><input type="search" placeholder="Cari pesanan atau layanan..." aria-label="Cari pesanan atau layanan"></label>
                <div class="topbar-actions"><div class="customer-notification-wrap"><button class="topbar-icon customer-notification-button" type="button" aria-label="Notifikasi"></button></div><div class="account-menu-wrap"><button class="account-chip" id="accountToggle" type="button" aria-expanded="false"><b id="accountInitials"><?= htmlspecialchars($customerInitials) ?></b><span id="accountName"><?= htmlspecialchars($customerName) ?><small>Dashboard</small></span><i>⌄</i></button><div class="account-menu" id="accountMenu"><div class="account-menu-head"><b id="menuInitials"><?= htmlspecialchars($customerInitials) ?></b><span id="menuName"><?= htmlspecialchars($customerName) ?><small>Dashboard</small></span></div><a href="profile.php">Profil</a><a href="../api/logout.php">Keluar</a></div></div></div>
            </header>
            <section class="content dashboard-page">
                <div class="customer-greeting">
                    <h2 class="page-title">Selamat Datang Kembali, <span id="customerDisplayName"><?= htmlspecialchars($customerName) ?></span></h2>
                    <p class="page-subtitle">Pantau status produksi dan kontrol pesanan Anda dengan mudah.</p>
                </div>
                <div class="dashboard-stats">
                    <div class="dashboard-stat" tabindex="0" role="button"><b>◈</b><span>Pesanan aktif</span><strong id="active">0</strong><small>✓ 2 hari menunggu lalu</small></div>
                    <div class="dashboard-stat" tabindex="0" role="button"><b>⌛</b><span>Menunggu pembayaran</span><strong id="pending">0</strong><small class="warning">⚠ Segera selesaikan pembayaran</small></div>
                    <div class="dashboard-stat" tabindex="0" role="button"><b>✓</b><span>Pesanan selesai</span><strong id="done">0</strong><small>Total cetakan tahun ini</small></div>
                </div>
                <div class="dashboard-actions">
                    <a href="customer-payments.php"><strong>Pembayaran</strong><span>Akses pembayaran dan status tagihan Anda langsung dari dashboard.</span><b>Buka Pembayaran</b></a>
                    <a href="customer-orders.php"><strong>Tagihan Saya</strong><span>Cek pembayaran yang masih tertunda dan lihat bukti transaksi.</span><b>Cek Tagihan</b></a>
                </div>
                <div class="dashboard-section-heading"><h2>Pesanan Terbaru</h2><a href="customer-orders.php">Lihat Semua</a></div>
                <div class="dashboard-table-wrap">
                    <table class="dashboard-table"><thead><tr><th>ID Pesanan</th><th>Layanan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="orders"><tr><td colspan="5" class="empty-state">Memuat data...</td></tr></tbody></table>
                </div>
                <div class="dashboard-lower-grid">
                    <a class="dashboard-promo" href="customer-services.php"><small>PROMO</small><strong>Pesan 100+ Diskon 10%</strong><span>Pesan Sekarang</span></a>
                    <div class="production-panel"><h2>Produksi Berjalan</h2><div id="productionRows"><p class="empty-state">Memuat progres pesanan...</p></div></div>
                </div>
            </section>
        </main>
    </div>
    <script>
        const dashboardStats = document.querySelectorAll('.dashboard-stats .dashboard-stat');
        dashboardStats.forEach(card => {
            const toggleActive = () => {
                const wasActive = card.classList.contains('is-active');
                dashboardStats.forEach(activeCard => activeCard.classList.remove('is-active'));
                if (!wasActive) card.classList.add('is-active');
            };
            card.addEventListener('click', toggleActive);
            card.addEventListener('keydown', event => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                toggleActive();
            });
        });

        const productionProgress = {antrian: 0, printing: 20, finishing: 40, ready: 60, dikirim: 80, selesai: 100, batal: 0};
        const productionStatusLabels = {antrian: 'Menunggu', printing: 'Proses Produksi', finishing: 'Finishing', ready: 'Siap Diambil', dikirim: 'Dikirim', selesai: 'Selesai', batal: 'Batal'};
        const productionRows = document.getElementById('productionRows');
        function renderProductionProgress(list) {
            const sortedOrders = [...list].sort((first, second) => {
                const dateDifference = new Date(second.tanggal_pesan || 0) - new Date(first.tanggal_pesan || 0);
                return dateDifference || Number(second.id || 0) - Number(first.id || 0);
            });
            const activeOrders = sortedOrders.filter(order => !['selesai', 'batal'].includes(order.status)).slice(0, 2);
            const finishedOrders = sortedOrders.filter(order => ['selesai', 'batal'].includes(order.status)).slice(0, 2);
            const displayedOrders = [...activeOrders, ...finishedOrders].sort((first, second) => {
                const dateDifference = new Date(second.tanggal_pesan || 0) - new Date(first.tanggal_pesan || 0);
                return dateDifference || Number(second.id || 0) - Number(first.id || 0);
            });
            productionRows.innerHTML = displayedOrders.map(order => {
                const progress = productionProgress[order.status] ?? 0;
                const label = productionStatusLabels[order.status] || order.status || 'Menunggu';
                const statusClass = order.status === 'batal' ? ' cancelled' : '';
                return `<div class="production-row${statusClass}"><span>${order.produk || 'Pesanan cetak'} (#${order.no_pesanan || '-'})<small>${label}</small></span><b>${label === 'Batal' ? 'Batal' : `${progress}%`}</b><i><em style="width:${progress}%"></em></i></div>`;
            }).join('') || '<p class="empty-state">Belum ada progres pesanan.</p>';
        }
        async function refreshProductionProgress() {
            try {
                const response = await fetch('../api/customer-orders.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    cache: 'no-store',
                    body: JSON.stringify({action: 'list'})
                });
                const result = await response.json();
                if (response.ok && result.success) renderProductionProgress(result.data || []);
            } catch (error) {}
        }

        Promise.all([fetch('../api/customer-orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'list'
            })
        }).then(r => r.json()), fetch('../api/customer-payments.php?action=list').then(r => r.json()), fetch('../api/customer-profile.php?action=get').then(r => r.json())]).then(([orders, payments, profile]) => {
            const list = orders.data || [];
            const profileData = profile.data || {};
            const fullName = String(profileData.nama_lengkap || '').trim();
            const companyName = String(profileData.nama_perusahaan || '').trim();
            const accountName = fullName || companyName || <?= json_encode($customerName) ?>;
            const displayName = companyName || fullName || accountName;
            const initials = accountName.slice(0, 2).toUpperCase();
            document.getElementById('accountName').firstChild.textContent = accountName;
            document.getElementById('menuName').firstChild.textContent = accountName;
            document.getElementById('accountInitials').textContent = initials;
            document.getElementById('menuInitials').textContent = initials;
            document.getElementById('customerDisplayName').textContent = displayName;
            active.textContent = list.filter(x => !['selesai', 'batal'].includes(x.status)).length;
            pending.textContent = list.filter(x => Number(x.sisa || 0) > 0 && !['selesai', 'batal'].includes(x.status)).length;
            done.textContent = list.filter(x => x.status === 'selesai').length;
            const recentOrders = [...list].sort((first, second) => {
                const dateDifference = new Date(second.tanggal_pesan || 0) - new Date(first.tanggal_pesan || 0);
                return dateDifference || Number(second.id || 0) - Number(first.id || 0);
            }).slice(0, 5);
            document.getElementById('orders').innerHTML = recentOrders.map(x => { const lateDays = Number(x.sisa || 0) > 0 && x.payment_deadline ? Math.floor((Date.now() - new Date(x.payment_deadline).getTime()) / 86400000) : 0; const paymentStatus = lateDays > 7 ? 'Menunggak' : lateDays > 0 ? 'Terlewat' : x.status; return `<tr><td><strong>${x.no_pesanan}</strong></td><td>${x.produk || 'Pesanan cetak'}</td><td>${x.tanggal_pesan || '-'}</td><td><span class="dashboard-status ${lateDays > 0 ? 'payment-late' : ''}">${paymentStatus}</span></td><td><a href="customer-orders.php?detail=${encodeURIComponent(x.id)}">Detail</a></td></tr>`; }).join('') || '<tr><td colspan="5" class="empty-state">Belum ada pesanan untuk akun ini.</td></tr>'
            renderProductionProgress(list);
        })

        window.setInterval(refreshProductionProgress, 15000);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') refreshProductionProgress();
        });

        const accountToggle = document.getElementById('accountToggle');
        const accountMenu = document.getElementById('accountMenu');
        accountToggle.addEventListener('click', event => {
            event.stopPropagation();
            const isOpen = accountMenu.classList.toggle('open');
            accountToggle.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('click', event => {
            if (!event.target.closest('.account-menu-wrap')) {
                accountMenu.classList.remove('open');
                accountToggle.setAttribute('aria-expanded', 'false');
            }
        });
    </script><script src="assets/customer-notifications.js"></script>
</body>

</html>