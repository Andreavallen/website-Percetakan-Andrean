document.addEventListener('DOMContentLoaded', () => {
    const rows = document.getElementById('paymentRows');
    const total = document.getElementById('paymentTotal');
    if (!rows || !total) return;

    const style = document.createElement('style');
    style.textContent = '.payment-table tbody tr.payment-review-row td{background:#fff9e8}.payment-table tbody tr.payment-review-row td:first-child{border-left:3px solid #e0a11b}.payment-review-badge{display:inline-flex;align-items:center;gap:4px;margin-top:4px;padding:3px 6px;border:1px solid #f1d48e;border-radius:20px;background:#fff4d4;color:#8a5d08;font-size:7px;font-weight:800;white-space:nowrap}.payment-review-badge:before{width:5px;height:5px;border-radius:50%;background:#d99511;content:""}.payment-review-action{display:block;margin-top:5px;padding:5px 7px;border:0;border-radius:6px;background:#178653;color:#fff;font-size:8px;font-weight:800;cursor:pointer}.payment-review-action:hover{background:#116b42}.payment-review-action:disabled{opacity:.6;cursor:wait}';
    document.head.append(style);

    const dialogStyle = document.createElement('style');
    dialogStyle.textContent = '.payment-review-modal{position:fixed;inset:0;z-index:900;display:none;place-items:center;padding:18px;background:rgba(9,27,48,.56);backdrop-filter:blur(7px)}.payment-review-modal.open{display:grid;animation:review-fade .2s ease both}.payment-review-dialog{position:relative;width:min(430px,100%);padding:23px;border:1px solid #e0e9f2;border-radius:17px;background:#fff;box-shadow:0 28px 80px rgba(7,27,52,.32);animation:review-rise .24s cubic-bezier(.2,.8,.2,1) both}.payment-review-dialog:before{position:absolute;top:0;left:0;right:0;height:4px;border-radius:17px 17px 0 0;background:linear-gradient(90deg,#e0a11b,#f1bd4d);content:""}.payment-review-modal.success .payment-review-dialog:before{background:#178653}.payment-review-modal.error .payment-review-dialog:before{background:#c24141}.payment-review-head{display:flex;align-items:flex-start;gap:13px}.payment-review-icon{display:grid;flex:0 0 42px;width:42px;height:42px;place-items:center;border-radius:12px;background:#fff3d5;color:#a16a08;font-size:20px;font-weight:800}.payment-review-modal.success .payment-review-icon{background:#dcf5e6;color:#168353}.payment-review-modal.error .payment-review-icon{background:#fde8e8;color:#c24141}.payment-review-eyebrow{color:#a16a08;font-size:9px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.payment-review-modal.success .payment-review-eyebrow{color:#168353}.payment-review-modal.error .payment-review-eyebrow{color:#c24141}.payment-review-dialog h2{margin:4px 0 0;color:#17345b;font:800 19px Manrope,sans-serif}.payment-review-description{margin:13px 0 0;color:#657991;font-size:11px;line-height:1.55}.payment-review-summary{display:grid;grid-template-columns:1fr auto;gap:9px 12px;margin-top:16px;padding:13px;border:1px solid #e2eaf3;border-radius:10px;background:#f7faff}.payment-review-summary span{color:#74869c;font-size:10px}.payment-review-summary strong{color:#17345b;font-size:10px;text-align:right}.payment-review-summary strong:last-child{color:#17345b;font-size:14px}.payment-review-warning{display:flex;gap:8px;margin-top:13px;padding:10px;border:1px solid #f2d897;border-radius:9px;background:#fff8e7;color:#805916;font-size:10px;line-height:1.5}.payment-review-warning b{flex:0 0 17px;display:grid;width:17px;height:17px;place-items:center;border-radius:50%;background:#e4aa2f;color:#fff;font-size:10px}.payment-review-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}.payment-review-actions button{min-height:37px;padding:9px 12px;border:1px solid #dbe5ef;border-radius:8px;background:#fff;color:#29415f;font-size:10px;font-weight:700;cursor:pointer;transition:transform .16s ease,background .16s ease}.payment-review-actions button:hover:not(:disabled){transform:translateY(-1px);background:#f2f6fb}.payment-review-actions [data-review-confirm]{border-color:#178653;background:#178653;color:#fff}.payment-review-actions [data-review-confirm]:hover:not(:disabled){background:#116b42}.payment-review-actions button:disabled{opacity:.55;cursor:wait}.payment-review-modal.success .payment-review-actions [data-review-confirm]{background:#17345b;border-color:#17345b}.payment-review-modal.error .payment-review-actions [data-review-confirm]{background:#c24141;border-color:#c24141}@keyframes review-fade{from{opacity:0}to{opacity:1}}@keyframes review-rise{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}@media(max-width:480px){.payment-review-dialog{padding:19px}.payment-review-actions{display:grid;grid-template-columns:1fr 1fr}}@media(prefers-reduced-motion:reduce){.payment-review-modal.open,.payment-review-dialog,.payment-review-actions button{animation:none;transition:none}}';
    document.head.append(dialogStyle);

    const reviewModal = document.createElement('div');
    reviewModal.className = 'payment-review-modal';
    reviewModal.setAttribute('role', 'dialog');
    reviewModal.setAttribute('aria-modal', 'true');
    reviewModal.setAttribute('aria-labelledby', 'paymentReviewTitle');
    reviewModal.setAttribute('aria-describedby', 'paymentReviewDescription');
    reviewModal.innerHTML = '<section class="payment-review-dialog"><header class="payment-review-head"><span class="payment-review-icon" aria-hidden="true">!</span><div><small class="payment-review-eyebrow">Pemeriksaan manual</small><h2 id="paymentReviewTitle">Verifikasi pembayaran?</h2></div></header><p class="payment-review-description" id="paymentReviewDescription">Pastikan dana sudah benar-benar masuk ke rekening sebelum mengubah status pembayaran.</p><div class="payment-review-summary"><span>ID Pembayaran</span><strong data-review-invoice>-</strong><span>Pesanan</span><strong data-review-order>-</strong><span>Pelanggan</span><strong data-review-customer>-</strong><span>Nominal</span><strong data-review-amount>-</strong></div><p class="payment-review-warning"><b aria-hidden="true">!</b><span>Konfirmasi hanya setelah mencocokkan nominal dan transaksi pada mutasi rekening atau bukti pembayaran.</span></p><footer class="payment-review-actions"><button type="button" data-review-cancel>Batal</button><button type="button" data-review-confirm>Ya, dana sudah masuk</button></footer></section>';
    document.body.append(reviewModal);

    const reviewTitle = reviewModal.querySelector('#paymentReviewTitle');
    const reviewDescription = reviewModal.querySelector('#paymentReviewDescription');
    const reviewConfirmButton = reviewModal.querySelector('[data-review-confirm]');
    let selectedPaymentId = '';
    let reviewState = 'confirm';
    const closeReviewModal = () => {
        if (reviewState === 'processing') return;
        if (reviewState === 'success') {
            window.location.reload();
            return;
        }
        reviewModal.classList.remove('open');
    };
    reviewModal.querySelector('[data-review-cancel]').addEventListener('click', closeReviewModal);
    reviewModal.addEventListener('click', event => { if (event.target === reviewModal) closeReviewModal(); });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && reviewModal.classList.contains('open')) closeReviewModal();
    });

    const showReviewResult = (success, message) => {
        reviewState = success ? 'success' : 'error';
        reviewModal.classList.toggle('success', success);
        reviewModal.classList.toggle('error', !success);
        reviewModal.querySelector('.payment-review-icon').textContent = success ? '✓' : '!';
        reviewModal.querySelector('.payment-review-eyebrow').textContent = success ? 'Pembayaran dikonfirmasi' : 'Verifikasi gagal';
        reviewTitle.textContent = success ? 'Pembayaran berhasil diverifikasi' : 'Belum dapat diverifikasi';
        reviewDescription.textContent = success ? 'Status pembayaran sudah diperbarui. Pesanan kini tercatat telah dibayar.' : message;
        reviewModal.querySelector('[data-review-cancel]').textContent = success ? 'Tutup' : 'Kembali';
        reviewConfirmButton.textContent = success ? 'Selesai' : 'Coba lagi';
        reviewConfirmButton.disabled = false;
        reviewConfirmButton.dataset.resultAction = success ? 'reload' : 'retry';
    };

    reviewConfirmButton.addEventListener('click', async () => {
        if (reviewState === 'success') {
            window.location.reload();
            return;
        }
        if (reviewState === 'error') {
            reviewState = 'confirm';
            reviewModal.classList.remove('error');
            reviewTitle.textContent = 'Verifikasi pembayaran?';
            reviewDescription.textContent = 'Pastikan dana sudah benar-benar masuk ke rekening sebelum mengubah status pembayaran.';
            reviewModal.querySelector('.payment-review-eyebrow').textContent = 'Pemeriksaan manual';
            reviewModal.querySelector('.payment-review-icon').textContent = '!';
            reviewModal.querySelector('[data-review-cancel]').textContent = 'Batal';
            reviewConfirmButton.textContent = 'Ya, dana sudah masuk';
            return;
        }

        reviewState = 'processing';
        reviewConfirmButton.disabled = true;
        reviewConfirmButton.textContent = 'Memverifikasi...';
        reviewModal.querySelector('[data-review-cancel]').disabled = true;
        try {
            const response = await fetch('../api/manage-payments.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'verify-customer-payment', payment_id: selectedPaymentId})
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Verifikasi gagal.');
            const verifiedPayment = paymentItems.find(item => Number(item.id) === Number(selectedPaymentId));
            if (verifiedPayment) verifiedPayment.status = 'selesai';
            showReviewResult(true, '');
            updateReviewIndicators();
        } catch (error) {
            reviewState = 'error';
            showReviewResult(false, error instanceof Error ? error.message : 'Verifikasi gagal diproses.');
        } finally {
            reviewModal.querySelector('[data-review-cancel]').disabled = false;
        }
    });

    const updateReviewIndicators = () => {
        const pendingIds = new Set(paymentItems
            .filter(item => Number(item.id) > 0 && item.status === 'pending')
            .map(item => Number(item.id)));
        let reviewCount = 0;

        rows.querySelectorAll('tr').forEach(row => {
            const invoiceCell = row.cells[0];
            const statusCell = row.cells[7];
            const actionCell = row.cells[8];
            if (!invoiceCell || !statusCell || !actionCell) return;

            const invoiceNumber = invoiceCell.textContent.trim();
            const invoiceId = Number(invoiceNumber.replace(/\D/g, ''));
            const needsReview = invoiceNumber.startsWith('#INV-') && pendingIds.has(invoiceId);
            row.classList.toggle('payment-review-row', needsReview);
            statusCell.querySelector('.payment-review-badge')?.remove();
            actionCell.querySelector('.payment-review-action')?.remove();

            if (needsReview) {
                reviewCount += 1;
                const badge = document.createElement('small');
                badge.className = 'payment-review-badge';
                badge.textContent = 'Perlu Verifikasi';
                statusCell.append(badge);

                const verifyButton = document.createElement('button');
                verifyButton.type = 'button';
                verifyButton.className = 'payment-review-action';
                verifyButton.dataset.verifyPaymentId = String(invoiceId);
                verifyButton.textContent = 'Verifikasi';
                actionCell.append(verifyButton);
            }
        });

        const renderedRows = Array.from(rows.querySelectorAll('tr')).filter(row => !row.querySelector('.empty-state')).length;
        total.textContent = `${renderedRows} TOTAL${reviewCount ? ` · ${reviewCount} PERLU VERIFIKASI` : ''}`;
    };

    new MutationObserver(updateReviewIndicators).observe(rows, {childList: true});
    rows.addEventListener('click', async event => {
        const button = event.target.closest('[data-verify-payment-id]');
        if (!button) return;

        const row = button.closest('tr');
        if (!row) return;
        selectedPaymentId = button.dataset.verifyPaymentId;
        reviewState = 'confirm';
        reviewModal.classList.remove('success', 'error');
        reviewTitle.textContent = 'Verifikasi pembayaran?';
        reviewDescription.textContent = 'Pastikan dana sudah benar-benar masuk ke rekening sebelum mengubah status pembayaran.';
        reviewModal.querySelector('.payment-review-eyebrow').textContent = 'Pemeriksaan manual';
        reviewModal.querySelector('.payment-review-icon').textContent = '!';
        reviewModal.querySelector('[data-review-cancel]').textContent = 'Batal';
        reviewModal.querySelector('[data-review-cancel]').disabled = false;
        reviewConfirmButton.disabled = false;
        reviewConfirmButton.textContent = 'Ya, dana sudah masuk';
        reviewConfirmButton.removeAttribute('data-result-action');
        reviewModal.querySelector('[data-review-invoice]').textContent = row.cells[0]?.textContent.trim() || '-';
        reviewModal.querySelector('[data-review-order]').textContent = row.cells[1]?.textContent.trim() || '-';
        reviewModal.querySelector('[data-review-customer]').textContent = row.cells[2]?.textContent.replace('Corporate Client', '').trim() || '-';
        reviewModal.querySelector('[data-review-amount]').textContent = row.cells[4]?.textContent.trim() || '-';
        reviewModal.classList.add('open');
        reviewConfirmButton.focus();
    });
    updateReviewIndicators();
});
