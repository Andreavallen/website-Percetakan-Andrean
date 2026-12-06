(() => {
    const button = document.querySelector('.customer-notification-button');
    if (!button) return;
    const panel = document.createElement('div');
    panel.className = 'customer-notification-panel';
    panel.innerHTML = '<strong>Notifikasi</strong><div class="customer-notification-list">Memuat...</div>';
    button.parentElement.append(panel);
    const list = panel.querySelector('.customer-notification-list');
    const load = () => fetch('../api/customer-notifications.php?action=list&t=' + Date.now(), {cache: 'no-store'}).then(response => response.json()).then(result => {
        button.dataset.count = result.unread > 0 ? String(result.unread) : '';
        list.innerHTML = (result.data || []).map(item => `<article class="${Number(item.is_read) ? '' : 'unread'}"><b>${item.title}</b><span>${item.message}</span><small>${item.created_at}</small></article>`).join('') || '<span>Belum ada notifikasi.</span>';
    }).catch(() => { list.textContent = 'Notifikasi belum tersedia.'; });
    button.addEventListener('click', event => { event.stopPropagation(); panel.classList.toggle('open'); if (panel.classList.contains('open')) fetch('../api/customer-notifications.php?action=read', { method: 'POST' }).then(load).catch(() => {}); });
    setInterval(load, 15000);
    document.addEventListener('click', event => { if (!event.target.closest('.customer-notification-wrap')) panel.classList.remove('open'); });
    load();
})();