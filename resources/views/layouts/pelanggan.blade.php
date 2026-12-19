
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Beranda') - SajiNusa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f6f2;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* NAVBAR */
        .navbar-catering {
            background: #3e2723;
            padding: 12px 0;
        }

        .logo-navbar img {
            width: 190px;
            height: 65px;
            object-fit: contain;
            display: block;
            filter: none;
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }

        .nav-link {
            color: #eee !important;
            transition: .3s;
        }

        .nav-link:hover {
            color: #d7a86e !important;
        }

        /* HERO */
        .hero-section {
            background:
                linear-gradient(
                    rgba(62,39,35,.75),
                    rgba(62,39,35,.75)
                ),
                url('https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1600&q=80');

            background-size: cover;
            background-position: center;
            color: white;
            padding: 90px 20px;
            border-radius: 0 0 25px 25px;
        }

        /* PACKAGE CARD */
        .package-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }

        .package-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .price {
            color: #8d5e42;
            font-weight: bold;
            font-size: 22px;
        }

        /* BUTTON */
        .btn-catering {
            background: #8d5e42;
            color: white;
            border: none;
        }

        .btn-catering:hover {
            background: #6d4530;
            color: white;
        }

        /* FOOTER */
        .footer {
            background: #3e2723;
            color: #f5efe6;
            padding: 35px 20px;
            margin-top: 60px;
            text-align: center;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .footer-logo {
            display: inline-block;
            margin-bottom: 5px;
        }

        .footer-logo img {
            width: 220px;
            height: 75px;
            object-fit: contain;
            display: block;
            filter: none;
        }

        .footer p {
            color: #f5efe6;
            margin: 0;
        }

        .footer .copyright {
            color: #d7c2ae;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .logo-navbar img {
            width: 190px;
            height: 65px;
            object-fit: contain;
            display: block;
            filter: none;
        }

            .footer-logo img {
                width: 190px;
                height: 65px;
            }

            .navbar-nav {
                padding-top: 15px;
                align-items: flex-start !important;
                gap: 8px;
            }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-catering">
        <div class="container">

            <a href="{{ route('home') }}" class="logo logo-navbar">
                <img src="{{ asset('images/logo-light.svg') }}"
                alt="Logo SajiNusa"
                >
            </a>

            <button class="navbar-toggler bg-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('pelanggan.paket.index') }}">
                            Katalog Paket
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('pelanggan.pesanan.index') }}">
                            Pesanan Saya
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <span class="text-white">
                            <i class="bi bi-person-circle"></i>
                            {{ auth()->user()?->name ?? 'Pelanggan' }}
                        </span>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    @yield('content')

    <!-- FOOTER -->
    <footer class="footer">

        <div class="container">
            <div class="footer-content">

                <a href="{{ route('home') }}" class="footer-logo">
                    <img src="{{ asset('images/logo-light.svg') }}"
                    alt="Logo SajiNusa"
                    >
                </a>

                <p>
                    Setiap Momen, Sajian Istimewa.
                </p>

                <div class="copyright">
                    © {{ date('Y') }} SajiNusa. Semua Hak Dilindungi.
                </div>

            </div>
        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
