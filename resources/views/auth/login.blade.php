<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk • {{ config('app.name', 'BengTix') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background-color: #080c13;
            background-image:
                radial-gradient(ellipse at 50% 0%, rgba(35, 83, 106, .28), transparent 42%),
                linear-gradient(rgba(145, 174, 193, .035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(145, 174, 193, .035) 1px, transparent 1px);
            background-size: auto, 36px 36px, 36px 36px;
            color: #edf3f7;
            font-family: Figtree, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .login-page {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        .login-card {
            position: relative;
            width: 100%;
            max-width: 410px;
            padding: 38px;
            overflow: hidden;
            border: 1px solid #263341;
            border-radius: 16px;
            background: rgba(15, 22, 32, .96);
            box-shadow: 0 24px 80px rgba(0, 0, 0, .35);
        }

        .login-card::before {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #66e4dc, transparent);
            content: "";
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
            text-decoration: none;
        }

        .brand img {
            width: 42px;
            height: 42px;
            padding: 3px;
            border-radius: 10px;
            background: #fff;
            object-fit: contain;
        }

        .brand-name { color: #f2f6f9; font-size: 17px; font-weight: 700; letter-spacing: -.04em; }

        .back-link {
            display: inline-block;
            margin-bottom: 23px;
            color: #91a0ad;
            font-size: 12px;
            text-decoration: none;
        }

        .back-link:hover,
        .text-link:hover { color: #79eee4; }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 12px;
            color: #79cfc9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .signal-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #66e4dc;
            box-shadow: 0 0 10px rgba(102, 228, 220, .8);
        }

        h1 {
            margin: 0;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.045em;
            color: #f2f6f9;
        }

        .intro {
            margin: 8px 0 28px;
            color: #9aa8b4;
            font-size: 13px;
            line-height: 1.6;
        }

        .status-message {
            margin-bottom: 18px;
            padding: 11px 12px;
            border: 1px solid #285445;
            border-radius: 8px;
            background: #10251f;
            color: #a4e9be;
            font-size: 12px;
        }

        .login-form { display: grid; gap: 18px; }

        .field-label {
            display: block;
            margin-bottom: 7px;
            color: #c4cdd4;
            font-size: 12px;
            font-weight: 600;
        }

        .field-input {
            display: block;
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border: 1px solid #2a3745;
            border-radius: 8px;
            outline: none;
            background: #0b111a;
            color: #edf3f7;
            font: inherit;
            font-size: 13px;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }

        .field-input:focus {
            border-color: #66e4dc;
            background: #0d151f;
            box-shadow: 0 0 0 3px rgba(102, 228, 220, .1);
        }

        .field-input::placeholder { color: #64727f; }

        .password-wrap { position: relative; }

        .password-wrap .field-input { padding-right: 44px; }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 11px;
            display: grid;
            width: 22px;
            height: 22px;
            padding: 0;
            transform: translateY(-50%);
            place-items: center;
            border: 0;
            background: transparent;
            color: #91a0ad;
            cursor: pointer;
        }

        .password-toggle svg { width: 18px; height: 18px; }
        .password-toggle:hover { color: #79eee4; }

        .field-error {
            margin: 6px 0 0;
            color: #ff8e9b;
            font-size: 11px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: -1px;
        }

        .remember-option {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #a9b5bf;
            font-size: 12px;
        }

        .remember-option input { margin: 0; accent-color: #66e4dc; }

        .text-link {
            color: #79dcd5;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .submit-button {
            width: 100%;
            height: 45px;
            margin-top: 2px;
            border: 0;
            border-radius: 8px;
            background: #66e4dc;
            color: #071216;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s, box-shadow .15s, transform .15s;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            background: #8af2e9;
            box-shadow: 0 8px 22px rgba(102, 228, 220, .18);
        }

        .submit-button:focus-visible,
        .password-toggle:focus-visible,
        .text-link:focus-visible,
        .back-link:focus-visible,
        .brand:focus-visible {
            outline: 2px solid #8af2e9;
            outline-offset: 3px;
        }

        .register-prompt {
            margin: 23px 0 0;
            color: #9aa8b4;
            font-size: 12px;
            text-align: center;
        }

        .page-footer {
            margin-top: 22px;
            color: #667481;
            font-size: 11px;
            text-align: center;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        @media (max-width: 480px) {
            .login-page { padding: 20px 14px; }
            .login-card { padding: 29px 23px; }
            .brand { margin-bottom: 30px; }
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="">
                <span class="brand-name">BengTix</span>
            </a>

            <a href="{{ route('home') }}" class="back-link">← Kembali ke beranda</a>
            <p class="eyebrow"><span class="signal-dot"></span> Secure member access</p>
            <h1 id="login-title">Masuk ke akun</h1>
            <p class="intro">Masuk untuk mencari acara dan mengelola tiketmu.</p>

            @if (session('status'))
                <div role="status" class="status-message">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@email.com" required autofocus autocomplete="username"
                        class="field-input" @if ($errors->has('email')) aria-describedby="email-error" @endif>
                    @error('email')
                        <p id="email-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="field-label">Password</label>
                    <div class="password-wrap">
                        <input id="password" type="password" name="password" placeholder="Masukkan password"
                            required autocomplete="current-password" class="field-input"
                            @if ($errors->has('password')) aria-describedby="password-error" @endif>
                        <button type="button" id="togglePassword" class="password-toggle"
                            aria-label="Tampilkan password" aria-pressed="false">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12s3.5-6.25 9.75-6.25 9.75 6.25 9.75 6.25-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" />
                                <circle cx="12" cy="12" r="2.5" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-options">
                    <label for="remember_me" class="remember-option">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-link">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="submit-button">Masuk</button>
            </form>

            @if (Route::has('register'))
                <p class="register-prompt">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-link">Daftar</a>
                </p>
            @endif
        </section>

        <p class="page-footer">&copy; {{ date('Y') }} BengTix</p>
    </main>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const isVisible = input.type === 'password';

            input.type = isVisible ? 'text' : 'password';
            this.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
            this.setAttribute('aria-pressed', String(isVisible));
        });
    </script>
</body>
</html>
