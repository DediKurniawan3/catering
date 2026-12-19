
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SajiNusa | Setiap Momen, Sajian Istimewa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faf7f2;
            color: #3e2723;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: #fff;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #4e342e;
        }

        .logo i {
            color: #b87946;
            margin-right: 8px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            color: #5d4037;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-menu a:hover {
            color: #b87946;
        }

        .btn-login {
            padding: 11px 22px;
            background: #5d4037;
            color: white !important;
            border-radius: 8px;
        }

        /* HERO */
        .hero {
            min-height: 600px;
            padding: 80px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(45,29,22,.85), rgba(45,29,22,.25)),
                url('https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1600&q=85');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 650px;
            color: white;
        }

        .hero-label {
            display: inline-block;
            padding: 8px 15px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.3;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #e9b77d;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.8;
            color: #f1e8df;
            margin-bottom: 30px;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 14px 25px;
            background: #b87946;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-primary:hover {
            background: #98613a;
            transform: translateY(-2px);
        }

        .btn-outline {
            padding: 14px 25px;
            border: 1px solid white;
            color: white;
            border-radius: 8px;
            font-weight: 600;
        }

        /* KEUNGGULAN */
        .features {
            padding: 70px 8%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #f3e5d7;
            color: #a56c3e;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .feature-card p {
            font-size: 13px;
            color: #777;
            line-height: 1.8;
        }

        /* PAKET */
        .section {
            padding: 70px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title span {
            color: #b87946;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .section-title h2 {
            font-size: 35px;
            margin: 10px 0;
        }

        .section-title p {
            color: #777;
            font-size: 14px;
        }

        .packages {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .package-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
            transition: .3s;
        }

        .package-card:hover {
            transform: translateY(-7px);
        }

        .package-image {
            height: 230px;
            background-size: cover;
            background-position: center;
        }

        .package-body {
            padding: 25px;
        }

        .package-body h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .package-body p {
            font-size: 13px;
            color: #777;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .package-price {
            color: #b87946;
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .package-price small {
            font-size: 12px;
            color: #888;
            font-weight: 400;
        }

        .package-button {
            display: block;
            text-align: center;
            padding: 12px;
            border: 1px solid #b87946;
            color: #b87946;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: .3s;
        }

        .package-button:hover {
            background: #b87946;
            color: white;
        }

        /* CTA */
        .cta {
            margin: 30px 8% 80px;
            padding: 60px;
            border-radius: 20px;
            background: #5d4037;
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #e4d4c9;
            margin-bottom: 25px;
        }

        /* FOOTER */
        footer {
            background: #302019;
            color: white;
            padding: 40px 8%;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        footer p {
            font-size: 13px;
            color: #cbb8aa;
            margin-top: 10px;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .features,
            .packages {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 42px;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a:not(.btn-login) {
                display: none;
            }

            .hero {
                padding: 60px 6%;
                min-height: 500px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .features,
            .packages {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 50px 6%;
            }

            .section-title h2 {
                font-size: 27px;
            }

            .cta {
                margin: 20px 6% 50px;
                padding: 40px 20px;
            }

            .cta h2 {
                font-size: 25px;
            }
        }

        /* TESTIMONI PELANGGAN */
        .testimonial-empty {
            max-width: 650px;
            margin: 0 auto;
            padding: 55px 30px;
            text-align: center;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .testimonial-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #f3e6d9;
            color: #956747;
            font-size: 32px;
        }

        .testimonial-empty h3 {
            color: #3e2723;
            margin-bottom: 12px;
        }

        .testimonial-empty p {
            color: #777;
            line-height: 1.8;
            margin-bottom: 0;
        }

        /* FOOTER PROFESIONAL */
        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 50px;
            text-align: left;
        }

        .footer-column h4 {
            color: #fff;
            margin-bottom: 20px;
        }

        .footer-column p {
            color: #e0d2c8;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .footer-column a {
            display: block;
            color: #e0d2c8;
            text-decoration: none;
            margin-bottom: 12px;
            transition: 0.3s;
        }

        .footer-column a:hover {
            color: #d7a86e;
            padding-left: 5px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .footer-social a {
            font-size: 20px;
        }

        .footer-copyright {
            text-align: center;
            color: #e0d2c8;
        }

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        .logo-navbar img {
            width: 190px;
            height: 65px;
            object-fit: contain;
            display: block;
        }

        .footer-logo {
            display: inline-block;
            margin-bottom: 12px;
        }

        .footer-logo img {
            width: 220px;
            height: 75px;
            object-fit: contain;
            object-position: left center;
            display: block;
            
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="{{ route('home') }}" class="logo logo-navbar">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo SajiNusa">
        </a>

        <div class="nav-menu">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#keunggulan">Keunggulan</a>
            <a href="{{ route('home') }}#paket">Paket Katering</a>
            <a href="{{ route('home') }}#menu-favorit">Menu Favorit</a>
            <a href="{{ route('home') }}#cara-pesan">Cara Pesan</a>
            <a href="{{ route('home') }}#testimoni">Testimoni</a>

            @auth
                @if(auth()->user()->role === 'pelanggan')
                    <a href="{{ route('pelanggan.pesanan.index') }}">
                        Pesanan Saya
                    </a>
                @endif

                <a href="{{ route('logout') }}"
                class="btn-login"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="bi bi-person"></i> Login
                </a>
            @endauth
        </div>

    </nav>


    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">

            <div class="hero-label">
                <i class="bi bi-stars"></i>
                Sajian lezat untuk setiap momen
            </div>

            <h1>
                Sajian Lezat,<br>
                <span>Momen Istimewa</span>
            </h1>

            <p>
                Nikmati hidangan berkualitas yang disiapkan dengan bahan
                pilihan dan penuh cita rasa. Kami siap melengkapi berbagai
                acara spesial Anda dengan sajian terbaik.
            </p>

            <div class="hero-buttons">
                <a href="#paket" class="btn-primary">
                    Lihat Paket Katering
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a href="{{ route('login') }}" class="btn-outline">
                    Pesan Sekarang
                </a>
            </div>

        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="features" id="keunggulan">

        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-egg-fried"></i>
            </div>

            <h3>Bahan Berkualitas</h3>

            <p>
                Menggunakan bahan segar dan pilihan untuk menghasilkan
                makanan yang lezat dan berkualitas.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-heart"></i>
            </div>

            <h3>Dibuat dengan Sepenuh Hati</h3>

            <p>
                Setiap hidangan dipersiapkan dengan perhatian terhadap
                rasa, kebersihan, dan kualitas.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <h3>Untuk Berbagai Acara</h3>

            <p>
                Cocok untuk acara keluarga, ulang tahun, pernikahan,
                rapat, hingga berbagai acara lainnya.
            </p>
        </div>

    </section>

    <!-- PAKET -->
    <section class="section" id="paket">

        <div class="section-title">
            <span>PILIHAN KAMI</span>
            <h2>Paket Katering</h2>
            <p>Temukan pilihan paket yang cocok untuk acara Anda.</p>
        </div>

        
        <div class="packages">

            @forelse($pakets as $paket)

                <div class="package-card">

                    <div class="package-image"
                        style="background-image: url('{{ $paket->foto ? asset('storage/' . $paket->foto) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85' }}')">
                    </div>

                    <div class="package-body">

                        <h3>{{ $paket->nama_paket }}</h3>

                        <p>
                            {{ $paket->deskripsi ?: 'Paket katering berkualitas untuk berbagai acara spesial Anda.' }}
                        </p>

                        <div class="package-price">
                            Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}
                            <small>/ porsi</small>
                        </div>

                        <p style="font-size:12px; margin-bottom:15px;">
                            <i class="bi bi-people"></i>
                            Minimal {{ $paket->minimal_porsi }} porsi
                        </p>

                        <a href="{{ route('pelanggan.paket.show', $paket->id) }}"
                        class="package-button">
                            Lihat Detail Paket
                        </a>

                    </div>
                </div>

            @empty

                <div style="grid-column:1/-1; text-align:center; padding:40px;">
                    <i class="bi bi-basket fs-1 text-muted"></i>

                    <h3 style="margin-top:15px;">Belum Ada Paket Katering</h3>

                    <p class="text-muted">
                        Paket katering akan ditampilkan di sini setelah tersedia.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

    <!-- MENU FAVORIT -->
    <section class="section" id="menu-favorit">

        <div class="section-title">
            <span>HIDANGAN PILIHAN</span>
            <h2>Menu Favorit Kami</h2>
            <p>Berbagai pilihan hidangan lezat untuk melengkapi acara spesial Anda.</p>
        </div>

        <div class="packages">

            @forelse($menus as $menu)

                <div class="package-card">

                    <div class="package-image"
                        style="background-image: url('{{ $menu->foto ? asset('storage/' . $menu->foto) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85' }}')">
                    </div>

                    <div class="package-body">

                        <h3>{{ $menu->nama_menu }}</h3>

                        <p>
                            {{ $menu->deskripsi ?: 'Hidangan lezat dengan bahan berkualitas untuk acara Anda.' }}
                        </p>

                        <div class="package-price">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            <small>/ porsi</small>
                        </div>

                        <a href="{{ auth()->check()
                            ? (auth()->user()->role === 'pelanggan'
                                ? route('pelanggan.paket.index')
                                : (auth()->user()->role === 'admin'
                                    ? route('admin.dashboard')
                                    : route('dapur.dashboard')))
                            : route('login') }}"
                            class="package-button">

                            <i class="bi bi-bag"></i>
                            Pesan Menu
                        </a>

                    </div>

                </div>

            @empty

                <div style="grid-column:1/-1; text-align:center; padding:40px;">
                    <i class="bi bi-egg-fried fs-1 text-muted"></i>
                    <h3 style="margin-top:15px;">Belum Ada Menu</h3>
                    <p class="text-muted">Menu favorit akan ditampilkan di sini.</p>
                </div>

            @endforelse

        </div>

    </section>

    <!-- CARA PEMESANAN -->
    <section class="section" id="cara-pesan">

        <div class="section-title">
            <span>MUDAH DAN PRAKTIS</span>
            <h2>Bagaimana Cara Memesan?</h2>
            <p>Pesan katering untuk acara Anda hanya dengan beberapa langkah.</p>
        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-search"></i>
                </div>
                <h3>1. Pilih Paket</h3>
                <p>Pilih paket katering yang sesuai dengan kebutuhan dan jenis acara Anda.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h3>2. Isi Detail Pesanan</h3>
                <p>Tentukan jumlah porsi, tanggal acara, waktu, dan alamat pengantaran.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-credit-card"></i>
                </div>
                <h3>3. Lakukan Pembayaran</h3>
                <p>Lakukan pembayaran uang muka dan selesaikan pelunasan sesuai ketentuan.</p>
            </div>

        </div>

    </section>

    <!-- TESTIMONI PELANGGAN -->
    <section class="section" id="testimoni">

        <div class="section-title">
            <span>ULASAN PELANGGAN</span>
            <h2>Apa Kata Pelanggan Kami?</h2>
            <p>Kepuasan pelanggan adalah prioritas utama layanan kami.</p>
        </div>

        <div class="testimonial-empty">
            <div class="testimonial-icon">
                <i class="bi bi-chat-heart"></i>
            </div>

            <h3>Ulasan Pelanggan Segera Hadir</h3>

            <p>
                Kami akan menampilkan pengalaman dan ulasan asli
                dari pelanggan yang telah memesan katering kami.
            </p>
        </div>

    </section>

    <!-- CTA -->
    <section class="cta" id="kontak">

        <h2>Siap Melengkapi Acara Anda?</h2>

        <p>
            Percayakan kebutuhan katering Anda kepada kami.
            Hidangan lezat untuk momen yang lebih berkesan.
        </p>

        <a href="{{ route('register') }}" class="btn-primary">
            Mulai Pesan Sekarang
            <i class="bi bi-arrow-right"></i>
        </a>

    </section>

    
    <!-- FOOTER -->
    <footer>
        <div class="footer-content">

            <!-- IDENTITAS -->
            <div class="footer-column">
                <a href="{{ route('home') }}" class="footer-logo">
                    <img src="{{ asset('images/logo-light.svg') }}" alt="Logo SajiNusa">
                </a>

                <p>
                    Sajian lezat dan berkualitas untuk setiap
                    momen istimewa Anda. Kami siap melengkapi
                    berbagai acara dengan layanan katering terbaik.
                </p>

                <div class="footer-social">
                    <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- NAVIGASI -->
            <div class="footer-column">
                <h4>Navigasi</h4>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="/paket">Paket Katering</a>
                <a href="{{ route('home') }}#menu-favorit">Menu Favorit</a>
                <a href="{{ route('home') }}#cara-pesan">Cara Pemesanan</a>
                <a href="{{ route('home') }}#testimoni">Testimoni</a>
            </div>

            <!-- INFORMASI -->
            <div class="footer-column">
                <h4>Layanan Kami</h4>
                <p><i class="bi bi-check-circle"></i> Katering Pernikahan</p>
                <p><i class="bi bi-check-circle"></i> Katering Ulang Tahun</p>
                <p><i class="bi bi-check-circle"></i> Katering Acara Keluarga</p>
                <p><i class="bi bi-check-circle"></i> Katering Rapat dan Kantor</p>
                <p><i class="bi bi-check-circle"></i> Pemesanan Menu Custom</p>
            </div>

        </div>

        <hr style="border-color:#594338; margin:30px 0">

        <p class="footer-copyright">
            © {{ date('Y') }} SajiNusa · Catering &amp; Event Service.
            Seluruh hak cipta dilindungi.
        </p>
    </footer>


</body>
</html>
