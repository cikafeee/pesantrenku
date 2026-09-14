<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <meta charset="UTF-8">
    <title>Login - PESANTRENMQ</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f6f8fb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111827;
            padding: 24px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            padding: 34px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo-circle {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #f0fdfa;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            border: 1px solid #ccfbf1;
            overflow: hidden;
        }

        .logo-circle img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            display: block;
        }

        .login-brand h1 {
            margin: 0;
            font-size: 18px;
            color: #1F6F5F;
            font-weight: 700;
            letter-spacing: -0.2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .login-brand p {
            margin: 8px 0 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 11px 13px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-left: 5px solid #22c55e;
            padding: 11px 13px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-success strong {
            display: block;
            margin-bottom: 3px;
            font-weight: 800;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            color: #374151;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #d1d5db;
            border-radius: 13px;
            font-size: 14px;
            background: #ffffff;
            color: #111827;
            transition: 0.18s ease;
        }

        input::placeholder {
            color: #9ca3af;
        }

        input:focus {
            outline: none;
            border-color: #2FA084;
            box-shadow: 0 0 0 4px rgba(47, 160, 132, 0.12);
        }

        .btn-login {
            width: 100%;
            height: 46px;
            border: none;
            background: #1F6F5F;
            color: #ffffff;
            border-radius: 13px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.18s ease;
        }

        .btn-login:hover {
            background: #18594d;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(31, 111, 95, 0.18);
        }

        .login-footer {
            margin-top: 24px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            body {
                padding: 18px;
            }

            .login-card {
                padding: 28px 22px;
                border-radius: 18px;
            }

            .login-brand h1 {
                font-size: 21px;
            }
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 44px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .password-toggle:hover {
            color: #1F6F5F;
        }

        .forgot-password-row {
            margin-top: -5px;
            margin-bottom: 15px;
            text-align: right;
        }

        .forgot-password-row a {
            color: #1F6F5F;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-password-row a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-brand">
            <div class="logo-circle">
                <img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pesantren">
            </div>

            <h1>PESANTREN TAHFIZH MQ</h1>
        </div>

        @if (session('status'))
        <div
            class="alert-success"
            role="alert">

            <strong>Berhasil</strong>

            {{ session('status') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required>
            </div>

            <div class="form-group">
                <label>Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="passwordInput"
                        placeholder="Masukkan password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="forgot-password-row">
                <a href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

        <div class="login-footer">
            PESANTRENMQ &copy; {{ date('Y') }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('passwordInput');
            const togglePassword = document.getElementById('togglePassword');

            if (passwordInput && togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const icon = togglePassword.querySelector('i');

                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            }
        });
    </script>
</body>

</html>