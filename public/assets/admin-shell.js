(() => {
    const main = document.querySelector('body.admin-dashboard .main');
    if (!main) return;

    const sidebar = document.querySelector('body.admin-dashboard .sidebar');
    if (sidebar && !sidebar.querySelector('.sidebar-footer')) {
        const footer = document.createElement('div');
        footer.className = 'sidebar-footer';
        footer.textContent = 'v1.0 - © 2026 Percetakan Andrean';
        sidebar.append(footer);
    }

    const orderRows = document.getElementById('rows');
    if (orderRows && document.querySelector('.order-page')) {
        fetch('../api/manage-orders.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'list'}) })
            .then(response => response.json())
            .then(result => {
                const ordersById = new Map((result.data || []).map(order => [String(order.id), order]));
                const orderTable = document.querySelector('.order-table');
                const headerRow = orderTable?.querySelector('thead tr');
                if (headerRow && !headerRow.querySelector('.order-design-header')) {
                    const header = document.createElement('th');
                    header.className = 'order-design-header';
                    header.textContent = 'Desain / Teks';
                    headerRow.insertBefore(header, headerRow.lastElementChild);
                }
                const addOrderDesignCells = () => orderRows.querySelectorAll('tr').forEach(row => {
                    if (row.querySelector('.order-design-cell')) return;
                    const button = row.querySelector('.order-view');
                    const match = String(button?.getAttribute('onclick') || '').match(/editOrderById\((\d+)\)/);
                    const order = match ? ordersById.get(match[1]) : null;
                    if (!order) return;
                    const cell = document.createElement('td');
                    cell.className = 'order-design-cell';
                    if (order.teks_desain) {
                        const text = document.createElement('span');
                        text.textContent = `Teks: ${order.teks_desain}`;
                        text.style.cssText = 'display:block;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap';
                        text.title = order.teks_desain;
                        cell.append(text);
                    }
                    if (order.desain_file) {
                        const link = document.createElement('a');
                        link.className = 'order-design-download';
                        link.href = `../api/download-order-design.php?order_id=${encodeURIComponent(order.id)}`;
                        link.textContent = order.desain_nama_asli || 'Download desain';
                        link.title = 'Download file desain';
                        link.style.cssText = 'display:block;margin-top:4px;color:#2563eb;font-size:8px;font-weight:700;text-decoration:none';
                        cell.append(link);
                    }
                    if (!cell.childNodes.length) cell.textContent = '-';
                    row.insertBefore(cell, row.lastElementChild);
                });
                addOrderDesignCells();
                new MutationObserver(addOrderDesignCells).observe(orderRows, {childList: true});
            })
            .catch(() => {});
    }

    const paymentStats = document.querySelectorAll('.payment-stats .payment-stat');
    paymentStats.forEach(card => {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        const toggleActive = () => {
            const wasActive = card.classList.contains('is-active');
            document.querySelectorAll('.payment-stats .payment-stat.is-active').forEach(activeCard => activeCard.classList.remove('is-active'));
            if (!wasActive) card.classList.add('is-active');
        };
        card.addEventListener('click', toggleActive);
        card.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggleActive();
        });
    });

    const monitoringStats = document.querySelectorAll('.monitoring-stats .monitoring-stat');
    monitoringStats.forEach(card => {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        const toggleActive = () => {
            const wasActive = card.classList.contains('is-active');
            monitoringStats.forEach(activeCard => activeCard.classList.remove('is-active'));
            if (!wasActive) card.classList.add('is-active');
        };
        card.addEventListener('click', toggleActive);
        card.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggleActive();
        });
    });

    const runAnalysisButton = document.getElementById('runAnalysis');
    runAnalysisButton?.addEventListener('click', event => {
        event.preventDefault();
        event.stopImmediatePropagation();
        window.location.href = 'prediction.php';
    }, true);

    const predictionCards = document.querySelectorAll('.prediction-summary .prediction-card, .prediction-layout .attribute-card, .prediction-layout .interpret-card');
    predictionCards.forEach(card => {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        const toggleActive = () => {
            const wasActive = card.classList.contains('is-active');
            predictionCards.forEach(activeCard => activeCard.classList.remove('is-active'));
            if (!wasActive) card.classList.add('is-active');
        };
        card.addEventListener('click', toggleActive);
        card.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggleActive();
        });
    });

    const reportCards = document.querySelectorAll('.report-grid .report-stat');
    reportCards.forEach(card => {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        const toggleActive = () => {
            const wasActive = card.classList.contains('is-active');
            reportCards.forEach(activeCard => activeCard.classList.remove('is-active'));
            if (!wasActive) card.classList.add('is-active');
        };
        card.addEventListener('click', toggleActive);
        card.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggleActive();
        });
    });

    const monitoringGuideButton = document.querySelector('.monitoring-actions button:first-child');
    if (monitoringGuideButton) {
        const guideModal = document.createElement('div');
        guideModal.className = 'monitoring-guide-modal';
        guideModal.innerHTML = `<div class="monitoring-guide-dialog" role="dialog" aria-modal="true" aria-labelledby="monitoringGuideTitle"><header class="monitoring-guide-head"><div><small>Panduan Monitoring</small><h2 id="monitoringGuideTitle">Cara Monitoring Jatuh Tempo</h2></div><button class="monitoring-guide-close" type="button" aria-label="Tutup">&times;</button></header><div class="monitoring-guide-body"><h3>Alur monitoring yang disarankan</h3><section class="monitoring-guide-steps"><article><b>01</b><strong>Periksa ringkasan</strong><p>Mulai dari jumlah tagihan yang akan jatuh tempo, untuk hari ini, terlambat, dan menunggak.</p></article><article><b>02</b><strong>Prioritaskan tindakan</strong><p>Gunakan tab Tagihan Besar atau Klien Prioritas untuk menemukan data yang paling penting lebih cepat.</p></article><article><b>03</b><strong>Hubungi pelanggan</strong><p>Buka menu aksi pada baris pelanggan untuk melihat detail, mengubah status, atau mengirim pengingat.</p></article></section><section class="monitoring-guide-columns"><article><h3>Arti indikator status</h3><ul><li class="due">Akan jatuh tempo: lakukan pengingat sebelum tanggal pembayaran.</li><li class="today">Hari ini: konfirmasi pembayaran pada hari yang sama.</li><li class="late">Terlambat: segera lakukan tindak lanjut dan catat hasilnya.</li><li class="overdue">Menunggak: prioritaskan penagihan dan evaluasi kolektibilitas.</li></ul></article><article><h3>Tips pengelolaan</h3><ul><li>Gunakan filter untuk mempersempit data berdasarkan kategori.</li><li>Catat hasil komunikasi agar tindak lanjut berikutnya konsisten.</li><li>Periksa kembali daftar setiap pagi dan sebelum akhir hari.</li><li>Jaga komunikasi tetap singkat, sopan, dan berbasis data.</li></ul></article></section><section class="monitoring-guide-columns"><article><h3>Tindakan pada data pelanggan</h3><ol><li>Pilih baris pelanggan yang akan dihubungi.</li><li>Klik tombol menu aksi di sisi kanan baris.</li><li>Pilih Kirim Pengingat dan konfirmasi pengiriman.</li><li>Pastikan pesan pengingat terkirim, lalu jadwalkan tindak lanjut bila perlu.</li></ol></article><article><h3>Berikan tanda risiko</h3><ol><li>Buka menu aksi pada pelanggan yang perlu dipantau khusus.</li><li>Pilih Tandai Risiko untuk memberi penanda pada baris tersebut.</li><li>Baris akan diberi sorotan agar mudah ditemukan kembali.</li></ol></article></section></div><footer class="monitoring-guide-foot"><button class="monitoring-guide-dismiss" type="button">Tutup</button></footer></div>`;
        const closeGuide = () => { guideModal.classList.remove('visible'); setTimeout(() => guideModal.remove(), 180); };
        monitoringGuideButton.addEventListener('click', event => { event.preventDefault(); event.stopImmediatePropagation(); document.body.append(guideModal); requestAnimationFrame(() => guideModal.classList.add('visible')); }, true);
        guideModal.querySelector('.monitoring-guide-close').addEventListener('click', closeGuide);
        guideModal.querySelector('.monitoring-guide-dismiss').addEventListener('click', closeGuide);
        guideModal.addEventListener('click', event => { if (event.target === guideModal) closeGuide(); });
        guideModal.addEventListener('keydown', event => { if (event.key === 'Escape') closeGuide(); });
    }

    const historyStats = document.querySelectorAll('.history-stats .history-stat');
    historyStats.forEach(card => {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        const toggleActive = () => {
            const wasActive = card.classList.contains('is-active');
            historyStats.forEach(activeCard => activeCard.classList.remove('is-active'));
            if (!wasActive) card.classList.add('is-active');
        };
        card.addEventListener('click', toggleActive);
        card.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            toggleActive();
        });
    });

    const historyTableBody = document.getElementById('historyRows');
    if (historyTableBody) {
        const historyPanel = historyTableBody.closest('.history-panel');
        const historyPagination = document.createElement('div');
        historyPagination.className = 'history-pagination';
        historyPagination.setAttribute('aria-label', 'Navigasi halaman histori');
        historyPanel?.append(historyPagination);
        let historyPage = 1;
        const renderHistoryPagination = () => {
            const rows = Array.from(historyTableBody.querySelectorAll('tr')).filter(row => !row.textContent.includes('Belum ada histori'));
            const totalPages = Math.max(1, Math.ceil(rows.length / 20));
            historyPage = Math.min(historyPage, totalPages);
            rows.forEach((row, index) => { row.style.display = index >= (historyPage - 1) * 20 && index < historyPage * 20 ? '' : 'none'; });
            const visiblePages = [...new Set([1, historyPage - 1, historyPage, historyPage + 1, totalPages])]
                .filter(pageNumber => pageNumber >= 1 && pageNumber <= totalPages)
                .sort((first, second) => first - second);
            const pageNumbers = [];
            visiblePages.forEach((pageNumber, index) => {
                if (index > 0 && pageNumber - visiblePages[index - 1] > 1) pageNumbers.push('...');
                pageNumbers.push(pageNumber);
            });
            const pageButtons = pageNumbers.map(pageNumber => pageNumber === '...'
                ? '<span class="history-pagination-ellipsis" aria-hidden="true">...</span>'
                : `<button type="button" data-page="${pageNumber}" class="${historyPage === pageNumber ? 'active' : ''}" aria-current="${historyPage === pageNumber ? 'page' : 'false'}">${pageNumber}</button>`).join('');
            historyPagination.innerHTML = totalPages > 1 ? `<button type="button" data-page="prev" ${historyPage === 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>${pageButtons}<button type="button" data-page="next" ${historyPage === totalPages ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>` : '';
            historyPagination.querySelector('[data-page="prev"]')?.addEventListener('click', () => { historyPage -= 1; renderHistoryPagination(); });
            historyPagination.querySelector('[data-page="next"]')?.addEventListener('click', () => { historyPage += 1; renderHistoryPagination(); });
            historyPagination.querySelectorAll('[data-page]:not([data-page="prev"]):not([data-page="next"])').forEach(button => button.addEventListener('click', () => { historyPage = Number(button.dataset.page); renderHistoryPagination(); }));
        };
        new MutationObserver(() => { historyPage = 1; renderHistoryPagination(); }).observe(historyTableBody, {childList: true});

        const escapeHistoryValue = value => String(value ?? '-').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[character]));
        const closeHistoryDetail = modal => { modal.classList.remove('visible'); setTimeout(() => modal.remove(), 180); };
        document.addEventListener('click', event => {
            const button = event.target.closest('.history-table .history-detail');
            if (!button) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            const cells = Array.from(button.closest('tr')?.children || []).map(cell => cell.textContent.trim());
            if (cells.length < 5) return;
            const userCell = button.closest('tr')?.children[1];
            cells[1] = userCell?.querySelector('.history-avatar')?.nextSibling?.textContent?.trim() || cells[1];
            const modal = document.createElement('div');
            modal.className = 'history-detail-modal';
            modal.innerHTML = `<div class="history-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="historyDetailTitle"><header class="history-detail-header"><div><small>Rincian Aktivitas</small><h2 id="historyDetailTitle">Detail Histori</h2><p>${escapeHistoryValue(cells[0])}</p></div><button class="history-detail-close" type="button" aria-label="Tutup">&times;</button></header><section class="history-detail-body"><div class="history-detail-field"><span>User / Akun</span><strong>${escapeHistoryValue(cells[1])}</strong></div><div class="history-detail-field"><span>Kategori</span><strong>${escapeHistoryValue(cells[3])}</strong></div><div class="history-detail-field"><span>Status</span><strong>${escapeHistoryValue(cells[4])}</strong></div><div class="history-detail-field"><span>Waktu</span><strong>${escapeHistoryValue(cells[0])}</strong></div><h3>Aksi yang Dilakukan</h3><div class="history-detail-action">${escapeHistoryValue(cells[2])}</div></section><footer class="history-detail-footer"><button class="history-detail-dismiss" type="button">Tutup</button></footer></div>`;
            const close = () => closeHistoryDetail(modal);
            modal.querySelector('.history-detail-close').addEventListener('click', close);
            modal.querySelector('.history-detail-dismiss').addEventListener('click', close);
            modal.addEventListener('click', event => { if (event.target === modal) close(); });
            modal.addEventListener('keydown', event => { if (event.key === 'Escape') close(); });
            modal.tabIndex = -1;
            document.body.append(modal);
            requestAnimationFrame(() => { modal.classList.add('visible'); modal.focus(); });
        }, true);
    }

    if (document.querySelector('.payment-page') && typeof window.paymentRender === 'function') {
        const originalPaymentRender = window.paymentRender;
        let paymentPage = 1;
        const renderPaymentPage = () => {
            originalPaymentRender();
            const body = document.getElementById('paymentRows');
            const rows = Array.from(body?.querySelectorAll('tr') || []).filter(row => !row.querySelector('.empty-state'));
            const totalPages = Math.max(1, Math.ceil(rows.length / 10));
            paymentPage = Math.min(paymentPage, totalPages);
            rows.forEach((row, index) => { row.style.display = index >= (paymentPage - 1) * 10 && index < paymentPage * 10 ? '' : 'none'; });
            const showing = document.getElementById('paymentShowing');
            if (showing) showing.textContent = rows.length ? `Showing ${(paymentPage - 1) * 10 + 1} - ${Math.min(paymentPage * 10, rows.length)} of ${rows.length} results` : 'Showing 0 results';
            const pagination = document.getElementById('paymentPagination');
            if (!pagination) return;
            const pageNumbers = [];
            if (totalPages <= 10) {
                for (let pageNumber = 1; pageNumber <= totalPages; pageNumber += 1) pageNumbers.push(pageNumber);
            } else if (paymentPage <= 5) {
                for (let pageNumber = 1; pageNumber <= 9; pageNumber += 1) pageNumbers.push(pageNumber);
                pageNumbers.push('...', totalPages);
            } else if (paymentPage >= totalPages - 4) {
                pageNumbers.push(1, '...');
                for (let pageNumber = totalPages - 8; pageNumber <= totalPages; pageNumber += 1) pageNumbers.push(pageNumber);
            } else {
                pageNumbers.push(1, '...');
                for (let pageNumber = paymentPage - 3; pageNumber <= paymentPage + 4; pageNumber += 1) pageNumbers.push(pageNumber);
                pageNumbers.push('...', totalPages);
            }
            const pageButtons = pageNumbers.map(pageNumber => pageNumber === '...'
                ? '<span class="payment-pagination-ellipsis" aria-hidden="true">...</span>'
                : `<button type="button" data-page="${pageNumber}" class="${paymentPage === pageNumber ? 'active' : ''}">${pageNumber}</button>`).join('');
            pagination.innerHTML = totalPages > 1 ? `<button type="button" data-page="prev" ${paymentPage === 1 ? 'disabled' : ''}>‹</button>${pageButtons}<button type="button" data-page="next" ${paymentPage === totalPages ? 'disabled' : ''}>›</button>` : '';
            pagination.querySelector('[data-page="prev"]')?.addEventListener('click', () => { paymentPage -= 1; renderPaymentPage(); });
            pagination.querySelector('[data-page="next"]')?.addEventListener('click', () => { paymentPage += 1; renderPaymentPage(); });
            pagination.querySelectorAll('.payment-pagination [data-page]:not([data-page="prev"]):not([data-page="next"])').forEach(button => button.addEventListener('click', () => { paymentPage = Number(button.dataset.page); renderPaymentPage(); }));
        };
        window.paymentRender = renderPaymentPage;
        const paymentFilter = document.getElementById('paymentFilter');
        if (paymentFilter) paymentFilter.onclick = () => { paymentPage = 1; renderPaymentPage(); };
        setTimeout(renderPaymentPage, 100);
    }

    if (document.querySelector('.payment-page')) {
        const exportPaymentPdf = button => {
            if (!button || button.dataset.pdfBound === 'true') return;
            button.dataset.pdfBound = 'true';
            button.onclick = null;
            button.addEventListener('click', event => {
                event.preventDefault();
                event.stopImmediatePropagation();
                const table = document.querySelector('.payment-table');
                const visibleRows = Array.from(table?.querySelectorAll('tbody tr') || []).filter(row => row.style.display !== 'none' && !row.querySelector('.empty-state'));
                if (!visibleRows.length) { window.alert('Belum ada data pembayaran pada halaman ini.'); return; }
                const printWindow = window.open('', '_blank', 'width=1100,height=750');
                if (!printWindow) { window.alert('Popup diblokir browser. Izinkan popup untuk mencetak PDF.'); return; }
                const headers = Array.from(table.querySelectorAll('thead th')).slice(0, -1).map(cell => `<th>${cell.textContent.trim()}</th>`).join('');
                const rows = visibleRows.map(row => `<tr>${Array.from(row.children).slice(0, -1).map(cell => `<td>${cell.textContent.trim()}</td>`).join('')}</tr>`).join('');
                const logoUrl = new URL('assets/portfolio/logo.png', window.location.href).href;
                printWindow.document.write(`<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Data Pembayaran</title><style>@page{size:landscape;margin:14mm}*{box-sizing:border-box}body{margin:0;color:#183552;font:11px Arial,sans-serif}header{padding-bottom:12px;text-align:center}header img{width:86px;height:60px;object-fit:contain}table{width:100%;border-collapse:collapse}th{padding:10px 8px;background:#173c68;color:#fff;text-align:left;font-size:9px;text-transform:uppercase}td{padding:9px 8px;border-bottom:1px solid #dce5ef;color:#29415f;font-size:10px}tr:nth-child(even){background:#f5f8fc}</style></head><body><header><img src="${logoUrl}" alt="Logo Percetakan Andrean"></header><table><thead><tr>${headers}</tr></thead><tbody>${rows}</tbody></table></body></html>`);
                printWindow.document.close();
                const logo = printWindow.document.querySelector('header img');
                const startPrint = () => { printWindow.focus(); printWindow.print(); };
                if (logo.complete) setTimeout(startPrint, 250); else logo.addEventListener('load', startPrint, {once:true});
            });
        };
        exportPaymentPdf(document.getElementById('paymentExport'));
        exportPaymentPdf(document.getElementById('paymentExportTable'));

        if (!document.body.dataset.paymentDetailBound) {
            document.body.dataset.paymentDetailBound = 'true';
            const escapePaymentValue = value => String(value ?? '-').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[character]));
            const closePaymentDetail = detail => { detail.classList.remove('visible'); setTimeout(() => detail.remove(), 180); };
            const paymentDetailStyle = document.createElement('style');
            paymentDetailStyle.textContent = '.payment-detail-modal{position:fixed;inset:0;z-index:500;display:grid;place-items:center;padding:18px;background:rgba(12,28,49,.62);backdrop-filter:blur(8px);opacity:0;transition:opacity .2s ease}.payment-detail-modal.visible{opacity:1}.payment-detail-box{width:min(610px,100%);overflow:hidden;border:1px solid rgba(255,255,255,.75);border-radius:23px;background:#f8fafc;box-shadow:0 28px 80px rgba(6,24,48,.34);transform:translateY(12px) scale(.98);transition:transform .2s ease}.payment-detail-modal.visible .payment-detail-box{transform:translateY(0) scale(1)}.payment-detail-header{display:flex;align-items:flex-start;justify-content:space-between;padding:22px 23px 17px;background:linear-gradient(135deg,#172338,#253653);color:#fff}.payment-detail-header small{display:block;color:#b9c7dc;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}.payment-detail-header h2{margin:6px 0 0;font:800 23px Manrope,sans-serif}.payment-detail-close{display:grid;place-items:center;width:34px;height:34px;border:0;border-radius:10px;background:#fff;color:#183552;font-size:22px;cursor:pointer}.payment-detail-highlight{display:grid;grid-template-columns:1fr 1fr;gap:14px;padding:19px 23px 2px;background:#fff}.payment-detail-highlight article{min-height:106px;padding:17px;border:1px solid #e1e8f0;border-radius:16px;background:#fff;box-shadow:0 8px 18px rgba(22,48,78,.06)}.payment-detail-highlight span{display:block;color:#71829e;font-size:10px;font-weight:800}.payment-detail-highlight strong{display:block;margin-top:12px;color:#183552;font:800 27px Manrope,sans-serif}.payment-detail-highlight small{display:block;margin-top:4px;color:#71829e;font-size:10px}.payment-detail-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px 12px;padding:14px 23px 5px;background:#fff}.payment-detail-field{min-height:57px;padding:11px 13px;border:1px solid #e0e7ef;border-radius:13px;background:#f8fafc}.payment-detail-field span{display:block;color:#71829e;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}.payment-detail-field strong{display:block;margin-top:6px;color:#183552;font:700 12px Manrope,sans-serif}.payment-detail-footer{display:flex;justify-content:flex-end;gap:9px;padding:15px 23px 21px;background:#fff}.payment-detail-footer button{padding:10px 15px;border:1px solid #d8e2ed;border-radius:10px;background:#fff;color:#29415f;font-size:10px;font-weight:800;cursor:pointer}.payment-detail-footer .payment-print-proof{border:0;background:#111b31;color:#fff;box-shadow:0 8px 16px rgba(17,27,49,.18)}@media(max-width:600px){.payment-detail-highlight,.payment-detail-fields{grid-template-columns:1fr;padding-left:16px;padding-right:16px}.payment-detail-header{padding-left:17px;padding-right:17px}.payment-detail-footer{padding-left:16px;padding-right:16px}}';
            document.head.append(paymentDetailStyle);
            const paymentDetailCompactStyle = document.createElement('style');
            paymentDetailCompactStyle.textContent = '.payment-detail-modal{overflow-y:auto;align-items:center;padding:16px}.payment-detail-box{width:min(560px,calc(100% - 16px));max-height:calc(100vh - 32px);overflow-y:auto;overscroll-behavior:contain}.payment-detail-header{position:sticky;top:0;z-index:2;padding:18px 20px 14px}.payment-detail-header h2{font-size:21px}.payment-detail-highlight{gap:10px;padding:14px 20px 2px}.payment-detail-highlight article{min-height:88px;padding:14px}.payment-detail-highlight strong{margin-top:8px;font-size:23px}.payment-detail-fields{gap:8px 10px;padding:11px 20px 3px}.payment-detail-field{min-height:50px;padding:9px 11px}.payment-detail-footer{position:sticky;bottom:0;padding:12px 20px 16px}@media(max-width:600px){.payment-detail-modal{align-items:start;padding:10px}.payment-detail-box{width:100%;max-height:calc(100vh - 20px)}.payment-detail-highlight,.payment-detail-fields{padding-left:15px;padding-right:15px}.payment-detail-footer{padding-left:15px;padding-right:15px}}';
            document.head.append(paymentDetailCompactStyle);
            document.addEventListener('click', event => {
                const button = event.target.closest('.payment-table .payment-detail');
                if (!button || button.id === 'paymentExportTable') return;
                event.preventDefault();
                event.stopImmediatePropagation();
                const row = button.closest('tr');
                const cells = Array.from(row?.children || []).map(cell => cell.textContent.trim());
                if (cells.length < 8) return;
                const detail = document.createElement('div');
                detail.className = 'payment-detail-modal';
                detail.innerHTML = `<div class="payment-detail-box" role="dialog" aria-modal="true" aria-labelledby="paymentDetailTitle"><header class="payment-detail-header"><div><small>Detail Pembayaran</small><h2 id="paymentDetailTitle">${escapePaymentValue(cells[0])}</h2></div><button class="payment-detail-close" type="button" aria-label="Tutup">&times;</button></header><section class="payment-detail-highlight"><article><span>Jumlah Pembayaran</span><strong>${escapePaymentValue(cells[4])}</strong><small class="payment-detail-status">${escapePaymentValue(cells[7])}</small></article><article><span>Status</span><strong>${escapePaymentValue(cells[6])}</strong><small>Metode pembayaran</small></article></section><section class="payment-detail-fields"><div class="payment-detail-field"><span>Pelanggan</span><strong>${escapePaymentValue(cells[2].split('Corporate Client')[0].trim())}</strong></div><div class="payment-detail-field"><span>Jenis Klien</span><strong>Corporate Client</strong></div><div class="payment-detail-field"><span>Tanggal Transaksi</span><strong>${escapePaymentValue(cells[3])}</strong></div><div class="payment-detail-field"><span>Jatuh Tempo</span><strong>${escapePaymentValue(cells[5])}</strong></div><div class="payment-detail-field"><span>Metode</span><strong>${escapePaymentValue(cells[6])}</strong></div><div class="payment-detail-field"><span>Ketepatan</span><strong>${escapePaymentValue(cells[7])}</strong></div><div class="payment-detail-field"><span>Status Prediksi</span><strong>${cells[7].toLowerCase().includes('tepat') ? 'Potensi Tepat Waktu' : 'Perlu Perhatian'}</strong></div><div class="payment-detail-field"><span>Nomor Order</span><strong>${escapePaymentValue(cells[1])}</strong></div></section><footer class="payment-detail-footer"><button class="payment-detail-dismiss" type="button">Tutup</button><button class="payment-print-proof" type="button" aria-label="Cetak bukti pembayaran ${escapePaymentValue(cells[0])}">Cetak Bukti</button></footer></div>`;
                const printProof = () => { const printWindow = window.open('', '_blank', 'width=760,height=760'); if (!printWindow) { window.alert('Popup diblokir browser. Izinkan popup untuk mencetak bukti.'); return; } const logoUrl = new URL('assets/portfolio/logo.png', window.location.href).href; printWindow.document.write(`<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Bukti Pembayaran ${escapePaymentValue(cells[0])}</title><style>@page{size:A5;margin:14mm}*{box-sizing:border-box}body{margin:0;color:#183552;font:12px Arial,sans-serif}.receipt{max-width:520px;margin:0 auto;border:1px solid #dce5ef;border-radius:12px;overflow:hidden}.receipt-head{padding:20px;text-align:center;border-bottom:3px solid #173c68}.receipt-head img{width:92px;height:58px;object-fit:contain}.receipt-head h1{margin:8px 0 0;font-size:19px}.receipt-head p{margin:5px 0 0;color:#71829e;font-size:10px}.receipt-title{padding:16px 20px 5px;font-size:14px;font-weight:800}.receipt-title span{display:block;margin-top:5px;color:#71829e;font-size:11px;font-weight:400}.details{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:14px 20px 20px}.detail{padding:10px;border:1px solid #e0e7ef;border-radius:8px;background:#f8fafc}.detail label{display:block;color:#71829e;font-size:9px;font-weight:700;text-transform:uppercase}.detail b{display:block;margin-top:5px;font-size:11px}.amount{grid-column:1/-1;background:#edf4ff;border-color:#c6dcff}.amount b{color:#1654ad;font-size:20px}.receipt-foot{padding:12px 20px;border-top:1px solid #e0e7ef;color:#71829e;font-size:9px;text-align:center}@media(max-width:500px){.details{grid-template-columns:1fr}}</style></head><body><main class="receipt"><header class="receipt-head"><img src="${logoUrl}" alt="Logo Percetakan Andrean"><h1>Percetakan Andrean</h1><p>Bukti Pembayaran</p></header><div class="receipt-title">${escapePaymentValue(cells[0])}<span>Nomor transaksi pembayaran</span></div><section class="details"><div class="detail amount"><label>Jumlah Pembayaran</label><b>${escapePaymentValue(cells[4])}</b></div><div class="detail"><label>Pelanggan</label><b>${escapePaymentValue(cells[2])}</b></div><div class="detail"><label>Nomor Order</label><b>${escapePaymentValue(cells[1])}</b></div><div class="detail"><label>Tanggal Transaksi</label><b>${escapePaymentValue(cells[3])}</b></div><div class="detail"><label>Jatuh Tempo</label><b>${escapePaymentValue(cells[5])}</b></div><div class="detail"><label>Metode Pembayaran</label><b>${escapePaymentValue(cells[6])}</b></div><div class="detail"><label>Ketepatan</label><b>${escapePaymentValue(cells[7])}</b></div></section><footer class="receipt-foot">Terima kasih telah menggunakan layanan Percetakan Andrean.</footer></main></body></html>`); printWindow.document.close(); const logo = printWindow.document.querySelector('.receipt-head img'); const startPrint = () => { printWindow.focus(); printWindow.print(); }; if (logo.complete) setTimeout(startPrint, 250); else logo.addEventListener('load', startPrint, {once:true}); };
                detail.querySelector('.payment-detail-close').addEventListener('click', () => closePaymentDetail(detail));
                detail.querySelector('.payment-detail-dismiss').addEventListener('click', () => closePaymentDetail(detail));
                detail.querySelector('.payment-print-proof').addEventListener('click', printProof);
                detail.addEventListener('click', event => { if (event.target === detail) closePaymentDetail(detail); });
                document.body.append(detail);
                requestAnimationFrame(() => detail.classList.add('visible'));
            }, true);
        }
    }

    if (document.querySelector('.order-page')) {
        const orderForm = document.getElementById('form');
        if (orderForm && !orderForm.dataset.modernOrderForm) {
            orderForm.dataset.modernOrderForm = 'true';
            const style = document.createElement('style');
            style.textContent = '.order-page .modal{background:rgba(9,27,48,.6);backdrop-filter:blur(8px)}.order-page .modal-box{width:min(540px,100%);padding:0;overflow:hidden;border:1px solid rgba(255,255,255,.8);border-radius:24px;background:#fff;box-shadow:0 28px 80px rgba(7,27,52,.34)}.order-page .modal-head{position:relative;padding:22px 24px 17px;border-bottom:1px solid #e3ebf5;background:linear-gradient(135deg,#f5f9ff,#fff)}.order-page .modal-head:before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,#1d55bf,#38b6d7)}.order-page .modal-head .eyebrow{margin:0 0 5px;color:#1d55bf;font-size:8px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}.order-page .modal-head h2{margin:0;color:#183552;font:800 22px Manrope,sans-serif}.order-page .modal-head .close{display:grid;place-items:center;width:29px;height:29px;border:1px solid #d5e0ec;border-radius:9px;background:#fff;color:#607b98;font-size:18px;line-height:1;cursor:pointer;transition:.2s}.order-page .modal-head .close:hover{background:#eaf2ff;color:#1d55bf;transform:rotate(90deg)}.order-page .modal-form{display:grid;grid-template-columns:1fr 1fr;gap:12px 13px;padding:19px 24px 22px}.order-page .modal-form .order-field{min-width:0}.order-page .modal-form .order-field.full{grid-column:1/-1}.order-page .modal-form label{display:block;margin:0 0 5px;color:#71829e;font-size:8px;font-weight:800;letter-spacing:.02em}.order-page .modal-form input,.order-page .modal-form select,.order-page .modal-form textarea{width:100%;min-width:0;padding:10px 11px;border:1px solid #d4e0ed;border-radius:10px;background:#f8fafc;color:#29415f;font:11px "DM Sans",sans-serif;transition:.2s}.order-page .modal-form input:focus,.order-page .modal-form select:focus,.order-page .modal-form textarea:focus{outline:0;border-color:#4c86e9;box-shadow:0 0 0 3px rgba(40,100,223,.1);background:#fff}.order-page .modal-form textarea{min-height:58px;resize:vertical}.order-page .modal-form .order-readonly{background:#edf4fb;color:#526b84}.order-page .modal-form .message{grid-column:1/-1;min-height:14px;margin:0;color:#c34f4f;font-size:9px}.order-page .modal-form .order-actions-row{grid-column:1/-1;display:flex;justify-content:flex-end;gap:9px;margin-top:2px}.order-page .modal-form .order-actions-row button{width:auto;padding:10px 16px;border:1px solid #d5e0ec;border-radius:10px;background:#fff;color:#29415f;font-size:10px;font-weight:800;cursor:pointer;transition:.2s}.order-page .modal-form .order-actions-row button:hover{transform:translateY(-1px)}.order-page .modal-form .order-actions-row button[type=submit]{border:0;background:linear-gradient(135deg,#1d55bf,#2875d7);color:#fff;box-shadow:0 9px 18px rgba(29,85,191,.22)}@media(max-width:600px){.order-page .modal-form{grid-template-columns:1fr;padding:17px 18px 19px}.order-page .modal-form .order-field.full{grid-column:auto}}';
            document.head.append(style);
            const compactStyle = document.createElement('style');
            compactStyle.textContent = '.order-page .modal-box{width:min(540px,calc(100% - 24px));border-radius:22px}.order-page .modal-head{padding:20px 22px 16px;background:linear-gradient(135deg,#f2f7ff,#fff)}.order-page .modal-head h2{font-size:21px}.order-page .modal-form{gap:11px 12px;padding:17px 22px 20px}.order-page .modal-form input,.order-page .modal-form select{padding:10px 11px}.order-page .order-form-modern .order-total-field input{border-color:#b9d4ff;background:#edf5ff;color:#1654ad;font-weight:800}.order-page .order-form-modern .order-status-field{grid-column:1/-1}.order-page .order-form-modern .order-status-field select{border-color:#b9d4ff;background:#edf5ff;color:#1654ad;font-weight:800}.order-page .order-form-modern .order-notes-hidden{display:none!important}.order-page .modal-form .order-actions-row{margin-top:5px;padding-top:13px;border-top:1px solid #e7eef6}.order-page .modal-form .order-actions-row button{padding:10px 16px}.order-page .modal-form .order-actions-row button[type=submit]{min-width:128px}@media(max-width:600px){.order-page .modal-form{padding:16px 17px 18px}}';
            document.head.append(compactStyle);
            const scrollStyle = document.createElement('style');
            scrollStyle.textContent = '#modal{display:none;overflow-y:auto;overflow-x:hidden;align-items:initial;justify-items:initial;padding:12px;-webkit-overflow-scrolling:touch;touch-action:pan-y}#modal.open{display:block}#modal .modal-box{max-height:calc(100vh - 24px);margin:0 auto;overflow-y:auto;overscroll-behavior:contain}@media(max-width:600px){#modal{padding:8px}#modal .modal-box{max-height:calc(100vh - 16px)}}';
            document.head.append(scrollStyle);
            const modalEyebrow = orderForm.closest('.modal')?.querySelector('.modal-head .eyebrow');
            const modalTitle = orderForm.closest('.modal')?.querySelector('.modal-head h2');
            if (modalEyebrow) modalEyebrow.textContent = 'Pesanan';
            if (modalTitle) modalTitle.textContent = 'Tambah Pesanan Baru';
            orderForm.classList.add('order-form-modern');
            const customerSearch = orderForm.querySelector('#customerSearch');
            customerSearch?.remove();
            const customer = orderForm.elements.pelanggan_id;
            const product = orderForm.elements.produk_id;
            const quantity = orderForm.elements.jumlah;
            const deadline = orderForm.elements.tanggal_jatuh_tempo;
            const notes = orderForm.elements.catatan;
            const wrap = (field, label, full = false) => {
                const wrapper = document.createElement('div');
                wrapper.className = `order-field${full ? ' full' : ''}`;
                const labelElement = document.createElement('label');
                labelElement.textContent = label;
                if (field.parentElement === orderForm) field.replaceWith(wrapper);
                else orderForm.insertBefore(wrapper, orderForm.querySelector('.message'));
                wrapper.append(labelElement, field);
                return wrapper;
            };
            const customerField = wrap(customer, 'Nama Pelanggan');
            const productField = wrap(product, 'Jenis Cetakan');
            const quantityField = wrap(quantity, 'Jumlah');
            const total = document.createElement('input');
            total.type = 'text';
            total.className = 'order-readonly';
            total.value = 'Rp 0';
            total.readOnly = true;
            const totalField = wrap(total, 'Total Harga');
            totalField.classList.add('order-total-field');
            const orderDate = document.createElement('input');
            orderDate.type = 'text';
            orderDate.className = 'order-readonly';
            orderDate.value = new Date().toLocaleDateString('id-ID');
            orderDate.readOnly = true;
            const dateField = wrap(orderDate, 'Tanggal Pesanan');
            dateField.classList.add('order-date-field');
            const deadlineField = wrap(deadline, 'Deadline');
            const status = document.createElement('select');
            status.className = 'order-readonly';
            status.disabled = true;
            status.innerHTML = '<option>Menunggu (Antrian)</option>';
            const statusField = wrap(status, 'Status');
            statusField.classList.add('order-status-field');
            const notesField = wrap(notes, 'Catatan Pesanan', true);
            notesField.classList.add('order-notes-hidden');
            notesField.style.display = 'none';
            const actions = document.createElement('div');
            actions.className = 'order-actions-row';
            const submit = orderForm.querySelector('button[type="submit"]');
            const cancel = document.createElement('button');
            cancel.type = 'button';
            cancel.textContent = 'Batal';
            cancel.addEventListener('click', () => document.getElementById('close').click());
            actions.append(cancel, submit);
            const message = orderForm.querySelector('.message');
            orderForm.append(customerField, productField, quantityField, totalField, dateField, deadlineField, statusField, message, actions);
            let products = [];
            const updateTotal = () => {
                const selected = products.find(item => String(item.id) === String(product.value));
                total.value = `Rp ${new Intl.NumberFormat('id-ID').format(Number(selected?.harga || 0) * Number(quantity.value || 1))}`;
            };
            product.addEventListener('change', updateTotal);
            quantity.addEventListener('input', updateTotal);
            document.getElementById('addButton')?.addEventListener('click', async () => {
                try { products = (await (await fetch('../api/get-reference-data.php')).json()).products || []; updateTotal(); } catch (error) { total.value = 'Rp 0'; }
            });
        }
        const exportExcelButton = document.getElementById('exportExcel');
        if (exportExcelButton) exportExcelButton.onclick = null;
        exportExcelButton?.addEventListener('click', event => {
            event.preventDefault();
            event.stopImmediatePropagation();
            const table = document.querySelector('.order-workspace table');
            const bodyRows = Array.from(table?.querySelectorAll('tbody tr') || []);
            if (!bodyRows.length || bodyRows.some(row => row.textContent.includes('Memuat'))) {
                window.alert('Belum ada data pesanan untuk diekspor.');
                return;
            }
            const headers = Array.from(table.querySelectorAll('thead th')).slice(0, -1).map(header => `<th>${header.textContent.trim()}</th>`).join('');
            const rows = bodyRows.map(row => `<tr>${Array.from(row.children).slice(0, -1).map(cell => `<td>${cell.textContent.trim()}</td>`).join('')}</tr>`).join('');
            const workbook = `<html><head><meta charset="utf-8"><style>table{border-collapse:collapse;font-family:Arial;font-size:11pt}th{padding:8px;background:#173c68;color:#fff;border:1px solid #173c68}td{padding:7px;border:1px solid #cbd5e1;color:#183552}h2{font-family:Arial;color:#173c68}</style></head><body><h2>Data Pesanan - Percetakan Andrean</h2><table><thead><tr>${headers}</tr></thead><tbody>${rows}</tbody></table></body></html>`;
            const blob = new Blob([`\ufeff${workbook}`], {type:'application/vnd.ms-excel'});
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `data-pesanan-${new Date().toISOString().slice(0, 10)}.xls`;
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        });
        const exportPdfButton = document.getElementById('exportPdf');
        if (exportPdfButton) exportPdfButton.onclick = null;
        exportPdfButton?.addEventListener('click', event => {
            event.preventDefault();
            event.stopImmediatePropagation();
            const table = document.querySelector('.order-workspace table');
            const visibleRows = table?.querySelector('tbody')?.innerHTML || '';
            if (!visibleRows || visibleRows.includes('Memuat')) {
                window.alert('Belum ada data pesanan untuk diekspor.');
                return;
            }
            const printWindow = window.open('', '_blank', 'width=1100,height=750');
            if (!printWindow) {
                window.alert('Popup diblokir browser. Izinkan popup untuk mencetak PDF.');
                return;
            }
            const headers = Array.from(table.querySelectorAll('thead th')).slice(0, -1).map(header => `<th>${header.textContent.trim()}</th>`).join('');
            const rows = Array.from(table.querySelectorAll('tbody tr')).map(row => `<tr>${Array.from(row.children).map((cell, index) => index === row.children.length - 1 ? '' : `<td>${cell.textContent.trim()}</td>`).join('')}</tr>`).join('');
            printWindow.document.write(`<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Data Pesanan</title><style>@page{size:landscape;margin:14mm}*{box-sizing:border-box}body{margin:0;color:#183552;font:11px Arial,sans-serif}header{padding-bottom:12px;text-align:center}header img{width:78px;height:58px;object-fit:contain}table{width:100%;margin-top:8px;border-collapse:collapse}th{padding:10px 8px;background:#173c68;color:#fff;text-align:left;font-size:9px;text-transform:uppercase}td{padding:9px 8px;border-bottom:1px solid #dce5ef;color:#29415f;font-size:10px}tr:nth-child(even){background:#f5f8fc}</style></head><body><header><img src="assets/portfolio/logo.png" alt="Logo Percetakan Andrean"></header><table><thead><tr>${headers}</tr></thead><tbody>${rows}</tbody></table></body></html>`);
            printWindow.document.close();
            const logo = printWindow.document.querySelector('header img');
            const startPrint = () => { printWindow.focus(); printWindow.print(); };
            if (logo.complete) setTimeout(startPrint, 250); else logo.addEventListener('load', startPrint, {once:true});
        });
        document.querySelectorAll('.order-stats .order-stat').forEach(card => {
            card.setAttribute('tabindex', '0');
            card.setAttribute('role', 'button');
            const toggleActive = () => {
                const wasActive = card.classList.contains('is-active');
                document.querySelectorAll('.order-stats .order-stat.is-active').forEach(activeCard => activeCard.classList.remove('is-active'));
                if (!wasActive) card.classList.add('is-active');
            };
            card.addEventListener('click', toggleActive);
            card.addEventListener('keydown', event => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                toggleActive();
            });
        });
        const orderStatusLabels = {antrian:'Menunggu (Antrian)', printing:'Diproses', finishing:'Finishing', ready:'Siap Diambil', dikirim:'Dikirim', selesai:'Selesai', batal:'Dibatalkan'};
        const orderStatusOptions = ['antrian', 'printing', 'finishing', 'ready', 'dikirim', 'selesai', 'batal'];
        const escapeOrderValue = value => String(value ?? '-').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[character]));
        const orderMoney = value => 'Rp ' + new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0}).format(Number(value || 0));
        const closeOrderDetail = detail => { detail.classList.remove('visible'); setTimeout(() => detail.remove(), 180); };
        window.editOrderById = async orderId => {
            let result;
            try {
                const response = await fetch('../api/manage-orders.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'list'})});
                result = await response.json();
            } catch (error) {
                window.alert('Detail pesanan gagal dimuat. Periksa koneksi atau login admin.');
                return;
            }
            const order = (result.data || []).find(item => Number(item.id) === Number(orderId));
            if (!order) { window.alert(result.message || 'Data pesanan tidak ditemukan.'); return; }
            const detail = document.createElement('div');
            detail.className = 'order-detail-modal';
            detail.style.overflowY = 'auto';
            detail.style.alignItems = 'flex-start';
            detail.style.paddingTop = '18px';
            detail.style.paddingBottom = '18px';
            const options = orderStatusOptions.map(status => `<option value="${status}" ${status === order.status ? 'selected' : ''}>${orderStatusLabels[status]}</option>`).join('');
            detail.innerHTML = `<div class="order-detail-box" role="dialog" aria-modal="true" aria-labelledby="orderDetailTitle"><header class="order-detail-head"><div><span>Pesanan</span><h2 id="orderDetailTitle">Detail Pesanan</h2></div><button class="order-detail-close" type="button" aria-label="Tutup">&times;</button></header><div class="order-detail-body"><div class="order-detail-card"><span>ID Pesanan</span><strong>#${escapeOrderValue(order.no_pesanan)}</strong></div><div class="order-detail-card"><span>Status</span><select name="status">${options}</select></div><div class="order-detail-card"><span>Nama Pelanggan</span><strong>${escapeOrderValue(order.nama_pemilik)}</strong></div><div class="order-detail-card"><span>Jenis Cetakan</span><strong>${escapeOrderValue(String(order.produk || '-').replace(/<br>/g, ', '))}</strong></div><div class="order-detail-card"><span>Jumlah</span><strong>${escapeOrderValue(order.jumlah || 0)} pcs</strong></div><div class="order-detail-card"><span>Total Harga</span><strong>${orderMoney(order.total_harga)}</strong></div><div class="order-detail-card"><span>Tanggal</span><strong>${escapeOrderValue(order.tanggal_pesan)}</strong></div><div class="order-detail-card"><span>Deadline</span><input class="order-detail-deadline" name="deadline" type="date" value="${escapeOrderValue(order.tanggal_jatuh_tempo || '')}"></div></div><footer class="order-detail-foot"><span class="order-detail-badge">${orderStatusLabels[order.status] || escapeOrderValue(order.status)}</span><button class="order-detail-save" type="button">Simpan Status</button></footer><p class="order-detail-message" aria-live="polite"></p></div>`;
            const detailBody = detail.querySelector('.order-detail-body');
            const specification = document.createElement('div');
            specification.className = 'order-detail-card';
            specification.style.gridColumn = '1 / -1';
            specification.innerHTML = `<span>Spesifikasi dari Pelanggan</span><strong>${escapeOrderValue(order.ukuran_detail || '-')}</strong><p style="margin:8px 0 0;color:#29415f;font-size:11px;line-height:1.5;white-space:pre-wrap">${escapeOrderValue(order.detail_catatan || order.catatan || 'Tidak ada spesifikasi/catatan tambahan.')}</p>`;
            detailBody.insertBefore(specification, detailBody.lastElementChild);
            const customerInfo = document.createElement('div');
            customerInfo.className = 'order-detail-card';
            customerInfo.style.gridColumn = '1 / -1';
            customerInfo.innerHTML = `<span>Informasi Pelanggan</span><strong>${escapeOrderValue(order.email || '-')} · ${escapeOrderValue(order.no_telepon || '-')}</strong><p style="margin:6px 0 0;color:#29415f;font-size:11px">${escapeOrderValue(order.alamat || 'Alamat belum diisi')}</p>`;
            detailBody.insertBefore(customerInfo, specification);
            detail.querySelector('.order-detail-box').style.maxHeight = 'calc(100vh - 36px)';
            detail.querySelector('.order-detail-box').style.overflowY = 'auto';
            const saveButton = detail.querySelector('.order-detail-save');
            const message = detail.querySelector('.order-detail-message');
            saveButton.addEventListener('click', async () => {
                saveButton.disabled = true;
                const saveResponse = await fetch('../api/manage-orders.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'status', id:order.id, status:detail.querySelector('[name="status"]').value, tanggal_jatuh_tempo:detail.querySelector('[name="deadline"]').value})});
                const saveResult = await saveResponse.json();
                if (!saveResult.success) { message.textContent = saveResult.message || 'Status gagal disimpan.'; saveButton.disabled = false; return; }
                closeOrderDetail(detail);
                window.location.reload();
            });
            detail.querySelector('.order-detail-close').addEventListener('click', () => closeOrderDetail(detail));
            detail.addEventListener('click', event => { if (event.target === detail) closeOrderDetail(detail); });
            document.body.append(detail);
            requestAnimationFrame(() => detail.classList.add('visible'));
        };
        document.addEventListener('click', event => {
            const viewButton = event.target.closest('.order-view');
            if (!viewButton) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            const orderId = viewButton.getAttribute('onclick')?.match(/\d+/)?.[0];
            if (orderId) window.editOrderById(orderId);
        }, true);
    }

    if (main.querySelector('.admin-shell-header')) return;

    const brand = document.querySelector('body.admin-dashboard .brand');
    if (brand) {
        const label = brand.querySelector('small');
        const name = brand.querySelector('strong');
        if (label) label.textContent = 'Admin Dashboard';
        if (name) name.textContent = 'Percetakan Andrean';
    }

    const header = document.createElement('header');
    header.className = 'admin-shell-header';
    header.innerHTML = `<div class="admin-shell-title"><small>Ringkasan Operasional</small><strong>Admin Panel</strong><span>Kelola pelanggan, pesanan, pembayaran, dan laporan dengan cepat.</span></div><label class="admin-shell-search"><span>⌕</span><input type="search" placeholder="Cari laporan, pelanggan, atau pesanan..." aria-label="Cari laporan, pelanggan, atau pesanan"></label><div class="admin-notification"><button class="admin-shell-notification" type="button" aria-label="Notifikasi" aria-expanded="false">&#128276;</button><div class="admin-notification-menu"><div class="admin-notification-heading">Aktivitas Admin</div><div class="admin-notification-list"><div class="admin-notification-empty">Memuat aktivitas...</div></div></div></div><div class="admin-account"><button class="admin-shell-profile" type="button" aria-expanded="false"><b>AA</b><span>Admin Andrean<small>MASTER ADMIN</small></span><i>⌄</i></button><div class="admin-account-menu"><div class="admin-account-menu-head"><b>AA</b><span>Admin Andrean<small>MASTER ADMIN</small></span></div><a href="profile.php">Profil</a><a href="../api/logout.php">Keluar</a></div></div>`;
    main.prepend(header);

    const notification = header.querySelector('.admin-notification');
    const notificationButton = header.querySelector('.admin-shell-notification');
    const notificationList = header.querySelector('.admin-notification-list');
    const escapeNotification = value => String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[character]));
    const formatNotificationTime = value => {
        const date = new Date(String(value || '').replace(' ', 'T'));
        if (Number.isNaN(date.getTime())) return '-';
        const seconds = Math.max(0, Math.floor((Date.now() - date.getTime()) / 1000));
        if (seconds < 60) return `${seconds || 1} detik lalu`;
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return `${minutes} menit lalu`;
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return `${hours} jam lalu`;
        return `${Math.floor(hours / 24)} hari lalu`;
    };
    const loadNotifications = async () => {
        try {
            const response = await fetch('../api/get-activity.php?admin_only=1', {cache: 'no-store'});
            const result = await response.json();
            const items = (result.data || []).filter(item => /\b(login|logout)\b/i.test(String(item.action_text || ''))).slice(0, 6);
            notificationList.innerHTML = items.map(item => { const action = String(item.action_text || ''); const isLogout = /logout/i.test(action); const title = isLogout ? 'Logout Admin' : 'Login Admin'; const iconLabel = isLogout ? 'OUT' : 'IN'; return `<div class="admin-notification-item ${isLogout ? 'logout' : 'login'}"><span class="admin-notification-icon" aria-hidden="true">${iconLabel}</span><b>${title}</b><strong>${escapeNotification(item.user_name || 'Admin Andrean')} ${escapeNotification(action)}</strong><small>${formatNotificationTime(item.created_at)}</small></div>`; }).join('') || '<div class="admin-notification-empty">Belum ada aktivitas login/logout.</div>';
        } catch (error) {
            notificationList.innerHTML = '<div class="admin-notification-empty">Notifikasi gagal dimuat.</div>';
        }
    };
    notificationButton.addEventListener('click', event => {
        event.stopPropagation();
        const open = notification.classList.toggle('open');
        notificationButton.setAttribute('aria-expanded', String(open));
        if (open) loadNotifications();
    });
    setInterval(() => {
        if (notification.classList.contains('open')) loadNotifications();
    }, 30000);

    const account = header.querySelector('.admin-account');
    const profileButton = header.querySelector('.admin-shell-profile');
    profileButton.addEventListener('click', event => {
        event.stopPropagation();
        const open = account.classList.toggle('open');
        profileButton.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.admin-notification')) {
            notification.classList.remove('open');
            notificationButton.setAttribute('aria-expanded', 'false');
        }
        if (!event.target.closest('.admin-account')) {
            account.classList.remove('open');
            profileButton.setAttribute('aria-expanded', 'false');
        }
    });

    const search = header.querySelector('input');
    search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase();
        document.querySelectorAll('main .panel, main table tr, main article, main section').forEach(element => {
            if (!query || element.textContent.toLowerCase().includes(query)) element.removeAttribute('data-search-hidden');
            else if (!element.classList.contains('admin-shell-header')) element.setAttribute('data-search-hidden', 'true');
        });
    });

    document.querySelectorAll('.nav a').forEach(link => {
        const label = link.textContent.trim();
        if (label === 'Analisis Prediksi') link.href = 'prediction.php';
        if (label === 'Histori') link.href = 'history.php';

        const target = new URL(link.href, window.location.href);
        const current = window.location.pathname.split('/').pop() || 'index.php';
        if (target.pathname.split('/').pop() === current) link.classList.add('active');
        else link.classList.remove('active');
    });

    const selectableCards = document.querySelectorAll('.metric-group .metric, .status-item, .customer-stat');
    selectableCards.forEach(card => {
        card.setAttribute('tabindex', '0');
        const toggleCard = () => {
            const wasSelected = card.classList.contains('selected');
            selectableCards.forEach(item => item.classList.remove('selected'));
            if (!wasSelected) card.classList.add('selected');
        };
        card.addEventListener('click', toggleCard);
        card.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleCard();
            }
        });
    });

    const addCustomerButton = document.getElementById('importButton');
    if (addCustomerButton && document.querySelector('.customers-page')) {
        const showCustomerSuccess = message => {
            const toast = document.createElement('div');
            toast.className = 'customer-success-toast';
            toast.innerHTML = `<div class="customer-success-icon">✓</div><div><strong>Berhasil</strong><span>${message}</span></div>`;
            document.body.append(toast);
            requestAnimationFrame(() => toast.classList.add('visible'));
            setTimeout(() => toast.classList.remove('visible'), 1600);
        };
        const modal = document.createElement('div');
        modal.className = 'customer-modal';
        modal.innerHTML = `<div class="customer-modal-box"><div class="customer-modal-head"><div><small>Manajemen Pelanggan</small><h2>Tambah Pelanggan Baru</h2></div><button type="button" class="customer-modal-close">×</button></div><form class="customer-modal-form"><div><label>Nama Pelanggan</label><input name="nama_pemilik" placeholder="Nama lengkap" required></div><div><label>Tipe Akun</label><select name="tipe_pelanggan"><option value="individu">Umum</option><option value="reseller">Kecil</option><option value="perusahaan">Perusahaan</option></select></div><div><label>Username</label><input name="username" placeholder="Username login" required></div><div><label>Password</label><span class="password-field"><input name="password" type="password" minlength="6" placeholder="Minimal 6 karakter" required><button type="button" class="password-toggle" aria-label="Tampilkan password">◉</button></span></div><div><label>No. Telepon</label><input name="no_telepon" placeholder="Contoh: 0812-3456-7890"></div><div><label>Email</label><input name="email" type="email" placeholder="Email pelanggan" required></div><div class="full"><label>Alamat</label><input name="alamat" placeholder="Alamat lengkap"></div><p class="customer-modal-message"></p><div class="customer-modal-actions"><button type="button" class="customer-modal-cancel">Batal</button><button type="submit">Tambah Pelanggan</button></div></form></div>`;
        document.body.append(modal);
        const form = modal.querySelector('form');
        const passwordInput = form.querySelector('input[name="password"]');
        const passwordToggle = form.querySelector('.password-toggle');
        passwordToggle.addEventListener('click', () => { const visible = passwordInput.type === 'text'; passwordInput.type = visible ? 'password' : 'text'; passwordToggle.textContent = visible ? '◉' : '◎'; passwordToggle.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password'); });
        const close = () => { modal.classList.remove('open'); form.reset(); };
        addCustomerButton.addEventListener('click', () => modal.classList.add('open'));
        modal.querySelector('.customer-modal-close').addEventListener('click', close);
        modal.querySelector('.customer-modal-cancel').addEventListener('click', close);
        modal.addEventListener('click', event => { if (event.target === modal) close(); });
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const message = modal.querySelector('.customer-modal-message');
            const result = await (await fetch('../api/get-customers.php', {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'create', ...Object.fromEntries(new FormData(form))})})).json();
            message.textContent = result.message || '';
            if (result.success) { close(); showCustomerSuccess('Pelanggan berhasil ditambahkan.'); setTimeout(() => window.location.reload(), 1100); }
        });

        const openEditCustomer = customer => {
            const editModal = document.createElement('div');
            editModal.className = 'customer-modal open';
            editModal.innerHTML = `<div class="customer-modal-box"><div class="customer-modal-head"><div><small>Manajemen Pelanggan</small><h2>Edit Data Pelanggan</h2></div><button type="button" class="customer-modal-close">×</button></div><form class="customer-modal-form"><div><label>ID Pelanggan</label><input value="CUST-${String(customer.id).padStart(5, '0')}" disabled></div><div><label>Nama Pelanggan</label><input name="nama_pemilik" value="${escapeNotification(customer.nama_pemilik)}" required></div><div><label>Tipe Akun</label><select name="tipe_pelanggan"><option value="individu" ${customer.tipe_pelanggan === 'individu' ? 'selected' : ''}>Umum</option><option value="reseller" ${customer.tipe_pelanggan === 'reseller' ? 'selected' : ''}>Kecil</option><option value="perusahaan" ${customer.tipe_pelanggan === 'perusahaan' ? 'selected' : ''}>Perusahaan</option></select></div><div><label>No. Telepon</label><input name="no_telepon" value="${escapeNotification(customer.no_telepon || '')}"></div><div><label>Email</label><input name="email" type="email" value="${escapeNotification(customer.email || '')}" required></div><div><label>Status</label><select name="status"><option value="aktif" ${customer.status === 'aktif' ? 'selected' : ''}>Aktif</option><option value="nonaktif" ${customer.status !== 'aktif' ? 'selected' : ''}>Nonaktif</option></select></div><div class="full"><label>Alamat</label><input name="alamat" value="${escapeNotification(customer.alamat || '')}"></div><p class="customer-modal-message"></p><div class="customer-modal-actions"><button type="button" class="customer-modal-cancel">Batal</button><button type="submit">Simpan Perubahan</button></div></form></div>`;
            document.body.append(editModal);
            const editForm = editModal.querySelector('form');
            const closeEdit = () => editModal.remove();
            editModal.querySelector('.customer-modal-close').onclick = closeEdit;
            editModal.querySelector('.customer-modal-cancel').onclick = closeEdit;
            editModal.onclick = event => { if (event.target === editModal) closeEdit(); };
            editForm.onsubmit = async event => {
                event.preventDefault();
                const result = await (await fetch('../api/get-customers.php', {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'update', id: customer.id, ...Object.fromEntries(new FormData(editForm))})})).json();
                editModal.querySelector('.customer-modal-message').textContent = result.message || '';
                if (result.success) { closeEdit(); showCustomerSuccess('Data pelanggan berhasil diperbarui.'); setTimeout(() => window.location.reload(), 1100); }
            };
        };
        window.openCustomerEdit = async customerId => {
            const result = await (await fetch('../api/get-customers.php')).json();
            const customer = (result.data || []).find(item => Number(item.id) === Number(customerId));
            if (customer) openEditCustomer(customer);
        };
        window.deleteCustomer = async customerId => {
            if (!window.confirm('Nonaktifkan pelanggan ini?')) return;
            const response = await fetch('../api/get-customers.php', {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'delete', id: customerId})});
            const result = await response.json();
            if (!result.success) window.alert(result.message || 'Pelanggan gagal dinonaktifkan.');
            else window.location.reload();
        };
    }

    const servicePage = document.querySelector('.service-page');
    const serviceForm = document.getElementById('form');
    if (servicePage && serviceForm) {
        const ratingStarsMarkup = rating => Array.from({length: 5}, (_, index) => {
            const fill = Math.max(0, Math.min(1, rating - index));
            if (fill === 1) return '<i style="display:inline-block;color:#f0a429;font-style:normal">★</i>';
            if (fill === 0) return '<i style="display:inline-block;color:#cbd5e1;font-style:normal">★</i>';
            const percentage = fill * 100;
            return `<i style="display:inline-block;background:linear-gradient(90deg,#f0a429 ${percentage}%,#cbd5e1 ${percentage}%);background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent;font-style:normal">★</i>`;
        }).join('');
        const codeField = serviceForm.elements.kode_produk;
        if (codeField) {
            codeField.required = false;
            codeField.style.display = 'none';
        }
        const categoryField = serviceForm.elements.kategori;
        if (categoryField && categoryField.tagName === 'INPUT') {
            const select = document.createElement('select');
            select.name = 'kategori';
            select.innerHTML = '<option value="Stempel">Stempel</option><option value="Media Promosi">Media Promosi</option><option value="Administrasi">Administrasi</option><option value="Identitas">Identitas</option><option value="Percetakan Buku">Percetakan Buku</option><option value="Souvenir/Penghargaan">Souvenir/Penghargaan</option>';
            categoryField.replaceWith(select);
        }
        const description = serviceForm.elements.deskripsi;
        const stock = serviceForm.elements.stok;
        let unit = serviceForm.elements.satuan;
        if (unit && unit.tagName === 'INPUT') {
            const select = document.createElement('select');
            select.name = 'satuan';
            select.innerHTML = '<option value="pcs">Per-pcs</option><option value="meter">Per-meter</option><option value="buku">Per-buku</option><option value="box">Per-box</option>';
            select.value = unit.value || 'pcs';
            unit.replaceWith(select);
            unit = select;
        }
        serviceForm.elements.nama_produk.placeholder = 'Nama produk';
        if (description) description.placeholder = 'Tuliskan deskripsi singkat produk...';
        const wrapField = (field, label, full = false) => {
            if (!field || field.parentElement !== serviceForm) return;
            const wrapper = document.createElement('div');
            if (full) wrapper.className = 'full';
            const labelElement = document.createElement('label');
            labelElement.textContent = label;
            field.parentElement.insertBefore(wrapper, field);
            wrapper.append(labelElement, field);
        };
        wrapField(serviceForm.elements.nama_produk, 'Nama Produk');
        wrapField(serviceForm.elements.kategori, 'Kategori');
        wrapField(serviceForm.elements.harga, 'Harga (angka)');
        wrapField(description, 'Keterangan Produk', true);
        wrapField(stock, 'Stok');
        wrapField(unit, 'Satuan Produk');
        const duration = document.createElement('input');
        duration.name = 'durasi';
        duration.placeholder = '1-3 hari';
        const durationWrapper = document.createElement('div');
        durationWrapper.innerHTML = '<label>Durasi</label>';
        durationWrapper.append(duration);
        const priceWrapper = serviceForm.elements.harga.parentElement;
        priceWrapper.after(durationWrapper);
        const status = document.createElement('select');
        status.name = 'status_stok';
        status.innerHTML = '<option value="masih">Tersedia</option><option value="habis">Habis</option>';
        const statusWrapper = document.createElement('div');
        statusWrapper.innerHTML = '<label>Status Produk</label>';
        statusWrapper.append(status);
        stock.parentElement.before(statusWrapper);
        const fileWrapper = document.createElement('div');
        fileWrapper.className = 'full file-field';
        fileWrapper.innerHTML = '<label>Upload Gambar Produk</label><input name="gambar" type="file" accept="image/*">';
        serviceForm.querySelector('.message').before(fileWrapper);
        const actions = document.createElement('div');
        actions.className = 'modal-actions';
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.textContent = 'Batal';
        cancel.addEventListener('click', () => document.getElementById('close').click());
        const submit = serviceForm.querySelector('button[type="submit"]');
        submit.textContent = 'Simpan';
        actions.append(cancel, submit);
        serviceForm.querySelector('.message').after(actions);
        serviceForm.append(
            serviceForm.elements.nama_produk.parentElement,
            serviceForm.elements.kategori.parentElement,
            serviceForm.elements.harga.parentElement,
            durationWrapper,
            statusWrapper,
            stock.parentElement,
            unit.parentElement,
            description.parentElement,
            fileWrapper,
            serviceForm.querySelector('.message'),
            actions
        );
        const serviceSuccessStyle = document.createElement('style');
        serviceSuccessStyle.textContent = '.service-success-toast{position:fixed;top:28px;left:50%;z-index:400;display:flex;align-items:center;gap:13px;min-width:290px;padding:13px 18px 13px 13px;border:1px solid rgba(255,255,255,.65);border-radius:16px;background:linear-gradient(110deg,#123b70,#1769c2);box-shadow:0 18px 40px rgba(19,75,143,.3);color:#fff;opacity:0;transform:translate(-50%,-18px) scale(.96);transition:opacity .28s ease,transform .28s ease}.service-success-toast.visible{opacity:1;transform:translate(-50%,0) scale(1)}.service-success-arrow{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:#fff;color:#1769c2;font-size:25px;font-weight:800;line-height:1;box-shadow:0 6px 14px rgba(5,35,79,.2)}.service-success-toast strong{display:block;font-size:11px;letter-spacing:.02em}.service-success-toast span{display:block;margin-top:3px;color:#d8ebff;font-size:9px}.service-success-toast::after{content:"";position:absolute;left:0;right:0;bottom:0;height:3px;border-radius:0 0 16px 16px;background:#72c9ff;transform-origin:left;animation:serviceSuccessProgress 1.5s linear forwards}@keyframes serviceSuccessProgress{from{transform:scaleX(1)}to{transform:scaleX(0)}}';
        document.head.append(serviceSuccessStyle);
        const serviceDeleteStyle = document.createElement('style');
        serviceDeleteStyle.textContent = '.service-delete-dialog{position:fixed;inset:0;z-index:500;display:grid;place-items:center;padding:20px;background:rgba(8,23,43,.52);backdrop-filter:blur(7px);opacity:0;transition:opacity .18s ease}.service-delete-dialog.visible{opacity:1}.service-delete-box{width:min(390px,100%);padding:27px 27px 22px;border:1px solid rgba(255,255,255,.7);border-radius:22px;background:#fff;text-align:center;box-shadow:0 25px 70px rgba(9,29,55,.3);transform:translateY(12px) scale(.97);transition:transform .22s ease}.service-delete-dialog.visible .service-delete-box{transform:translateY(0) scale(1)}.service-delete-icon{display:grid;place-items:center;width:58px;height:58px;margin:0 auto 15px;border-radius:18px;background:#fff0f0;color:#db4d55;font-size:27px;box-shadow:inset 0 0 0 1px #ffd4d4}.service-delete-box h2{margin:0;color:#172e4c;font:800 19px Manrope,sans-serif}.service-delete-box p{margin:8px auto 22px;max-width:285px;color:#7a8ba1;font-size:10px;line-height:1.55}.service-delete-actions{display:flex;justify-content:center;gap:9px}.service-delete-actions button{min-width:112px;padding:10px 14px;border:1px solid #d9e3ef;border-radius:10px;background:#f7f9fc;color:#4b617a;font-size:10px;font-weight:800;cursor:pointer}.service-delete-actions .service-delete-confirm{border-color:#db4d55;background:#db4d55;color:#fff;box-shadow:0 8px 16px rgba(219,77,85,.2)}.service-delete-actions button:hover{transform:translateY(-1px)}';
        document.head.append(serviceDeleteStyle);
        const showServiceSuccess = message => {
            const toast = document.createElement('div');
            toast.className = 'service-success-toast';
            toast.innerHTML = '<div class="service-success-arrow" aria-hidden="true">&#8594;</div><div><strong>Berhasil disimpan</strong><span>' + message + '</span></div>';
            document.body.append(toast);
            requestAnimationFrame(() => toast.classList.add('visible'));
            setTimeout(() => window.location.reload(), 1500);
        };
        serviceForm.onsubmit = async event => {
            event.preventDefault();
            const isEdit = Boolean(serviceForm.elements.id.value);
            const payload = new FormData(serviceForm);
            payload.set('action', 'save');
            const result = await (await fetch('../api/manage-services.php', {method: 'POST', body: payload})).json();
            serviceForm.querySelector('.message').textContent = result.message || '';
            if (result.success) {
                document.getElementById('close').click();
                showServiceSuccess(isEdit ? 'Perubahan produk berhasil diperbarui.' : 'Produk baru berhasil ditambahkan.');
            }
        };
        document.querySelector('#modal .modal-head .eyebrow').textContent = 'Manajemen Layanan';
        document.getElementById('modalTitle').textContent = 'Tambah Produk Baru';
        document.getElementById('addButton')?.addEventListener('click', () => { document.getElementById('modalTitle').textContent = 'Tambah Produk Baru'; });

        document.addEventListener('click', async event => {
            const viewButton = event.target.closest('.service-card-actions .view');
            if (!viewButton) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            const id = Number(viewButton.closest('.service-card')?.querySelector('[onclick*="editServiceById"]')?.getAttribute('onclick')?.match(/\d+/)?.[0]);
            if (!id) return;
            const result = await (await fetch('../api/manage-services.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'list'})})).json();
            const product = (result.data || []).find(item => Number(item.id) === id);
            if (!product) return;
            const detail = document.createElement('div');
            detail.className = 'service-detail-modal';
            const image = product.gambar || `assets/portfolio/gallery/${((id - 1) % 56) + 1}.jpeg`;
            detail.innerHTML = `<div class="service-detail-dialog"><img class="service-detail-image" src="${image}" alt="${product.nama_produk}"><div class="service-detail-content"><p class="eyebrow">Layanan Cetak</p><h2>${product.nama_produk}</h2><div class="service-detail-price">Rp ${Number(product.harga || 0).toLocaleString('id-ID')} <span style="font-size:10px;padding:5px 8px;border-radius:99px;background:#e8f0ff;color:#2864df">0%</span></div><p class="service-detail-description">${product.deskripsi || 'Deskripsi layanan cetak.'}</p><div class="service-detail-specs"><div class="service-detail-spec"><span>Kategori</span><strong>${product.kategori || 'Umum'}</strong></div><div class="service-detail-spec"><span>Durasi</span><strong>${product.durasi || '1-3 hari'}</strong></div><div class="service-detail-spec"><span>Stok</span><strong>${product.stok || 0} ${product.satuan || 'pcs'}</strong></div><div class="service-detail-spec"><span>Status Produk</span><strong>${product.status_stok === 'habis' ? 'Habis' : 'Tersedia'}</strong></div><div class="service-detail-spec"><span>Satuan Produk</span><strong>${product.satuan || 'pcs'}</strong></div><div class="service-detail-spec"><span>Rating Produk</span><strong style="color:#f0a429">★★★★★ <small style="color:#71829e">(0)</small></strong></div></div><div class="service-detail-close"><button type="button">Tutup</button></div></div></div>`;
            const ratingAverage = Number(product.rating_average || 0);
            const ratingCount = Number(product.rating_count || 0);
            detail.querySelector('.service-detail-spec:last-child strong').innerHTML = `${ratingStarsMarkup(ratingAverage)} <small style="color:#71829e">(${ratingCount ? `${ratingAverage.toFixed(1)} · ` : ''}${ratingCount} rating)</small>`;
            if (!document.getElementById('serviceImageLightboxStyle')) {
                const style = document.createElement('style');
                style.id = 'serviceImageLightboxStyle';
                style.textContent = '.service-image-lightbox{position:fixed;inset:0;z-index:400;display:grid;place-items:center;padding:28px;background:rgba(8,20,36,.82);backdrop-filter:blur(8px)}.service-image-lightbox img{display:block;max-width:min(100%,1100px);max-height:calc(100vh - 56px);object-fit:contain;border-radius:12px;box-shadow:0 24px 70px rgba(0,0,0,.4)}.service-image-lightbox button{position:absolute;top:20px;right:20px;width:36px;height:36px;border:1px solid rgba(255,255,255,.55);border-radius:10px;background:rgba(255,255,255,.12);color:#fff;font-size:24px;line-height:1;cursor:pointer}.service-image-lightbox button:hover{background:rgba(255,255,255,.24)}.service-detail-image{cursor:zoom-in}';
                document.head.append(style);
            }
            const closeDetail = () => detail.remove();
            detail.addEventListener('click', event => { if (event.target === detail) closeDetail(); });
            detail.querySelector('.service-detail-close button').addEventListener('click', closeDetail);
            const detailImage = detail.querySelector('.service-detail-image');
            detailImage.title = 'Klik untuk memperbesar gambar';
            detailImage.addEventListener('click', event => {
                event.stopPropagation();
                const lightbox = document.createElement('div');
                lightbox.className = 'service-image-lightbox';
                lightbox.innerHTML = `<button type="button" aria-label="Tutup pratinjau gambar">&times;</button><img src="${detailImage.src}" alt="${detailImage.alt}">`;
                const closeLightbox = () => lightbox.remove();
                lightbox.addEventListener('click', event => { if (event.target === lightbox) closeLightbox(); });
                lightbox.querySelector('button').addEventListener('click', closeLightbox);
                document.body.append(lightbox);
            });
            document.body.append(detail);
        }, true);

            document.addEventListener('click', async event => {
                const editButton = event.target.closest('.service-card-actions button:not(.view):not(.service-delete)');
                if (!editButton) return;
                event.preventDefault();
                event.stopImmediatePropagation();
                const id = Number(editButton.closest('.service-card')?.querySelector('[onclick*="editServiceById"]')?.getAttribute('onclick')?.match(/\d+/)?.[0]);
                if (!id) return;
                const result = await (await fetch('../api/manage-services.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'list'})})).json();
                const product = (result.data || []).find(item => Number(item.id) === id);
                if (!product) return;
                Object.keys(product).forEach(key => {
                    if (serviceForm.elements[key] && key !== 'gambar') serviceForm.elements[key].value = product[key] ?? '';
                });
                document.getElementById('modalTitle').textContent = 'Edit layanan';
                document.getElementById('modal').classList.add('open');
            }, true);

        const productGrid = document.getElementById('serviceGrid');
        if (productGrid && !document.getElementById('serviceDeleteStyle')) {
            const style = document.createElement('style');
            style.id = 'serviceDeleteStyle';
            style.textContent = '.service-card-actions{grid-template-columns:58px 1fr 34px!important}.service-card-actions .service-delete{display:grid;place-items:center;padding:0!important;border-color:#f2caca!important;background:#fff1f1!important;color:#d64f4f!important;font-size:16px!important}.service-card-actions .service-delete:hover{border-color:#d64f4f!important;background:#d64f4f!important;color:#fff!important}';
            document.head.append(style);
        }
        const addDeleteButtons = () => productGrid?.querySelectorAll('.service-card').forEach(card => {
            if (card.querySelector('.service-delete')) return;
            const editButton = card.querySelector('[onclick*="editServiceById"]');
            const id = editButton?.getAttribute('onclick')?.match(/\d+/)?.[0];
            if (!id) return;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'service-delete';
            button.title = 'Hapus produk';
            button.setAttribute('aria-label', 'Hapus produk');
            button.textContent = '🗑';
            button.addEventListener('click', async () => {
                const confirmed = await new Promise(resolve => {
                    const dialog = document.createElement('div');
                    dialog.className = 'service-delete-dialog';
                    dialog.innerHTML = '<div class="service-delete-box" role="dialog" aria-modal="true" aria-labelledby="serviceDeleteTitle"><div class="service-delete-icon">&#128465;</div><h2 id="serviceDeleteTitle">Hapus produk?</h2><p>Produk ini akan dihapus dari daftar layanan dan tidak dapat dipulihkan.</p><div class="service-delete-actions"><button type="button" class="service-delete-cancel">Batal</button><button type="button" class="service-delete-confirm">Hapus produk</button></div></div>';
                    document.body.append(dialog);
                    const close = value => { dialog.classList.remove('visible'); setTimeout(() => dialog.remove(), 180); resolve(value); };
                    requestAnimationFrame(() => dialog.classList.add('visible'));
                    dialog.querySelector('.service-delete-cancel').addEventListener('click', () => close(false));
                    dialog.querySelector('.service-delete-confirm').addEventListener('click', () => close(true));
                    dialog.addEventListener('click', event => { if (event.target === dialog) close(false); });
                });
                if (!confirmed) return;
                const response = await fetch('../api/manage-services.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete', id:Number(id)})});
                const result = await response.json();
                if (!result.success) window.alert(result.message || 'Produk gagal dihapus.');
                else showServiceSuccess('Produk berhasil dihapus dari daftar layanan.');
            });
            card.querySelector('.service-card-actions')?.append(button);
        });
        addDeleteButtons();
        const syncServiceImages = async () => {
            if (!productGrid) return;
            const result = await (await fetch('../api/manage-services.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'list'})})).json();
            const products = result.data || [];
            productGrid.querySelectorAll('.service-card').forEach((card, index) => {
                const id = Number(card.querySelector('[onclick*="editServiceById"]')?.getAttribute('onclick')?.match(/\d+/)?.[0]);
                const product = products.find(item => Number(item.id) === id);
                if (!product) return;
                const image = product.gambar || `assets/portfolio/gallery/${((id - 1) % 56) + 1}.jpeg`;
                const imageBox = card.querySelector('.service-image');
                if (imageBox) { imageBox.classList.add('has-image'); imageBox.style.backgroundImage = `url('${image}')`; imageBox.textContent = ''; }
                const ratingAverage = Number(product.rating_average || 0);
                const ratingCount = Number(product.rating_count || 0);
                const rating = card.querySelector('.service-rating');
                const ratingMarkup = `${ratingStarsMarkup(ratingAverage)} <small>(${ratingCount} rating)</small>`;
                if (rating && rating.innerHTML !== ratingMarkup) rating.innerHTML = ratingMarkup;
            });
        };
        syncServiceImages();
        if (productGrid) new MutationObserver(() => { addDeleteButtons(); syncServiceImages(); }).observe(productGrid, {childList:true, subtree:true});
    }
})();
