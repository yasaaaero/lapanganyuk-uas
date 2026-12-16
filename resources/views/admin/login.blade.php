<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Lapanganyuk</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        :root {
            --deep-blue: #143D60;
            --teal-blue: #27667B;
            --soft-green: #A0C878;
            --light-lime: #DDEB9D;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #DDEB9D, #A0C878, #27667B);
            padding: 25px;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            filter: blur(2px);
        }

        body::before {
            width: 350px;
            height: 350px;
            top: -100px;
            left: -100px;
        }

        body::after {
            width: 450px;
            height: 450px;
            bottom: -180px;
            right: -120px;
        }

        .brand {
            position: absolute;
            top: 30px;
            left: 45px;
            color: var(--deep-blue);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1px;
            z-index: 2;
            text-decoration: none;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 390px;
            padding: 38px 32px;
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 25px;
            background: rgba(255, 255, 255, .30);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 15px 40px rgba(20, 61, 96, .15);
        }

        .login-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, .65);
            color: var(--deep-blue);
            font-size: 25px;
        }

        .login-title {
            color: var(--deep-blue);
            font-size: 23px;
            font-weight: 700;
            text-align: center;
        }

        .login-description {
            color: var(--teal-blue);
            font-size: 13px;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .form-label {
            color: var(--deep-blue);
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            height: 46px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 11px;
            background: rgba(255, 255, 255, .65);
            color: var(--deep-blue);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, .85);
            border-color: var(--teal-blue);
            box-shadow: 0 0 0 3px rgba(39, 102, 123, .12);
        }

        .btn-login {
            width: 100%;
            height: 46px;
            margin-top: 10px;
            border: none;
            border-radius: 11px;
            background: var(--deep-blue);
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .btn-login:hover {
            background: var(--teal-blue);
            color: white;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            margin-top: 22px;
            color: var(--deep-blue);
            font-size: 13px;
            text-align: center;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--teal-blue);
        }

        .login-footer {
            margin-top: 25px;
            color: var(--teal-blue);
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .brand {
                top: 20px;
                left: 25px;
            }

            .login-card {
                padding: 32px 24px;
            }
        }

        .login-title {
            color: #143D60;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .login-subtitle {
        display: table;
        margin: 0 auto 12px;
        color: #27667B;
        background: rgba(221, 235, 157, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 30px;
        padding: 9px 22px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-align: center;
    }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-icon">↪</div>

    <h1 class="login-title">LAPANGANYUK</h1>
    <p class="login-subtitle">ADMINISTRATOR PANEL</p>

    <p class="login-description">
        Masuk menggunakan akun administrator untuk
        mengelola data Lapanganyuk.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                required
            >
            @error('username')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login">
            Sign In
        </button>
    </form>

    <a href="{{ route('home') }}" class="back-link">
        ← Kembali ke halaman utama
    </a>

    <div class="login-footer">
        © 2026 Lapanganyuk. Admin Portal.
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>