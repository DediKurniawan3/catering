<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SajiNusa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5efe6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: white;
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(56, 37, 29, 0.12);
        }

        /* LEFT PANEL */
        .brand-panel {
            width: 48%;
            background: linear-gradient(145deg, #38251d, #70452f);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -100px;
            right: -120px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -80px;
            left: -100px;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 25px;
            font-weight: bold;
        }

        .brand-logo img { display:block; max-width:100%; }

        .brand-logo i {
            font-size: 35px;
            color: #e6b98a;
        }

        .brand-main {
            margin-top: 90px;
        }

        .brand-main h1 {
            font-size: 42px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .brand-main h1 span {
            color: #e6b98a;
        }

        .brand-main p {
            color: #e5d5ca;
            font-size: 15px;
            line-height: 1.8;
            max-width: 350px;
        }

        .food-decoration {
            margin-top: 35px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .food-item {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
        }

        .food-item i {
            color: #e6b98a;
            margin-right: 8px;
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            color: #cbb7a8;
            font-size: 13px;
        }

        /* RIGHT PANEL */
        .form-panel {
            width: 52%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px;
        }

        .form-content {
            width: 100%;
            max-width: 390px;
        }

        .welcome-icon {
            width: 60px;
            height: 60px;
            background: #f5efe6;
            color: #70452f;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .form-content h2 {
            font-size: 30px;
            color: #38251d;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #493329;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a38b7b;
            font-size: 17px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 45px;
            border: 1px solid #e5ddd6;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
            background: #fff;
        }

        .input-wrapper input:focus {
            border-color: #8b5e46;
            box-shadow: 0 0 0 3px rgba(139,94,70,0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }

        .password-toggle:hover {
            color: #70452f;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #70452f;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #8b5e46;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(112,69,47,0.2);
        }

        .login-button i {
            margin-right: 8px;
        }

        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            color: #888;
            font-size: 14px;
        }

        .register-text a {
            color: #70452f;
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0;
            color: #bbb;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #eee;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-container {
                min-height: auto;
                max-width: 480px;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                width: 100%;
                padding: 35px 25px;
            }

            .form-content h2 {
                font-size: 26px;
            }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>

<body>

<div class="login-container">

    <!-- BRAND PANEL -->
    <div class="brand-panel">

        <div class="brand-content">

            <div class="brand-logo"><img src="{{ asset('images/logo-light.svg') }}" alt="SajiNusa" style="width:min(100%,340px);height:auto;object-fit:contain;"></div>

            <div class="brand-main">
                <h1>
                    Sajikan<br>
                    <span>Kelezatan</span><br>
                    di Setiap Acara
                </h1>

                <p>
                    Solusi katering terpercaya untuk berbagai kebutuhan acara Anda.
                    Nikmati hidangan berkualitas dengan pelayanan terbaik.
                </p>

                <div class="food-decoration">
                    <div class="food-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Menu Berkualitas
                    </div>

                    <div class="food-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Pelayanan Terbaik
                    </div>

                    <div class="food-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Berbagai Acara
                    </div>
                </div>
            </div>

        </div>

        <div class="brand-footer">
            © {{ date('Y') }} SajiNusa. Setiap Momen, Sajian Istimewa.
        </div>

    </div>


    <!-- LOGIN FORM -->
    <div class="form-panel">

        <div class="form-content">

            <div class="welcome-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Silakan masuk ke akun Anda untuk melanjutkan.
            </p>

            @if(session('success'))
                <div class="success-message">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>

                    <div class="input-wrapper">
                        <i class="bi bi-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <div class="input-wrapper">
                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password Anda"
                            required
                        >

                        <i class="bi bi-eye password-toggle"
                           id="togglePassword"
                           onclick="togglePassword()"></i>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk ke Akun
                </button>

            </form>

            <div class="divider">
                atau
            </div>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('togglePassword');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>