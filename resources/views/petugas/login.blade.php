<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Petugas - Puskesmas Sejahtera</title>
    
    <!-- Font & Ikon -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #f8fafc;
    <title>Login Petugas - Puskesmas Sidorejo</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            animation: slideUp 0.5s ease;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header .logo-icon {
            background-color: #00875a;
            color: white;
            font-size: 1.8rem;
            width: 56px;
            height: 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            margin-bottom: 16px;
            box-shadow: 0 8px 16px rgba(0, 135, 90, 0.2);
        }

        .login-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #0f172a;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #64748b;
            font-size: 0.9rem;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 1.1rem;
            transition: color 0.2s;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #1e293b;
            font-family: inherit;
            transition: all 0.2s ease;
            background-color: #f8fafc;
        }

        .form-control:focus {
            outline: none;
            border-color: #00875a;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 135, 90, 0.1);
        }

        .form-control:focus + i {
            color: #00875a;
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
            transition: all 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00875a;
            box-shadow: 0 0 0 3px rgba(0, 135, 90, 0.1);
        }

        .btn-login {
            width: 100%;
            background-color: #00875a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
            box-shadow: 0 8px 20px rgba(0, 135, 90, 0.2);
        }

        .btn-login:hover {
            background-color: #006644;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 135, 90, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.85rem;
            color: #64748b;
        }

        .login-footer a {
            color: #00875a;
            text-decoration: none;
            font-weight: 700;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .alert-danger {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
            padding: 12px;
            background: #00875a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background: #006644;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .back-link a:hover {
            color: #00875a;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-header">
            <div class="logo-icon">✚</div>
            <h2>Login Petugas</h2>
            <p>Masuk untuk mengelola antrean puskesmas</p>
        </div>

        <!-- Menampilkan pesan error jika login gagal -->
        @if ($errors->any())
            <div class="alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('petugas.login.process') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Email / Username Petugas</label>
                <div class="input-group">
                    <input type="text" name="email" class="form-control" placeholder="Masukkan email atau username" required autofocus>
                    <i class="bi bi-person"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    <i class="bi bi-lock"></i>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Masuk <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="login-footer">
            <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i> Kembali ke Beranda Pasien</a>
        </div>

    </div>
</div>
    <div class="login-card">
        <div class="login-header">
            <h2>Login Petugas</h2>
            <p>Sistem Informasi Antrean Puskesmas Sidorejo</p>
        </div>

        <!-- Ubah action sesuai dengan route proses login kamu -->
        <form action="{{ route('petugas.login.submit') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="username">Username / NIP</label>
                <input type="text" id="username" name="username" required placeholder="Masukkan username atau NIP">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="back-link">
            <a href="{{ url('/') }}">&larr; Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>