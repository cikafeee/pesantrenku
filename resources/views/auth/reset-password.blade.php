<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Password Baru - PESANTRENMQ</title>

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

        .reset-card {
            width: 100%;
            max-width: 440px;

            padding: 34px;

            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 22px;

            box-shadow:
                0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .reset-brand {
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

        .reset-brand h1 {
            margin: 0;

            color: #1F6F5F;

            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .reset-description {
            margin: 9px 0 0;

            color: #64748b;

            font-size: 13px;
            line-height: 1.55;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 12px 14px;

            color: #991b1b;
            background: #fef2f2;

            border: 1px solid #fecaca;
            border-left: 5px solid #ef4444;
            border-radius: 12px;

            font-size: 13px;
            line-height: 1.5;
        }

        .alert-error strong {
            display: block;

            margin-bottom: 4px;

            font-size: 13px;
            font-weight: 800;
        }

        .alert-error ul {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .alert-error li {
            margin-bottom: 3px;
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

        input[readonly] {
            background: #f8fafc;
            color: #475569;
            cursor: not-allowed;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 46px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 9px;

            width: 34px;
            height: 34px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            transform: translateY(-50%);

            background: transparent;
            color: #64748b;

            border: none;

            font-size: 17px;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #1F6F5F;
        }

        .form-help {
            display: block;

            margin-top: 6px;

            color: #64748b;

            font-size: 11px;
            line-height: 1.4;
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

        .reset-footer {
            margin-top: 24px;

            color: #9ca3af;

            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 18px;
            }

            .reset-card {
                padding: 28px 22px;
                border-radius: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="reset-card">
        <div class="reset-brand">
            <div class="logo-circle">
                <img
                    src="{{ asset('images/logo-pesantren.png') }}"
                    alt="Logo Pesantren">
            </div>

            <h1>Buat Password Baru</h1>

            <p class="reset-description">
                Masukkan password baru untuk akun Anda.
                Pastikan password mudah diingat tetapi
                tidak mudah ditebak orang lain.
            </p>
        </div>

        @if ($errors->any())
        <div
            class="alert-error"
            role="alert">

            <strong>
                Password belum dapat diperbarui
            </strong>

            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form
            action="{{ route('password.update') }}"
            method="POST">

            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $token }}">

            <div class="form-group">
                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $email) }}"
                    placeholder="Masukkan email akun"
                    autocomplete="email"
                    readonly
                    required>
            </div>

            <div class="form-group">
                <label for="password">
                    Password Baru
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        minlength="8"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password"
                        aria-label="Tampilkan password">

                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <small class="form-help">
                    Gunakan minimal 8 karakter.
                </small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        minlength="8"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password">

                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button
                type="submit"
                class="btn-submit">

                Simpan Password Baru
            </button>
        </form>

        <div class="back-login">
            <a href="{{ route('login') }}">
                <i class="bi bi-arrow-left"></i>

                Kembali ke halaman login
            </a>
        </div>

        <div class="reset-footer">
            PESANTRENMQ &copy; {{ date('Y') }}
        </div>
    </div>

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {
                document
                    .querySelectorAll('.password-toggle')
                    .forEach(function(button) {
                        button.addEventListener(
                            'click',
                            function() {
                                const targetId =
                                    this.dataset.target;

                                const input =
                                    document.getElementById(
                                        targetId
                                    );

                                const icon =
                                    this.querySelector('i');

                                if (!input || !icon) {
                                    return;
                                }

                                if (
                                    input.type ===
                                    'password'
                                ) {
                                    input.type = 'text';

                                    icon.classList.remove(
                                        'bi-eye'
                                    );

                                    icon.classList.add(
                                        'bi-eye-slash'
                                    );
                                } else {
                                    input.type = 'password';

                                    icon.classList.remove(
                                        'bi-eye-slash'
                                    );

                                    icon.classList.add(
                                        'bi-eye'
                                    );
                                }
                            }
                        );
                    });
            }
        );
    </script>
</body>

</html>