<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pelanggan</title>
    <link rel="stylesheet" href="assets/app.css?v=20260909-15">
    <link rel="stylesheet" href="assets/pagination.css?v=20260909-3">
    <style>
        .customers-page{padding-top:12px!important}.customer-hero{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:18px 20px;margin-bottom:18px;border:1px solid #dce7f6;border-radius:17px;background:linear-gradient(110deg,#fff 0%,#f5f9ff 58%,#e8f1ff 100%);box-shadow:0 13px 28px rgba(15,31,60,.06)}.customer-hero .eyebrow{margin:0 0 5px;color:#2e6ee0;font-size:8px}.customer-hero h1{margin:0;color:#16304e;font:800 21px Manrope,sans-serif}.customer-hero p{margin:4px 0 0;color:#6d809d;font-size:10px}.customer-actions{display:flex;gap:7px;flex-wrap:wrap}.customer-actions button{padding:8px 11px;border:0;border-radius:9px;background:#fff;color:#29415f;font-size:9px;font-weight:700;cursor:pointer;box-shadow:0 2px 7px rgba(30,63,103,.06)}.customer-actions .primary{background:#1e57c8;color:#fff}.customer-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:18px}.customer-stat{position:relative;min-height:82px;padding:15px 16px 12px 61px;overflow:hidden;border:1px solid #e1e8f2;border-radius:14px;background:#fff;box-shadow:0 8px 18px rgba(15,31,60,.05)}.customer-stat:after{content:'';position:absolute;right:-18px;bottom:-30px;width:70px;height:70px;border-radius:50%;background:#f0f4fc}.customer-stat i{position:absolute;left:16px;top:22px;display:grid;place-items:center;width:27px;height:27px;border-radius:9px;background:#e8f0ff;color:#4b61a7;font-style:normal;font-size:11px}.customer-stat:nth-child(2) i{background:#fff0e1;color:#b77241}.customer-stat:nth-child(3) i{background:#e7f3ff;color:#3a82cb}.customer-stat span{display:block;color:#71829e;font-size:8px;letter-spacing:.1em;text-transform:uppercase}.customer-stat strong{display:block;margin-top:7px;color:#17304e;font:800 19px Manrope,sans-serif}.customer-stat small{display:block;margin-top:4px;color:#72839d;font-size:8px}.customer-stat small.good{color:#249462}.customer-workspace{overflow:hidden;border:1px solid #e1e8f2;border-radius:15px;background:#fff;box-shadow:0 8px 18px rgba(15,31,60,.05)}.customer-filters{display:grid;grid-template-columns:minmax(220px,1.35fr) minmax(150px,.7fr) auto;align-items:end;gap:12px;padding:15px 16px;border-bottom:1px solid #e5ebf3}.customer-field{display:grid;gap:5px}.customer-field label{color:#7486a1;font-size:8px}.customer-field input,.customer-field select{width:100%;padding:9px 10px;border:1px solid #d8e3f1;border-radius:8px;outline:0;background:#fff;color:#314761;font:9px 'DM Sans',sans-serif}.customer-filter-button{padding:9px 16px;border:0;border-radius:8px;background:#183451;color:#fff;font-size:9px;font-weight:700;cursor:pointer}.customer-tabs{display:flex;gap:8px;padding:10px 16px 12px}.customer-tabs button{padding:7px 12px;border:1px solid #dce6f1;border-radius:99px;background:#f8fbff;color:#536985;font-size:8px;cursor:pointer}.customer-tabs button.active{border-color:#193653;background:#193653;color:#fff}.customer-table-wrap{overflow:auto}.customer-table{width:100%;min-width:760px;border-collapse:collapse}.customer-table th,.customer-table td{padding:10px 12px;border-bottom:1px solid #e8edf4;text-align:left;white-space:nowrap}.customer-table th{background:#f5f8fc;color:#7187a3;font-size:7px;letter-spacing:.08em;text-transform:uppercase}.customer-table td{color:#30445f;font-size:9px}.customer-table td:first-child{color:#425a78}.customer-name{display:flex;align-items:center;gap:8px}.customer-avatar{display:grid;place-items:center;width:27px;height:27px;border-radius:50%;background:#2864df;color:#fff;font-size:9px;font-weight:800}.customer-name strong{display:block;color:#263c58;font-size:9px}.customer-name small{display:block;margin-top:2px;color:#7d8da5;font-size:7px}.customer-contact small{display:block;margin-top:2px;color:#71839d;font-size:7px}.customer-status{display:inline-flex;padding:5px 13px;border-radius:99px;background:#daf7e5;color:#25834f;font-size:8px;font-weight:700}.customer-status.inactive{background:#eef1f5;color:#778397}.customer-action{padding:6px 9px;border:0;border-radius:6px;font-size:8px;font-weight:700;cursor:pointer}.customer-action.edit{background:#dceaff;color:#2764c7}.customer-action.delete{margin-left:4px;background:#ffe0e0;color:#c34f4f}.customer-footer{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 12px;color:#788aa3;font-size:8px}.customer-footer .pagination{margin:0}.customer-footer .pagination span{display:none}.customer-footer .pagination button{padding:5px 8px;border-radius:7px;font-size:8px}@media(max-width:760px){.customer-hero{display:block}.customer-actions{margin-top:12px}.customer-stats{grid-template-columns:1fr}.customer-filters{grid-template-columns:1fr}.customer-filter-button{width:max-content}}
        .customer-print-header{display:none}
        @media print {
            @page{size:A4 portrait;margin:15mm}
            body,body.admin-dashboard,.admin-dashboard .main{background:#fff!important}
            .sidebar,.admin-shell-header,.customer-hero,.customer-stats,.customer-filters,.customer-tabs,.customer-footer{display:none!important}
            .admin-dashboard>.app>.main{padding:0!important}
            .customers-page{padding:0!important}
            .customer-workspace{display:block!important;overflow:visible!important;border:0!important;box-shadow:none!important}
            .customer-print-header{display:flex;align-items:center;gap:16px;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid #17304e}
            .customer-print-header img{width:150px;height:auto;max-height:58px;object-fit:contain}
            .customer-print-header h1{margin:0;color:#17304e;font:800 20px Manrope,sans-serif}
            .customer-print-header p{margin:4px 0 0;color:#71829e;font-size:10px}
            .customer-table-wrap{overflow:visible!important}
            .customer-table{min-width:0!important;width:100%!important;border-collapse:collapse}
            .customer-table th,.customer-table td{padding:8px 7px;border:1px solid #d9e2ec;font-size:9px;white-space:normal}
            .customer-table th:first-child,.customer-table td:first-child,.customer-table th:last-child,.customer-table td:last-child{display:none}
            .customer-table th{background:#eef3f8!important;color:#17304e;-webkit-print-color-adjust:exact;print-color-adjust:exact}
            .customer-avatar{display:none}
            .customer-name strong,.customer-name small,.customer-contact small{display:block}
            .customer-status{padding:3px 7px;color:#087443!important;background:#e8f5ee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
        }
        .customer-delete-modal{position:fixed;inset:0;z-index:300;display:grid;place-items:center;padding:20px;background:rgba(12,28,50,.52);backdrop-filter:blur(6px)}.customer-delete-box{width:min(390px,100%);padding:28px 27px 24px;border:1px solid #e1e9f4;border-radius:20px;background:#fff;box-shadow:0 24px 70px rgba(10,30,60,.25);text-align:center}.customer-delete-icon{display:grid;place-items:center;width:52px;height:52px;margin:0 auto 15px;border-radius:16px;background:#fff0e6;color:#d56832;font-size:25px}.customer-delete-box h2{margin:0;color:#183552;font:800 18px Manrope,sans-serif}.customer-delete-box p{margin:8px 0 22px;color:#71829e;font-size:10px;line-height:1.6}.customer-delete-actions{display:flex;justify-content:center;gap:9px}.customer-delete-actions button{min-width:104px;padding:10px 15px;border:1px solid #d9e4ef;border-radius:9px;background:#fff;color:#536982;font-size:10px;font-weight:700;cursor:pointer}.customer-delete-actions .confirm{border-color:#d95757;background:#d95757;color:#fff;box-shadow:0 7px 15px rgba(217,87,87,.2)}
    </style>
</head>

<body class="admin-dashboard">
    <div class="app">
        <aside class="sidebar">
            <div class="brand"><small>Workspace Admin</small><strong>Percetakan Andrean</strong></div>
            <nav class="nav"><a href="admin.php">Dashboard</a><a class="active" href="customers.php">Pelanggan</a><a href="services.php">Layanan Cetak</a><a href="orders.php">Pesanan</a><a href="payments.php">Pembayaran</a><a href="monitoring.php">Monitoring Jatuh Tempo</a><a href="prediction.php">Analisis Prediksi</a><a href="activity.php">Laporan</a><a href="activity.php">Histori</a></nav>
        </aside>
        <main class="main">
            <section class="content customers-page">
                <header class="customer-hero"><div><p class="eyebrow">Dashboard &nbsp;›&nbsp; Data Pelanggan</p><h1>Data Pelanggan</h1><p>Kelola database pelanggan dan histori cetak mereka.</p></div><div class="customer-actions"><button type="button" id="exportExcel">Export Excel</button><button type="button" id="exportCsv">Export PDF</button><button class="primary" type="button" id="importButton">Tambah Pelanggan</button><input id="importFile" type="file" name="file" accept=".csv,text/csv" hidden></div></header>
                <div class="customer-print-header"><img src="assets/portfolio/logo.png" alt="Logo Percetakan Andrean"><div><h1>Data Pelanggan</h1><p>Percetakan Andrean</p></div></div>
                <div class="customer-stats"><div class="customer-stat"><i>&#9673;</i><span>Total Pelanggan</span><strong id="totalCustomers">0</strong><small class="good">+12% dari bulan lalu</small></div><div class="customer-stat"><i>&#128188;</i><span>Pelanggan Aktif</span><strong id="activeCustomers">0</strong><small>73% Retention Rate</small></div><div class="customer-stat"><i>NEW</i><span>Pelanggan Baru</span><strong id="newCustomers">0</strong><small>Target: 15/hari</small></div></div>
                <div class="customer-workspace"><div class="customer-filters"><div class="customer-field"><label for="search">Cari pelanggan</label><input id="search" type="search" placeholder="Cari nama, ID, atau email..."></div><div class="customer-field"><label for="sort">Urutkan:</label><select id="sort"><option value="newest">Terbaru Bergabung</option><option value="name">Nama A-Z</option><option value="oldest">Terlama Bergabung</option></select></div><button class="customer-filter-button" id="filterButton" type="button">Filter</button></div><div class="customer-tabs"><button class="active" data-status="all" type="button">Semua</button><button data-status="aktif" type="button">Aktif</button><button data-status="nonaktif" type="button">Nonaktif</button></div><div class="customer-table-wrap">
                        <table class="customer-table">
                            <thead>
                                <tr>
                                    <th></th><th>ID Pelanggan</th><th>Nama Pelanggan</th>
                                    <th>Kontak</th>
                                    <th>Alamat</th>
                                    <th>Tgl Bergabung</th><th>Status</th><th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="rows"></tbody>
                        </table>
                    </div><div class="customer-footer"><span id="resultCount">Memuat data pelanggan...</span><div class="pagination" id="pagination"></div></div></div>
            </section>
        </main>
    </div>
    <script src="assets/pagination.js?v=20260909-2"></script>
    <script>
        const body = document.getElementById('rows');
        const search = document.getElementById('search');
        const sort = document.getElementById('sort');
        const resultCount = document.getElementById('resultCount');
        let customers = [];
        let activeStatus = 'all';
        const esc = value => String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [char]));
        const initials = name => String(name || '?').trim().split(/\s+/).slice(0, 2).map(part => part[0]).join('').toUpperCase();
        const formatDate = value => value ? new Date(value).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}) : '-';
        async function confirmDeleteCustomer(customerId) {
            const confirmed = await new Promise(resolve => {
                const modal = document.createElement('div');
                modal.className = 'customer-delete-modal';
                modal.innerHTML = '<div class="customer-delete-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle"><div class="customer-delete-icon">!</div><h2 id="deleteTitle">Hapus pelanggan?</h2><p>Data pelanggan akan dinonaktifkan dan tidak tampil sebagai pelanggan aktif.</p><div class="customer-delete-actions"><button type="button" class="cancel">Batal</button><button type="button" class="confirm">Ya, Hapus</button></div></div>';
                const close = value => { modal.remove(); resolve(value); };
                modal.querySelector('.cancel').addEventListener('click', () => close(false));
                modal.querySelector('.confirm').addEventListener('click', () => close(true));
                modal.addEventListener('click', event => { if (event.target === modal) close(false); });
                document.body.append(modal);
                modal.querySelector('.cancel').focus();
            });
            if (!confirmed) return;
            const response = await fetch('../api/get-customers.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete', id:customerId})});
            const result = await response.json();
            if (!result.success) window.alert(result.message || 'Pelanggan gagal dihapus.');
            else window.location.reload();
        }
        function renderCustomers() {
            const query = search.value.toLowerCase().trim();
            const filtered = customers.filter(customer => activeStatus === 'all' || customer.status === activeStatus).filter(customer => `${customer.id} ${customer.nama_pemilik} ${customer.email || ''}`.toLowerCase().includes(query)).sort((a, b) => sort.value === 'name' ? a.nama_pemilik.localeCompare(b.nama_pemilik) : sort.value === 'oldest' ? String(a.created_at).localeCompare(String(b.created_at)) : String(b.created_at).localeCompare(String(a.created_at)));
            resultCount.textContent = `Menampilkan ${filtered.length ? 1 : 0} - ${Math.min(filtered.length, 10)} dari ${filtered.length} pelanggan`;
            renderPaginated(filtered, customer => `<tr><td><input type="checkbox" aria-label="Pilih ${esc(customer.nama_pemilik)}"></td><td>CUST-${String(customer.id).padStart(5,'0')}</td><td><div class="customer-name"><span class="customer-avatar">${initials(customer.nama_pemilik)}</span><span><strong>${esc(customer.nama_pemilik)}</strong><small>${esc(customer.tipe_pelanggan || 'Umum')}</small></span></div></td><td class="customer-contact">${esc(customer.no_telepon || '-')}<small>${esc(customer.email || '-')}</small></td><td>${esc([customer.alamat, customer.kota].filter(Boolean).join(', ') || '-')}</td><td>${formatDate(customer.created_at)}</td><td><span class="customer-status ${customer.status !== 'aktif' ? 'inactive' : ''}">${esc(customer.status || 'nonaktif')}</span></td><td><button class="customer-action edit" data-customer-id="${customer.id}" type="button">Edit</button><button class="customer-action delete" data-customer-id="${customer.id}" type="button">Hapus</button></td></tr>`, body, document.getElementById('pagination'));
            body.querySelectorAll('.customer-action').forEach(button => button.addEventListener('click', () => {
                const customerId = Number(button.dataset.customerId);
                if (button.classList.contains('delete')) confirmDeleteCustomer(customerId);
                else window.openCustomerEdit(customerId);
            }));
        }
        async function load() { const result = await (await fetch('../api/get-customers.php')).json(); customers = result.data || []; document.getElementById('totalCustomers').textContent = customers.length; document.getElementById('activeCustomers').textContent = customers.filter(customer => customer.status === 'aktif').length; document.getElementById('newCustomers').textContent = customers.filter(customer => new Date(customer.created_at).getMonth() === new Date().getMonth()).length; renderCustomers(); }
        search.addEventListener('input', renderCustomers); sort.addEventListener('change', renderCustomers); document.getElementById('filterButton').addEventListener('click', renderCustomers); document.querySelectorAll('.customer-tabs button').forEach(button => button.addEventListener('click', () => { document.querySelectorAll('.customer-tabs button').forEach(item => item.classList.remove('active')); button.classList.add('active'); activeStatus = button.dataset.status; renderCustomers(); }));
        document.getElementById('importFile').addEventListener('change', async event => { if (!event.target.files[0]) return; const formData = new FormData(); formData.append('file', event.target.files[0]); const result = await (await fetch('../api/import-customers.php', {method:'POST', body:formData})).json(); if (!result.success) alert(result.message || 'Import gagal.'); event.target.value = ''; load(); });
        document.getElementById('exportExcel').addEventListener('click', () => { const table = document.querySelector('.customer-table').cloneNode(true); table.querySelectorAll('tr').forEach(row => { if (row.cells.length > 2) { row.deleteCell(row.cells.length - 1); row.deleteCell(0); } row.querySelectorAll('input').forEach(input => input.replaceWith(document.createTextNode(''))); }); const workbook = `<html><head><meta charset="utf-8"><style>table{border-collapse:collapse}th,td{border:1px solid #b7c5d6;padding:6px 9px}th{background:#e8f0f8}</style></head><body><h2>Data Pelanggan - Percetakan Andrean</h2>${table.outerHTML}</body></html>`; const link = document.createElement('a'); link.href = URL.createObjectURL(new Blob([workbook], {type:'application/vnd.ms-excel'})); link.download = 'data-pelanggan.xls'; link.click(); URL.revokeObjectURL(link.href); }); document.getElementById('exportCsv').addEventListener('click', () => { const page = document.querySelector('#pagination span')?.textContent || 'Halaman 1'; document.title = `Data Pelanggan - ${page}`; window.print(); setTimeout(() => { document.title = 'Pelanggan'; }, 500); });
        load();
    </script><script src="assets/admin-shell.js?v=20260910-footer-1"></script>
</body>

</html>