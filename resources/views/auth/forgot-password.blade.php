<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - PESANTRENMQ</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #f6f8fb;
            color: #111827;

            font-family: Arial, sans-serif;
        }

        .forgot-card {
            width: 100%;
            max-width: 420px;

            padding: 34px;

            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 22px;

            box-shadow:
                0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .forgot-brand {
            margin-bottom: 24px;
            text-align: center;
        }

        .logo-circle {
            width: 64px;
            height: 64px;

            margin-bottom: 14px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 18px;
        }

        .logo-circle img {
            width: 48px;
            height: 48px;

            display: block;
            object-fit: contain;
        }

        .forgot-brand h1 {
            margin: 0;

            color: #1F6F5F;

            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .forgot-description {
            margin: 9px 0 0;

            color: #64748b;

            font-size: 13px;
            line-height: 1.55;
        }

        .alert-success,
        .alert-error {
            margin-bottom: 18px;
            padding: 12px 14px;

            border-radius: 12px;

            font-size: 13px;
            line-height: 1.5;
        }

        .alert-success {
            color: #166534;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .alert-success strong,
        .alert-error strong {
            display: block;
            margin-bottom: 3px;

            font-size: 13px;
            font-weight: 800;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;

            margin-bottom: 7px;

            color: #374151;

            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 46px;

            padding: 0 14px;

            background: #ffffff;
            color: #111827;

            border: 1px solid #d1d5db;
            border-radius: 13px;

            font-size: 14px;

            transition: 0.18s ease;
        }

        input::placeholder {
            color: #9ca3af;
        }

        input:focus {
            outline: none;

            border-color: #2FA084;

            box-shadow:
                0 0 0 4px rgba(47, 160, 132, 0.12);
        }

        .btn-submit {
            width: 100%;
            height: 46px;

            margin-top: 4px;

            background: #1F6F5F;
            color: #ffffff;

            border: none;
            border-radius: 13px;

            font-size: 14px;
            font-weight: 700;

            cursor: pointer;

            transition: 0.18s ease;
        }

        .btn-submit:hover {
            background: #18594d;

            transform: translateY(-1px);

            box-shadow:
                0 10px 22px rgba(31, 111, 95, 0.18);
        }

        .back-login {
            margin-top: 20px;
            text-align: center;
        }

        .back-login a {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            color: #1F6F5F;

            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-login a:hover {
            text-decoration: underline;
        }

        .forgot-footer {
            margin-top: 24px;

            color: #9ca3af;

            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 18px;
            }

            .forgot-card {
                padding: 28px 22px;
                border-radius: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="forgot-card">
        <div class="forgot-brand">
            <div class="logo-circle">
                <img
                    src="{{ asset('images/logo-pesantren.png') }}"
                    alt="Logo Pesantren">
            </div>

            <h1>Lupa Password</h1>

            <p class="forgot-description">
                Masukkan email akun yang terdaftar.
                Tautan untuk membuat password baru akan
                dikirim ke email tersebut.
            </p>
        </div>

        @if (session('status'))
        <div class="alert-success">
            <strong>Permintaan diterima</strong>

            {{ session('status') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert-error">
            <strong>Permintaan belum berhasil</strong>

            {{ $errors->first() }}
        </div>
        @endif

        <form
            action="{{ route('password.email') }}"
            method="POST">

            @csrf

            <div class="form-group">
                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email terdaftar"
                    autocomplete="email"
                    required
                    autofocus>
            </div>

            <button
                type="submit"
                class="btn-submit">

                Kirim Tautan Reset Password
            </button>
        </form>

        <div class="back-login">
            <a href="{{ route('login') }}">
                <i class="bi bi-arrow-left"></i>

                Kembali ke halaman login
            </a>
        </div>

        <div class="forgot-footer">
            PESANTRENMQ &copy; {{ date('Y') }}
        </div>
    </div>
</body>

</html>