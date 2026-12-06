<?php
$headerName = trim((string)($_SESSION['nama_lengkap'] ?? 'Pelanggan')) ?: 'Pelanggan';
$headerInitials = strtoupper(substr($headerName, 0, 2));
?>
<header class="topbar customer-shared-topbar">
    <label class="dashboard-search"><span>⌕</span><input type="search" placeholder="Cari pesanan atau layanan..." aria-label="Cari pesanan atau layanan"></label>
    <div class="topbar-actions">
        <div class="customer-notification-wrap"><button class="topbar-icon customer-notification-button" type="button" aria-label="Notifikasi"></button></div>
        <div class="account-menu-wrap">
            <button class="account-chip" type="button" data-account-toggle aria-expanded="false">
                <b data-account-initials><?= htmlspecialchars($headerInitials) ?></b>
                <span data-account-name><?= htmlspecialchars($headerName) ?><small>Dashboard</small></span>
                <i>⌄</i>
            </button>
            <div class="account-menu" data-account-menu>
                <div class="account-menu-head"><b data-menu-initials><?= htmlspecialchars($headerInitials) ?></b><span data-menu-name><?= htmlspecialchars($headerName) ?><small>Dashboard</small></span></div>
                <a href="profile.php">Profil</a>
                <a href="../api/logout.php">Keluar</a>
            </div>
        </div>
    </div>
</header>
<script>
(() => {
    document.querySelectorAll('a[href="customer-orders.php"]').forEach(link => { link.href = 'customer-orders.php?v=20260914-4'; });
    const header = document.querySelector('.customer-shared-topbar');
    const toggle = header.querySelector('[data-account-toggle]');
    const menu = header.querySelector('[data-account-menu]');
    toggle.addEventListener('click', event => { event.stopPropagation(); const open = menu.classList.toggle('open'); toggle.setAttribute('aria-expanded', String(open)); });
    document.addEventListener('click', event => { if (!event.target.closest('.account-menu-wrap')) { menu.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); } });
    fetch('../api/customer-profile.php?action=get').then(response => response.json()).then(result => {
        if (!result.success || !result.data) return;
        const data = result.data;
        const accountName = String(data.nama_lengkap || data.nama_perusahaan || 'Pelanggan').trim();
        const initials = accountName.slice(0, 2).toUpperCase();
        header.querySelector('[data-account-name]').firstChild.textContent = accountName;
        header.querySelector('[data-menu-name]').firstChild.textContent = accountName;
        header.querySelector('[data-account-initials]').textContent = initials;
        header.querySelector('[data-menu-initials]').textContent = initials;
    }).catch(() => {});
})();
</script>
<script src="assets/customer-notifications.js"></script>
