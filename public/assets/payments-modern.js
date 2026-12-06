document.addEventListener('DOMContentLoaded', () => {
    const content = document.querySelector('.main > .content');
    const legacyCard = document.querySelector('.payment-card');
    if (!content || !legacyCard) return;

    const main = legacyCard.closest('.main');
    fetch('customer-header.php').then(response => response.text()).then(markup => {
        const template = document.createElement('template');
        template.innerHTML = markup;
        const header = template.content.querySelector('.customer-shared-topbar');
        if (!header || main.querySelector('.customer-shared-topbar')) return;
        main.prepend(header);
        const notificationScript = document.createElement('script');
        notificationScript.src = 'assets/customer-notifications.js?v=20260930-payment-verified';
        document.body.append(notificationScript);
        const toggle = header.querySelector('[data-account-toggle]');
        const menu = header.querySelector('[data-account-menu]');
        toggle.addEventListener('click', event => { event.stopPropagation(); const open = menu.classList.toggle('open'); toggle.setAttribute('aria-expanded', String(open)); });
        document.addEventListener('click', event => { if (!event.target.closest('.account-menu-wrap')) { menu.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); } });
        fetch('../api/customer-profile.php?action=get').then(result => result.json()).then(profile => {
            const data = profile.data || {};
            const name = String(data.nama_lengkap || data.nama_perusahaan || 'Pelanggan').trim();
            const initials = name.slice(0, 2).toUpperCase();
            header.querySelector('[data-account-name]').firstChild.textContent = name;
            header.querySelector('[data-menu-name]').firstChild.textContent = name;
            header.querySelector('[data-account-initials]').textContent = initials;
            header.querySelector('[data-menu-initials]').textContent = initials;
        }).catch(() => {});
    }).catch(() => {});

    legacyCard.style.display = 'none';
    const modern = document.createElement('section');
    modern.className = 'payments-modern';
    modern.innerHTML = `
        <div class="payments-hero"><div><small>Transaksi pelanggan</small><h2>Pembayaran</h2><p>Kelola tagihan, pilih metode pembayaran, dan lanjutkan transaksi dengan cepat.</p></div><div class="payments-hero-actions"><button type="button" data-pay-now>Bayar Sekarang</button><a href="customer-payment-history.php">Lihat Riwayat</a></div></div>
        <div class="payment-summary-grid"><div class="payment-summary-card blue"><span>Tagihan Belum Lunas</span><strong data-outstanding>Rp 0</strong><small>Jumlah tagihan yang perlu Anda lunasi.</small></div><div class="payment-summary-card green"><span>Transaksi Terakhir</span><strong data-last-date>-</strong><small>pembayaran pesanan terbaru.</small></div></div>
        <div class="payment-main-grid"><div class="payment-methods"><h3>Metode Pembayaran</h3><button type="button" data-method="Transfer Bank"><b><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-5 9 5M4 10h16M5 20h14M3 22h18M7 10v10m5-10v10m5-10v10"/></svg></b><span><strong>Transfer Bank</strong><small>BCA & BRI</small></span><em>Tersedia</em></button><button type="button" data-method="Cash"><b><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 9h.01M18 15h.01"/></svg></b><span><strong>Cash</strong><small>Pembayaran Tunai Secara Langsung</small></span><em>Tersedia</em></button><button type="button" data-method="E-Wallet"><b><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 9h18m-5 5h2"/></svg></b><span><strong>E-Wallet</strong><small>OVO, GoPay, ShopeePay</small></span><em class="optional">Pilihan</em></button></div><div class="payment-overview"><h3>Ringkasan Pembayaran</h3><p>Bayar tagihan pesanan atau top-up saldo untuk mempercepat proses cetak.</p><div><span>Total Tagihan</span><strong data-total>Rp 0</strong></div><div><span>Metode Pembayaran</span><strong data-selected-method>Belum dipilih</strong></div><div><span>Sisa Pembayaran</span><strong data-remaining>Rp 0</strong></div></div></div>
        <div class="payment-transactions"><h3>Transaksi Terbaru</h3><div class="transaction-head"><span>ID TRANSAKSI</span><span>TANGGAL</span><span>DETAIL</span><span>NOMINAL</span><span>STATUS</span></div><div data-transactions><p class="payment-empty">Memuat transaksi...</p></div><small>Menampilkan transaksi terbaru untuk akun Anda.</small></div>`;
    content.appendChild(modern);

    const emptyNoticeStyle = document.createElement('style');
    emptyNoticeStyle.textContent = '.payment-empty-notice{position:fixed;inset:0;z-index:80;display:grid;visibility:hidden;place-items:center;padding:18px;background:rgba(9,27,48,.42);backdrop-filter:blur(7px);opacity:0;pointer-events:none;transition:opacity .2s ease,visibility .2s ease}.payment-empty-notice.open{visibility:visible;opacity:1;pointer-events:auto}.payment-empty-notice-box{width:min(360px,100%);padding:28px 24px 22px;border:1px solid rgba(255,255,255,.85);border-radius:20px;background:#fff;text-align:center;box-shadow:0 24px 70px rgba(7,27,52,.25);transform:translateY(10px) scale(.98);transition:transform .2s ease}.payment-empty-notice.open .payment-empty-notice-box{transform:translateY(0) scale(1)}.payment-empty-notice-icon{display:grid;place-items:center;width:58px;height:58px;margin:0 auto 15px;border-radius:18px;background:#eaf2ff;color:#2864df;font-size:25px;font-weight:800}.payment-empty-notice h3{margin:0;color:#183552;font:800 18px Manrope,sans-serif}.payment-empty-notice p{margin:8px 0 20px;color:#71829e;font-size:11px;line-height:1.5}.payment-empty-notice button{padding:10px 24px;border:0;border-radius:9px;background:linear-gradient(100deg,#173b6c,#2864df);color:#fff;font-size:11px;font-weight:700;cursor:pointer}';
    document.head.appendChild(emptyNoticeStyle);
    const emptyNotice = document.createElement('div');
    emptyNotice.className = 'payment-empty-notice';
    emptyNotice.setAttribute('role', 'dialog');
    emptyNotice.setAttribute('aria-modal', 'true');
    emptyNotice.innerHTML = '<div class="payment-empty-notice-box"><div class="payment-empty-notice-icon">OK</div><h3>Tidak Ada Tagihan</h3><p>Semua pesanan Anda sudah lunas. Belum ada pembayaran yang perlu dilakukan saat ini.</p><button type="button">Tutup</button></div>';
    document.body.appendChild(emptyNotice);
    const closeEmptyNotice = () => emptyNotice.classList.remove('open');
    emptyNotice.querySelector('button').addEventListener('click', closeEmptyNotice);
    emptyNotice.addEventListener('click', event => { if (event.target === emptyNotice) closeEmptyNotice(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeEmptyNotice(); });

    const orderPickerStyle = document.createElement('style');
    orderPickerStyle.textContent = '.payment-order-picker{position:fixed;inset:0;z-index:90;display:none;place-items:center;padding:18px;background:rgba(9,27,48,.48);backdrop-filter:blur(6px)}.payment-order-picker.open{display:grid}.payment-order-picker-dialog{width:min(440px,100%);padding:20px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 24px 70px rgba(7,27,52,.28)}.payment-order-picker-header{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:18px}.payment-order-picker-header small{color:#2864df;font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.payment-order-picker-header h2{margin:5px 0 0;color:#183552;font:800 20px Manrope,sans-serif}.payment-order-picker-close{width:32px;height:32px;border:0;border-radius:8px;background:#f0f4fa;color:#29415f;font-size:20px;cursor:pointer}.payment-order-picker-label{display:grid;gap:7px;color:#536981;font-size:11px;font-weight:700}.payment-order-picker-select{width:100%;min-width:0;padding:11px;border:1px solid #d7e2ef;border-radius:9px;background:#fff;color:#183552;font:12px inherit}.payment-order-picker-summary{display:grid;gap:6px;margin-top:12px;padding:13px;border:1px solid #e2e9f2;border-radius:10px;background:#f7faff}.payment-order-picker-summary span{color:#71829e;font-size:9px}.payment-order-picker-summary strong{color:#183552;font-size:12px;overflow-wrap:anywhere}.payment-order-picker-summary [data-order-balance]{font-size:16px}.payment-order-picker-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:17px}.payment-order-picker-actions button{padding:9px 13px;border:1px solid #d7e2ef;border-radius:8px;background:#fff;color:#29415f;font-size:10px;font-weight:700;cursor:pointer}.payment-order-picker-actions [data-order-continue]{border-color:#1d55bf;background:#1d55bf;color:#fff}.payment-order-picker-actions [data-order-continue]:disabled{opacity:.45;cursor:not-allowed}';
    orderPickerStyle.textContent += '.payment-order-picker-select{font:12px Manrope,sans-serif}';
    document.head.appendChild(orderPickerStyle);
    const orderPicker = document.createElement('div');
    orderPicker.className = 'payment-order-picker';
    orderPicker.innerHTML = '<section class="payment-order-picker-dialog" role="dialog" aria-modal="true" aria-labelledby="paymentOrderPickerTitle"><header class="payment-order-picker-header"><div><small>Pembayaran</small><h2 id="paymentOrderPickerTitle">Pilih Pesanan</h2></div><button class="payment-order-picker-close" type="button" data-order-picker-close aria-label="Tutup">×</button></header><label class="payment-order-picker-label">Pesanan yang ingin dibayar<select class="payment-order-picker-select" data-order-select></select></label><div class="payment-order-picker-summary" aria-live="polite"><span>Nomor pesanan</span><strong data-order-number>-</strong><span>Produk</span><strong data-order-product>-</strong><span>Sisa tagihan</span><strong data-order-balance>Rp 0</strong></div><footer class="payment-order-picker-actions"><button type="button" data-order-picker-cancel>Batal</button><button type="button" data-order-continue disabled>Lanjutkan Pembayaran</button></footer></section>';
    document.body.appendChild(orderPicker);
    const orderSelect = orderPicker.querySelector('[data-order-select]');
    const orderContinue = orderPicker.querySelector('[data-order-continue]');
    let payableOrders = [];
    const selectedOrder = () => payableOrders.find(item => String(item.id) === orderSelect.value);
    const updateSelectedOrder = () => {
        const order = selectedOrder();
        orderContinue.disabled = !order;
        orderPicker.querySelector('[data-order-number]').textContent = order?.no_pesanan || '-';
        orderPicker.querySelector('[data-order-product]').textContent = String(order?.produk || 'Pesanan cetak').replace(/<br\s*\/?>/gi, ', ');
        orderPicker.querySelector('[data-order-balance]').textContent = money(order?.sisa || 0);
    };
    const closeOrderPicker = () => orderPicker.classList.remove('open');
    const openOrderPicker = () => {
        if (!payableOrders.length) {
            emptyNotice.classList.add('open');
            return;
        }
        if (payableOrders.length === 1 && typeof window.openPaymentById === 'function') {
            window.openPaymentById(payableOrders[0].id);
            return;
        }
        orderSelect.replaceChildren(...payableOrders.map(order => {
            const option = document.createElement('option');
            option.value = String(order.id);
            option.textContent = `${order.no_pesanan || 'Pesanan'} · ${money(order.sisa)} tersisa`;
            return option;
        }));
        orderSelect.value = String(payableOrders[0].id);
        updateSelectedOrder();
        orderPicker.classList.add('open');
    };
    orderSelect.addEventListener('change', updateSelectedOrder);
    orderPicker.querySelector('[data-order-picker-close]').addEventListener('click', closeOrderPicker);
    orderPicker.querySelector('[data-order-picker-cancel]').addEventListener('click', closeOrderPicker);
    orderPicker.addEventListener('click', event => { if (event.target === orderPicker) closeOrderPicker(); });
    orderContinue.addEventListener('click', () => {
        const order = selectedOrder();
        if (!order || typeof window.openPaymentById !== 'function') return;
        closeOrderPicker();
        window.openPaymentById(order.id);
    });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeOrderPicker(); });

    const money = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    const updateOrders = orders => {
        const openOrders = orders.filter(item => !['selesai', 'batal'].includes(item.status));
        const total = openOrders.reduce((sum, item) => sum + Number(item.total_harga || 0), 0);
        const remaining = openOrders.reduce((sum, item) => sum + Number(item.sisa || 0), 0);
        modern.querySelector('[data-outstanding]').textContent = money(remaining);
        modern.querySelector('[data-total]').textContent = money(total);
        modern.querySelector('[data-remaining]').textContent = money(remaining);
        const recentOrders = [...orders].sort((first, second) => {
            const dateDifference = new Date(second.tanggal_pesan || 0) - new Date(first.tanggal_pesan || 0);
            return dateDifference || Number(second.id || 0) - Number(first.id || 0);
        }).slice(0, 5);
        modern.querySelector('[data-transactions]').innerHTML = recentOrders.map(item => `<div class="transaction-row"><span>${item.no_pesanan}</span><span>${item.tanggal_pesan || '-'}</span><span>${item.produk || 'Pesanan cetak'}</span><span>${money(item.total_harga)}</span><span class="transaction-status ${item.status}">${item.status}</span></div>`).join('') || '<p class="payment-empty">Belum ada transaksi.</p>';
        const first = recentOrders[0];
        if (first) modern.querySelector('[data-last-date]').textContent = first.tanggal_pesan || '-';
        payableOrders = openOrders.filter(item => Number(item.sisa) > 0);
        const firstPayable = payableOrders[0];
        window.customerFirstPayableId = firstPayable ? firstPayable.id : null;
        const payNowButton = modern.querySelector('[data-pay-now]');
        payNowButton.textContent = payableOrders.length > 1 ? `Pilih Tagihan (${payableOrders.length})` : 'Bayar Sekarang';
        payNowButton.title = payableOrders.length > 1 ? `Pilih salah satu dari ${payableOrders.length} tagihan yang ingin dibayar.` : 'Lanjutkan ke pembayaran tagihan.';
        payNowButton.onclick = openOrderPicker;
    };

    modern.querySelectorAll('[data-method]').forEach(button => button.addEventListener('click', () => {
        modern.querySelectorAll('[data-method]').forEach(item => item.classList.remove('selected'));
        button.classList.add('selected');
        modern.querySelector('[data-selected-method]').textContent = button.dataset.method;
        const method = button.dataset.method === 'Transfer Bank' ? 'transfer' : button.dataset.method === 'E-Wallet' ? 'ewallet' : 'cash';
        window.customerSelectedPaymentMethod = method;
        const methodField = document.getElementById('customerPaymentMethod');
        if (methodField) {
            methodField.value = method;
            methodField.dispatchEvent(new Event('change'));
        }
        if (typeof window.updatePaymentChannelInfo === 'function') window.updatePaymentChannelInfo();
    }));

    fetch('../api/customer-orders.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'list'}) })
        .then(response => response.json()).then(result => updateOrders(result.data || [])).catch(() => updateOrders([]));
});
