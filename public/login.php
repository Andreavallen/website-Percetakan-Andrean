<?php session_start();
if (isset($_SESSION['user_id'])) {
    $page = match ($_SESSION['role'] ?? '') {
        'admin' => 'admin.php',
        'user' => 'customer-dashboard.php',
        default => null
    };
    if ($page !== null) {
        header('Location: ' . $page);
        exit;
    }
    session_unset();
    session_destroy();
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - Percetakan Andrean</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #071232;
            --accent: #4b83ff;
            --muted: #64748b;
            --border: #e2e8f0;
            --text: #102a43
        }

        * {
            box-sizing: border-box
        }

        body {
            font-family: Poppins, system-ui, sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #edf2f7, #f8fafc);
            color: var(--text)
        }

        .center {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px
        }

        .card {
            width: min(1100px, 100%);
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .12)
        }

        .promo {
            position: relative;
            background-color: #fff;
            background-image: url('assets/portfolio/spanduk.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            color: #fff;
            padding: 52px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-height: 650px
        }

        .promo .mark,
        .promo h1,
        .promo p,
        .promo ul {
            display: none
        }

        .promo .mark {
            font-size: 12px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #b9d8ff
        }

        .promo h1 {
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.05;
            margin: 14px 0
        }

        .promo p {
            color: rgba(255, 255, 255, .78);
            line-height: 1.8
        }

        .promo ul {
            padding: 0;
            list-style: none;
            line-height: 2;
            color: #dbeafe
        }

        .promo li::before {
            content: '✓';
            margin-right: 10px;
            color: #7dd3fc
        }

        .form-side {
            padding: 56px 48px;
            display: flex;
            align-items: center
        }

        .form-inner {
            width: 100%;
            max-width: 420px
        }

        .form-inner h2 {
            font-size: 30px;
            margin: 0 0 7px
        }

        .lead {
            color: var(--muted);
            line-height: 1.7;
            margin: 0 0 30px
        }

        .group {
            margin-bottom: 18px
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 700;
            color: #1f2937
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font: inherit;
            font-size: 14px
        }

        input:focus {
            outline: 0;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(75, 131, 255, .12)
        }

        .password-field {
            position: relative;
            display: block
        }

        .password-field input {
            padding-right: 52px
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 8px;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            transform: translateY(-50%);
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #64748b;
            font-size: 18px;
            cursor: pointer
        }

        .password-toggle:hover {
            background: #edf4ff;
            color: var(--accent)
        }

        .password-toggle:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 1px
        }

        .check {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 20px 0 28px;
            color: var(--muted);
            font-size: 13px
        }

        .check input {
            width: 16px
        }

        .check label {
            margin: 0;
            font-size: 13px;
            font-weight: 400
        }

        .btn {
            width: 100%;
            padding: 14px 18px;
            border: 0;
            border-radius: 12px;
            background: var(--dark);
            color: #fff;
            font: 700 14px Poppins;
            cursor: pointer
        }

        .btn:disabled {
            opacity: .6;
            cursor: wait
        }

        .message {
            display: none;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            margin-top: 12px
        }

        .bottom {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            margin-top: 20px
        }

        .bottom a {
            color: var(--accent);
            font-weight: 700;
            text-decoration: none
        }

        @media(max-width:760px) {
            .card {
                grid-template-columns: 1fr
            }

            .promo {
                min-height: 270px;
                padding: 32px
            }

            .promo h1 {
                font-size: 32px
            }

            .form-side {
                padding: 34px 24px
            }
        }
    </style>
</head>

<body>
    <main class="center">
        <section class="card">
            <div class="promo"><span class="mark">Percetakan Andrean</span>
                <h1>Solusi cetak profesional.</h1>
                <p>Kelola kebutuhan cetak Anda dengan proses yang jelas, cepat, dan terhubung.</p>
                <ul>
                    <li>Pesanan tersimpan rapi</li>
                    <li>Status dapat dipantau</li>
                    <li>Profil pelanggan otomatis terhubung</li>
                </ul>
            </div>
            <div class="form-side">
                <div class="form-inner">
                    <h2>Masuk Akun</h2>
                    <p class="lead">Lengkapi data di bawah ini untuk masuk ke dashboard Percetakan Andrean.</p>
                    <form id="loginForm">
                        <div class="group"><label for="login">Username atau Email</label><input id="login" name="login" autocomplete="username" placeholder="Masukkan username atau email" required></div>
                        <div class="group"><label for="password">Kata Sandi</label><span class="password-field"><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button class="password-toggle" id="passwordToggle" type="button" aria-label="Tampilkan password">&#128065;</button></span></div>
                        <div class="check"><input id="remember" type="checkbox"><label for="remember">Saya ingat perangkat ini</label></div><button class="btn" type="submit">Masuk Sekarang</button>
                        <p id="message" class="message"></p>
                        <div class="bottom">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <script>
        passwordToggle.onclick = () => {
            const visible = password.type === 'text';
            password.type = visible ? 'password' : 'text';
            passwordToggle.innerHTML = visible ? '&#128065;' : '&#128064;';
            passwordToggle.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
        };
        loginForm.onsubmit = async event => {
            event.preventDefault();
            const button = loginForm.querySelector('button');
            button.disabled = true;
            message.style.display = 'none';
            try {
                const response = await fetch('../api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(Object.fromEntries(new FormData(loginForm)))
                });
                const result = await response.json();
                if (!result.success) {
                    message.textContent = result.message || 'Login gagal.';
                    message.style.display = 'block';
                    return
                }
                if (remember.checked) localStorage.setItem('rememberLogin', 'true');
                if (result.role === 'admin') {
                    location.href = 'admin.php';
                } else if (result.role === 'user') {
                    location.href = 'customer-dashboard.php';
                } else {
                    message.textContent = 'Role akun tidak valid.';
                    message.style.display = 'block';
                }
            } catch (error) {
                message.textContent = 'Koneksi ke server gagal.';
                message.style.display = 'block'
            } finally {
                button.disabled = false
            }
        }
    </script>
</body>

</html>