<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun — Bank Sampah Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-dark:  #1a3d1f;
            --green-mid:   #2d6a35;
            --green-main:  #3a8043;
            --green-light: #4caf50;
            --green-accent:#6fcf7a;
            --cream:       #f5f5f0;
            --white:       #ffffff;
            --text-dark:   #1a1a1a;
            --text-mid:    #4a4a4a;
            --text-light:  #8a8a8a;
            --border:      #e0e0d8;
            --error:       #d32f2f;
            --shadow:      0 8px 32px rgba(26,61,31,.18);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 45%;
            background: linear-gradient(160deg, var(--green-dark) 0%, var(--green-mid) 55%, var(--green-main) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px 48px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(76,175,80,.18) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 10% 80%, rgba(111,207,122,.12) 0%, transparent 55%);
        }

        /* subtle leaf pattern */
        .left-panel::after {
            content: '';
            position: absolute;
            right: -60px; bottom: 100px;
            width: 300px; height: 300px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cellipse cx='100' cy='100' rx='80' ry='50' fill='none' stroke='rgba(255,255,255,.06)' stroke-width='2'/%3E%3Cellipse cx='100' cy='100' rx='60' ry='35' fill='none' stroke='rgba(255,255,255,.05)' stroke-width='2'/%3E%3Cellipse cx='100' cy='100' rx='40' ry='22' fill='none' stroke='rgba(255,255,255,.04)' stroke-width='2'/%3E%3C/svg%3E") center/contain no-repeat;
            opacity: .7;
        }

        .brand { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
        .brand-icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,.15);
            border: 1.5px solid rgba(255,255,255,.3);
            border-radius: 10px;
            display: grid; place-items: center;
        }
        .brand-icon svg { width: 22px; height: 22px; fill: #fff; }
        .brand-name { color: #fff; font-weight: 700; font-size: 1rem; letter-spacing: -.01em; }

        .hero { position: relative; z-index: 1; }
        .hero h1 { color: #fff; font-size: 2.6rem; font-weight: 800; line-height: 1.15; letter-spacing: -.03em; }
        .hero h1 span { color: var(--green-accent); }
        .hero p { color: rgba(255,255,255,.72); font-size: .92rem; line-height: 1.65; margin-top: 16px; max-width: 340px; }

        .features { display: flex; flex-direction: column; gap: 20px; position: relative; z-index: 1; }
        .feature { display: flex; gap: 14px; align-items: flex-start; }
        .feat-icon {
            width: 38px; height: 38px; flex-shrink: 0;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 10px;
            display: grid; place-items: center;
        }
        .feat-icon svg { width: 18px; height: 18px; stroke: var(--green-accent); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .feat-text h3 { color: #fff; font-size: .88rem; font-weight: 700; }
        .feat-text p  { color: rgba(255,255,255,.6); font-size: .78rem; line-height: 1.55; margin-top: 3px; }

        .social-proof { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
        .avatars { display: flex; }
        .avatars span {
            width: 32px; height: 32px; border-radius: 50%;
            border: 2px solid var(--green-mid);
            background: var(--green-accent);
            display: grid; place-items: center;
            font-size: .65rem; font-weight: 700; color: var(--green-dark);
            margin-left: -8px;
        }
        .avatars span:first-child { margin-left: 0; }
        .social-proof p { color: rgba(255,255,255,.75); font-size: .8rem; line-height: 1.4; }
        .social-proof strong { color: #fff; }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 40px;
            background: var(--cream);
        }

        .form-card {
            background: var(--white);
            border-radius: 20px;
            padding: 44px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .form-card h2 { font-size: 1.7rem; font-weight: 800; color: var(--text-dark); letter-spacing: -.03em; }
        .form-card .subtitle { color: var(--text-light); font-size: .88rem; margin-top: 6px; line-height: 1.5; }

        .divider { width: 40px; height: 3px; background: var(--green-light); border-radius: 2px; margin: 18px 0 28px; }

        .field-group { display: flex; flex-direction: column; gap: 18px; }

        .field label {
            display: block;
            font-size: .72rem; font-weight: 700; letter-spacing: .08em;
            color: var(--text-mid); text-transform: uppercase; margin-bottom: 7px;
        }

        .label-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 7px; }
        .label-row label { margin-bottom: 0; }
        .label-row a { font-size: .78rem; color: var(--green-main); font-weight: 600; text-decoration: none; }
        .label-row a:hover { text-decoration: underline; }

        .input-wrap {
            position: relative;
            display: flex; align-items: center;
        }
        .input-icon {
            position: absolute; left: 14px;
            color: var(--text-light);
            display: grid; place-items: center;
            pointer-events: none;
        }
        .input-icon svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: .9rem;
            color: var(--text-dark);
            background: #fafaf8;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .input-wrap input:focus {
            border-color: var(--green-light);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(76,175,80,.12);
        }
        .input-wrap input::placeholder { color: #c0c0b8; }
        .input-wrap input.error-input { border-color: var(--error); }

        .toggle-pw {
            position: absolute; right: 14px;
            background: none; border: none; cursor: pointer;
            color: var(--text-light); padding: 0;
            display: grid; place-items: center;
        }
        .toggle-pw svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .toggle-pw:hover { color: var(--green-main); }

        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
        }

        .field-error { color: var(--error); font-size: .76rem; margin-top: 5px; display: none; }

        .remember-row { display: flex; align-items: center; gap: 9px; cursor: pointer; }
        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px; accent-color: var(--green-main);
            cursor: pointer; flex-shrink: 0;
        }
        .remember-row span { font-size: .84rem; color: var(--text-mid); }

        .btn-primary {
            width: 100%; padding: 14px;
            background: var(--green-dark);
            color: #fff;
            border: none; border-radius: 10px;
            font-family: inherit; font-size: .95rem; font-weight: 700;
            letter-spacing: .01em;
            cursor: pointer;
            transition: background .2s, transform .1s, box-shadow .2s;
            margin-top: 6px;
            position: relative; overflow: hidden;
        }
        .btn-primary:hover { background: var(--green-mid); box-shadow: 0 6px 20px rgba(26,61,31,.3); }
        .btn-primary:active { transform: translateY(1px); }
        .btn-primary:disabled { opacity: .7; cursor: not-allowed; }

        .or-row { display: flex; align-items: center; gap: 12px; margin: 20px 0 4px; }
        .or-row::before, .or-row::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .or-row span { font-size: .78rem; color: var(--text-light); white-space: nowrap; }

        .register-link { text-align: center; font-size: .88rem; color: var(--text-light); }
        .register-link a { color: var(--green-main); font-weight: 700; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }

        .footer-links {
            margin-top: 36px;
            font-size: .72rem; color: var(--text-light);
            text-align: center;
        }
        .footer-links a { color: var(--text-light); text-decoration: none; margin: 0 8px; }
        .footer-links a:hover { color: var(--green-main); }

        /* Alert */
        .alert {
            padding: 11px 14px; border-radius: 8px;
            font-size: .83rem; line-height: 1.45; margin-bottom: 18px;
            display: none;
        }
        .alert.error { background: #fde8e8; border: 1px solid #f5c6c6; color: #b71c1c; display: block; }
        .alert.success { background: #e8f5e9; border: 1px solid #c8e6c9; color: #1b5e20; display: block; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { padding: 24px 16px; }
            .form-card { padding: 32px 24px; }
        }
    </style>
</head>
<body>

<!-- ── LEFT ── -->
<div class="left-panel">
    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 3c1.5 0 3 .5 4 1.5-1 .5-2.5 1-4 1s-3-.5-4-1c1-1 2.5-1.5 4-1.5zm-6 5.5C7.5 9 9.5 8.5 12 8.5s4.5.5 6 1C17 12 14.8 13.5 12 13.5S7 12 6 10.5zm6 8.5c-2.5 0-5-1-6.5-2.5 1.5-1 4-1.5 6.5-1.5s5 .5 6.5 1.5C17 17 14.5 18.5 12 18.5z"/></svg>
        </div>
        <span class="brand-name">Bank Sampah Digital</span>
    </div>

    <div class="hero">
        <h1>Kelola sampahmu,<br><span>raih nilainya</span></h1>
        <p>Ubah limbah menjadi berkah. Platform modern untuk ekosistem pengelolaan sampah yang transparan dan menguntungkan.</p>
    </div>

    <div class="features">
        <div class="feature">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </div>
            <div class="feat-text">
                <h3>Konversi Poin Instan</h3>
                <p>Setiap sampah yang disetor langsung dikonversi menjadi saldo digital yang dapat dicairkan.</p>
            </div>
        </div>
        <div class="feature">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <div class="feat-text">
                <h3>Laporan Dampak Real-time</h3>
                <p>Pantau kontribusi karbon dan jumlah sampah yang berhasil Anda alihkan dari TPA secara detail.</p>
            </div>
        </div>
        <div class="feature">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-1l-3 3v-3H8a2 2 0 0 1-2-2v-1"/></svg>
            </div>
            <div class="feat-text">
                <h3>Layanan Penjemputan</h3>
                <p>Nikmati kemudahan penjemputan sampah langsung dari lokasi Anda dengan armada profesional.</p>
            </div>
        </div>
    </div>

    <div class="social-proof">
        <div class="avatars">
            <span>BS</span><span>RK</span><span>DM</span>
        </div>
        <p>Bergabung dengan <strong>12.000+</strong><br>pahlawan lingkungan lainnya.</p>
    </div>
</div>

<!-- ── RIGHT ── -->
<div class="right-panel">
    <div class="form-card">
        <h2>Masuk ke Akun</h2>
        <p class="subtitle">Selamat datang kembali! Silakan masukkan detail Anda.</p>
        <div class="divider"></div>

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="field-group">

                <div class="field">
                    <label for="email">EMAIL</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg>
                        </span>
                        <input type="email" id="email" name="email"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}"
                               autocomplete="email" required
                               class="{{ $errors->has('email') ? 'error-input' : '' }}">
                    </div>
                    @error('email')<div class="field-error" style="display:block">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <div class="label-row">
                        <label for="password">KATA SANDI</label>
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    </div>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               maxlength="8"
                               autocomplete="current-password" required
                               class="{{ $errors->has('password') ? 'error-input' : '' }}">
                        <button type="button" class="toggle-pw" onclick="togglePw()" aria-label="Tampilkan/sembunyikan kata sandi">
                            <svg id="eye-icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div id="password-error" class="field-error" style="display:none; color:#b71c1c; font-size:.8rem; margin-top:6px;"></div>
                    @error('password')<div class="field-error" style="display:block">{{ $message }}</div>@enderror
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="btn-primary" id="login-btn">Masuk Sekarang</button>
            </div>
        </form>

        <div class="or-row"><span>atau</span></div>
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a>
        </div>
    </div>

    <div class="footer-links">
        © 2024 BANK SAMPAH DIGITAL &nbsp;·&nbsp;
        <a href="#">Syarat &amp; Ketentuan</a>
        <a href="#">Privasi</a>
    </div>
</div>

<script>
    let pwVisible = false;
    function togglePw() {
        pwVisible = !pwVisible;
        const inp = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        inp.type = pwVisible ? 'text' : 'password';
        icon.innerHTML = pwVisible
            ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
            : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }

    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const btn = document.getElementById('login-btn');
        const errorDiv = document.getElementById('password-error');

        // Reset error
        errorDiv.style.display = 'none';
        errorDiv.textContent = '';

        if (password.length < 6) {
            e.preventDefault();
            errorDiv.textContent = 'Kata sandi terlalu pendek! Kata sandi minimal 6 karakter.';
            errorDiv.style.display = 'block';
            document.getElementById('password').focus();
            return false;
        }

        if (password.length > 8) {
            e.preventDefault();
            errorDiv.textContent = 'Kata sandi terlalu panjang! Kata sandi maksimal 8 karakter.';
            errorDiv.style.display = 'block';
            document.getElementById('password').focus();
            return false;
        }

        btn.disabled = true;
        btn.textContent = 'Memproses...';
    });
</script>
</body>
</html>