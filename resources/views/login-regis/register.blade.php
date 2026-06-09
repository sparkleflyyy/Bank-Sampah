<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Bank Sampah Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green-dark:#1a3d1f;--green-mid:#2d6a35;--green-main:#3a8043;
            --green-light:#4caf50;--green-accent:#6fcf7a;
            --cream:#f5f5f0;--white:#ffffff;
            --text-dark:#1a1a1a;--text-mid:#4a4a4a;--text-light:#8a8a8a;
            --border:#e0e0d8;--error:#d32f2f;--shadow:0 8px 32px rgba(26,61,31,.18);
        }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--cream);
            display:flex;
            align-items:stretch;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 40%;
            flex-shrink: 0;
            background: linear-gradient(160deg, var(--green-dark) 0%, var(--green-mid) 55%, var(--green-main) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 40px;
        }
        .left-panel::before {
            content:'';
            position:absolute;
            inset:0;
            background:
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(76,175,80,.18) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 10% 80%, rgba(111,207,122,.12) 0%, transparent 55%);
        }

        .brand { display:flex;align-items:center;gap:12px;position:relative;z-index:1; }
        .brand-icon {
            width:38px;height:38px;
            background:rgba(255,255,255,.15);
            border:1.5px solid rgba(255,255,255,.3);
            border-radius:10px;
            display:grid;place-items:center;
        }
        .brand-icon svg { width:20px;height:20px;fill:#fff; }
        .brand-name { color:#fff;font-weight:700;font-size:.95rem; }

        .hero { position:relative;z-index:1; }
        .hero h1 { color:#fff;font-size:2rem;font-weight:800;line-height:1.15;letter-spacing:-.03em; }
        .hero h1 span { color:var(--green-accent); }
        .hero p { color:rgba(255,255,255,.72);font-size:.85rem;line-height:1.6;margin-top:10px;max-width:300px; }

        .steps { position:relative;z-index:1; }
        .steps h3 { color:rgba(255,255,255,.5);font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:12px; }
        .step { display:flex;gap:12px;align-items:flex-start;margin-bottom:12px; }
        .step-num {
            width:24px;height:24px;flex-shrink:0;
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.2);
            border-radius:50%;display:grid;place-items:center;
            font-size:.68rem;font-weight:800;color:var(--green-accent);
        }
        .step-text h4 { color:#fff;font-size:.8rem;font-weight:700; }
        .step-text p  { color:rgba(255,255,255,.6);font-size:.72rem;line-height:1.45;margin-top:2px; }

        .social-proof { display:flex;align-items:center;gap:12px;position:relative;z-index:1; }
        .avatars { display:flex; }
        .avatars span {
            width:30px;height:30px;border-radius:50%;
            border:2px solid var(--green-mid);
            background:var(--green-accent);
            display:grid;place-items:center;
            font-size:.6rem;font-weight:700;color:var(--green-dark);
            margin-left:-8px;
        }
        .avatars span:first-child { margin-left:0; }
        .social-proof p { color:rgba(255,255,255,.75);font-size:.76rem;line-height:1.4; }
        .social-proof strong { color:#fff; }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: var(--cream);
        }

        .right-inner {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px 32px;
            min-height: min-content;
        }

        .form-card {
            background: var(--white);
            border-radius: 20px;
            padding: 32px 36px;
            width: 100%;
            max-width: 500px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .form-card h2 { font-size:1.45rem;font-weight:800;color:var(--text-dark);letter-spacing:-.03em; }
        .form-card .subtitle { color:var(--text-light);font-size:.84rem;margin-top:4px;line-height:1.5; }
        .divider { width:36px;height:3px;background:var(--green-light);border-radius:2px;margin:14px 0 20px; }

        .field-row { display:grid;grid-template-columns:1fr 1fr;gap:12px; }
        .field-group { display:flex;flex-direction:column;gap:13px; }

        .field label {
            display:block;font-size:.67rem;font-weight:700;
            letter-spacing:.08em;color:var(--text-mid);
            text-transform:uppercase;margin-bottom:5px;
        }
        .input-wrap { position:relative;display:flex;align-items:center; }
        .input-icon {
            position:absolute;left:12px;color:var(--text-light);
            display:grid;place-items:center;pointer-events:none;
        }
        .input-icon svg { width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round; }
        .input-wrap input {
            width:100%;padding:9px 12px 9px 37px;
            border:1.5px solid var(--border);border-radius:9px;
            font-family:inherit;font-size:.85rem;color:var(--text-dark);
            background:#fafaf8;outline:none;
            transition:border-color .2s,box-shadow .2s,background .2s;
        }
        .input-wrap input:focus { border-color:var(--green-light);background:var(--white);box-shadow:0 0 0 3px rgba(76,175,80,.12); }
        .input-wrap input::placeholder { color:#c0c0b8; }
        .input-wrap input.error-input { border-color:var(--error); }
        .toggle-pw { position:absolute;right:11px;background:none;border:none;cursor:pointer;color:var(--text-light);padding:0;display:grid;place-items:center; }
        .toggle-pw svg { width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round; }
        .toggle-pw:hover { color:var(--green-main); }
        .field-error { color:var(--error);font-size:.72rem;margin-top:3px; }

        /* Sembunyikan icon mata bawaan browser */
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
        }



        .btn-primary {
            width:100%;padding:12px;
            background:var(--green-dark);color:#fff;
            border:none;border-radius:10px;
            font-family:inherit;font-size:.9rem;font-weight:700;
            cursor:pointer;
            transition:background .2s,transform .1s,box-shadow .2s;
            margin-top:2px;
        }
        .btn-primary:hover { background:var(--green-mid);box-shadow:0 6px 20px rgba(26,61,31,.3); }
        .btn-primary:active { transform:translateY(1px); }
        .btn-primary:disabled { opacity:.65;cursor:not-allowed; }

        .or-row { display:flex;align-items:center;gap:12px;margin:14px 0 2px; }
        .or-row::before,.or-row::after { content:'';flex:1;height:1px;background:var(--border); }
        .or-row span { font-size:.74rem;color:var(--text-light);white-space:nowrap; }
        .login-link { text-align:center;font-size:.84rem;color:var(--text-light); }
        .login-link a { color:var(--green-main);font-weight:700;text-decoration:none; }
        .login-link a:hover { text-decoration:underline; }

        .alert { padding:9px 12px;border-radius:8px;font-size:.8rem;line-height:1.45;margin-bottom:14px; }
        .alert.error { background:#fde8e8;border:1px solid #f5c6c6;color:#b71c1c; }
        .alert.success { background:#e8f5e9;border:1px solid #c8e6c9;color:#1b5e20; }

        .footer-links { padding: 12px 0 16px; font-size:.68rem;color:var(--text-light);text-align:center; }
        .footer-links a { color:var(--text-light);text-decoration:none;margin:0 6px; }
        .footer-links a:hover { color:var(--green-main); }

        @media(max-width:900px) {
            .left-panel { width: 36%; padding: 28px 28px; }
            .hero h1 { font-size: 1.6rem; }
        }
        @media(max-width:768px) {
            html, body { overflow: auto; }
            .left-panel { display:none; }
            .right-panel { overflow: visible; }
            .right-inner { padding: 20px 16px; }
            .form-card { padding:24px 18px; }
            .field-row { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<!-- LEFT -->
<div class="left-panel">
    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 3c1.5 0 3 .5 4 1.5-1 .5-2.5 1-4 1s-3-.5-4-1c1-1 2.5-1.5 4-1.5zm-6 5.5C7.5 9 9.5 8.5 12 8.5s4.5.5 6 1C17 12 14.8 13.5 12 13.5S7 12 6 10.5zm6 8.5c-2.5 0-5-1-6.5-2.5 1.5-1 4-1.5 6.5-1.5s5 .5 6.5 1.5C17 17 14.5 18.5 12 18.5z"/></svg>
        </div>
        <span class="brand-name">Bank Sampah Digital</span>
    </div>

    <div class="hero">
        <h1>Mulai perjalanan<br><span>hijaumu hari ini</span></h1>
        <p>Bergabung dan jadilah bagian dari gerakan pengelolaan sampah yang cerdas, transparan, dan menguntungkan.</p>
    </div>

    <div class="steps">
        <h3>Cara Kerja</h3>
        <div class="step">
            <div class="step-num">1</div>
            <div class="step-text">
                <h4>Daftarkan akun Anda</h4>
                <p>Isi data diri dan verifikasi email hanya dalam 2 menit.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">2</div>
            <div class="step-text">
                <h4>Setor sampah pilahan</h4>
                <p>Bawa atau jadwalkan penjemputan sampah terpilah Anda.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-num">3</div>
            <div class="step-text">
                <h4>Cairkan poin menjadi uang</h4>
                <p>Konversi poin ke saldo e-wallet kapan saja, tanpa biaya.</p>
            </div>
        </div>
    </div>

    <div class="social-proof">
        <div class="avatars"><span>BS</span><span>RK</span><span>DM</span></div>
        <p>Bergabung dengan <strong>12.000+</strong><br>pahlawan lingkungan lainnya.</p>
    </div>
</div>

<!-- RIGHT -->
<div class="right-panel">
    <div class="right-inner">
        <div class="form-card">
            <h2>Daftar Akun Baru</h2>
            <p class="subtitle">Buat akun dan mulai kelola sampah dengan cerdas.</p>
            <div class="divider"></div>

            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <div class="field-group">

                    <div class="field-row">
                        <div class="field">
                            <label for="name">NAMA LENGKAP</label>
                            <div class="input-wrap">
                                <span class="input-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                                <input type="text" id="name" name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required autocomplete="name" class="{{ $errors->has('name') ? 'error-input' : '' }}">
                            </div>
                            <div id="name-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label for="phone">NO. TELEPON</label>
                            <div class="input-wrap">
                                <span class="input-icon"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.39 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.69a16 16 0 0 0 6 6l.94-.94a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.7 16z"/></svg></span>
                                <input type="tel" id="phone" name="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" autocomplete="tel" maxlength="13" oninput="validatePhone(this)" class="{{ $errors->has('phone') ? 'error-input' : '' }}">
                            </div>
                            <div id="phone-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="field">
                        <label for="email">EMAIL</label>
                        <div class="input-wrap">
                            <span class="input-icon"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg></span>
                            <input type="email" id="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="email" class="{{ $errors->has('email') ? 'error-input' : '' }}">
                        </div>
                        <div id="email-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="address">ALAMAT</label>
                        <div class="input-wrap">
                            <span class="input-icon"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
                            <input type="text" id="address" name="address" placeholder="Alamat lengkap Anda" value="{{ old('address') }}" class="{{ $errors->has('address') ? 'error-input' : '' }}">
                        </div>
                        <div id="address-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                        @error('address')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="password">KATA SANDI</label>
                        <div class="input-wrap">
                            <span class="input-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" oninput="validatePassword(this)" class="{{ $errors->has('password') ? 'error-input' : '' }}">
                            <button type="button" class="toggle-pw" onclick="togglePw('password','eye1')" aria-label="Tampilkan/sembunyikan kata sandi">
                                <svg id="eye1" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div id="password-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                        @error('password')<div class="field-error">{{ $message }}</div>@enderror
                        <div class="pw-hint" id="pw-hint" style="font-size:.72rem;color:var(--text-light);margin-top:5px;">Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor</div>
                    </div>

                    <div class="field">
                        <label for="password_confirmation">KONFIRMASI KATA SANDI</label>
                        <div class="input-wrap">
                            <span class="input-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                            <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation','eye2')" aria-label="Tampilkan/sembunyikan konfirmasi">
                                <svg id="eye2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div id="confirm-error" class="field-error" style="display:none; color:#d32f2f; font-size:.72rem; margin-top:5px;"></div>
                    </div>

                    <button type="submit" class="btn-primary" id="reg-btn">Daftar Sekarang</button>
                </div>
            </form>

            <div class="or-row"><span>atau</span></div>
            <div class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        </div>

        <div class="footer-links">
            © 2024 BANK SAMPAH DIGITAL &nbsp;·&nbsp;
            <a href="#">Syarat &amp; Ketentuan</a>
            <a href="#">Privasi</a>
        </div>
    </div>
</div>

<script>
    function togglePw(id, iconId) {
        const inp = document.getElementById(id);
        const icon = document.getElementById(iconId);
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        icon.innerHTML = show
            ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
            : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }

    function validatePhone(input) {
        // Remove non-digit characters
        const cleaned = input.value.replace(/[^0-9]/g, '');
        if (cleaned !== input.value) {
            input.value = cleaned;
            showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
        }
        // Enforce max 13 digits
        if (input.value.length > 13) {
            input.value = input.value.slice(0, 13);
            showPhoneAlert('Nomor telepon maksimal 13 digit!');
        }
    }

    function showPhoneAlert(message) {
        // Remove existing phone alert if any
        const existing = document.getElementById('phone-alert');
        if (existing) existing.remove();

        const phoneField = document.getElementById('phone').closest('.field');
        const alertDiv = document.createElement('div');
        alertDiv.id = 'phone-alert';
        alertDiv.className = 'field-error';
        alertDiv.style.display = 'flex';
        alertDiv.style.alignItems = 'center';
        alertDiv.style.gap = '5px';
        alertDiv.style.background = '#fde8e8';
        alertDiv.style.padding = '6px 10px';
        alertDiv.style.borderRadius = '6px';
        alertDiv.style.border = '1px solid #f5c6c6';
        alertDiv.style.marginTop = '5px';
        alertDiv.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d32f2f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> ' + message;
        phoneField.appendChild(alertDiv);

        // Auto-remove after 3 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.style.transition = 'opacity 0.3s';
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 3000);
    }

    function validatePassword(input) {
        const hint = document.getElementById('pw-hint');
        const val = input.value;
        const len = val.length;

        // Remove existing password alert
        const existing = document.getElementById('pw-alert');
        if (existing) existing.remove();

        const hasCapital = /[A-Z]/.test(val);
        const hasNumber = /[0-9]/.test(val);
        const hasSpecial = /[\W_]/.test(val);
        const isMinLength = len >= 8;

        if (len === 0) {
            hint.textContent = 'Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor';
            hint.style.color = 'var(--text-light)';
        } else if (!isMinLength || !hasCapital || !hasNumber || !hasSpecial) {
            let msg = 'Kata sandi belum memenuhi syarat:';
            if (!isMinLength) msg += ' min 8 karakter (' + len + '/8),';
            if (!hasCapital) msg += ' huruf kapital,';
            if (!hasNumber) msg += ' angka,';
            if (!hasSpecial) msg += ' karakter spesial,';
            hint.textContent = msg.replace(/,$/, '').replace(/,([^,]*)$/, ' dan$1');
            hint.style.color = '#d32f2f';
        } else {
            hint.textContent = 'Kata sandi valid ✓';
            hint.style.color = '#43a047';
        }
    }

    function showPasswordAlert(message) {
        const existing = document.getElementById('pw-alert');
        if (existing) existing.remove();

        const pwField = document.getElementById('password').closest('.field');
        const alertDiv = document.createElement('div');
        alertDiv.id = 'pw-alert';
        alertDiv.className = 'field-error';
        alertDiv.style.display = 'flex';
        alertDiv.style.alignItems = 'center';
        alertDiv.style.gap = '5px';
        alertDiv.style.background = '#fde8e8';
        alertDiv.style.padding = '6px 10px';
        alertDiv.style.borderRadius = '6px';
        alertDiv.style.border = '1px solid #f5c6c6';
        alertDiv.style.marginTop = '5px';
        alertDiv.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d32f2f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> ' + message;
        pwField.appendChild(alertDiv);

        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.style.transition = 'opacity 0.3s';
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 3000);
    }

    // Prevent non-numeric keys on phone field
    document.getElementById('phone').addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) {
            e.preventDefault();
            showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
        }
    });

    // Prevent paste of non-numeric content on phone field
    document.getElementById('phone').addEventListener('paste', function(e) {
        const pastedText = (e.clipboardData || window.clipboardData).getData('text');
        if (/[^0-9]/.test(pastedText)) {
            e.preventDefault();
            showPhoneAlert('Nomor telepon hanya boleh berisi angka!');
        }
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const email = document.getElementById('email').value.trim();
        const address = document.getElementById('address').value.trim();
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('password_confirmation').value;

        const nameErr = document.getElementById('name-error');
        const phoneErr = document.getElementById('phone-error');
        const emailErr = document.getElementById('email-error');
        const addressErr = document.getElementById('address-error');
        const passwordErr = document.getElementById('password-error');
        const confirmErr = document.getElementById('confirm-error');

        // Reset error divs
        [nameErr, phoneErr, emailErr, addressErr, passwordErr, confirmErr].forEach(el => {
            el.style.display = 'none';
            el.textContent = '';
        });

        let hasError = false;

        if (!name) {
            nameErr.textContent = 'Nama lengkap wajib diisi.';
            nameErr.style.display = 'block';
            hasError = true;
        }

        if (phone && !/^[0-9]+$/.test(phone)) {
            phoneErr.textContent = 'Nomor telepon hanya boleh berisi angka.';
            phoneErr.style.display = 'block';
            hasError = true;
        }

        if (!email) {
            emailErr.textContent = 'Email wajib diisi.';
            emailErr.style.display = 'block';
            hasError = true;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            emailErr.textContent = 'Format email tidak valid.';
            emailErr.style.display = 'block';
            hasError = true;
        }

        if (password.length < 8) {
            passwordErr.textContent = 'Kata sandi terlalu pendek! Minimal 8 karakter.';
            passwordErr.style.display = 'block';
            hasError = true;
        } else if (!/[A-Z]/.test(password) || !/[0-9]/.test(password) || !/[\W_]/.test(password)) {
            passwordErr.textContent = 'Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor.';
            passwordErr.style.display = 'block';
            hasError = true;
        }

        if (password !== confirm) {
            confirmErr.textContent = 'Konfirmasi kata sandi tidak cocok.';
            confirmErr.style.display = 'block';
            hasError = true;
        }

        if (hasError) {
            e.preventDefault();
            return false;
        }

        document.getElementById('reg-btn').disabled = true;
        document.getElementById('reg-btn').textContent = 'Memproses...';
    });
</script>
</body>
</html>