<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMBA Dinas Ketahanan Pangan & Peternakan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --hijau-tua: #1a4d2e;
            --hijau-muda: #2d7a4f;
            --hijau-aksen: #4caf80;
            --emas: #c9a227;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--hijau-tua) 0%, #0f3320 50%, #1a2f1e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(76,175,128,.15) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(201,162,39,.1) 0%, transparent 50%);
            animation: drift 8s ease-in-out infinite alternate;
        }
        @keyframes drift {
            from { transform: translate(0,0) rotate(0deg); }
            to   { transform: translate(20px,10px) rotate(3deg); }
        }
        .login-container {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 10;
        }
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo-ring {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--emas), #e8b830);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 20px;
            box-shadow: 0 8px 24px rgba(201,162,39,.4);
        }
        .login-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .login-header p {
            font-size: 13px;
            color: rgba(255,255,255,.6);
            margin-top: 4px;
            line-height: 1.5;
        }
        .card-login {
            background: rgba(255,255,255,.97);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 24px 60px rgba(0,0,0,.35), 0 0 0 1px rgba(255,255,255,.1);
        }
        .card-login h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--hijau-tua);
            margin-bottom: 6px;
        }
        .card-login p.sub {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 28px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            padding: 10px 14px;
            transition: all .2s;
        }
        .form-control:focus {
            border-color: var(--hijau-aksen);
            box-shadow: 0 0 0 3px rgba(76,175,128,.15);
        }
        .input-group .form-control { border-radius: 10px 0 0 10px; }
        .input-group .btn-eye {
            border: 1.5px solid #e2e8f0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: #f8fafc;
            color: #64748b;
            padding: 0 14px;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--hijau-muda), var(--hijau-tua));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            margin-top: 8px;
            box-shadow: 0 4px 12px rgba(45,122,79,.35);
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(45,122,79,.45);
        }
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 10px;
            font-size: 13px;
            padding: 10px 14px;
        }
        .form-check-label { font-size: 13px; color: #475569; }
        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: rgba(255,255,255,.4);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo-ring">🌾</div>
            <h1>SIMBA</h1>
            <p>Sistem Informasi Manajemen Barang<br>Dinas Ketahanan Pangan & Peternakan</p>
        </div>

        <div class="card-login">
            <h2>Selamat Datang</h2>
            <p class="sub">Masuk ke akun administrator untuk melanjutkan</p>

            @if($errors->any())
                <div class="alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success mb-4" style="font-size:13px; border-radius:10px;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@disnakpan.go.id"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        <button type="button" class="btn-eye" onclick="togglePwd()">
                            <i class="bi bi-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat Saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>
        </div>

        <p class="footer-text">© {{ date('Y') }} Dinas Ketahanan Pangan & Peternakan. All rights reserved.</p>
    </div>

    <script>
    function togglePwd() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pwd.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
    </script>
</body>
</html>
