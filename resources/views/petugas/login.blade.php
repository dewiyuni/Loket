
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Petugas - Puskesmas Sidorejo</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            animation: slideUp 0.5s ease;
        }

        .login-card {
            width: 100%;
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 32px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #00875a;
            color: #ffffff;
            font-size: 30px;
            border-radius: 18px;
            margin-bottom: 18px;
            box-shadow: 0 8px 16px rgba(0, 135, 90, 0.2);
        }

        .login-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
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
            left: 15px;
            color: #94a3b8;
            font-size: 18px;
            transition: color 0.2s;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #00875a;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 135, 90, 0.1);
        }

        .input-group:focus-within i {
            color: #00875a;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            background: #00875a;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 8px 20px rgba(0, 135, 90, 0.2);
        }

        .btn-login:hover {
            background: #006644;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 135, 90, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
        }

        .login-footer a {
            color: #00875a;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .login-footer a:hover {
            color: #006644;
            text-decoration: underline;
        }

        .alert-danger {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            margin-bottom: 20px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #b91c1c;
            font-size: 13px;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
                border-radius: 20px;
            }

            .login-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-header">
                <div class="logo-icon">✚</div>
                <h2>Login Petugas</h2>
                <p>Masuk untuk mengelola antrean Puskesmas Sidorejo</p>
            </div>

            <!-- Pesan error login -->
            @if ($errors->any())
                <div class="alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('petugas.login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">
                        Email Petugas
                    </label>

                    <div class="input-group">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email petugas"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                        <i class="bi bi-person"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        Password
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="login-footer">
                <a href="{{ url('/') }}">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Beranda Pasien
                </a>
            </div>

        </div>
    </div>

</body>
</html>
