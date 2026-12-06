<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'user') { header('Location: login.php'); exit; }
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pembayaran - Portal Pelanggan</title>
  <link rel="stylesheet" href="assets/app.css?v=20261005-payment-icons"><link rel="stylesheet" href="assets/pagination.css">
  <style>
    .payment-card{min-width:0}.payment-section{padding-top:22px;margin-top:22px;border-top:1px solid var(--line)}.payment-table-wrap{overflow:auto;margin-top:18px}.table{width:100%;border-collapse:collapse}.table th,.table td{padding:13px;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}.table th{color:var(--muted);font-size:11px;letter-spacing:.06em;text-transform:uppercase}.outstanding{color:#b45309;font-weight:700}.pay-button{border:0;border-radius:8px;background:var(--navy);color:#fff;padding:7px 10px;font:700 12px 'DM Sans',sans-serif;cursor:pointer}
    .payment-modal{position:fixed;inset:0;z-index:20;display:none;place-items:center;padding:20px;background:rgba(15,32,52,.48)}.payment-modal.open{display:grid}.payment-dialog{width:min(420px,100%);max-height:calc(100vh - 32px);overflow-y:auto;padding:18px;border-radius:16px;background:var(--surface);box-shadow:0 24px 60px rgba(15,23,42,.2)}.payment-dialog header{display:flex;justify-content:space-between;gap:16px;align-items:flex-start}.payment-dialog h2{margin:0 0 5px;font:800 20px Manrope}.payment-close{border:0;background:transparent;color:var(--muted);font-size:24px;cursor:pointer}.payment-dialog form{display:grid;gap:12px;margin-top:18px}.payment-dialog input,.payment-dialog select,.payment-dialog button{width:100%;padding:11px;border:1px solid var(--line);border-radius:9px;font:inherit}.payment-dialog button{border:0;background:var(--navy);color:#fff;cursor:pointer;font-weight:700}.payment-message{min-height:20px;color:var(--muted);font-size:12px}.payment-summary{display:block;margin:18px 0 16px;padding:16px 18px;border:2px solid #facc15;border-radius:12px;background:linear-gradient(180deg,#fffdf2 0%,#fff7cf 100%);box-shadow:0 10px 22px rgba(250,204,21,.18),inset 0 1px 0 rgba(255,255,255,.9);color:#1f2937;font-size:14px;font-weight:700;line-height:1.6}.payment-summary strong{color:#111827}.payment-summary .payment-summary-sub{display:block;margin-top:6px;font-size:13px;font-weight:600;color:#475569}.payment-summary .payment-summary-time{display:block;margin-top:4px;font-size:13px;font-weight:600;color:#475569}.payment-channel-info{display:grid;gap:7px;padding:10px;border:1px solid #dbe5f0;border-radius:10px;background:#f8fafc;color:#526681;font-size:10px;line-height:1.45}.payment-channel-info strong{color:#17304e;font-size:11px}.payment-channel-info small{color:#71829e;font-size:9px}.payment-qr-scroll{max-height:140px;overflow-y:auto;border:1px solid #dbe5f0;border-radius:8px;background:#fff;scrollbar-width:thin}.payment-channel-info img{display:block;width:120px;max-width:100%;height:auto;max-height:none;margin:auto;object-fit:contain;border:0;border-radius:8px;background:#fff}.payment-download-link{display:inline-flex;justify-content:center;align-items:center;width:max-content;padding:7px 10px;border-radius:8px;background:#eaf2ff;color:#17304e;font-size:9px;font-weight:700;text-decoration:none}.payment-download-link:hover{background:#dfeaff}
  </style>
  <style>
    .payment-dialog header .payment-close{box-sizing:border-box;display:grid;flex:0 0 32px;place-items:center;width:32px;min-width:32px;height:32px;padding:0;border:0;border-radius:8px;background:#f1f5f9;color:#526681;font-size:20px;line-height:1;cursor:pointer}
    .payment-dialog header .payment-close:hover{background:#e4ebf3;color:#17345b}
  </style>
  <script src="assets/payments-modern.js?v=20261005-payment-icons"></script>
  <script src="assets/payment-feedback.js?v=20260930-2"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const method = document.getElementById('customerPaymentMethod');
      const bank = document.getElementById('customerPaymentBank');
      const modal = document.getElementById('paymentModal');
      const form = document.getElementById('paymentForm');
      const originalOpenPayment = window.openPayment;
      if (!method || !bank || !modal || !form || typeof originalOpenPayment !== 'function') return;
      window.openPayment = order => {
        originalOpenPayment(order);
        document.getElementById('paymentOrderId').value = order.id || '';
        method.value = window.customerSelectedPaymentMethod || order.payment_method || 'transfer';
        bank.value = order.payment_bank || 'BCA';
        method.disabled = false;
        bank.readOnly = false;
        updatePaymentChannelInfo();
      };
      const closeButton = document.getElementById('closePayment');
      const resetPaymentControls = () => { method.disabled = false; bank.readOnly = false; };
      closeButton?.addEventListener('click', resetPaymentControls);
      modal.addEventListener('click', event => { if (event.target === modal) resetPaymentControls(); });
      form.addEventListener('submit', resetPaymentControls);
      document.getElementById('cancelPaymentSubmit')?.addEventListener('click', async () => {
        const orderId = Number(document.getElementById('paymentOrderId').value || 0);
        if (!orderId) { document.getElementById('closePayment').click(); return; }
        const response = await fetch('../api/customer-orders.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'cancel', id: orderId}) });
        const result = await response.json();
        if (result.success) { document.getElementById('closePayment').click(); window.location.reload(); return; }
        alert(result.message || 'Pesanan gagal dibatalkan.');
      });
    });
  </script>
  <script>
    window.updatePaymentChannelInfo = () => {
      const method = document.getElementById('customerPaymentMethod').value;
      const bankField = document.getElementById('customerPaymentBank');
      const bank = bankField.value.toUpperCase();
      const info = document.getElementById('paymentChannelInfo');
      bankField.style.display = method === 'transfer' ? '' : 'none';
      if (method === 'transfer') {
        const selectedBank = bank === 'BRI' ? 'BRI' : 'BCA';
        bankField.value = selectedBank;
        const qrUrl = `../gambar/${selectedBank}.jpeg`;
        info.innerHTML = `<strong>Transfer ${selectedBank}</strong><small>Silakan scan QR pembayaran sesuai bank yang dipilih.</small><div class="payment-qr-scroll"><img src="${qrUrl}" alt="QR ${selectedBank}"></div><a class="payment-download-link" href="${qrUrl}" download="QR-${selectedBank}.jpeg">Download QR ${selectedBank}</a>`;
      } else if (method === 'ewallet') {
        bankField.value = '';
        info.innerHTML = '<strong>E-Wallet sesuai admin</strong><small>GoPay a/n Eko Susilo</small><small>Nomor: 085888131348</small>';
      } else {
        bankField.value = '';
        info.innerHTML = '<strong>Pembayaran Cash</strong><small>Silakan lakukan pembayaran tunai langsung kepada admin.</small>';
      }
    };
    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('customerPaymentMethod').addEventListener('change', window.updatePaymentChannelInfo);
      document.getElementById('customerPaymentBank').addEventListener('change', window.updatePaymentChannelInfo);
      window.updatePaymentChannelInfo();
    });
  </script>
</head>
<body><div class="portal"><aside class="sidebar"><div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div><nav class="nav"><a href="customer-dashboard.php">Dashboard</a><a href="customer-services.php">Layanan</a><a href="customer-orders.php">Pesanan Saya</a><a class="active" href="customer-payments.php">Pembayaran</a><a href="customer-payment-history.php">Riwayat Pembayaran</a><a href="profile.php">Profil</a></nav></aside><main class="main"><header class="topbar"><div><h1>Pembayaran</h1><p>Lihat sisa tagihan dan riwayat pembayaran</p></div><div class="topbar-actions"><a href="profile.php">Profil</a><a href="../api/logout.php">Keluar</a></div></header><section class="content"><div class="panel payment-card"><p class="eyebrow">Sisa pembayaran</p><h2>Pesanan Belum Lunas</h2><p class="page-subtitle">Pilih pesanan untuk mengirim pembayaran melalui popup.</p><div class="payment-table-wrap"><table class="table"><thead><tr><th>Nomor</th><th>Produk</th><th>Total</th><th>Terbayar</th><th>Sisa</th><th>Aksi</th></tr></thead><tbody id="rows"></tbody></table></div><div class="pagination" id="pagination"></div></div></section></main></div>
<div class="payment-modal" id="paymentModal" role="dialog" aria-modal="true"><div class="payment-dialog"><header><div><p class="eyebrow">Pembayaran</p><h2 id="paymentTitle">Bayar pesanan</h2></div><button class="payment-close" type="button" id="closePayment">&times;</button></header><div class="payment-summary" id="paymentBalance" aria-live="polite"></div><form id="paymentForm"><input type="hidden" name="no_pesanan" id="paymentOrder"><input type="hidden" name="order_id" id="paymentOrderId"><input name="jumlah_bayar" id="paymentAmount" type="text" inputmode="numeric" pattern="[0-9,.]*" min="1" required placeholder="Jumlah pembayaran"><select name="metode_pembayaran" id="customerPaymentMethod" onchange="window.updatePaymentChannelInfo()"><option value="transfer">Transfer</option><option value="cash">Cash</option><option value="ewallet">E-Wallet</option></select><div class="payment-channel-info" id="paymentChannelInfo"></div><select name="bank" id="customerPaymentBank" onchange="window.updatePaymentChannelInfo()"><option value="BCA">BCA</option><option value="BRI">BRI</option></select><input name="nomor_referensi" placeholder="Keterangan / Catatan"><span class="payment-message" id="paymentMessage"></span><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:4px;"><button type="button" id="cancelPaymentSubmit" style="background:#eef2f7;color:#1f2b3d;border:1px solid #d9e2ee;">Batal pesan</button><button type="submit">Kirim pembayaran</button></div></form></div></div>
<script src="assets/pagination.js"></script><script>
const rows=document.getElementById('rows');
const pagination=document.getElementById('pagination');
const paymentModal=document.getElementById('paymentModal');
const paymentForm=document.getElementById('paymentForm');
const paymentAmount=document.getElementById('paymentAmount');
const paymentMessage=document.getElementById('paymentMessage');
let orderRows=[];
let paymentCountdownTimer=null;
let activePaymentDeadline=null;
function parseNumericAmount(value){const digits=String(value??'').replace(/[^\d]/g,'');return digits?Number(digits):0}
function formatNumericAmount(value){const digits=String(value??'').replace(/[^\d]/g,'');return digits?Number(digits).toLocaleString('id-ID'):''}
function updatePaymentSummary(includeCountdown=false){
  const balance=document.getElementById('paymentBalance');
  if(!balance)return;
  const totalDue=Number(paymentAmount.dataset.totalAmount||0);
  const enteredPayment=parseNumericAmount(paymentAmount.value);
  const remaining=Math.max(totalDue-enteredPayment,0);
  const remainingText=enteredPayment>0&&enteredPayment<totalDue?`<span class="payment-summary-sub">Sisa belum dibayar: <strong>Rp ${remaining.toLocaleString('id-ID')}</strong></span>`:'';
  let timeText='';
  if(includeCountdown&&activePaymentDeadline){
    const deadlineDate=new Date(String(activePaymentDeadline).replace(' ','T'));
    if(!Number.isNaN(deadlineDate.getTime())){
      const millisecondsLeft=deadlineDate.getTime()-Date.now();
      if(millisecondsLeft<=0){
        balance.innerHTML='<span>Waktu pembayaran telah berakhir</span>';
        balance.style.color='#c62828';
        clearInterval(paymentCountdownTimer);
        paymentCountdownTimer=null;
        return;
      }
      const secondsLeft=Math.floor(millisecondsLeft/1000);
      const days=Math.floor(secondsLeft/86400);
      const hours=Math.floor(secondsLeft%86400/3600);
      const minutes=Math.floor(secondsLeft%3600/60);
      const seconds=secondsLeft%60;
      timeText=`<span class="payment-summary-time">Sisa waktu bayar: <strong>${days?`${days}h `:''}${String(hours).padStart(2,'0')}j ${String(minutes).padStart(2,'0')}m ${String(seconds).padStart(2,'0')}d</strong></span>`;
      balance.style.color=millisecondsLeft<3600000?'#c62828':'';
    }
  }
  balance.innerHTML=`<span>Total pembayaran: <strong>Rp ${totalDue.toLocaleString('id-ID')}</strong></span>${remainingText}${timeText}`;
  if(!includeCountdown)balance.style.color='';
}
function openPayment(order){
  activePaymentDeadline=order.payment_deadline||null;
  const totalDue=Number(order.sisa||0);
  document.getElementById('paymentTitle').textContent=`Bayar ${order.no_pesanan}`;
  document.getElementById('paymentOrder').value=order.no_pesanan;
  document.getElementById('paymentOrderId').value=order.id||'';
  paymentAmount.min='1';
  paymentAmount.step='1000';
  paymentAmount.dataset.maxAmount=String(totalDue);
  paymentAmount.dataset.totalAmount=String(totalDue);
  paymentAmount.value=formatNumericAmount(totalDue);
  paymentAmount.title=`Nominal bisa diubah sesuai kebutuhan, maksimal Rp ${totalDue.toLocaleString('id-ID')}`;
  paymentMessage.textContent='';
  paymentModal.classList.add('open');
  clearInterval(paymentCountdownTimer);
  updatePaymentSummary(Boolean(activePaymentDeadline));
  if(activePaymentDeadline)paymentCountdownTimer=setInterval(()=>updatePaymentSummary(true),1000);
}
function openPaymentById(id){const order=orderRows.find(item=>Number(item.id)===Number(id));if(order)openPayment(order)}
function closePayment(){activePaymentDeadline=null;clearInterval(paymentCountdownTimer);paymentCountdownTimer=null;paymentModal.classList.remove('open');paymentForm.reset()}
document.getElementById('closePayment').addEventListener('click',closePayment);
paymentModal.addEventListener('click',event=>{if(event.target===paymentModal)closePayment()});
paymentAmount.addEventListener('input',()=>{
  const rawValue=paymentAmount.value.replace(/[^\d]/g,'');
  paymentAmount.value=rawValue?Number(rawValue).toLocaleString('id-ID'):'';
  updatePaymentSummary(Boolean(activePaymentDeadline));
});
async function load(){
  const data=await(await fetch('../api/customer-orders.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'list'})})).json();
  orderRows=(data.data||[]).filter(item=>!['selesai','batal'].includes(item.status)&&Number(item.sisa)>0);
  renderPaginated(orderRows,item=>`<tr><td>${item.no_pesanan}</td><td>${item.produk||'-'}</td><td>Rp ${Number(item.total_harga).toLocaleString('id-ID')}</td><td>Rp ${Number(item.terbayar).toLocaleString('id-ID')}</td><td class="outstanding">Rp ${Number(item.sisa).toLocaleString('id-ID')}</td><td><button class="pay-button" type="button" onclick="openPaymentById(${item.id})">Bayar</button></td></tr>`,rows,pagination)
}
paymentForm.onsubmit=async event=>{
  event.preventDefault();
  const nominal=parseNumericAmount(paymentAmount.value);
  const maxAmount=Number(paymentAmount.dataset.maxAmount||0);
  if(!nominal){paymentMessage.textContent='Nominal pembayaran harus lebih dari 0.';return}
  if(maxAmount>0&&nominal>maxAmount){paymentMessage.textContent=`Nominal tidak boleh melebihi sisa tagihan Rp ${maxAmount.toLocaleString('id-ID')}.`;paymentAmount.value=formatNumericAmount(maxAmount);return}
  paymentMessage.textContent='Mengirim pembayaran...';
  const payload=Object.fromEntries(new FormData(paymentForm));
  payload.jumlah_bayar=String(nominal);
  const data=await(await fetch('../api/customer-payments.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'create',...payload})})).json();
  paymentMessage.textContent=data.message||'';
  if(data.success){closePayment();load()}
};
load();
</script></body></html>