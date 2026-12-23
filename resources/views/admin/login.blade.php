<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Portfolio CMS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(147, 51, 234, 0.25), transparent 45%),
                        radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.18), transparent 45%),
                        #0a0e27;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(15, 23, 42, 0.88);
            border: 1px solid rgba(147, 51, 234, 0.35);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }
        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #c084fc;
            background: rgba(147, 51, 234, 0.16);
            border: 1px solid rgba(147, 51, 234, 0.35);
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        h1 { font-size: 24px; margin-bottom: 6px; }
        p.subtitle { font-size: 14px; color: #94a3b8; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(2, 6, 23, 0.75);
            color: #fff;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.2);
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: #94a3b8;
        }
        .remember-row label { display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer; }
        .btn-submit {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, #9333ea, #7c3aed, #06b6d4);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .alert {
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
        }
        .footer-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            font-size: 13px;
        }
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
        }
        .footer-links a:hover { color: #e2e8f0; }
        .footer-links a.reg-link { color: #c084fc; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <span class="badge">PORTFOLIO ACCESS</span>
        <h1>Masuk ke Panel</h1>
        <p class="subtitle">Kelola profil, proyek, pengalaman, skill, dan akun.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember"> Ingat sesi ini
                </label>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="footer-links">
            <a href="{{ route('portfolio.index') }}">← Kembali ke Beranda</a>
            <a href="{{ route('admin.register') }}" class="reg-link">Buat Akun Baru →</a>
        </div>
    </div>
</body>
</html>