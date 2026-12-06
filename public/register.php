<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Buat Akun - Percetakan Andrean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--dark:#071232;--accent:#4b83ff;--muted:#64748b;--border:#e2e8f0;--text:#102a43}
        *{box-sizing:border-box}
        body{font-family:Poppins,system-ui,sans-serif;margin:0;min-height:100vh;background:linear-gradient(180deg,#edf2f7,#f8fafc);color:var(--text)}
        .center{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{width:min(1100px,100%);display:grid;grid-template-columns:1fr 1fr;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 30px 80px rgba(15,23,42,.12)}
        .promo{min-height:680px;background-color:#fff;background-image:url('assets/portfolio/spanduk.png');background-repeat:no-repeat;background-position:center;background-size:contain;display:flex;flex-direction:column;justify-content:flex-end;padding:52px}
        .promo .mark,.promo h1,.promo p,.promo ul{display:none}
        .form-side{padding:48px;display:flex;align-items:center}.form-inner{width:100%;max-width:440px}.form-inner h2{font-size:28px;margin:0 0 7px}.lead{color:var(--muted);line-height:1.7;margin:0 0 24px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.group{margin-bottom:16px}.full{grid-column:1/-1}label{display:block;margin-bottom:8px;font-size:12px;font-weight:700;color:#1f2937}input,select{width:100%;padding:13px 14px;border:1px solid var(--border);border-radius:10px;background:#fff;font:inherit;font-size:14px}input:focus,select:focus{outline:0;border-color:var(--accent);box-shadow:0 0 0 4px rgba(75,131,255,.12)}.password-field{position:relative;display:block}.password-field input{padding-right:50px}.password-toggle{position:absolute;top:50%;right:7px;display:grid;place-items:center;width:34px;height:34px;transform:translateY(-50%);border:0;border-radius:8px;background:transparent;color:#64748b;font-size:17px;cursor:pointer}.password-toggle:hover{background:#edf4ff;color:var(--accent)}.password-toggle:focus-visible{outline:2px solid var(--accent);outline-offset:1px}.check{display:flex;align-items:flex-start;gap:9px;margin:6px 0 20px;color:var(--muted);font-size:12px}.check input{width:16px;margin-top:2px}.check label{margin:0;font-size:12px;font-weight:400}.btn{width:100%;padding:14px 18px;border:0;border-radius:12px;background:var(--dark);color:#fff;font:700 14px Poppins;cursor:pointer}.btn:disabled{opacity:.6;cursor:wait}.message{display:none;color:#dc2626;font-size:13px;font-weight:600;margin-top:12px}.bottom{text-align:center;color:var(--muted);font-size:14px;margin-top:20px}.bottom a{color:var(--accent);font-weight:700;text-decoration:none}
        @media(max-width:760px){.card{grid-template-columns:1fr}.promo{min-height:270px;padding:32px}.form-side{padding:32px 24px}.grid{grid-template-columns:1fr}.full{grid-column:auto}}
    </style>
</head>
<body>
    <main class="center"><section class="card"><div class="promo"><span class="mark">Percetakan Andrean</span><h1>Buat akun dan mulai memesan.</h1><p>Data akun dan profil pelanggan akan dibuat otomatis dalam satu proses.</p><ul><li>Profil pelanggan otomatis tersimpan</li><li>Pesanan wajib menggunakan akun</li><li>Data aman dan terhubung</li></ul></div><div class="form-side"><div class="form-inner"><h2>Buat Akun Baru</h2><p class="lead">Lengkapi data di bawah ini untuk bergabung.</p><form id="registerForm"><div class="grid"><div class="group"><label for="username">Username</label><input id="username" name="username" autocomplete="username" placeholder="Buat username" required></div><div class="group"><label for="nama">Nama Lengkap</label><input id="nama" name="nama_lengkap" autocomplete="name" placeholder="Nama lengkap" required></div><div class="group"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" placeholder="email@contoh.com" required></div><div class="group"><label for="phone">Nomor WhatsApp</label><input id="phone" name="no_telepon" autocomplete="tel" placeholder="0812xxxx"></div><div class="group"><label for="password">Kata Sandi</label><span class="password-field"><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required><button class="password-toggle" id="passwordToggle" type="button" aria-label="Tampilkan password">&#128065;</button></span></div><div class="group"><label for="confirm">Konfirmasi Kata Sandi</label><span class="password-field"><input id="confirm" type="password" minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi" required><button class="password-toggle" id="confirmToggle" type="button" aria-label="Tampilkan konfirmasi password">&#128065;</button></span></div></div><div class="check"><input id="terms" type="checkbox" required><label for="terms">Saya menyetujui syarat dan ketentuan yang berlaku.</label></div><button class="btn" type="submit">Daftar Sekarang</button><p id="message" class="message"></p><div class="bottom">Sudah punya akun? <a href="login.php">Login</a></div></form></div></div></section></main>
    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm');
        const passwordToggleButton = document.getElementById('passwordToggle');
        const confirmToggleButton = document.getElementById('confirmToggle');
        const togglePassword = (input, button, hiddenLabel, visibleLabel) => {
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.innerHTML = visible ? '&#128065;' : '&#128064;';
            button.setAttribute('aria-label', visible ? hiddenLabel : visibleLabel);
        };
        passwordToggleButton.onclick = () => togglePassword(passwordInput, passwordToggleButton, 'Tampilkan password', 'Sembunyikan password');
        confirmToggleButton.onclick = () => togglePassword(confirmInput, confirmToggleButton, 'Tampilkan konfirmasi password', 'Sembunyikan konfirmasi password');
        const roleGroup = document.createElement('div');
        roleGroup.className = 'group';
        roleGroup.innerHTML = '<label for="role">Daftar sebagai</label><select id="role" name="role" required><option value="user">Pelanggan</option><option value="admin">Admin</option></select>';
        document.querySelector('#registerForm .grid').prepend(roleGroup);
        registerForm.onsubmit = async event => {
            event.preventDefault();
            if (passwordInput.value !== confirmInput.value) { message.textContent = 'Konfirmasi kata sandi tidak cocok.'; message.style.display = 'block'; return; }
            const button = registerForm.querySelector('button');
            button.disabled = true;
            message.style.display = 'none';
            const payload = Object.fromEntries(new FormData(registerForm));
            delete payload.undefined;
            try {
                const response = await fetch('../api/register.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) });
                const result = await response.json();
                if (!result.success) { message.textContent = result.message || 'Registrasi gagal.'; message.style.display = 'block'; return; }
                message.style.display = 'block'; message.style.color = '#087443'; message.textContent = 'Akun berhasil dibuat. Mengarahkan ke login...';
                setTimeout(() => location.href = 'login.php', 900);
            } catch (error) { message.textContent = 'Koneksi ke server gagal.'; message.style.display = 'block'; }
            finally { button.disabled = false; }
        };
    </script>
</body>
</html>
