document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('paymentForm');
    if (!form) return;

    const message = document.getElementById('paymentMessage');
    const feedbackStyle = document.createElement('style');
    feedbackStyle.textContent = '.payment-result{position:fixed;inset:0;z-index:100;display:none;place-items:center;padding:18px;background:rgba(9,27,48,.58);backdrop-filter:blur(7px)}.payment-result.open{display:grid;animation:payment-result-fade .2s ease both}.payment-result-dialog{position:relative;width:min(410px,100%);padding:25px 23px 20px;overflow:hidden;border:1px solid #e0e9f2;border-radius:17px;background:#fff;text-align:center;box-shadow:0 28px 80px rgba(7,27,52,.32);animation:payment-result-rise .25s cubic-bezier(.2,.8,.2,1) both}.payment-result-dialog:before{position:absolute;top:0;left:0;right:0;height:4px;background:#178653;content:""}.payment-result.error .payment-result-dialog:before{background:#d34848}.payment-result-icon{display:grid;width:54px;height:54px;margin:3px auto 13px;place-items:center;border:6px solid #e7f6ec;border-radius:50%;background:#d8f2e0;color:#178653;font-size:25px;font-weight:800}.payment-result.error .payment-result-icon{border-color:#fdeaea;background:#fde0e0;color:#c24141}.payment-result-eyebrow{color:#178653;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}.payment-result.error .payment-result-eyebrow{color:#c24141}.payment-result-dialog h2{margin:6px 0;color:#17345b;font:800 20px Manrope,sans-serif}.payment-result-dialog p{margin:0;color:#64778e;font-size:11px;line-height:1.55;overflow-wrap:anywhere}.payment-result-status{display:inline-flex;margin-top:14px;padding:6px 10px;border-radius:20px;background:#fff5db;color:#9a6b12;font-size:9px;font-weight:800}.payment-result.error .payment-result-status{display:none}.payment-result-dialog button{width:100%;min-height:40px;margin-top:18px;padding:10px 14px;border:0;border-radius:8px;background:#17345b;color:#fff;font:700 11px Manrope,sans-serif;cursor:pointer;transition:background .18s ease,transform .18s ease}.payment-result-dialog button:hover{transform:translateY(-1px);background:#245da8}.payment-result.error .payment-result-dialog button{background:#a93535}@keyframes payment-result-fade{from{opacity:0}to{opacity:1}}@keyframes payment-result-rise{from{opacity:0;transform:translateY(10px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}@media(prefers-reduced-motion:reduce){.payment-result.open,.payment-result-dialog,.payment-result-dialog button{animation:none;transition:none}}';
    document.head.append(feedbackStyle);

    const resultModal = document.createElement('div');
    resultModal.className = 'payment-result';
    resultModal.setAttribute('role', 'dialog');
    resultModal.setAttribute('aria-modal', 'true');
    resultModal.setAttribute('aria-labelledby', 'paymentResultTitle');
    resultModal.setAttribute('aria-describedby', 'paymentResultMessage');
    resultModal.innerHTML = '<section class="payment-result-dialog"><span class="payment-result-icon" aria-hidden="true"></span><small class="payment-result-eyebrow"></small><h2 id="paymentResultTitle"></h2><p id="paymentResultMessage"></p><span class="payment-result-status">Menunggu verifikasi admin</span><button type="button"></button></section>';
    document.body.append(resultModal);

    let reloadAfterClose = false;
    const closeResult = () => {
        resultModal.classList.remove('open');
        if (reloadAfterClose) window.location.reload();
    };
    resultModal.querySelector('button').addEventListener('click', closeResult);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && resultModal.classList.contains('open')) closeResult();
    });

    const showResult = ({success, title, description, reference = ''}) => {
        resultModal.classList.toggle('error', !success);
        resultModal.querySelector('.payment-result-icon').textContent = success ? '✓' : '!';
        resultModal.querySelector('.payment-result-eyebrow').textContent = success ? 'Pengajuan tercatat' : 'Belum terkirim';
        resultModal.querySelector('#paymentResultTitle').textContent = title;
        resultModal.querySelector('#paymentResultMessage').textContent = reference ? `${description} Nomor pesanan: ${reference}.` : description;
        resultModal.querySelector('button').textContent = success ? 'Selesai' : 'Kembali ke pembayaran';
        reloadAfterClose = success;
        resultModal.classList.add('open');
        resultModal.querySelector('button').focus();
    };

    let submitting = false;
    form.addEventListener('submit', async event => {
        event.preventDefault();
        event.stopImmediatePropagation();
        if (submitting) return;
        submitting = true;

        const submitButton = form.querySelector('button[type="submit"]');
        const originalLabel = submitButton.textContent;
        const orderNumber = form.querySelector('[name="no_pesanan"]')?.value || '';
        const method = form.querySelector('[name="metode_pembayaran"]')?.value || '';
        const methodLabel = method === 'cash' ? 'Cash' : method === 'ewallet' ? 'E-Wallet' : 'Transfer';
        submitButton.disabled = true;
        submitButton.textContent = 'Mengirim pengajuan...';
        if (message) message.textContent = 'Mengirim pengajuan pembayaran dengan aman...';

        try {
            const response = await fetch('../api/customer-payments.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'create', ...Object.fromEntries(new FormData(form))})
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Pengajuan pembayaran gagal dikirim.');
            if (message) message.textContent = '';
            showResult({
                success: true,
                title: 'Pengajuan pembayaran tercatat',
                description: `Pengajuan ${methodLabel} berhasil dicatat dan masih menunggu verifikasi admin.`,
                reference: orderNumber
            });
        } catch (error) {
            const errorMessage = error instanceof Error ? error.message : 'Terjadi kendala. Silakan coba lagi.';
            if (message) message.textContent = errorMessage;
            showResult({success: false, title: 'Pembayaran belum terkirim', description: errorMessage});
        } finally {
            submitting = false;
            submitButton.disabled = false;
            submitButton.textContent = originalLabel;
        }
    }, true);
});
