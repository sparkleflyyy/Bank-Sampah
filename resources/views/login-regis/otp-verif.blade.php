<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP — Bank Sampah Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --green-dark:#1a3d1f;
            --green-mid:#2d6a35;
            --green-main:#3a8043;
            --green-light:#4caf50;
            --green-accent:#6fcf7a;
            --cream:#f5f5f0;
            --white:#fff;
            --text-dark:#1a1a1a;
            --text-mid:#4a4a4a;
            --text-light:#8a8a8a;
            --border:#e0e0d8;
            --error:#d32f2f;
        }
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}

        .card{background:var(--white);border-radius:24px;padding:48px 44px;width:100%;max-width:460px;box-shadow:0 12px 40px rgba(26,61,31,.15);border:1px solid var(--border);text-align:center}

        .logo{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:32px}
        .logo-icon{width:38px;height:38px;background:linear-gradient(135deg,var(--green-dark),var(--green-main));border-radius:10px;display:grid;place-items:center}
        .logo-icon svg{width:20px;height:20px;fill:#fff}
        .logo-name{font-weight:800;font-size:.95rem;color:var(--text-dark)}

        .envelope{width:72px;height:72px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);border-radius:50%;display:grid;place-items:center;margin:0 auto 20px}
        .envelope svg{width:34px;height:34px;stroke:var(--green-main);fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}

        h2{font-size:1.55rem;font-weight:800;color:var(--text-dark);letter-spacing:-.03em}
        .subtitle{color:var(--text-light);font-size:.87rem;line-height:1.6;margin:8px 0 28px}
        .subtitle strong{color:var(--text-dark)}

        .otp-row{display:flex;gap:10px;justify-content:center;margin-bottom:8px}
        .otp-row input{
            width:54px;height:62px;border:2px solid var(--border);border-radius:12px;
            text-align:center;font-family:inherit;font-size:1.6rem;font-weight:800;color:var(--text-dark);
            background:#fafaf8;outline:none;
            transition:border-color .2s,box-shadow .2s,background .2s;
            -moz-appearance:textfield;
        }
        .otp-row input::-webkit-inner-spin-button,.otp-row input::-webkit-outer-spin-button{-webkit-appearance:none}
        .otp-row input:focus{border-color:var(--green-light);background:var(--white);box-shadow:0 0 0 3px rgba(76,175,80,.15)}
        .otp-row input.filled{border-color:var(--green-main);background:var(--white)}
        .otp-row input.error-otp{border-color:var(--error)!important;animation:shake .3s ease}

        @keyframes shake{0%,100%{transform:translateX(0)}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}

        .timer-row{font-size:.82rem;color:var(--text-light);margin-bottom:24px}
        .timer-row #countdown{font-weight:700;color:var(--green-main)}

        .btn-primary{width:100%;padding:13px;background:var(--green-dark);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.93rem;font-weight:700;cursor:pointer;transition:background .2s,box-shadow .2s;margin-bottom:12px}
        .btn-primary:hover{background:var(--green-mid);box-shadow:0 6px 20px rgba(26,61,31,.25)}
        .btn-primary:disabled{opacity:.6;cursor:not-allowed}

        .btn-ghost{background:none;border:none;font-family:inherit;font-size:.84rem;color:var(--green-main);font-weight:600;cursor:pointer;padding:6px}
        .btn-ghost:disabled{color:var(--text-light);cursor:not-allowed}
        .btn-ghost:not(:disabled):hover{text-decoration:underline}

        .alert{padding:10px 13px;border-radius:8px;font-size:.82rem;line-height:1.45;margin-bottom:16px}
        .alert.error{background:#fde8e8;border:1px solid #f5c6c6;color:#b71c1c}
        .alert.success{background:#e8f5e9;border:1px solid #c8e6c9;color:#1b5e20}

        .back-link{font-size:.8rem;color:var(--text-light);margin-top:12px}
        .back-link a{color:var(--green-main);font-weight:600;text-decoration:none}
        .back-link a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 3c1.5 0 3 .5 4 1.5-1 .5-2.5 1-4 1s-3-.5-4-1c1-1 2.5-1.5 4-1.5zm-6 5.5C7.5 9 9.5 8.5 12 8.5s4.5.5 6 1C17 12 14.8 13.5 12 13.5S7 12 6 10.5zm6 8.5c-2.5 0-5-1-6.5-2.5 1.5-1 4-1.5 6.5-1.5s5 .5 6.5 1.5C17 17 14.5 18.5 12 18.5z"/></svg>
        </div>
        <span class="logo-name">Bank Sampah Digital</span>
    </div>

    <div class="envelope">
        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg>
    </div>

    <h2>Verifikasi Email</h2>
    <p class="subtitle">
        Kami mengirim kode 6 digit ke<br>
        <strong>{{ $email }}</strong><br>
        Periksa inbox atau folder spam Anda.
    </p>

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}" id="otp-form">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="otp" id="otp-hidden">

        <div class="otp-row" id="otp-boxes">
            <input type="number" maxlength="1" data-idx="0" inputmode="numeric" autocomplete="one-time-code">
            <input type="number" maxlength="1" data-idx="1" inputmode="numeric">
            <input type="number" maxlength="1" data-idx="2" inputmode="numeric">
            <input type="number" maxlength="1" data-idx="3" inputmode="numeric">
            <input type="number" maxlength="1" data-idx="4" inputmode="numeric">
            <input type="number" maxlength="1" data-idx="5" inputmode="numeric">
        </div>

        <div class="timer-row">
            Kode berlaku selama <span id="countdown">03:00</span>
        </div>

        <button type="submit" class="btn-primary" id="verify-btn" disabled>Verifikasi Sekarang</button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" id="resend-form">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="btn-ghost" id="resend-btn" disabled>Kirim ulang kode OTP</button>
    </form>

    <div class="back-link">
    Email salah? <a href="{{ route('password.request') }}">Ganti email</a>
</div>
</div>

<script>
    const inputs = document.querySelectorAll('#otp-boxes input');
    const verifyBtn = document.getElementById('verify-btn');

    inputs.forEach((inp, i) => {
        inp.addEventListener('input', e => {
            const val = e.target.value.replace(/\D/g,'').slice(-1);
            e.target.value = val;
            if(val && i < 5) inputs[i+1].focus();
            inp.classList.toggle('filled', !!val);
            checkComplete();
        });
        inp.addEventListener('keydown', e => {
            if(e.key === 'Backspace' && !inp.value && i > 0) {
                inputs[i-1].value = '';
                inputs[i-1].classList.remove('filled');
                inputs[i-1].focus();
                checkComplete();
            }
        });
        inp.addEventListener('paste', e => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'').slice(0,6);
            text.split('').forEach((ch, j) => {
                if(inputs[j]) { inputs[j].value = ch; inputs[j].classList.add('filled'); }
            });
            if(inputs[Math.min(text.length, 5)]) inputs[Math.min(text.length, 5)].focus();
            checkComplete();
        });
    });

    function checkComplete() {
        const code = [...inputs].map(i => i.value).join('');
        document.getElementById('otp-hidden').value = code;
        verifyBtn.disabled = code.length < 6;
    }

    let total = 3 * 60;
    const display = document.getElementById('countdown');
    const resendBtn = document.getElementById('resend-btn');

    const timer = setInterval(() => {
        total--;
        const m = String(Math.floor(total/60)).padStart(2,'0');
        const s = String(total%60).padStart(2,'0');
        display.textContent = `${m}:${s}`;
        if(total <= 0) {
            clearInterval(timer);
            display.textContent = 'Kedaluwarsa';
            display.style.color = '#d32f2f';
            verifyBtn.disabled = true;
            resendBtn.disabled = false;
        }
    }, 1000);

    setTimeout(() => { resendBtn.disabled = false; }, 60000);

    document.getElementById('otp-form').addEventListener('submit', function() {
        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Memverifikasi...';
    });
</script>
</body>
</html>