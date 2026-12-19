<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @if(auth()->user()->role == 'admin')
            Admin | SajiNusa
        @elseif(auth()->user()->role == 'dapur')
            Dashboard Dapur
        @else
            SajiNusa | Sistem Manajemen Katering
        @endif
    </title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #38251d;
            color: white;
            padding: 25px 15px;
            overflow-y: auto;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        /* Scrollbar Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #38251d;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #8b5e46;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #b17b59;
        }

        /* LOGO SIDEBAR */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            margin-bottom: 30px;
        }

        .brand-icon {
            overflow: hidden;
            width: 45px;
            height: 45px;
            min-width: 45px;
            background: #e8c99b;
            color: #38251d;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-text h4 {
            text-align: left;
            margin: 0;
            font-size: 22px;
            letter-spacing: .2px;
            font-weight: bold;
            color: white;
            line-height: 1.2;
        }

        .brand-text small {
            font-size: 9px;
            letter-spacing: 1.2px;
            color: #c6a996;
            font-weight: 600;
            margin-top: 4px;
        }

        .sidebar a {
            display: block;
            color: #d8c8bf;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #8b5e46;
            color: white;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: #eee3d8;
            padding: 18px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(112, 69, 47, 0.08);
            border: 1px solid #e5d5c7;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Judul halaman */
        .topbar h5 {
            color: #493329;
            font-weight: 600;
        }

        /* Subjudul */
        .topbar small {
            color: #8b6b58 !important;
        }

        /* Tombol sidebar */
        .sidebar-toggle {
            color: #70452f;
        }

        /* Profil admin */
        .topbar .bi-person-circle {
            color: #70452f;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 23px;
        }

        .content-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
        }

        .logout-btn {
            background: none;
            border: none;
            color: #d8c8bf;
            padding: 12px 15px;
            width: 100%;
            text-align: left;
        }

        .logout-btn:hover {
            color: white;
            background: #8b5e46;
            border-radius: 8px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .sidebar h4 {
                font-size: 0;
            }

            .sidebar a, .logout-btn {
                text-align: center;
                font-size: 0;
            }

            .sidebar i {
                font-size: 20px;
                margin: 0;
            }

            .main-content {
                margin-left: 70px;
                padding: 12px;
            }
        }

        /* Sidebar bisa disembunyikan */
        .sidebar {
            transition: all 0.3s ease;
        }

        /* Sidebar tertutup */
        .sidebar.collapsed {
            transform: translateX(-250px);
        }

        /* Konten melebar ketika sidebar tertutup */
        .main-content {
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Tombol toggle */
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 22px;
            color: #493329;
            cursor: pointer;
            margin-right: 15px;
        }


        /* ==============================
        DARK MODE SAJINUSA
        ============================== */

        body.dark-mode {
            background: #171717;
            color: #e5e5e5;
        }

        body.dark-mode .topbar {
            background: #29221f;
            border-color: #44352e;
            box-shadow: 0 3px 12px rgba(0,0,0,.2);
        }

        body.dark-mode .topbar h5,
        body.dark-mode .topbar span,
        body.dark-mode .sidebar-toggle,
        body.dark-mode .topbar .bi-person-circle {
            color: #f5e6d8 !important;
        }

        body.dark-mode .topbar small {
            color: #bba99c !important;
        }

        body.dark-mode .stat-card,
        body.dark-mode .content-card,
        body.dark-mode .card {
            background: #252525 !important;
            color: #e5e5e5;
            border-color: #3c3c3c !important;
        }

        body.dark-mode .card-header {
            background: #302a27 !important;
            color: #f5e6d8 !important;
            border-color: #444 !important;
        }

        body.dark-mode .table {
            --bs-table-bg: #252525;
            --bs-table-color: #e5e5e5;
            --bs-table-border-color: #444;
            --bs-table-hover-bg: #35302d;
            --bs-table-hover-color: #fff;
        }

        body.dark-mode .table-light {
            --bs-table-bg: #38302c;
            --bs-table-color: #fff;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #303030;
            color: #fff;
            border-color: #555;
        }

        body.dark-mode .form-control::placeholder {
            color: #aaa;
        }

        body.dark-mode .form-select option {
            background: #303030;
            color: white;
        }

        body.dark-mode .text-muted {
            color: #aaa !important;
        }

        body.dark-mode .border,
        body.dark-mode hr {
            border-color: #444 !important;
        }

        body.dark-mode .alert-light {
            background: #303030;
            color: #eee;
            border-color: #444;
        }

        body.dark-mode .modal-content {
            background: #252525;
            color: #eee;
        }

        body.dark-mode .dropdown-menu {
            background: #252525;
            border-color: #444;
        }

        body.dark-mode .dropdown-item {
            color: #eee;
        }

        body.dark-mode .dropdown-item:hover {
            background: #403630;
            color: white;
        }

        /* Tombol Dark Mode */
        .dark-mode-toggle {
            background: #38251d;
            color: #f5e6d8;
            border: none;
            border-radius: 10px;
            padding: 9px 13px;
            cursor: pointer;
            transition: .2s;
        }

        .dark-mode-toggle:hover {
            background: #8b5e46;
            color: white;
        }

        body.dark-mode .dark-mode-toggle {
            background: #e8c99b;
            color: #38251d;
        }

    </style>

    @stack('styles')
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon"><img src="{{ asset('images/brand-mark.svg') }}" alt="" style="width:34px;height:34px;object-fit:contain;"></div>

            <div class="brand-text">
                <h4>SajiNusa</h4>
                <small>CATERING &amp; EVENT SERVICE</small>
            </div>
        </div>

        {{-- MENU ADMIN --}}
        @if (auth()->user()->role == 'admin')

            <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('admin.kategori.index') }}"
            class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori Menu
            </a>

            <a href="{{ route('admin.paket.index') }}"
            class="{{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Paket Katering
            </a>

            <a href="{{ route('admin.menu.index') }}"
            class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <i class="bi bi-egg-fried"></i> Menu Makanan
            </a>

            <a href="{{ route('admin.bahan_baku.index') }}"
                class="{{ request()->routeIs('admin.bahan_baku.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Bahan Baku
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
            class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Pemesanan
            </a>

            <a href="{{ route('admin.pembayaran.index') }}"
                class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> Pembayaran
            </a>

            <a href="{{ route('admin.pengiriman.index') }}"
                class="{{ request()->routeIs('admin.pengiriman.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Pengiriman
            </a>

            <a href="{{ route('admin.laporan.index') }}"
                class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>

        @endif


        {{-- MENU DAPUR --}}
        @if (auth()->user()->role == 'dapur')

            <a href="{{ route('dapur.dashboard') }}"
            class="{{ request()->routeIs('dapur.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('dapur.pesanan.index') }}"
            class="{{ request()->routeIs('dapur.pesanan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Pesanan Produksi
            </a>

            <a href="{{ route('dapur.kebutuhan_bahan') }}"
                class="{{ request()->routeIs('dapur.kebutuhan_bahan') ? 'active' : '' }}">
                    <i class="bi bi-basket"></i> Kebutuhan Bahan
            </a>

        @endif


        {{-- MENU PELANGGAN --}}
        @if (auth()->user()->role == 'pelanggan')

            <a href="{{ route('pelanggan.paket.index') }}"
            class="{{ request()->routeIs('pelanggan.paket.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Paket Katering
            </a>

            <a href="{{ route('pelanggan.pesanan.index') }}"
            class="{{ request()->routeIs('pelanggan.pesanan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Pesanan Saya
            </a>

        @endif


        <hr>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h5 class="mb-1">@yield('page-title')</h5>
                    <small class="text-muted">SajiNusa · Sistem Manajemen Katering</small>
                </div>
            </div>

            
            <div class="d-flex align-items-center gap-3">

                <button type="button" class="dark-mode-toggle" id="darkModeToggle">
                    <i class="bi bi-moon-stars-fill" id="darkModeIcon"></i>
                    <span id="darkModeText">Mode Gelap</span>
                </button>

                <div>
                    <i class="bi bi-person-circle fs-4"></i>
                    <span class="ms-2">{{ auth()->user()->name }}</span>
                </div>

</div>

        </div>

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')


<script>
document.addEventListener('DOMContentLoaded', function () {

    // SIDEBAR
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const toggleButton = document.getElementById('sidebarToggle');

    if (toggleButton) {
        toggleButton.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
    }

    // DARK MODE
    const darkModeToggle = document.getElementById('darkModeToggle');
    const darkModeIcon = document.getElementById('darkModeIcon');
    const darkModeText = document.getElementById('darkModeText');

    let darkModeAktif =
        localStorage.getItem('sajinusa-dark-mode') === 'true';

    function aturDarkMode() {
        document.body.classList.toggle('dark-mode', darkModeAktif);

        darkModeIcon.className = darkModeAktif
            ? 'bi bi-sun-fill'
            : 'bi bi-moon-stars-fill';

        darkModeText.textContent = darkModeAktif
            ? 'Mode Terang'
            : 'Mode Gelap';
    }

    aturDarkMode();

    darkModeToggle.addEventListener('click', function () {
        darkModeAktif = !darkModeAktif;

        localStorage.setItem(
            'sajinusa-dark-mode',
            darkModeAktif
        );

        aturDarkMode();
    });

});
</script>

</body>
</html>

