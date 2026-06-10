<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Bank Sampah Digital</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        :root{
            --green-dark:#1a3d1f;
            --green-mid:#2d6a35;
            --green-main:#3a8043;
            --green-light:#4caf50;
            --green-accent:#6fcf7a;

            --cream:#f5f5f0;
            --white:#ffffff;

            --text-dark:#1a1a1a;
            --text-mid:#4a4a4a;
            --text-light:#8a8a8a;

            --border:#e0e0d8;

            --shadow:0 10px 30px rgba(26,61,31,.12);
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--cream);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .card{
            width:100%;
            max-width:460px;
            background:var(--white);
            border-radius:24px;
            padding:42px;
            box-shadow:var(--shadow);
            border:1px solid var(--border);
        }

        .logo{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:30px;
        }

        .logo-icon{
            width:42px;
            height:42px;
            border-radius:12px;
            background:linear-gradient(
                135deg,
                var(--green-dark),
                var(--green-main)
            );

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .logo-icon svg{
            width:22px;
            height:22px;
            fill:white;
        }

        .logo-text{
            font-size:15px;
            font-weight:800;
            color:var(--text-dark);
        }

        .icon-wrap{
            width:80px;
            height:80px;
            border-radius:50%;
            background:#e8f5e9;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0 auto 24px;
        }

        .icon-wrap svg{
            width:38px;
            height:38px;
            stroke:var(--green-main);
            fill:none;
            stroke-width:1.8;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .title{
            text-align:center;
            font-size:30px;
            font-weight:800;
            color:var(--green-dark);
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            color:var(--text-light);
            font-size:14px;
            line-height:1.7;
            margin-bottom:30px;
        }

        .form-group{
            margin-bottom:22px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-size:12px;
            font-weight:700;
            letter-spacing:.08em;
            color:var(--text-mid);
            text-transform:uppercase;
        }

        .input-wrap{
            position:relative;
        }

        .input-wrap svg{
            position:absolute;
            left:14px;
            top:50%;
            transform:translateY(-50%);
            width:18px;
            height:18px;
            stroke:#8a8a8a;
            fill:none;
            stroke-width:1.8;
        }

        input{
            width:100%;
            padding:15px 15px 15px 46px;
            border:1.5px solid var(--border);
            border-radius:12px;
            font-size:14px;
            background:#fafaf8;
            outline:none;
            transition:.2s;
        }

        input:focus{
            border-color:var(--green-light);
            background:white;
            box-shadow:0 0 0 4px rgba(76,175,80,.12);
        }

        .btn{
            width:100%;
            padding:15px;
            border:none;
            border-radius:12px;
            background:var(--green-dark);
            color:white;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
        }

        .btn:hover{
            background:var(--green-mid);
            box-shadow:0 8px 20px rgba(26,61,31,.2);
        }

        .alert{
            padding:14px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:14px;
            line-height:1.5;
        }

        .success{
            background:#e8f5e9;
            border:1px solid #c8e6c9;
            color:#1b5e20;
        }

        .back{
            margin-top:24px;
            text-align:center;
            font-size:14px;
        }

        .back a{
            color:var(--green-main);
            text-decoration:none;
            font-weight:700;
        }

        .back a:hover{
            text-decoration:underline;
        }

        @media(max-width:500px){

            .card{
                padding:28px 22px;
            }

            .title{
                font-size:26px;
            }
        }
    </style>
</head>
<body>

<div class="card">

    <div class="logo">

        <div class="logo-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z"/>
            </svg>
        </div>

        <div class="logo-text">
            Bank Sampah Digital
        </div>

    </div>

    <div class="icon-wrap">

        <svg viewBox="0 0 24 24">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="m2 7 10 7 10-7"/>
        </svg>

    </div>

    <div class="title">
        Lupa Password
    </div>

    <div class="subtitle">
        Masukkan email terdaftar Anda.
        Kami akan mengirimkan kode OTP
        untuk verifikasi akun.
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert" style="background:#fde8e8;border:1px solid #f5c6c6;color:#b71c1c;padding:14px;border-radius:10px;margin-bottom:20px;font-size:14px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#fde8e8;border:1px solid #f5c6c6;color:#b71c1c;padding:14px;border-radius:10px;margin-bottom:20px;font-size:14px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(isset($reset))

<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <div class="form-group">

        <label>Password Baru</label>

        <div class="input-wrap">

            <input
                type="password"
                id="new-password"
                name="password"
                placeholder="Minimal 8 karakter"
                oninput="validateResetPassword(this)"
                required
            >

        </div>
        <div id="pw-hint" style="font-size:12px;color:#8a8a8a;margin-top:5px;">Password minimal 8 karakter dengan kapital, angka, dan spesial karakter</div>

    </div>

    <div class="form-group">

        <label>Konfirmasi Password Baru</label>

        <div class="input-wrap">

            <input
                type="password"
                id="confirm-password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                oninput="validateConfirmPassword(this)"
                required
            >

        </div>

    </div>

    <button type="submit" class="btn">
        Simpan Password Baru
    </button>

</form>

@else

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="form-group">

        <label>Email</label>

        <div class="input-wrap">

            <svg viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m2 7 10 7 10-7"/>
            </svg>

            <input
                type="email"
                name="email"
                placeholder="nama@email.com"
                required
            >

        </div>

    </div>

    <button type="submit" class="btn">
        Kirim Kode OTP
    </button>

</form>

@endif

    <div class="back">
        <a href="{{ route('login') }}">
            ← Kembali ke Login
        </a>
    </div>

</div>

<script>
    function validateResetPassword(input) {
        const hint = document.getElementById('pw-hint');
        const val = input.value;
        const len = val.length;

        // Remove existing alert
        const existing = document.getElementById('pw-alert');
        if (existing) existing.remove();

        if (len === 0) {
            hint.textContent = 'Password minimal 8 karakter dengan kapital, angka, dan spesial karakter';
            hint.style.color = '#8a8a8a';
            input.setCustomValidity('Password wajib diisi.');
            return;
        }

        const hasUpper = /[A-Z]/.test(val);
        const hasNumber = /[0-9]/.test(val);
        const hasSpecial = /[\W_]/.test(val);

        let missing = [];
        if (len < 8) missing.push('min. 8 karakter (' + len + '/8+)');
        if (!hasUpper) missing.push('huruf kapital');
        if (!hasNumber) missing.push('angka');
        if (!hasSpecial) missing.push('spesial karakter');

        if (missing.length > 0) {
            hint.textContent = 'Kurang: ' + missing.join(', ');
            hint.style.color = '#d32f2f';
            input.setCustomValidity('Password harus memiliki minimal 8 karakter, huruf kapital, angka, dan spesial karakter.');
        } else {
            hint.textContent = 'Password valid ✓ (' + len + ' karakter)';
            hint.style.color = '#43a047';
            input.setCustomValidity('');
        }

        // Re-validate confirm password if it has value
        const confirmInput = document.getElementById('confirm-password');
        if (confirmInput && confirmInput.value) {
            validateConfirmPassword(confirmInput);
        }
    }

    function validateConfirmPassword(input) {
        const pwInput = document.getElementById('new-password');
        if (input.value !== pwInput.value) {
            input.setCustomValidity('Konfirmasi password tidak cocok.');
        } else {
            input.setCustomValidity('');
        }
    }
</script>

</body>
</html>