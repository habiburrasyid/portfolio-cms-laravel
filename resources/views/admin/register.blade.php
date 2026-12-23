<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - Portfolio CMS</title>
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
        .reg-card {
            width: 100%;
            max-width: 440px;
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
        p.subtitle { font-size: 14px; color: #94a3b8; margin-bottom: 22px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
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
            margin-top: 6px;
        }
        .alert-error {
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }
        .footer-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            font-size: 13px;
        }
        .footer-links a { color: #94a3b8; text-decoration: none; }
        .footer-links a:hover { color: #e2e8f0; }
    </style>
</head>
<body>
    <div class="reg-card">
        <span class="badge">NEW ACCOUNT</span>
        <h1>Buat Akun Baru</h1>
        <p class="subtitle">Daftarkan email &amp; password pilihanmu sendiri.</p>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.register.submit') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru (min. 6 karakter)</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            @if (env('ADMIN_REGISTER_KEY'))
                <div class="form-group">
                    <label for="invite_key">Kunci Pendaftaran</label>
                    <input type="password" id="invite_key" name="invite_key" required>
                </div>
            @endif

            <button type="submit" class="btn-submit">Daftar &amp; Masuk</button>
        </form>

        <div class="footer-links">
            <a href="{{ route('admin.login') }}">← Sudah punya akun? Login</a>
            <a href="{{ route('portfolio.index') }}">Beranda</a>
        </div>
    </div>
</body>
</html>