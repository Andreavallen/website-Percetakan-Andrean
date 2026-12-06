<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Layanan - Portal Pelanggan</title>
    <link rel="stylesheet" href="assets/app.css?v=20260909-12">
    <link rel="stylesheet" href="assets/pagination.css">
    <style>
        .services {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px
        }

        .service {
            min-width: 0;
            padding: 0 10px 10px;
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 10px 24px rgba(15,23,42,.06)
        }

        .service-media { height: 172px; margin: 0 -10px 12px; overflow: hidden; background: linear-gradient(135deg,#667eea,#764ba2) }
        .service-media img { width: 100%; height: 100%; display: block; object-fit: cover }

        .service h3 {
            margin: 8px 0 4px;
            color: #102a43;
            font: 700 12px Manrope
        }

        .service p {
            color: var(--muted);
            display: -webkit-box;
            min-height: 29px;
            overflow: hidden;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.45;
            line-clamp: 2;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical
        }

        .service .price {
            font-weight: 800;
            color: var(--navy);
            font-size: 11px
        }

        .service .rating { display: block; margin: 5px 0; color: #f0a429; font-size: 9px; letter-spacing: 1px }
        .rating-empty { color:#cbd5e1 }

        .service button {
            flex: 1;
            margin-top: 8px;
            padding: 8px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: #fff;
            cursor: pointer
        }

        .service-actions { display: flex; gap: 7px }
        .service .view-button { background: #fff; border: 1px solid #dbe5f0; color: #2563eb }

        .service-detail-dialog { display: grid; grid-template-columns: .95fr 1.05fr; width: min(760px, 100%); max-height: min(560px, 90vh); padding: 0; overflow: hidden; border-radius: 20px }
        .service-detail-image { width: 100%; height: 100%; min-height: 420px; object-fit: cover; background: #eef2f7 }
        .service-detail-image { cursor: zoom-in }
        .service-detail-content { min-width: 0; padding: 20px 18px; overflow: auto }
        .service-detail-content header { align-items: flex-start }
        .service-detail-content h2 { margin: 0; color: #172033; font-size: 19px }
        .service-detail-content .eyebrow { margin-bottom: 5px; font-size: 9px }
        .service-detail-rating { margin: 13px 0; color: #f0a429; font-size: 14px; letter-spacing: 1px }
        .service-detail-rating small { color: #64748b; font-size: 9px; letter-spacing: 0 }
        .service-detail-description { color: #607385; font-size: 11px; line-height: 1.65 }
        .service-specs { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin: 14px 0 }
        .service-spec { min-height: 58px; padding: 11px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc }
        .service-spec strong { display: block; color: #172033; font: 700 13px Manrope; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
        .service-spec span { display: block; margin-top: 6px; color: #718096; font-size: 8px; letter-spacing: .08em; text-transform: uppercase }
        .service-detail-actions { display: flex; gap: 8px; margin-top: 14px }
        .service-detail-actions button { flex: 0 0 auto; width: auto; margin: 0; padding: 9px 13px; border: 1px solid transparent; border-radius: 9px; font: 700 11px Manrope; cursor: pointer }
        .service-detail-actions button:first-child { background: #2563eb; color: #fff }
        .service-detail-actions button:first-child:hover { background: #1d4ed8 }
        .service-detail-actions .secondary { border-color: #dbe5f0; background: #eef4ff; color: #17345b }
        .service-detail-actions .secondary:hover { background: #e1ecff }
        @media(max-width:620px) { .service-detail-dialog { grid-template-columns: 1fr; max-height: 92vh } .service-detail-image { height: 220px; min-height: 0 } .service-detail-content { padding: 18px } }
        .image-lightbox { position: fixed; inset: 0; z-index: 60; display: none; place-items: center; padding: 24px; background: rgba(5, 12, 26, .88); backdrop-filter: blur(5px) }
        .image-lightbox.open { display: grid }
        .image-lightbox img { max-width: min(92vw, 1000px); max-height: 88vh; object-fit: contain; border-radius: 12px; box-shadow: 0 24px 70px rgba(0,0,0,.35) }
        .image-lightbox-close { position: absolute; top: 22px; right: 24px; width: 40px; height: 40px; border: 0; border-radius: 50%; background: #fff; color: #172033; font-size: 24px; cursor: pointer }

        .purchase-modal {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            place-items: center;
            padding: 20px;
            overflow-y: auto;
            background: rgba(15, 32, 52, .48)
        }

        .purchase-modal.open { display: grid }
        .purchase-dialog {
            width: min(860px, 100%);
            max-height: calc(100vh - 40px);
            background: var(--surface);
            border-radius: 22px;
            padding: 0;
            box-shadow: 0 24px 60px rgba(15,23,42,.2);
            overflow: auto
        }
        .purchase-dialog header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 18px 20px 0 }
        .purchase-dialog h2 { margin: 0 0 5px; font: 800 20px Manrope }
        .purchase-close { border: 0; background: transparent; color: var(--muted); font-size: 24px; line-height: 1; cursor: pointer }
        .purchase-layout { display: grid; grid-template-columns: minmax(220px, 300px) minmax(0, 1fr); gap: 0 }
        .purchase-preview { padding: 18px 20px 20px; border-right: 1px solid var(--line); background: linear-gradient(180deg,#f8fbff 0%,#eef4ff 100%) }
        .purchase-preview-media { position: relative; overflow: hidden; border-radius: 18px; border: 1px solid rgba(96,165,250,.18); background: #edf3ff; box-shadow: inset 0 0 0 1px rgba(255,255,255,.6) }
        .purchase-preview-media img { display: block; width: 100%; height: 210px; object-fit: cover }
        .purchase-preview-badge { position: absolute; left: 12px; bottom: 12px; padding: 6px 10px; border-radius: 999px; background: rgba(37,99,235,.92); color: #fff; font-size: 9px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; box-shadow: 0 8px 18px rgba(37,99,235,.28); display: none }
        .purchase-preview-body { margin-top: 14px }
        .purchase-preview-body strong { display: block; color: var(--navy); font: 800 18px Manrope; margin-bottom: 6px }
        .purchase-preview-body p { margin: 0; color: var(--muted); font-size: 11px; line-height: 1.55 }
        .purchase-preview-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px }
        .purchase-preview-tags span { padding: 6px 9px; border-radius: 999px; background: #eaf2ff; color: #2963d6; font-size: 9px; font-weight: 700 }
        .purchase-price-box { margin-top: 18px; padding: 14px 16px; border: 1px solid rgba(37,99,235,.16); border-radius: 12px; background: linear-gradient(135deg,#fff,#eff6ff) }
        .purchase-price-box span { display: block; color: var(--muted); font-size: 9px; text-transform: uppercase; letter-spacing: .08em }
        .purchase-price-box strong { display: block; margin-top: 4px; color: var(--navy); font: 800 24px Manrope }
        .purchase-form { display: grid; gap: 12px; padding: 18px 20px 20px }
        .purchase-section { padding: 14px; border: 1px solid var(--line); border-radius: 16px; background: #f8fafc }
        .purchase-section h3 { margin: 0 0 12px; color: var(--navy); font: 800 13px Manrope }
        .purchase-notes-notice { display:flex; align-items:flex-start; gap:8px; margin:-2px 0 10px; padding:9px 10px; border:1px solid #f3d28a; border-radius:9px; background:#fff8e8; color:#795416; font-size:10px; line-height:1.5 }
        .purchase-notes-notice-icon { display:grid; width:16px; height:16px; flex:0 0 16px; place-items:center; border-radius:50%; background:#f0b429; color:#fff; font-size:11px; font-weight:800; line-height:1 }
        .purchase-form .purchase-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px }
        .purchase-form label { display: grid; gap: 6px; color: var(--muted); font-size: 12px; font-weight: 700 }
        .purchase-form input,.purchase-form textarea,.purchase-form select,.purchase-form button { width: 100%; padding: 11px; border: 1px solid var(--line); border-radius: 10px; font: inherit }
        .purchase-form input:focus,.purchase-form textarea:focus,.purchase-form select:focus { outline: none; border-color: #5c8df5; box-shadow: 0 0 0 3px rgba(92,141,245,.12) }
        .purchase-form textarea { min-height: 86px; resize: vertical }
        .purchase-form select { appearance: none; background-image: linear-gradient(45deg,transparent 50%,#5a6f8e 50%),linear-gradient(135deg,#5a6f8e 50%,transparent 50%); background-position: calc(100% - 16px) calc(50% - 4px),calc(100% - 11px) calc(50% - 4px); background-size: 5px 5px,5px 5px; background-repeat: no-repeat }
        .purchase-custom-size { display: none }
        .purchase-custom-size.visible { display: grid }
        .purchase-upload { display: flex; align-items: center; justify-content: center; min-height: 110px; padding: 18px; border: 1.5px dashed rgba(50,93,186,.35); border-radius: 12px; background: linear-gradient(135deg,#f3f8ff,#f8fafc); color: var(--muted); text-align: center; cursor: pointer }
        .purchase-upload input { display: none }
        .purchase-upload span { display: inline-block; font-size: 11px; line-height: 1.5 }
        .purchase-upload strong { display: block; margin-bottom: 3px; color: var(--navy); font-size: 12px }
        .purchase-upload small { display: block; margin-top: 6px; color: #7687a0; font-size: 9px }
        .purchase-upload.has-file { border-color: #2f80ed; background: linear-gradient(135deg,#edf6ff,#f7fbff) }
        .purchase-upload-status { display: none; align-items: center; gap: 10px; margin-top: 10px; padding: 9px 11px; border: 1px solid rgba(47,128,237,.2); border-radius: 10px; background: #fff; color: #245da8; font-size: 11px; font-weight: 700 }
        .purchase-upload-status.visible { display: flex }
        .purchase-upload-status img { display: none; width: 42px; height: 42px; border-radius: 7px; object-fit: cover; border: 1px solid #dbeafe }
        .purchase-upload-status img.visible { display: block }
        .purchase-upload-status small { display: block; margin-top: 2px; color: #6b7d96; font-size: 9px; font-weight: 500 }
        .purchase-upload-remove { width: 28px !important; margin-left: auto; padding: 4px !important; border: 0 !important; color: #d14343; background: transparent; font-size: 18px !important; font-weight: 800; line-height: 1; cursor: pointer }
        .purchase-upload-remove:hover { color: #a52222; background: #fff1f1 }
        .purchase-attributes { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 10px }
        .purchase-attribute { padding: 10px; border-radius: 10px; background: #fff; border: 1px solid var(--line) }
        .purchase-attribute span { display: block; color: var(--muted); font-size: 8px; letter-spacing: .09em; text-transform: uppercase }
        .purchase-attribute strong { display: block; margin-top: 4px; color: var(--navy); font-size: 11px }
        .purchase-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 4px }
        .purchase-form .secondary { border: 1px solid var(--line); background: #fff; color: var(--navy); font-weight: 700 }
        .purchase-form .primary { border: 0; background: var(--navy); color: #fff; font-weight: 700 }
        .purchase-actions button { transition: transform .18s ease, box-shadow .18s ease, background .18s ease, border-color .18s ease }
        .purchase-actions button:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(23,52,91,.14) }
        .purchase-actions button:active:not(:disabled) { transform: translateY(0) scale(.98) }
        .purchase-actions button:focus-visible { outline: 3px solid rgba(47,128,237,.28); outline-offset: 2px }
        .purchase-actions button:disabled { opacity: .65; cursor: wait }
        .purchase-form .primary:hover:not(:disabled) { background: #245da8 }
        .purchase-form .secondary:hover:not(:disabled) { border-color: #8db4ed; background: #f2f7ff }
        .purchase-message { min-height: 20px; color: var(--muted); font-size: 12px }
        .purchase-message[data-state="pending"] { color: #245da8 }
        .purchase-message[data-state="success"] { color: #168353; font-weight: 700 }
        .purchase-message[data-state="error"] { color: #c24141; font-weight: 700 }
        .purchase-feedback { position: fixed; top: 20px; right: 20px; z-index: 90; display: grid; grid-template-columns: 34px minmax(0,1fr) 28px; align-items: center; gap: 11px; width: min(380px,calc(100vw - 32px)); padding: 13px; border: 1px solid #d8eadf; border-radius: 12px; background: #fff; box-shadow: 0 16px 42px rgba(15,32,52,.2); opacity: 0; pointer-events: none; transform: translateY(-12px); transition: opacity .22s ease,transform .22s ease }
        .purchase-feedback.visible { opacity: 1; pointer-events: auto; transform: translateY(0) }
        .purchase-feedback.error { border-color: #f0d4d4 }
        .purchase-feedback-icon { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 50%; background: #dcf5e6; color: #168353; font-size: 17px; font-weight: 800 }
        .purchase-feedback.error .purchase-feedback-icon { background: #fde8e8; color: #c24141 }
        .purchase-feedback strong,.purchase-feedback small { display: block }
        .purchase-feedback strong { color: #17345b; font-size: 11px }
        .purchase-feedback small { margin-top: 3px; color: #718096; font-size: 10px; line-height: 1.4; overflow-wrap: anywhere }
        .purchase-feedback-close { width: 28px; height: 28px; border: 0; border-radius: 7px; background: #f1f5f9; color: #526681; font-size: 18px; cursor: pointer }
        @media(prefers-reduced-motion:reduce) { .purchase-actions button,.purchase-feedback { transition: none } }
        .purchase-stars { display: flex; align-items: center; gap: 6px; margin-bottom: 10px }
        .purchase-star { width: 34px; height: 34px; border: 1px solid #d9e4f5; border-radius: 10px; background: #fff; color: #c7d2e4; font-size: 18px; cursor: pointer; transition: all .15s ease }
        .purchase-star.active { border-color: #f4c96d; background: #fff8e8; color: #f5a623; box-shadow: inset 0 0 0 1px rgba(245,166,35,.15) }
        .purchase-review { min-height: 86px }
        .purchase-review-only { margin-top: 9px; padding: 9px 13px; border: 1px solid #cbdaf0; border-radius: 9px; background: #f5f8ff; color: #245da8; font-size: 11px; font-weight: 700; cursor: pointer }
        .purchase-review-only:hover { border-color: #8db4ed; background: #edf4ff }
        .purchase-review-only:disabled { opacity: .65; cursor: wait }

        @media(max-width:820px) {
            .purchase-layout { grid-template-columns: 1fr }
            .purchase-preview { border-right: 0; border-bottom: 1px solid var(--line) }
            .purchase-form .purchase-grid,
            .purchase-attributes { grid-template-columns: 1fr } 
        }

        @media(max-width:800px) {
            .services {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:560px) {
            .services {
                grid-template-columns: 1fr
            }
        }

        .services-page .content { max-width: none; padding-top: 0 }
        .services-portal { min-height: 100vh; height: auto; overflow: visible }
        .services-page .main { height: auto; min-height: 100vh; overflow: visible }
        .services-hero { position: relative; overflow: hidden; padding: 18px 16px; margin-bottom: 12px; border-radius: 14px; background: linear-gradient(110deg,#111d3b 0%,#172e69 60%,#2563eb 100%); color: #fff; box-shadow: 0 12px 24px rgba(15,23,42,.13) }
        .services-hero::after { content:''; position:absolute; right:-30px; bottom:-110px; width:230px; height:230px; border:28px solid rgba(255,255,255,.1); border-radius:50% }
        .services-hero > * { position:relative; z-index:1 }
        .services-hero small { color:#93c5fd; font-size:8px; font-weight:800; letter-spacing:.12em; text-transform:uppercase }
        .services-hero h2 { margin:3px 0 4px; font:800 19px Manrope }
        .services-hero p { max-width:410px; margin:0; color:rgba(255,255,255,.76); font-size:9px; line-height:1.45 }
        .services-hero-cart { position:absolute; top:50%; right:18px; z-index:1; display:grid; width:72px; height:64px; place-items:center; transform:translateY(-50%); border:1px solid rgba(255,255,255,.22); border-radius:12px; background:rgba(255,255,255,.1); color:#fff; cursor:pointer }
        .services-hero-cart:hover,.services-hero-cart:active { transform:translateY(-50%) }
        .services-hero-cart svg { width:44px; height:44px; overflow:visible; filter:drop-shadow(0 5px 8px rgba(10,25,65,.22)) }
        .services-hero-cart .cart-wheel { fill:#fbbf24; stroke:#fbbf24 }
        .services-hero-cart .cart-count { position:absolute; top:-7px; right:-7px; display:grid; min-width:21px; height:21px; padding:0 5px; place-items:center; border:2px solid #1b3b83; border-radius:99px; background:#fbbf24; color:#172033; font-size:10px; font-weight:800 }
        .cart-dialog { max-width:620px; padding:20px }
        .cart-dialog header { padding:0 0 14px; align-items:center; border-bottom:1px solid #e5edf7 }
        .cart-dialog h2 { margin:0; color:#172033; font:800 19px Manrope }
        .cart-items { display:grid; gap:10px; max-height:min(52vh,420px); margin:14px 0; overflow:auto }
        .cart-select-all { display:flex; align-items:center; gap:8px; padding:8px 2px 0; color:#607385; font-size:11px; cursor:pointer }
        .cart-select-all input,.cart-item-select input { width:16px; height:16px; margin:0; accent-color:#2563eb; cursor:pointer }
        .cart-item { display:grid; grid-template-columns:20px 64px minmax(0,1fr) auto; align-items:center; gap:12px; padding:10px; border:1px solid #e2eaf5; border-radius:12px; background:#f8fafc }
        .cart-item-select { display:grid; place-items:center; cursor:pointer }
        .cart-item img { width:64px; height:64px; border-radius:8px; object-fit:cover; background:#eaf0f8 }
        .cart-item strong,.cart-item small { display:block; overflow-wrap:anywhere }
        .cart-item strong { color:#172033; font-size:12px }
        .cart-item small { margin-top:4px; color:#718096; font-size:10px }
        .cart-item-controls { display:flex; align-items:center; gap:8px; margin-top:8px }
        .cart-quantity-control { display:inline-flex; align-items:center; gap:7px; padding:2px 5px; border:1px solid #dbe5f0; border-radius:7px; background:#fff }
        .cart-quantity-control button { width:22px; height:22px; padding:0; border:0; border-radius:5px; background:transparent; color:#17345b; font-size:16px; line-height:1; cursor:pointer }
        .cart-quantity-control button:hover { background:#edf4ff }
        .cart-quantity-control span { min-width:16px; color:#172033; font-size:11px; font-weight:800; text-align:center }
        .cart-edit { padding:4px 8px; border:1px solid #dbe5f0; border-radius:6px; background:#fff; color:#245da8; font:700 10px Manrope; cursor:pointer }
        .cart-item-price { color:#17345b; font-size:12px; font-weight:800; text-align:right; white-space:nowrap }
        .cart-item-actions { display:grid; justify-items:end; gap:6px; margin-top:7px }
        .cart-remove { padding:2px 0; border:0; background:transparent; color:#c24141; font:700 10px Manrope; cursor:pointer }
        .cart-empty { padding:28px 12px; color:#718096; text-align:center; font-size:12px }
        .cart-summary { display:flex; justify-content:space-between; align-items:center; gap:12px; padding-top:12px; border-top:1px solid #e5edf7; color:#607385; font-size:12px }
        .cart-summary strong { color:#172033; font:800 17px Manrope }
        .cart-footer { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:14px }
        .cart-footer-actions { display:flex; justify-content:flex-end; gap:8px }
        .cart-footer button { padding:10px 14px; border:1px solid #dbe5f0; border-radius:9px; background:#fff; color:#17345b; font:700 11px Manrope; cursor:pointer }
        .cart-footer .cart-clear { color:#c24141 }
        .cart-footer .cart-checkout { border-color:#17345b; background:#17345b; color:#fff }
        .cart-footer .cart-checkout { position:relative; min-width:168px; transition:transform .18s ease,box-shadow .18s ease,background .18s ease }
        .cart-footer .cart-checkout:hover:not(:disabled) { transform:translateY(-2px); background:#245da8; box-shadow:0 8px 18px rgba(23,52,91,.2) }
        .cart-footer .cart-checkout:active:not(:disabled) { transform:translateY(0) scale(.98) }
        .cart-footer .cart-checkout:disabled { opacity:.65; cursor:wait }
        .cart-footer .cart-checkout.is-loading::before { content:''; display:inline-block; width:12px; height:12px; margin-right:8px; vertical-align:-2px; border:2px solid rgba(255,255,255,.45); border-top-color:#fff; border-radius:50%; animation:checkout-spin .7s linear infinite }
        @keyframes checkout-spin { to { transform:rotate(360deg) } }
        .cart-checkout-message { min-height:16px; margin-top:8px; color:#607385; font-size:10px }
        .cart-checkout-message.has-error { color:#c24141; font-weight:700 }
        .checkout-success { position:fixed; inset:0; z-index:80; display:none; place-items:center; padding:18px; background:rgba(9,27,48,.58); backdrop-filter:blur(7px) }
        .checkout-success.open { display:grid; animation:checkout-fade-in .2s ease both }
        .checkout-success-dialog { position:relative; width:min(460px,100%); padding:28px; overflow:hidden; border:1px solid #deebf4; border-radius:18px; background:#fff; text-align:center; box-shadow:0 28px 80px rgba(7,27,52,.32); animation:checkout-dialog-in .28s cubic-bezier(.2,.8,.2,1) both }
        .checkout-success-dialog::before { content:''; position:absolute; top:0; left:0; right:0; height:5px; background:linear-gradient(90deg,#16a36a,#2f80ed) }
        .checkout-success-mark { display:grid; width:60px; height:60px; margin:4px auto 15px; place-items:center; border:7px solid #e8f8ee; border-radius:50%; background:#d7f3e1; color:#168353; font-size:28px; font-weight:800; animation:checkout-mark-pop .38s .12s cubic-bezier(.2,.8,.2,1) both }
        .checkout-success-eyebrow { color:#168353; font-size:9px; font-weight:800; letter-spacing:.12em; text-transform:uppercase }
        .checkout-success-dialog h2 { margin:6px 0 7px; color:#17345b; font:800 22px Manrope,sans-serif }
        .checkout-success-dialog p { margin:0; color:#718096; font-size:11px; line-height:1.55 }
        .checkout-success-summary { display:grid; grid-template-columns:1fr auto; gap:9px 14px; margin-top:20px; padding:14px; border:1px solid #e1eaf3; border-radius:10px; background:#f7faff; text-align:left }
        .checkout-success-summary span { color:#718096; font-size:10px }
        .checkout-success-summary strong { color:#17345b; font-size:11px; text-align:right }
        .checkout-success-summary strong:last-child { color:#168353; font-size:14px }
        .checkout-success-actions { display:grid; grid-template-columns:1fr 1fr; gap:9px; margin-top:18px }
        .checkout-success-actions button { min-height:42px; padding:10px; border:1px solid #dbe5f0; border-radius:8px; background:#fff; color:#29415f; font:700 10px Manrope,sans-serif; cursor:pointer; transition:transform .18s ease,box-shadow .18s ease,background .18s ease }
        .checkout-success-actions button:hover { transform:translateY(-2px); box-shadow:0 7px 16px rgba(23,52,91,.13) }
        .checkout-success-actions [data-checkout-pay] { border-color:#17345b; background:#17345b; color:#fff }
        @keyframes checkout-fade-in { from { opacity:0 } to { opacity:1 } }
        @keyframes checkout-dialog-in { from { opacity:0; transform:translateY(10px) scale(.98) } to { opacity:1; transform:translateY(0) scale(1) } }
        @keyframes checkout-mark-pop { from { opacity:0; transform:scale(.65) } to { opacity:1; transform:scale(1) } }
        @media(max-width:480px) { .checkout-success-dialog { padding:22px 18px } .checkout-success-actions { grid-template-columns:1fr } }
        @media(prefers-reduced-motion:reduce) { .cart-footer .cart-checkout,.checkout-success.open,.checkout-success-dialog,.checkout-success-mark,.checkout-success-actions button { animation:none; transition:none } }
        @media(max-width:560px) { .cart-item { grid-template-columns:18px 48px minmax(0,1fr); gap:8px } .cart-item img { width:48px; height:48px } .cart-item-price { grid-column:3; text-align:left } .cart-item-actions { justify-items:start } .cart-footer { align-items:stretch; flex-direction:column-reverse } .cart-footer-actions { display:grid; grid-template-columns:1fr 1fr } }
        @media(max-width:560px) { .services-hero { padding-right:92px } .services-hero-cart { right:10px; width:64px; height:64px } .services-hero-cart svg { width:44px; height:44px } }
        .service-filters { display:flex; gap:7px; overflow:auto; padding:7px; margin-bottom:14px; border-radius:10px; background:#fff; box-shadow:0 8px 18px rgba(15,23,42,.05) }
        .service-filter { flex:0 0 auto; padding:6px 11px; border:1px solid #dbe5f0; border-radius:99px; background:#fff; color:#102a43; font-size:9px; cursor:pointer }
        .service-filter.active, .service-filter:hover { border-color:#2563eb; background:#2563eb; color:#fff }
        @media(max-width:900px) { .services { grid-template-columns:repeat(3,minmax(0,1fr)) } }
    </style>
</head>

<body>
    <div class="portal services-portal">
        <aside class="sidebar">
            <div class="brand"><small>Portal Pelanggan</small><strong>Percetakan Andrean</strong></div>
            <nav class="nav"><a href="customer-dashboard.php">Dashboard</a><a class="active" href="customer-services.php">Layanan</a><a href="customer-orders.php">Pesanan Saya</a><a href="customer-payments.php">Pembayaran</a><a href="customer-payment-history.php">Riwayat Pembayaran</a></nav>
        </aside>
        <main class="main services-page">
            <?php include __DIR__ . '/customer-header.php'; ?>
            <section class="content">
                <div class="services-hero"><small>Solusi cetak profesional</small><h2>Layanan Cetak Kami</h2><p>Pilih berbagai solusi cetak berkualitas tinggi untuk kebutuhan bisnis dan personal Anda. Kami menjadikan layanan dengan hasil yang presisi serta praktis.</p><button class="services-hero-cart" id="openCart" type="button" aria-label="Buka keranjang belanja"><svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 12h7l6 29h28l7-21H19" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M23 31h28" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M26 24v14M35 24v14M44 24v14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M23 48h26" stroke="currentColor" stroke-width="4" stroke-linecap="round"/><circle class="cart-wheel" cx="27" cy="54" r="3.5"/><circle class="cart-wheel" cx="46" cy="54" r="3.5"/></svg><span class="cart-count" id="cartCount">0</span></button></div>
                <div class="service-filters" id="serviceFilters"><button class="service-filter active" type="button" data-category="Semua">Semua</button><button class="service-filter" type="button" data-category="Stempel">Stempel</button><button class="service-filter" type="button" data-category="Media Promosi">Media Promosi</button><button class="service-filter" type="button" data-category="Administrasi">Administrasi</button><button class="service-filter" type="button" data-category="Identitas">Identitas</button><button class="service-filter" type="button" data-category="Percetakan Buku">Percetakan Buku</button><button class="service-filter" type="button" data-category="Souvenir/Penghargaan">Souvenir/Penghargaan</button></div>
                <div id="services" class="services"></div>
                <div class="pagination" id="pagination"></div>
            </section>
        </main>
    </div>
    <div class="purchase-modal" id="purchaseModal" role="dialog" aria-modal="true" aria-labelledby="purchaseTitle">
        <div class="purchase-dialog">
            <header><div><p class="eyebrow">Detail Pemesanan</p><h2 id="purchaseTitle">-</h2></div><button class="purchase-close" type="button" id="closePurchase" aria-label="Tutup">&times;</button></header>
            <div class="purchase-layout">
                <aside class="purchase-preview">
                    <div class="purchase-preview-media">
                        <img id="purchasePreviewImage" src="" alt="">
                        <span id="purchasePreviewBadge" class="purchase-preview-badge">Trodat</span>
                    </div>
                    <div class="purchase-preview-body">
                        <strong id="purchasePreviewName">-</strong>
                        <p id="purchasePreviewDescription">-</p>
                        <div class="purchase-preview-tags">
                            <span id="purchasePreviewCategory">-</span>
                            <span id="purchasePreviewStock">-</span>
                        </div>
                    </div>
                    <div class="purchase-price-box">
                        <span>Estimasi total</span>
                        <strong id="purchasePrice">Rp 0</strong>
                    </div>
                </aside>
                <form id="purchaseForm" class="purchase-form">
                    <input type="hidden" name="produk_id" id="purchaseProduct">
                    <div class="purchase-section">
                        <h3>Informasi pesanan</h3>
                        <div class="purchase-grid">
                            <label>Jumlah Unit<input type="number" name="jumlah" id="purchaseQuantity" min="1" value="1" required></label>
                            <div class="purchase-custom-size" id="purchaseDateFormatWrap">
                                <label>Format Tanggal
                                    <select name="format_tanggal" id="purchaseDateFormat">
                                        <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                                        <option value="DD-MM-YYYY">DD-MM-YYYY</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </label>
                            </div>
                            <div class="purchase-custom-size" id="purchaseDateCustomWrap">
                                <label>Format tanggal custom<input type="text" name="format_tanggal_custom" id="purchaseDateCustom" placeholder="Contoh: YYYY/MM/DD"></label>
                            </div>
                            <label id="purchaseSizeLabel">
                                <span id="purchaseSizeLabelText">Ukuran</span>
                                <select name="ukuran" id="purchaseSize">
                                    <option value="A4">A4</option>
                                    <option value="A5">A5</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </label>
                            <label id="purchaseBusinessCardShapeLabel" style="display:none">
                                <span>Bentuk</span>
                                <select name="bentuk_isi" id="purchaseBusinessCardShape">
                                    <option value="Persegi Panjang">Persegi Panjang</option>
                                    <option value="Rounded Corner">Rounded Corner</option>
                                    <option value="Kotak">Kotak</option>
                                    <option value="Oval">Oval</option>
                                    <option value="Die Cut">Die Cut</option>
                                    <option value="Lipat">Lipat</option>
                                    <option value="Vertikal">Vertikal</option>
                                    <option value="Horizontal">Horizontal</option>
                                </select>
                            </label>
                            <div class="purchase-custom-size" id="purchaseCustomSizeWrap">
                                <label>Ukuran custom<input type="text" name="ukuran_custom" id="purchaseCustomSize" placeholder="Contoh: 10 x 20 cm"></label>
                            </div>
                            <label id="purchaseShapeLabel">
                                <span id="purchaseShapeLabelText">Bentuk</span>
                                <select name="bentuk" id="purchaseShape">
                                    <option value="Kotak">Kotak</option>
                                    <option value="Bulat">Bulat</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </label>
                            <div class="purchase-custom-size" id="purchaseShapeCustomWrap">
                                <label>Bentuk custom<input type="text" name="bentuk_custom" id="purchaseShapeCustom" placeholder="Contoh: Oval / Persegi panjang"></label>
                            </div>
                            <label id="purchaseInkColorLabel">
                                <span id="purchaseInkColorLabelText">Warna tinta</span>
                                <select name="warna_tinta" id="purchaseInkColor">
                                    <option value="Hitam">Hitam</option>
                                    <option value="Biru">Biru</option>
                                    <option value="Merah">Merah</option>
                                    <option value="Violet">Violet</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </label>
                            <div class="purchase-custom-size" id="purchaseInkCustomWrap">
                                <label>Warna custom<input type="text" name="warna_tinta_custom" id="purchaseInkCustom" placeholder="Contoh: Hijau / Orange"></label>
                            </div>
                            <label id="purchaseContentTypeLabel">
                                <span id="purchaseContentTypeLabelText">Isi stempel</span>
                                <select name="isi_stempel" id="purchaseContentType">
                                    <option value="Upload desain">Upload desain</option>
                                    <option value="Tulis teks">Tulis teks</option>
                                </select>
                            </label>
                            <div class="purchase-custom-size" id="purchaseContentTypeCustomWrap" style="display:none">
                                <label>Posisi cetak custom<input type="text" name="isi_stempel_custom" id="purchaseContentTypeCustom" placeholder="Contoh: Depan bawah / Belakang tengah"></label>
                            </div>
                            <label id="purchaseNumberingLabel" style="display:none">
                                <span id="purchaseNumberingLabelText">Nomorasi</span>
                                <select name="nomorasi" id="purchaseNumbering">
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </label>
                            <label id="purchasePerforationLabel" style="display:none">
                                <span id="purchasePerforationLabelText">Porforasi</span>
                                <select name="porforasi" id="purchasePerforation">
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </label>
                            <label id="purchaseTrodatTypeLabel" style="display:none">
                                <span id="purchaseTrodatTypeLabelText">Jenis Stempel</span>
                                <select name="jenis_stempel" id="purchaseTrodatType">
                                    <option value="Trodat">Trodat</option>
                                    <option value="Shiny">Shiny</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </label>
                            <div class="purchase-custom-size" id="purchaseTrodatTypeCustomWrap" style="display:none">
                                <label>Jenis stempel custom<input type="text" name="jenis_stempel_custom" id="purchaseTrodatTypeCustom" placeholder="Contoh: Trodat Premium / Shiny Plus"></label>
                            </div>
                        </div>
                    </div>
                    <div class="purchase-section" id="purchaseUploadBlock">
                        <h3>Upload desain</h3>
                        <label class="purchase-upload" for="purchaseDesign">
                            <input type="file" name="desain" id="purchaseDesign" accept=".jpg,.jpeg,.png,.pdf,.cdr,.ai,.psd">
                            <span><strong>Pilih file desain atau logo</strong>Format yang didukung: JPG, PNG, PDF, AI, CDR, PSD<br><small>Ukuran file maksimal akan disesuaikan dengan sistem</small></span>
                        </label>
                        <div class="purchase-upload-status" id="purchaseUploadStatus" aria-live="polite">
                            <img id="purchaseUploadPreview" alt="Pratinjau file desain">
                            <span><strong id="purchaseUploadFileName">File terpilih</strong><small id="purchaseUploadFileInfo"></small></span>
                            <button class="purchase-upload-remove" id="purchaseUploadRemove" type="button" aria-label="Hapus file terpilih" title="Hapus file">X</button>
                        </div>
                    </div>
                    <div class="purchase-custom-size" id="purchaseStampTextWrap">
                        <div class="purchase-section">
                            <h3 id="purchaseStampTextTitle">Tulis teks stempel</h3>
                            <textarea name="teks_stempel" id="purchaseStampText" placeholder="Contoh: CV ANDREAN / 0838xxxxx"></textarea>
                        </div>
                    </div>
                    <div class="purchase-section">
                        <h3>Catatan khusus</h3>
                        <div class="purchase-notes-notice"><span class="purchase-notes-notice-icon" aria-hidden="true">!</span><span>Untuk informasi pesanan, mohon ketik ulang kembali di bagian catatan khusus agar tidak terjadi kesalahan pada pesanan Anda.</span></div>
                        <textarea name="catatan" id="purchaseNotes" placeholder="Instruksi tambahan untuk pesanan, misalnya posisi logo, ukuran khusus, atau permintaan finishing tertentu"></textarea>
                    </div>
                    <div class="purchase-section">
                        <h3>Ulasan & rating bintang</h3>
                        <div class="purchase-stars" id="purchaseStars" aria-label="Pilih rating bintang">
                            <button class="purchase-star" type="button" data-value="1" aria-label="1 bintang">★</button>
                            <button class="purchase-star" type="button" data-value="2" aria-label="2 bintang">★</button>
                            <button class="purchase-star" type="button" data-value="3" aria-label="3 bintang">★</button>
                            <button class="purchase-star" type="button" data-value="4" aria-label="4 bintang">★</button>
                            <button class="purchase-star" type="button" data-value="5" aria-label="5 bintang">★</button>
                        </div>
                        <input type="hidden" name="rating_bintang" id="purchaseRating" value="0">
                        <textarea class="purchase-review" name="ulasan" id="purchaseReview" placeholder="Tulis ulasan singkat Anda terhadap produk atau layanan ini"></textarea>
                        <button class="purchase-review-only" id="submitReviewOnly" type="button">Kirim rating &amp; ulasan saja</button>
                    </div>
                    <div class="purchase-actions">
                        <button class="secondary" type="button" id="addToCartButton">Masukkan ke keranjang</button>
                        <button class="primary" type="submit">Buat pesanan</button>
                    </div>
                    <span class="purchase-message" id="purchaseMessage" role="status" aria-live="polite"></span>
                </form>
            </div>
        </div>
    </div>
    <div class="purchase-modal" id="cartModal" role="dialog" aria-modal="true" aria-labelledby="cartTitle">
        <div class="purchase-dialog cart-dialog">
            <header><h2 id="cartTitle">Keranjang Belanja</h2><button class="purchase-close" type="button" id="closeCart" aria-label="Tutup keranjang">&times;</button></header>
            <label class="cart-select-all"><input id="selectAllCartItems" type="checkbox" checked> Pilih semua</label>
            <div class="cart-items" id="cartItems" aria-live="polite"></div>
            <div class="cart-summary"><span id="cartItemCount">0 item</span><strong id="cartTotal">Rp 0</strong></div>
            <div class="cart-footer"><button class="cart-clear" type="button" id="clearCart">Kosongkan keranjang</button><div class="cart-footer-actions"><button type="button" id="continueShopping">Lanjut belanja</button><button class="cart-checkout" type="button" id="checkoutSelected">Lanjut ke pembayaran</button></div></div>
            <div class="cart-checkout-message" id="cartCheckoutMessage" aria-live="polite"></div>
        </div>
    </div>
    <div class="checkout-success" id="checkoutSuccess" role="dialog" aria-modal="true" aria-labelledby="checkoutSuccessTitle" aria-describedby="checkoutSuccessMessage">
        <section class="checkout-success-dialog"><div class="checkout-success-mark" aria-hidden="true">✓</div><span class="checkout-success-eyebrow">Pesanan Anda siap</span><h2 id="checkoutSuccessTitle">Berhasil dibuat</h2><p id="checkoutSuccessMessage">Pesanan berhasil dibuat dan siap dilanjutkan ke pembayaran.</p><div class="checkout-success-summary"><span>Jumlah pesanan</span><strong id="checkoutSuccessCount">0</strong><span>Total pesanan</span><strong id="checkoutSuccessTotal">Rp 0</strong></div><footer class="checkout-success-actions"><button type="button" data-checkout-back>Belanja Lagi</button><button type="button" data-checkout-pay>Ke Pembayaran</button></footer></section>
    </div>
    <div class="purchase-modal" id="serviceDetailModal" role="dialog" aria-modal="true" aria-labelledby="serviceDetailTitle">
        <div class="purchase-dialog service-detail-dialog"><img class="service-detail-image" id="serviceDetailImage" src="" alt=""><div class="service-detail-content"><header><div><p class="eyebrow">Detail layanan</p><h2 id="serviceDetailTitle">-</h2></div><button class="purchase-close" type="button" id="closeServiceDetail" aria-label="Tutup">&times;</button></header><div class="service-detail-rating"><span id="serviceDetailRatingStars">☆☆☆☆☆</span> <small id="serviceDetailRatingCount">(0 rating)</small></div><p class="service-detail-description" id="serviceDetailDescription">-</p><div class="service-specs"><div class="service-spec"><strong id="serviceDetailPrice">Rp 0</strong><span>Harga per layanan</span></div><div class="service-spec"><strong id="serviceDetailRatingValue">☆☆☆☆☆</strong><span id="serviceDetailRatingLabel">Rating produk</span></div><div class="service-spec"><strong id="serviceDetailDuration">-</strong><span>Durasi pengerjaan</span></div><div class="service-spec"><strong id="serviceDetailStock">-</strong><span>Stok tersedia</span></div><div class="service-spec"><strong id="serviceDetailStatus">Tersedia</strong><span>Status produk</span></div><div class="service-spec"><strong id="serviceDetailUnit">-</strong><span>Satuan produk</span></div></div><div class="service-detail-actions"><button type="button" id="detailOrderButton">Pesan Sekarang</button><button class="secondary" type="button" id="closeServiceDetailText">Tutup</button></div></div></div>
    </div>
    <div class="image-lightbox" id="imageLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau gambar produk"><button class="image-lightbox-close" type="button" id="closeImageLightbox" aria-label="Tutup">&times;</button><img id="lightboxImage" src="" alt=""></div>
    <script src="assets/pagination.js"></script>
    <script>
        const modal = document.getElementById('purchaseModal');
        const purchaseForm = document.getElementById('purchaseForm');
        const purchaseMessage = document.getElementById('purchaseMessage');
        const purchaseFeedback = document.createElement('div');
        purchaseFeedback.className = 'purchase-feedback';
        purchaseFeedback.setAttribute('role', 'status');
        purchaseFeedback.setAttribute('aria-live', 'polite');
        purchaseFeedback.innerHTML = '<span class="purchase-feedback-icon" aria-hidden="true">✓</span><span><strong></strong><small></small></span><button class="purchase-feedback-close" type="button" aria-label="Tutup notifikasi">×</button>';
        document.body.appendChild(purchaseFeedback);
        let purchaseFeedbackTimer;
        function showPurchaseFeedback(title, message, state = 'success') {
            clearTimeout(purchaseFeedbackTimer);
            purchaseFeedback.classList.toggle('error', state === 'error');
            purchaseFeedback.querySelector('.purchase-feedback-icon').textContent = state === 'error' ? '!' : '✓';
            purchaseFeedback.querySelector('strong').textContent = title;
            purchaseFeedback.querySelector('small').textContent = message;
            purchaseFeedback.classList.add('visible');
            purchaseFeedbackTimer = setTimeout(() => purchaseFeedback.classList.remove('visible'), 3600);
        }
        purchaseFeedback.querySelector('.purchase-feedback-close').addEventListener('click', () => {
            clearTimeout(purchaseFeedbackTimer);
            purchaseFeedback.classList.remove('visible');
        });
        const serviceDetailModal = document.getElementById('serviceDetailModal');
        const imageLightbox = document.getElementById('imageLightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const purchasePreviewImage = document.getElementById('purchasePreviewImage');
        const purchasePreviewBadge = document.getElementById('purchasePreviewBadge');
        const purchasePreviewName = document.getElementById('purchasePreviewName');
        const purchasePreviewDescription = document.getElementById('purchasePreviewDescription');
        const purchasePreviewCategory = document.getElementById('purchasePreviewCategory');
        const purchasePreviewStock = document.getElementById('purchasePreviewStock');
        const purchaseDateFormatWrap = document.getElementById('purchaseDateFormatWrap');
        const purchaseDateFormat = document.getElementById('purchaseDateFormat');
        const purchaseDateCustomWrap = document.getElementById('purchaseDateCustomWrap');
        const purchaseDateCustom = document.getElementById('purchaseDateCustom');
        const purchaseSizeLabelText = document.getElementById('purchaseSizeLabelText');
        const purchaseSize = document.getElementById('purchaseSize');
        const purchaseCustomSizeWrap = document.getElementById('purchaseCustomSizeWrap');
        const purchaseCustomSize = document.getElementById('purchaseCustomSize');
        const purchaseQuantity = document.getElementById('purchaseQuantity');
        const purchasePrice = document.getElementById('purchasePrice');
        const purchaseStars = [...document.querySelectorAll('.purchase-star')];
        const purchaseRating = document.getElementById('purchaseRating');
        const purchaseReview = document.getElementById('purchaseReview');
        const submitReviewOnly = document.getElementById('submitReviewOnly');
        const purchaseShapeLabelText = document.getElementById('purchaseShapeLabelText');
        const purchaseShape = document.getElementById('purchaseShape');
        const purchaseShapeCustomWrap = document.getElementById('purchaseShapeCustomWrap');
        const purchaseShapeCustom = document.getElementById('purchaseShapeCustom');
        const purchaseBusinessCardShapeLabel = document.getElementById('purchaseBusinessCardShapeLabel');
        const purchaseBusinessCardShape = document.getElementById('purchaseBusinessCardShape');
        const purchaseTrodatTypeLabel = document.getElementById('purchaseTrodatTypeLabel');
        const purchaseTrodatTypeLabelText = document.getElementById('purchaseTrodatTypeLabelText');
        const purchaseTrodatType = document.getElementById('purchaseTrodatType');
        const purchaseTrodatTypeCustomWrap = document.getElementById('purchaseTrodatTypeCustomWrap');
        const purchaseTrodatTypeCustom = document.getElementById('purchaseTrodatTypeCustom');
        const purchaseInkColorLabelText = document.getElementById('purchaseInkColorLabelText');
        const purchaseInkColor = document.getElementById('purchaseInkColor');
        const purchaseInkCustomWrap = document.getElementById('purchaseInkCustomWrap');
        const purchaseInkCustom = document.getElementById('purchaseInkCustom');
        const purchaseContentTypeLabelText = document.getElementById('purchaseContentTypeLabelText');
        const purchaseContentType = document.getElementById('purchaseContentType');
        const purchaseContentTypeCustomWrap = document.getElementById('purchaseContentTypeCustomWrap');
        const purchaseContentTypeCustom = document.getElementById('purchaseContentTypeCustom');
        const purchaseNumberingLabel = document.getElementById('purchaseNumberingLabel');
        const purchaseNumberingLabelText = document.getElementById('purchaseNumberingLabelText');
        const purchaseNumbering = document.getElementById('purchaseNumbering');
        const purchasePerforationLabel = document.getElementById('purchasePerforationLabel');
        const purchasePerforationLabelText = document.getElementById('purchasePerforationLabelText');
        const purchasePerforation = document.getElementById('purchasePerforation');
        const purchaseStampTextWrap = document.getElementById('purchaseStampTextWrap');
        const purchaseStampTextTitle = document.getElementById('purchaseStampTextTitle');
        const purchaseStampText = document.getElementById('purchaseStampText');
        const purchaseUploadBlock = document.getElementById('purchaseUploadBlock');
        const purchaseDesign = document.getElementById('purchaseDesign');
        const purchaseUpload = document.querySelector('.purchase-upload');
        const purchaseUploadStatus = document.getElementById('purchaseUploadStatus');
        const purchaseUploadPreview = document.getElementById('purchaseUploadPreview');
        const purchaseUploadFileName = document.getElementById('purchaseUploadFileName');
        const purchaseUploadFileInfo = document.getElementById('purchaseUploadFileInfo');
        const purchaseUploadRemove = document.getElementById('purchaseUploadRemove');
        let selectedPurchaseProduct = null;
        const cartModal = document.getElementById('cartModal');
        const cartItemsElement = document.getElementById('cartItems');
        const cartCountElement = document.getElementById('cartCount');
        const cartItemCountElement = document.getElementById('cartItemCount');
        const cartTotalElement = document.getElementById('cartTotal');
        const selectAllCartItems = document.getElementById('selectAllCartItems');
        const checkoutSelectedButton = document.getElementById('checkoutSelected');
        const cartCheckoutMessage = document.getElementById('cartCheckoutMessage');
        const checkoutSuccess = document.getElementById('checkoutSuccess');
        checkoutSuccess.querySelector('[data-checkout-back]').addEventListener('click', () => checkoutSuccess.classList.remove('open'));
        checkoutSuccess.querySelector('[data-checkout-pay]').addEventListener('click', () => { window.location.href = 'customer-payments.php'; });
        checkoutSuccess.addEventListener('click', event => { if (event.target === checkoutSuccess) checkoutSuccess.classList.remove('open'); });
        document.addEventListener('keydown', event => { if (event.key === 'Escape') checkoutSuccess.classList.remove('open'); });
        let cartItems = [];
        const cartDesignFiles = new Map();
        let editingCartKey = null;
        try {
            cartItems = JSON.parse(sessionStorage.getItem('customerServiceCart') || '[]');
            if (!Array.isArray(cartItems)) cartItems = [];
        } catch (error) {
            cartItems = [];
        }
        cartItems.forEach(item => {
            if (typeof item.selected !== 'boolean') item.selected = true;
        });

        function formatCartPrice(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        }

        function saveCart() {
            sessionStorage.setItem('customerServiceCart', JSON.stringify(cartItems));
            renderCart();
        }

        function renderCart() {
            cartItemsElement.replaceChildren();
            const totalQuantity = cartItems.reduce((total, item) => total + Number(item.quantity || 0), 0);
            const selectedItems = cartItems.filter(item => item.selected !== false);
            const selectedQuantity = selectedItems.reduce((total, item) => total + Number(item.quantity || 0), 0);
            const selectedPrice = selectedItems.reduce((total, item) => total + Number(item.price || 0) * Number(item.quantity || 0), 0);
            cartCountElement.textContent = totalQuantity > 99 ? '99+' : String(totalQuantity);
            cartCountElement.setAttribute('aria-label', `${totalQuantity} barang di keranjang`);
            cartItemCountElement.textContent = `${selectedQuantity} barang dipilih`;
            cartTotalElement.textContent = formatCartPrice(selectedPrice);
            checkoutSelectedButton.disabled = selectedItems.length === 0;
            selectAllCartItems.checked = cartItems.length > 0 && selectedItems.length === cartItems.length;
            selectAllCartItems.indeterminate = selectedItems.length > 0 && selectedItems.length < cartItems.length;

            if (!cartItems.length) {
                const emptyMessage = document.createElement('div');
                emptyMessage.className = 'cart-empty';
                emptyMessage.textContent = 'Keranjang masih kosong.';
                cartItemsElement.append(emptyMessage);
                return;
            }

            cartItems.forEach(item => {
                const row = document.createElement('article');
                row.className = 'cart-item';
                const image = document.createElement('img');
                image.src = item.image;
                image.alt = '';
                const selectionLabel = document.createElement('label');
                selectionLabel.className = 'cart-item-select';
                const selection = document.createElement('input');
                selection.type = 'checkbox';
                selection.checked = item.selected !== false;
                selection.setAttribute('aria-label', `Pilih ${item.name}`);
                selection.addEventListener('change', () => {
                    item.selected = selection.checked;
                    saveCart();
                });
                selectionLabel.append(selection);
                const detail = document.createElement('div');
                const name = document.createElement('strong');
                name.textContent = item.name;
                const description = document.createElement('small');
                description.textContent = `${item.category} · ${item.quantity} × ${formatCartPrice(item.price)}`;
                detail.append(name, description);
                if (item.options) {
                    const options = document.createElement('small');
                    options.textContent = item.options;
                    detail.append(options);
                }
                const controls = document.createElement('div');
                controls.className = 'cart-item-controls';
                const quantityControl = document.createElement('div');
                quantityControl.className = 'cart-quantity-control';
                const decrease = document.createElement('button');
                decrease.type = 'button';
                decrease.textContent = '-';
                decrease.setAttribute('aria-label', `Kurangi jumlah ${item.name}`);
                decrease.addEventListener('click', () => changeCartQuantity(item.key, -1));
                const quantity = document.createElement('span');
                quantity.textContent = String(item.quantity);
                const increase = document.createElement('button');
                increase.type = 'button';
                increase.textContent = '+';
                increase.setAttribute('aria-label', `Tambah jumlah ${item.name}`);
                increase.addEventListener('click', () => changeCartQuantity(item.key, 1));
                quantityControl.append(decrease, quantity, increase);
                const edit = document.createElement('button');
                edit.className = 'cart-edit';
                edit.type = 'button';
                edit.textContent = 'Edit';
                edit.addEventListener('click', () => {
                    const product = availableProducts.find(productItem => Number(productItem.id) === Number(item.productId || item.key.split('-')[0]));
                    if (!product) return;
                    cartModal.classList.remove('open');
                    openPurchase(product, item);
                });
                controls.append(quantityControl, edit);
                detail.append(controls);
                const price = document.createElement('div');
                price.className = 'cart-item-price';
                price.textContent = formatCartPrice(Number(item.price || 0) * Number(item.quantity || 0));
                const actions = document.createElement('div');
                actions.className = 'cart-item-actions';
                const remove = document.createElement('button');
                remove.className = 'cart-remove';
                remove.type = 'button';
                remove.textContent = 'Hapus';
                remove.setAttribute('aria-label', `Hapus ${item.name} dari keranjang`);
                remove.addEventListener('click', () => {
                    cartItems = cartItems.filter(cartItem => cartItem.key !== item.key);
                    cartDesignFiles.delete(item.key);
                    saveCart();
                });
                actions.append(remove);
                price.append(actions);
                row.append(selectionLabel, image, detail, price);
                cartItemsElement.append(row);
            });
        }

        function changeCartQuantity(key, amount) {
            const item = cartItems.find(cartItem => cartItem.key === key);
            if (!item) return;
            const maximum = Math.max(1, Number(item.stock || 999999));
            item.quantity = Math.min(maximum, Math.max(1, Number(item.quantity || 1) + amount));
            saveCart();
        }

        function getPurchaseFormValues() {
            return Array.from(purchaseForm.elements).reduce((values, field) => {
                if (field.name && field.type !== 'file') values[field.name] = field.value;
                return values;
            }, {});
        }

        function prepareOrderFormData(formData, product) {
            const getCustomValue = (fieldName, customFieldName) => {
                const value = String(formData.get(fieldName) || '');
                return value.toLowerCase() === 'custom' ? (String(formData.get(customFieldName) || '').trim() || 'Custom') : value;
            };
            const productText = `${product?.kategori || ''} ${product?.nama_produk || ''}`.toLowerCase();
            const isDateStamp = productText.includes('tanggal');
            const isNota = productText.includes('nota');
            const isStamp = isDateStamp || productText.includes('stempel') || productText.includes('trodat');
            formData.set('action', 'create');
            formData.set('ukuran', getCustomValue('ukuran', 'ukuran_custom'));
            formData.set('format_tanggal', isDateStamp ? getCustomValue('format_tanggal', 'format_tanggal_custom') : '');
            formData.set('format_tanggal_custom', isDateStamp ? String(formData.get('format_tanggal_custom') || '').trim() : '');
            formData.set('bentuk', getCustomValue('bentuk', 'bentuk_custom'));
            formData.set('jenis_stempel', isStamp ? getCustomValue('jenis_stempel', 'jenis_stempel_custom') : '');
            formData.set('warna_tinta', getCustomValue('warna_tinta', 'warna_tinta_custom'));
            formData.set('isi_stempel', getCustomValue('isi_stempel', 'isi_stempel_custom'));
            formData.set('nomorasi', isNota ? String(formData.get('nomorasi') || '') : '');
            formData.set('porforasi', isNota ? String(formData.get('porforasi') || '') : '');
            formData.set('teks_stempel', String(formData.get('teks_stempel') || '').trim());
            return formData;
        }

        async function checkoutCartSelection() {
            const selectedItems = cartItems.filter(item => item.selected !== false);
            if (!selectedItems.length) return;

            checkoutSelectedButton.disabled = true;
            checkoutSelectedButton.classList.add('is-loading');
            checkoutSelectedButton.setAttribute('aria-busy', 'true');
            cartCheckoutMessage.classList.remove('has-error');
            const createdKeys = [];
            const failedNames = [];
            for (const [index, item] of selectedItems.entries()) {
                cartCheckoutMessage.textContent = `Membuat pesanan ${index + 1} dari ${selectedItems.length}...`;
                checkoutSelectedButton.textContent = `Memproses ${index + 1}/${selectedItems.length}`;
                const product = availableProducts.find(productItem => Number(productItem.id) === Number(item.productId || item.key.split('-')[0]));
                if (!product) {
                    failedNames.push(item.name);
                    continue;
                }
                const designFile = cartDesignFiles.get(item.key);
                if (item.designFileName && !designFile) {
                    failedNames.push(`${item.name} (file desain perlu dipilih ulang)`);
                    continue;
                }
                const formData = new FormData();
                Object.entries(item.fields || {}).forEach(([name, value]) => formData.set(name, value));
                formData.set('produk_id', String(product.id));
                formData.set('jumlah', String(item.quantity || 1));
                if (designFile) formData.set('desain', designFile);
                prepareOrderFormData(formData, product);
                try {
                    const response = await fetch('../api/customer-orders.php', {method: 'POST', body: formData});
                    const result = await response.json();
                    if (!response.ok || !result.success) throw new Error(result.message || 'Pesanan gagal dibuat.');
                    createdKeys.push(item.key);
                } catch (error) {
                    failedNames.push(item.name);
                }
            }

            createdKeys.forEach(key => cartDesignFiles.delete(key));
            cartItems = cartItems.filter(item => !createdKeys.includes(item.key));
            saveCart();
            if (failedNames.length) {
                cartCheckoutMessage.classList.add('has-error');
                cartCheckoutMessage.textContent = `${createdKeys.length ? 'Sebagian pesanan berhasil dibuat. ' : ''}Gagal membuat pesanan: ${failedNames.join(', ')}.`;
                checkoutSelectedButton.disabled = false;
                checkoutSelectedButton.classList.remove('is-loading');
                checkoutSelectedButton.removeAttribute('aria-busy');
                checkoutSelectedButton.textContent = 'Coba lagi untuk item gagal';
                return;
            }
            cartModal.classList.remove('open');
            const total = selectedItems.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 0), 0);
            document.getElementById('checkoutSuccessCount').textContent = `${createdKeys.length} pesanan`;
            document.getElementById('checkoutSuccessTotal').textContent = formatCartPrice(total);
            document.getElementById('checkoutSuccessMessage').textContent = `Berhasil dibuat ${createdKeys.length} pesanan. Pesanan siap dilanjutkan ke pembayaran.`;
            checkoutSelectedButton.classList.remove('is-loading');
            checkoutSelectedButton.removeAttribute('aria-busy');
            checkoutSelectedButton.textContent = 'Lanjut ke pembayaran';
            cartCheckoutMessage.textContent = '';
            checkoutSuccess.classList.add('open');
            checkoutSuccess.querySelector('[data-checkout-pay]').focus();
        }

        function addCurrentProductToCart() {
            if (!selectedPurchaseProduct || selectedPurchaseProduct.status_stok === 'habis' || !purchaseForm.reportValidity()) return;
            const productName = selectedPurchaseProduct.nama_produk || 'Produk';
            const wasEditing = Boolean(editingCartKey);
            const previousItem = editingCartKey ? cartItems.find(item => item.key === editingCartKey) : null;
            const designFile = purchaseDesign.files[0] || (editingCartKey ? cartDesignFiles.get(editingCartKey) : null);
            const quantity = Math.max(1, Number(purchaseQuantity.value || 1));
            const options = Array.from(purchaseForm.querySelectorAll('select'))
                .filter(select => select.offsetParent !== null && select.value)
                .map(select => {
                    const label = select.closest('label')?.querySelector('span')?.textContent || select.closest('label')?.textContent || '';
                    return `${label.trim()}: ${select.value}`;
                })
                .join(' · ');
            const cartItem = {
                key: editingCartKey || `${selectedPurchaseProduct.id}-${Date.now()}`,
                productId: selectedPurchaseProduct.id,
                name: selectedPurchaseProduct.nama_produk || 'Produk',
                category: selectedPurchaseProduct.kategori || 'Umum',
                image: productImage(selectedPurchaseProduct),
                price: Number(selectedPurchaseProduct.harga || 0),
                stock: Number(selectedPurchaseProduct.stok || 0),
                selected: previousItem ? previousItem.selected !== false : true,
                designFileName: designFile?.name || previousItem?.designFileName || '',
                quantity,
                options,
                fields: getPurchaseFormValues()
            };
            if (designFile) cartDesignFiles.set(cartItem.key, designFile);
            if (editingCartKey) {
                const itemIndex = cartItems.findIndex(item => item.key === editingCartKey);
                if (itemIndex !== -1) cartItems[itemIndex] = cartItem;
                else cartItems.push(cartItem);
            } else cartItems.push(cartItem);
            saveCart();
            closePurchase();
            cartModal.classList.add('open');
            showPurchaseFeedback(wasEditing ? 'Keranjang diperbarui' : 'Berhasil ditambahkan', `${productName} ${wasEditing ? 'diperbarui di' : 'masuk ke'} keranjang.`);
        }

        document.getElementById('openCart').addEventListener('click', () => cartModal.classList.add('open'));
        document.getElementById('closeCart').addEventListener('click', () => cartModal.classList.remove('open'));
        document.getElementById('continueShopping').addEventListener('click', () => cartModal.classList.remove('open'));
        checkoutSelectedButton.addEventListener('click', checkoutCartSelection);
        selectAllCartItems.addEventListener('change', () => {
            cartItems.forEach(item => { item.selected = selectAllCartItems.checked; });
            saveCart();
        });
        document.getElementById('clearCart').addEventListener('click', () => {
            cartItems = [];
            cartDesignFiles.clear();
            saveCart();
        });
        cartModal.addEventListener('click', event => { if (event.target === cartModal) cartModal.classList.remove('open'); });
        document.getElementById('addToCartButton').addEventListener('click', addCurrentProductToCart);
        renderCart();

        function clearPurchaseUpload() {
            purchaseDesign.value = '';
            purchaseUpload.classList.remove('has-file');
            purchaseUploadStatus.classList.remove('visible');
            purchaseUploadPreview.classList.remove('visible');
            purchaseUploadPreview.removeAttribute('src');
            purchaseUploadFileName.textContent = 'File terpilih';
            purchaseUploadFileInfo.textContent = '';
        }

        function showPurchaseUpload(file) {
            if (!file) {
                clearPurchaseUpload();
                return;
            }
            const sizeInKb = Math.max(1, Math.round(file.size / 1024));
            purchaseUpload.classList.add('has-file');
            purchaseUploadStatus.classList.add('visible');
            purchaseUploadFileName.textContent = file.name;
            purchaseUploadFileInfo.textContent = `File terpilih - ${sizeInKb} KB`;
            if (file.type.startsWith('image/')) {
                purchaseUploadPreview.src = URL.createObjectURL(file);
                purchaseUploadPreview.classList.add('visible');
            } else {
                purchaseUploadPreview.classList.remove('visible');
                purchaseUploadPreview.removeAttribute('src');
            }
        }

        function updatePurchasePrice() {
            if (!selectedPurchaseProduct) return;
            const qty = Math.max(1, Number(purchaseQuantity.value || 1));
            const total = Number(selectedPurchaseProduct.harga || 0) * qty;
            purchasePrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        function setupPurchaseStars() {
            purchaseStars.forEach(star => {
                star.addEventListener('click', () => {
                    const value = Number(star.dataset.value || 1);
                    purchaseRating.value = value;
                    purchaseStars.forEach(item => item.classList.toggle('active', Number(item.dataset.value) <= value));
                });
            });
        }

        function setVisible(el, visible) {
            if (!el) return;
            if (el.classList.contains('purchase-custom-size')) {
                el.style.display = visible ? 'grid' : 'none';
            } else {
                el.style.display = visible ? '' : 'none';
            }
        }

        function updatePurchaseFields() {
            const isDateStampProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('tanggal') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('tanggal')
            );
            const isEnvelopeProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('amplop') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('amplop')
            );
            const isBannerProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('banner') ||
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('spanduk') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('banner') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('spanduk')
            );
            const isStickerProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('stiker') ||
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('sticker') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('stiker') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('sticker')
            );
            const isBusinessCardProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('kartu nama') ||
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('business card') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('kartu nama') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('business card')
            );
            const isNameTagProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('nama tag') ||
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('name tag') ||
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('nametag') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('nama tag') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('name tag') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('nametag')
            );
            const isMedalProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('medali') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('medali')
            );
            const isPlakatProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('plakat') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('plakat')
            );
            const isYasinProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('yasin') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('yasin')
            );
            const isNotaProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('nota') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('nota')
            );
            const isTrodatProduct = !!selectedPurchaseProduct && (
                String(selectedPurchaseProduct.kategori || '').toLowerCase().includes('trodat') ||
                String(selectedPurchaseProduct.nama_produk || '').toLowerCase().includes('trodat')
            );
            const isCustomSize = purchaseSize.value === 'custom';
            const isCustomShape = purchaseShape.value === 'custom';
            const isCustomTrodatType = purchaseTrodatType.value === 'custom';
            const isCustomInk = purchaseInkColor.value === 'custom';
            const isCustomContentType = purchaseContentType.value === 'Custom' || purchaseContentType.value === 'custom';
            const isCustomNumbering = purchaseNumbering.value === 'custom';
            const isCustomDate = purchaseDateFormat.value === 'custom';
            const isTextContent = purchaseContentType.value === 'Tulis teks';

            if (isTrodatProduct) {
                const badgeText = purchaseTrodatType.value === 'custom' ? 'Custom' : purchaseTrodatType.value;
                purchasePreviewBadge.textContent = badgeText || 'Trodat';
                purchasePreviewBadge.style.display = 'inline-flex';
            } else {
                purchasePreviewBadge.textContent = '';
                purchasePreviewBadge.style.display = 'none';
            }

            if (isDateStampProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseInkColorLabelText.textContent = 'Warna Tinta';
                purchaseContentTypeLabelText.textContent = 'Isi/Teks';
            } else if (isEnvelopeProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran Amplop';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Warna cetak';
                purchaseContentTypeLabelText.textContent = 'Posisi cetak';
            } else if (isBannerProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Finishing';
                purchaseContentTypeLabelText.textContent = 'Desain';
                purchaseTrodatTypeLabelText.textContent = 'Banner';
            } else if (isStickerProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Bentuk';
                purchaseContentTypeLabelText.textContent = 'Finishing';
            } else if (isBusinessCardProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Cetak';
                purchaseContentTypeLabelText.textContent = 'Finishing';
            } else if (isNameTagProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Bentuk';
                purchaseContentTypeLabelText.textContent = 'Jenis pengait';
            } else if (isMedalProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Warna';
                purchaseContentTypeLabelText.textContent = 'Desain/logo';
                purchaseTrodatTypeLabelText.textContent = 'Jenis tali';
            } else if (isPlakatProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Warna';
                purchaseContentTypeLabelText.textContent = 'Logo';
                purchaseTrodatTypeLabelText.textContent = 'Bentuk';
                purchaseStampTextTitle.textContent = 'Tulisan';
            } else if (isYasinProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran buku';
                purchaseShapeLabelText.textContent = 'Jumlah halaman';
                purchaseInkColorLabelText.textContent = 'Jenis kertas isi';
                purchaseContentTypeLabelText.textContent = 'Jenis cover';
                purchaseNumberingLabelText.textContent = 'Cetak isi';
                purchasePerforationLabelText.textContent = 'Finishing cover';
                purchaseTrodatTypeLabelText.textContent = 'Jenis jilid';
            } else if (isNotaProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Warna cetak';
                purchaseContentTypeLabelText.textContent = 'Jumlah rangkap';
                purchaseNumberingLabelText.textContent = 'Nomorasi';
                purchasePerforationLabelText.textContent = 'Porforasi';
            } else if (isTrodatProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseTrodatTypeLabelText.textContent = 'Jenis Stempel';
                purchaseInkColorLabelText.textContent = 'Warna Tinta';
                purchaseContentTypeLabelText.textContent = 'Isi Stempel';
            } else {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseInkColorLabelText.textContent = 'Warna tinta';
                purchaseContentTypeLabelText.textContent = 'Isi stempel';
            }

            setVisible(purchaseDateFormatWrap, isDateStampProduct);
            setVisible(purchaseDateCustomWrap, isDateStampProduct && isCustomDate);
            setVisible(purchaseShape.parentElement, !isDateStampProduct);
            setVisible(purchaseBusinessCardShapeLabel, isBusinessCardProduct);
            setVisible(purchaseShapeCustomWrap, !isDateStampProduct && isCustomShape);
            const isStampProduct = isDateStampProduct || isTrodatProduct || String(selectedPurchaseProduct?.kategori || '').toLowerCase().includes('stempel') || String(selectedPurchaseProduct?.nama_produk || '').toLowerCase().includes('stempel');
            setVisible(purchaseTrodatTypeLabel, isStampProduct);
            setVisible(purchaseTrodatTypeCustomWrap, isStampProduct && isCustomTrodatType);
            setVisible(purchaseContentTypeCustomWrap, isCustomContentType || (isYasinProduct && isCustomNumbering));
            setVisible(purchaseNumberingLabel, isNotaProduct);
            setVisible(purchasePerforationLabel, isNotaProduct);
            setVisible(purchaseCustomSizeWrap, isCustomSize);
            setVisible(purchaseInkCustomWrap, isCustomInk);
            setVisible(purchaseStampTextWrap, isTextContent || isNameTagProduct || isMedalProduct || isPlakatProduct);
            purchaseUploadBlock.style.display = isTextContent ? 'none' : 'block';
            purchaseStampTextTitle.textContent = isNameTagProduct ? 'Isi nama' : isMedalProduct || isPlakatProduct ? 'Tulisan' : 'Tulis teks stempel';

            if (!isCustomDate) purchaseDateCustom.value = '';
            if (!isCustomSize) purchaseCustomSize.value = '';
            if (isDateStampProduct || !isCustomShape) purchaseShapeCustom.value = '';
            if (!(isTrodatProduct || isYasinProduct || isMedalProduct || isPlakatProduct || isBannerProduct) || !isCustomTrodatType) purchaseTrodatTypeCustom.value = '';
            if (!isCustomContentType) purchaseContentTypeCustom.value = '';
            if (!isCustomInk) purchaseInkCustom.value = '';
            if (!(isTextContent || isNameTagProduct)) purchaseStampText.value = '';
        }

        setupPurchaseStars();

        function handlePurchaseSizeChange() {
            updatePurchaseFields();
        }

        function productImage(product) { const storedImage = String(product.gambar || '').trim().replace(/\\/g, '/').replace(/^\.\//, '').replace(/^public\//, ''); return storedImage || `assets/portfolio/gallery/${((Number(product.id) - 1) % 56) + 1}.jpeg`; }

        function openPurchase(product, cartItem = null) {
            selectedPurchaseProduct = product;
            editingCartKey = cartItem?.key || null;
            const addToCartButton = document.getElementById('addToCartButton');
            const submitOrderButton = purchaseForm.querySelector('button[type="submit"]');
            const isOutOfStock = product.status_stok === 'habis';
            addToCartButton.disabled = isOutOfStock;
            addToCartButton.textContent = isOutOfStock ? 'Stok habis' : editingCartKey ? 'Simpan perubahan' : 'Masukkan ke keranjang';
            submitOrderButton.disabled = isOutOfStock;
            document.getElementById('purchaseTitle').textContent = product.nama_produk;
            purchasePreviewImage.src = productImage(product);
            purchasePreviewImage.alt = product.nama_produk;
            purchasePreviewName.textContent = product.nama_produk;
            purchasePreviewDescription.textContent = product.deskripsi || 'Layanan cetak sesuai kebutuhan Anda.';
            purchasePreviewCategory.textContent = product.kategori || 'Produk cetak';
            purchasePreviewStock.textContent = isOutOfStock ? 'Stok habis' : Number(product.stok) > 0 ? `Stok: ${product.stok} ${product.satuan || 'pcs'}` : 'Produksi sesuai pesanan';
            document.getElementById('purchaseProduct').value = product.id;
            purchaseQuantity.removeAttribute('max');
            if (Number(product.stok) > 0) purchaseQuantity.max = String(product.stok);
            purchaseQuantity.disabled = isOutOfStock;
            purchaseMessage.textContent = '';
            purchaseMessage.dataset.state = '';
            purchaseQuantity.value = 1;
            clearPurchaseUpload();

            purchaseDateFormatWrap.style.display = 'none';
            purchaseDateCustomWrap.style.display = 'none';
            purchaseDateFormat.value = 'DD/MM/YYYY';
            purchaseDateCustom.value = '';

            const isDateStampProduct = String(product.kategori || '').toLowerCase().includes('tanggal') || String(product.nama_produk || '').toLowerCase().includes('tanggal');
            const isEnvelopeProduct = String(product.kategori || '').toLowerCase().includes('amplop') || String(product.nama_produk || '').toLowerCase().includes('amplop');
            const isBannerProduct = (
                String(product.kategori || '').toLowerCase().includes('banner') ||
                String(product.kategori || '').toLowerCase().includes('spanduk') ||
                String(product.nama_produk || '').toLowerCase().includes('banner') ||
                String(product.nama_produk || '').toLowerCase().includes('spanduk')
            );
            const isStickerProduct = (
                String(product.kategori || '').toLowerCase().includes('stiker') ||
                String(product.kategori || '').toLowerCase().includes('sticker') ||
                String(product.nama_produk || '').toLowerCase().includes('stiker') ||
                String(product.nama_produk || '').toLowerCase().includes('sticker')
            );
            const isBusinessCardProduct = (
                String(product.kategori || '').toLowerCase().includes('kartu nama') ||
                String(product.kategori || '').toLowerCase().includes('business card') ||
                String(product.nama_produk || '').toLowerCase().includes('kartu nama') ||
                String(product.nama_produk || '').toLowerCase().includes('business card')
            );
            const isNameTagProduct = (
                String(product.kategori || '').toLowerCase().includes('nama tag') ||
                String(product.kategori || '').toLowerCase().includes('name tag') ||
                String(product.kategori || '').toLowerCase().includes('nametag') ||
                String(product.nama_produk || '').toLowerCase().includes('nama tag') ||
                String(product.nama_produk || '').toLowerCase().includes('name tag') ||
                String(product.nama_produk || '').toLowerCase().includes('nametag')
            );
            const isMedalProduct = (
                String(product.kategori || '').toLowerCase().includes('medali') ||
                String(product.nama_produk || '').toLowerCase().includes('medali')
            );
            const isPlakatProduct = (
                String(product.kategori || '').toLowerCase().includes('plakat') ||
                String(product.nama_produk || '').toLowerCase().includes('plakat')
            );
            const isYasinProduct = (
                String(product.kategori || '').toLowerCase().includes('yasin') ||
                String(product.nama_produk || '').toLowerCase().includes('yasin')
            );
            const isNotaProduct = (
                String(product.kategori || '').toLowerCase().includes('nota') ||
                String(product.nama_produk || '').toLowerCase().includes('nota')
            );
            const isTrodatProduct = (
                String(product.kategori || '').toLowerCase().includes('trodat') ||
                String(product.nama_produk || '').toLowerCase().includes('trodat')
            );
            const isStampAkrilikProduct = (
                (String(product.kategori || '').toLowerCase().includes('stempel') || String(product.nama_produk || '').toLowerCase().includes('stempel')) &&
                !isEnvelopeProduct && !isDateStampProduct && !isTrodatProduct
            );
            const isCustomContentType = purchaseContentType.value === 'Custom' || purchaseContentType.value === 'custom';

            if (isDateStampProduct) {
                purchaseDateFormatWrap.style.display = 'grid';
                purchaseDateCustomWrap.style.display = 'none';
                purchaseDateFormat.innerHTML = `
                    <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                    <option value="DD-MM-YYYY">DD-MM-YYYY</option>
                    <option value="custom">Custom</option>
                `;
                purchaseDateFormat.value = 'DD/MM/YYYY';
                purchaseDateCustom.value = '';

                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseInkColorLabelText.textContent = 'Warna Tinta';
                purchaseContentTypeLabelText.textContent = 'Isi/Teks';

                purchaseSize.innerHTML = `
                    <option value="1×3 cm">1×3 cm</option>
                    <option value="2×4 cm">2×4 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Kotak">Kotak</option>
                    <option value="Bulat">Bulat</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Hitam">Hitam</option>
                    <option value="Biru">Biru</option>
                    <option value="Merah">Merah</option>
                    <option value="Violet">Violet</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Upload desain">Upload desain</option>
                    <option value="Tulis teks">Tulis teks</option>
                `;

                purchaseSize.value = '1×3 cm';
                purchaseShape.value = 'Kotak';
                purchaseInkColor.value = 'Hitam';
                purchaseContentType.value = 'Upload desain';

                setVisible(purchaseShape.parentElement, false);
                setVisible(purchaseShapeCustomWrap, false);
                setVisible(purchaseCustomSizeWrap, false);
                purchaseCustomSize.value = '';
            } else if (isEnvelopeProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran Amplop';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Warna cetak';
                purchaseContentTypeLabelText.textContent = 'Posisi cetak';

                purchaseSize.innerHTML = `
                    <option value="A4">A4</option>
                    <option value="A5">A5</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Art peper">Art peper</option>
                    <option value="HVS">HVS</option>
                    <option value="samson">samson</option>
                    <option value="coklat">coklat</option>
                    <option value="kraft">kraft</option>
                    <option value="custom">custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="1 Warna">1 Warna</option>
                    <option value="Full Color">Full Color</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Depan">Depan</option>
                    <option value="Belakang">Belakang</option>
                    <option value="Depan & Belakang">Depan & Belakang</option>
                    <option value="Custom">Custom</option>
                `;

                purchaseSize.value = 'A4';
                purchaseShape.value = 'Art peper';
                purchaseInkColor.value = '1 Warna';
                purchaseContentType.value = 'Depan';
            } else if (isBannerProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseTrodatTypeLabelText.textContent = 'Banner';
                purchaseInkColorLabelText.textContent = 'Finishing';
                purchaseContentTypeLabelText.textContent = 'Desain';

                purchaseSize.innerHTML = `
                    <option value="1×1 m">1×1 m</option>
                    <option value="1×2 m">1×2 m</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Flexi">Flexi</option>
                    <option value="Albatros">Albatros</option>
                    <option value="korcin">korcin</option>
                    <option value="custom">Custom</option>
                `;
                purchaseTrodatType.innerHTML = `
                    <option value="Y-Banner">Y-Banner</option>
                    <option value="X-Banner">X-Banner</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Mata ayam">Mata ayam</option>
                    <option value="Tanpa finishing">Tanpa finishing</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Upload desain">Upload desain</option>
                    <option value="Tulis teks">Tulis teks</option>
                    <option value="custom">Custom</option>
                `;

                purchaseSize.value = '1×1 m';
                purchaseShape.value = 'Flexi';
                purchaseTrodatType.value = 'Y-Banner';
                purchaseInkColor.value = 'Mata ayam';
                purchaseContentType.value = 'Upload desain';
            } else if (isStickerProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Bentuk';
                purchaseContentTypeLabelText.textContent = 'Finishing';

                purchaseSize.innerHTML = `
                    <option value="10 x 10 cm">10 x 10 cm</option>
                    <option value="15 x 15 cm">15 x 15 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Vinyl">Vinyl</option>
                    <option value="Chromo">Chromo</option>
                    <option value="custom">Lainnya</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Kotak">Kotak</option>
                    <option value="Bulat">Bulat</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Laminasi">Laminasi</option>
                    <option value="Tanpa laminasi">Tanpa laminasi</option>
                `;

                purchaseSize.value = '10 x 10 cm';
                purchaseShape.value = 'Vinyl';
                purchaseInkColor.value = 'Kotak';
                purchaseContentType.value = 'Laminasi';
            } else if (isBusinessCardProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Cetak';
                purchaseContentTypeLabelText.textContent = 'Finishing';

                purchaseSize.innerHTML = `
                    <option value="9 x 5 cm">9 x 5 cm</option>
                    <option value="8.5 x 5.5 cm">8.5 x 5.5 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Art paper">Art paper</option>
                    <option value="Ivory">Ivory</option>
                    <option value="Kraft">Kraft</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="1 sisi">1 sisi</option>
                    <option value="2 sisi">2 sisi</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Laminasi Glossy">Laminasi Glossy</option>
                    <option value="Laminasi Matte">Laminasi Matte</option>
                    <option value="Laminasi Doff">Laminasi Doff</option>
                    <option value="Tanpa laminasi">Tanpa laminasi</option>
                `;

                purchaseSize.value = '9 x 5 cm';
                purchaseShape.value = 'Art paper';
                purchaseInkColor.value = '1 sisi';
                purchaseContentType.value = 'Laminasi Glossy';
                purchaseBusinessCardShape.value = 'Persegi Panjang';
            } else if (isNameTagProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Bentuk';
                purchaseContentTypeLabelText.textContent = 'Jenis pengait';

                purchaseSize.innerHTML = `
                    <option value="6 x 9 cm">6 x 9 cm</option>
                    <option value="8 x 12 cm">8 x 12 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="PVC">PVC</option>
                    <option value="Akrilik">Akrilik</option>
                    <option value="Kertas">Kertas</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Persegi">Persegi</option>
                    <option value="Bulat">Bulat</option>
                    <option value="Oval">Oval</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Baut">Baut</option>
                    <option value="Kancing">Kancing</option>
                    <option value="Jarum">Jarum</option>
                    <option value="Magnet">Magnet</option>
                    <option value="Tanpa pengait">Tanpa pengait</option>
                    <option value="custom">Custom</option>
                `;

                purchaseSize.value = '6 x 9 cm';
                purchaseShape.value = 'PVC';
                purchaseInkColor.value = 'Persegi';
                purchaseContentType.value = 'Baut';
            } else if (isMedalProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Warna';
                purchaseContentTypeLabelText.textContent = 'Desain/logo';
                purchaseTrodatTypeLabelText.textContent = 'Jenis tali';
                purchaseStampTextTitle.textContent = 'Tulisan';

                purchaseSize.innerHTML = `
                    <option value="3 cm">3 cm</option>
                    <option value="5 cm">5 cm</option>
                    <option value="7 cm">7 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Aluminium">Aluminium</option>
                    <option value="Stainless">Stainless</option>
                    <option value="Akrilik">Akrilik</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Gold">Gold</option>
                    <option value="Silver">Silver</option>
                    <option value="Full Color">Full Color</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Logo perusahaan">Logo perusahaan</option>
                    <option value="Logo custom">Logo custom</option>
                    <option value="Tanpa logo">Tanpa logo</option>
                    <option value="custom">Custom</option>
                `;
                purchaseTrodatType.innerHTML = `
                    <option value="Tali benang">Tali benang</option>
                    <option value="Tali nilon">Tali nilon</option>
                    <option value="Tali metalik">Tali metalik</option>
                    <option value="custom">Custom</option>
                `;

                purchaseSize.value = '5 cm';
                purchaseShape.value = 'Aluminium';
                purchaseInkColor.value = 'Gold';
                purchaseContentType.value = 'Logo perusahaan';
                purchaseTrodatType.value = 'Tali benang';
            } else if (isPlakatProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bahan';
                purchaseInkColorLabelText.textContent = 'Warna';
                purchaseContentTypeLabelText.textContent = 'Logo';
                purchaseTrodatTypeLabelText.textContent = 'Bentuk';
                purchaseStampTextTitle.textContent = 'Tulisan';

                purchaseSize.innerHTML = `
                    <option value="20 x 30 cm">20 x 30 cm</option>
                    <option value="30 x 40 cm">30 x 40 cm</option>
                    <option value="40 x 60 cm">40 x 60 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Akrilik">Akrilik</option>
                    <option value="Kayu">Kayu</option>
                    <option value="Lainnya">Lainnya</option>
                    <option value="custom">Custom</option>
                `;
                purchaseTrodatType.innerHTML = `
                    <option value="Persegi">Persegi</option>
                    <option value="Bulat">Bulat</option>
                    <option value="Oval">Oval</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Gold">Gold</option>
                    <option value="Silver">Silver</option>
                    <option value="Hitam">Hitam</option>
                    <option value="Putih">Putih</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Logo perusahaan">Logo perusahaan</option>
                    <option value="Logo custom">Logo custom</option>
                    <option value="Tanpa logo">Tanpa logo</option>
                    <option value="custom">Custom</option>
                `;

                purchaseSize.value = '30 x 40 cm';
                purchaseShape.value = 'Akrilik';
                purchaseTrodatType.value = 'Persegi';
                purchaseInkColor.value = 'Gold';
                purchaseContentType.value = 'Logo perusahaan';
            } else if (isYasinProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran buku';
                purchaseShapeLabelText.textContent = 'Jumlah halaman';
                purchaseInkColorLabelText.textContent = 'Jenis kertas isi';
                purchaseContentTypeLabelText.textContent = 'Jenis cover';
                purchaseNumberingLabelText.textContent = 'Cetak isi';
                purchasePerforationLabelText.textContent = 'Finishing cover';
                purchaseTrodatTypeLabelText.textContent = 'Jenis jilid';

                purchaseSize.innerHTML = `
                    <option value="A5">A5</option>
                    <option value="A4">A4</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="40 halaman">40 halaman</option>
                    <option value="60 halaman">60 halaman</option>
                    <option value="80 halaman">80 halaman</option>
                    <option value="100 halaman">100 halaman</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="HVS">HVS</option>
                    <option value="Art Paper">Art Paper</option>
                    <option value="Kraft">Kraft</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Soft Cover">Soft Cover</option>
                    <option value="Hard Cover">Hard Cover</option>
                    <option value="Karton">Karton</option>
                    <option value="custom">Custom</option>
                `;
                purchaseNumbering.innerHTML = `
                    <option value="1/1">1/1</option>
                    <option value="4/4">4/4</option>
                    <option value="custom">Custom</option>
                `;
                purchasePerforation.innerHTML = `
                    <option value="Tanpa finishing">Tanpa finishing</option>
                    <option value="Glossy">Glossy</option>
                    <option value="Matte">Matte</option>
                    <option value="Doff">Doff</option>
                `;
                purchaseTrodatType.innerHTML = `
                    <option value="Jilid Spiral">Jilid Spiral</option>
                    <option value="Jilid Lem Panas">Jilid Lem Panas</option>
                    <option value="Jilid Kawat">Jilid Kawat</option>
                    <option value="custom">Custom</option>
                `;

                purchaseSize.value = 'A5';
                purchaseShape.value = '40 halaman';
                purchaseInkColor.value = 'HVS';
                purchaseContentType.value = 'Soft Cover';
                purchaseNumbering.value = '1/1';
                purchasePerforation.value = 'Tanpa finishing';
                purchaseTrodatType.value = 'Jilid Spiral';
            } else if (isNotaProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Jenis kertas';
                purchaseInkColorLabelText.textContent = 'Warna cetak';
                purchaseContentTypeLabelText.textContent = 'Jumlah rangkap';
                purchaseNumberingLabelText.textContent = 'Nomorasi';
                purchasePerforationLabelText.textContent = 'Porforasi';

                purchaseSize.innerHTML = `
                    <option value="A4">A4</option>
                    <option value="A5">A5</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="HVS">HVS</option>
                    <option value="Art paper">Art paper</option>
                    <option value="Kraft">Kraft</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="1 Warna">1 Warna</option>
                    <option value="Full Color">Full Color</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="custom">Custom</option>
                `;
                purchaseNumbering.innerHTML = `
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                `;
                purchasePerforation.innerHTML = `
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                `;

                purchaseSize.value = 'A4';
                purchaseShape.value = 'HVS';
                purchaseInkColor.value = '1 Warna';
                purchaseContentType.value = '1';
                purchaseNumbering.value = 'Tidak';
                purchasePerforation.value = 'Tidak';
            } else if (isTrodatProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseTrodatTypeLabelText.textContent = 'Jenis Stempel';
                purchaseInkColorLabelText.textContent = 'Warna Tinta';
                purchaseContentTypeLabelText.textContent = 'Isi Stempel';

                purchaseSize.innerHTML = `
                    <option value="1×3 cm">1×3 cm</option>
                    <option value="2×4 cm">2×4 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Kotak">Kotak</option>
                    <option value="Bulat">Bulat</option>
                    <option value="custom">Custom</option>
                `;
                purchaseTrodatType.innerHTML = `
                    <option value="Trodat">Trodat</option>
                    <option value="Shiny">Shiny</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Hitam">Hitam</option>
                    <option value="Biru">Biru</option>
                    <option value="Merah">Merah</option>
                    <option value="Violet">Violet</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Upload desain">Upload desain</option>
                    <option value="Tulis teks">Tulis teks</option>
                `;

                purchaseSize.value = '1×3 cm';
                purchaseShape.value = 'Kotak';
                purchaseTrodatType.value = 'Trodat';
                purchaseInkColor.value = 'Hitam';
                purchaseContentType.value = 'Upload desain';
            } else if (isStampAkrilikProduct) {
                purchaseSizeLabelText.textContent = 'Ukuran Stempel';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseInkColorLabelText.textContent = 'Warna Tinta';
                purchaseContentTypeLabelText.textContent = 'Isi Stempel';

                purchaseSize.innerHTML = `
                    <option value="1×3 cm">1×3 cm</option>
                    <option value="2×4 cm">2×4 cm</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Kotak">Kotak</option>
                    <option value="Bulat">Bulat</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Hitam">Hitam</option>
                    <option value="Biru">Biru</option>
                    <option value="Merah">Merah</option>
                    <option value="Violet">Violet</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Upload desain">Upload desain</option>
                    <option value="Tulis teks">Tulis teks</option>
                `;

                purchaseSize.value = '1×3 cm';
                purchaseShape.value = 'Kotak';
                purchaseInkColor.value = 'Hitam';
                purchaseContentType.value = 'Upload desain';
            } else {
                purchaseSizeLabelText.textContent = 'Ukuran';
                purchaseShapeLabelText.textContent = 'Bentuk';
                purchaseInkColorLabelText.textContent = 'Warna tinta';
                purchaseContentTypeLabelText.textContent = 'Isi stempel';

                purchaseSize.innerHTML = `
                    <option value="A4">A4</option>
                    <option value="A5">A5</option>
                    <option value="custom">Custom</option>
                `;
                purchaseShape.innerHTML = `
                    <option value="Kotak">Kotak</option>
                    <option value="Bulat">Bulat</option>
                    <option value="custom">Custom</option>
                `;
                purchaseInkColor.innerHTML = `
                    <option value="Hitam">Hitam</option>
                    <option value="Biru">Biru</option>
                    <option value="Merah">Merah</option>
                    <option value="Violet">Violet</option>
                    <option value="custom">Custom</option>
                `;
                purchaseContentType.innerHTML = `
                    <option value="Upload desain">Upload desain</option>
                    <option value="Tulis teks">Tulis teks</option>
                `;

                purchaseSize.value = 'A4';
                purchaseShape.value = 'Kotak';
                purchaseInkColor.value = 'Hitam';
                purchaseContentType.value = 'Upload desain';
            }

            purchaseUploadBlock.style.display = 'block';
            purchaseStampTextWrap.style.display = 'none';
            purchaseStampText.value = '';
            purchaseCustomSize.value = '';
            purchaseShapeCustom.value = '';
            purchaseTrodatTypeCustom.value = '';
            purchaseContentTypeCustom.value = '';
            purchaseInkCustom.value = '';
            setVisible(purchaseShape.parentElement, true);
            setVisible(purchaseBusinessCardShapeLabel, isBusinessCardProduct);
            setVisible(purchaseShapeCustomWrap, false);
            setVisible(purchaseTrodatTypeLabel, isTrodatProduct || isYasinProduct || isMedalProduct || isPlakatProduct);
            setVisible(purchaseTrodatTypeCustomWrap, (isTrodatProduct || isYasinProduct || isMedalProduct || isPlakatProduct) && purchaseTrodatType.value === 'custom');
            setVisible(purchaseContentTypeCustomWrap, isCustomContentType || (isYasinProduct && purchaseNumbering.value === 'custom'));
            setVisible(purchaseNumberingLabel, isNotaProduct || isYasinProduct);
            setVisible(purchasePerforationLabel, isNotaProduct || isYasinProduct);
            setVisible(purchaseCustomSizeWrap, false);
            setVisible(purchaseInkCustomWrap, false);
            if (isPlakatProduct) {
                setVisible(purchaseStampTextWrap, true);
                purchaseUploadBlock.style.display = 'block';
            }

            if (cartItem?.fields) {
                Object.entries(cartItem.fields).forEach(([name, value]) => {
                    const field = purchaseForm.elements.namedItem(name);
                    if (field && field.type !== 'file') field.value = value;
                });
                const savedRating = Number(cartItem.fields.rating_bintang || 0);
                purchaseStars.forEach((star, index) => star.classList.toggle('active', index < savedRating));
            }

            handlePurchaseSizeChange();
            updatePurchasePrice();
            modal.classList.add('open');
        }

        function closePurchase() {
            modal.classList.remove('open');
            purchaseForm.reset();
            clearPurchaseUpload();
            selectedPurchaseProduct = null;
            editingCartKey = null;
            document.getElementById('addToCartButton').textContent = 'Masukkan ke keranjang';
            purchaseRating.value = 0;
            purchaseStars.forEach(star => star.classList.remove('active'));
            purchaseDateFormat.value = 'DD/MM/YYYY';
            purchaseDateCustom.value = '';
            purchaseCustomSize.value = '';
            purchaseStampTextTitle.textContent = 'Tulis teks stempel';
            purchaseShapeLabelText.textContent = 'Bentuk';
            purchaseTrodatTypeLabelText.textContent = 'Jenis Stempel';
            purchaseNumberingLabelText.textContent = 'Nomorasi';
            purchasePerforationLabelText.textContent = 'Porforasi';
            setVisible(purchaseDateFormatWrap, false);
            setVisible(purchaseDateCustomWrap, false);
            setVisible(purchaseShape.parentElement, false);
            setVisible(purchaseBusinessCardShapeLabel, false);
            setVisible(purchaseTrodatTypeLabel, false);
            setVisible(purchaseTrodatTypeCustomWrap, false);
            setVisible(purchaseContentTypeCustomWrap, false);
            setVisible(purchaseNumberingLabel, false);
            setVisible(purchasePerforationLabel, false);
            handlePurchaseSizeChange();
        }

        document.getElementById('closePurchase').addEventListener('click', closePurchase);
        modal.addEventListener('click', event => { if (event.target === modal) closePurchase(); });
        purchaseQuantity.addEventListener('input', updatePurchasePrice);
        purchaseDesign.addEventListener('change', () => showPurchaseUpload(purchaseDesign.files[0]));
        purchaseUploadRemove.addEventListener('click', clearPurchaseUpload);
        purchaseSize.addEventListener('change', handlePurchaseSizeChange);
        purchaseDateFormat.addEventListener('change', updatePurchaseFields);
        purchaseShape.addEventListener('change', updatePurchaseFields);
        purchaseTrodatType.addEventListener('change', updatePurchaseFields);
        purchaseInkColor.addEventListener('change', updatePurchaseFields);
        purchaseContentType.addEventListener('change', updatePurchaseFields);
        purchaseNumbering.addEventListener('change', updatePurchaseFields);

        let selectedDetailProduct = null;
        function ratingStarsMarkup(value) {
            const filled = Math.max(0, Math.min(5, Math.round(Number(value) || 0)));
            return `<span>${'★'.repeat(filled)}</span><span class="rating-empty">${'☆'.repeat(5 - filled)}</span>`;
        }

        function closeServiceDetail() { serviceDetailModal.classList.remove('open'); }
        function openServiceDetail(product) {
            selectedDetailProduct = product;
            const image = productImage(product);
            const ratingAverage = Number(product.rating_average || 0);
            const ratingCount = Number(product.rating_count || 0);
            document.getElementById('serviceDetailImage').src = image;
            document.getElementById('serviceDetailImage').alt = product.nama_produk;
            document.getElementById('serviceDetailTitle').textContent = product.nama_produk;
            document.getElementById('serviceDetailPrice').textContent = 'Rp ' + Number(product.harga).toLocaleString('id-ID');
            document.getElementById('serviceDetailDuration').textContent = product.durasi || '1-3 hari';
            document.getElementById('serviceDetailStock').textContent = `${product.stok} ${product.satuan}`;
            document.getElementById('serviceDetailStatus').textContent = product.status_stok === 'masih' ? 'Tersedia' : 'Habis';
            document.getElementById('serviceDetailUnit').textContent = product.satuan || 'pcs';
            document.getElementById('serviceDetailDescription').textContent = product.deskripsi || 'Layanan cetak sesuai kebutuhan Anda.';
            document.getElementById('serviceDetailRatingStars').innerHTML = ratingStarsMarkup(ratingAverage);
            document.getElementById('serviceDetailRatingCount').textContent = ratingCount ? `(${ratingAverage.toFixed(1)} · ${ratingCount} rating)` : '(Belum ada rating)';
            document.getElementById('serviceDetailRatingValue').innerHTML = ratingStarsMarkup(ratingAverage);
            document.getElementById('serviceDetailRatingLabel').textContent = ratingCount ? `${ratingCount} rating pelanggan` : 'Belum ada rating';
            serviceDetailModal.classList.add('open');
        }
        function openImageLightbox() { lightboxImage.src = document.getElementById('serviceDetailImage').src; lightboxImage.alt = document.getElementById('serviceDetailImage').alt; imageLightbox.classList.add('open'); }
        function closeImageLightbox() { imageLightbox.classList.remove('open'); }
        document.getElementById('serviceDetailImage').addEventListener('click', openImageLightbox);
        document.getElementById('closeImageLightbox').addEventListener('click', closeImageLightbox);
        imageLightbox.addEventListener('click', event => { if (event.target === imageLightbox) closeImageLightbox(); });
        document.getElementById('detailOrderButton').addEventListener('click', () => { if (selectedDetailProduct) { closeServiceDetail(); openPurchase(selectedDetailProduct); } });
        document.getElementById('closeServiceDetail').addEventListener('click', closeServiceDetail);
        document.getElementById('closeServiceDetailText').addEventListener('click', closeServiceDetail);
        serviceDetailModal.addEventListener('click', event => { if (event.target === serviceDetailModal) closeServiceDetail(); });
        submitReviewOnly.addEventListener('click', async () => {
            const rating = Number(purchaseRating.value || 0);
            const review = purchaseReview.value.trim();
            if (!selectedPurchaseProduct) return;
            if (rating < 1 || rating > 5 || !review) {
                purchaseMessage.textContent = 'Pilih rating bintang dan tulis ulasan sebelum mengirim.';
                purchaseMessage.dataset.state = 'error';
                return;
            }

            submitReviewOnly.disabled = true;
            submitReviewOnly.textContent = 'Mengirim ulasan...';
            purchaseMessage.textContent = '';
            purchaseMessage.dataset.state = 'pending';
            try {
                const response = await fetch('../api/customer-product-review.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        product_id: selectedPurchaseProduct.id,
                        rating,
                        ulasan: review
                    })
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'Ulasan gagal dikirim.');

                const product = availableProducts.find(item => Number(item.id) === Number(selectedPurchaseProduct.id));
                if (product) {
                    product.rating_average = Number(result.rating_average || 0);
                    product.rating_count = Number(result.rating_count || 0);
                    renderServices();
                }
                const reviewedProductName = selectedPurchaseProduct.nama_produk || 'Produk';
                closePurchase();
                showPurchaseFeedback('Ulasan berhasil dikirim', `Rating untuk ${reviewedProductName} sudah tersimpan.`);
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Ulasan gagal dikirim. Coba lagi.';
                purchaseMessage.textContent = message;
                purchaseMessage.dataset.state = 'error';
            } finally {
                submitReviewOnly.disabled = false;
                submitReviewOnly.textContent = 'Kirim rating & ulasan saja';
            }
        });
        purchaseForm.addEventListener('submit', async event => {
            event.preventDefault();
            const submitButton = purchaseForm.querySelector('button[type="submit"]');
            if (!selectedPurchaseProduct || selectedPurchaseProduct.status_stok === 'habis') return;
            const productName = selectedPurchaseProduct?.nama_produk || 'Pesanan';
            submitButton.disabled = true;
            submitButton.textContent = 'Sedang menyimpan...';
            purchaseMessage.textContent = 'Pesanan sedang dibuat. Mohon tunggu sebentar.';
            purchaseMessage.dataset.state = 'pending';
            const formData = prepareOrderFormData(new FormData(purchaseForm), selectedPurchaseProduct);
            try {
                const response = await fetch('../api/customer-orders.php', {method:'POST', body:formData});
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'Pesanan gagal dibuat.');
                const product = availableProducts.find(item => Number(item.id) === Number(selectedPurchaseProduct?.id));
                if (product) {
                    product.rating_average = Number(result.rating_average || 0);
                    product.rating_count = Number(result.rating_count || 0);
                    renderServices();
                }
                closePurchase();
                showPurchaseFeedback('Pesanan berhasil dibuat', `${productName} sudah masuk ke daftar pesanan.`);
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Pesanan gagal dibuat. Coba lagi.';
                purchaseMessage.textContent = message;
                purchaseMessage.dataset.state = 'error';
                showPurchaseFeedback('Pesanan belum berhasil', message, 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = 'Buat pesanan';
            }
        });
        let availableProducts = [];
        let activeCategory = 'Semua';
        function openPurchaseById(id) { const product = availableProducts.find(item => Number(item.id) === Number(id)); if (product) openPurchase(product); }
        function openServiceDetailById(id) { const product = availableProducts.find(item => Number(item.id) === Number(id)); if (product) openServiceDetail(product); }
        function renderServices() { const filtered = activeCategory === 'Semua' ? availableProducts : availableProducts.filter(x => String(x.kategori || '').toLowerCase().includes(activeCategory.toLowerCase())); renderPaginated(filtered, x => { const image = productImage(x); const ratingCount = Number(x.rating_count || 0); return `<article class="service"><div class="service-media"><img src="${image}" alt="${x.nama_produk}" loading="lazy"></div><span class="card-label">${x.kategori||'Umum'}</span><h3>${x.nama_produk}</h3><p>${x.deskripsi||'Layanan cetak sesuai kebutuhan Anda.'}</p><span class="rating">${ratingStarsMarkup(x.rating_average)} <small>(${ratingCount} rating)</small></span><span class="price">Rp ${Number(x.harga).toLocaleString('id-ID')}</span><small style="display:block;color:var(--muted);margin-top:5px;font-size:9px">Stok: ${x.stok} ${x.satuan}</small><div class="service-actions"><button class="view-button" type="button" onclick="openServiceDetailById(${x.id})">Lihat</button><button type="button" onclick="openPurchaseById(${x.id})">Pesan</button></div></article>`; }, document.getElementById('services'), document.getElementById('pagination'), 8); }
        document.querySelectorAll('.service-filter').forEach(button => button.addEventListener('click', () => { activeCategory = button.dataset.category; document.querySelectorAll('.service-filter').forEach(item => item.classList.toggle('active', item === button)); renderServices(); }));
        fetch('../api/customer-services.php').then(r => r.json()).then(data => { availableProducts = data.data || []; renderServices(); })
    </script>
</body>

</html>