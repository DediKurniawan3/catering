
@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')

<div class="container-fluid report-page">

    {{-- HEADER LAPORAN --}}
    <div class="report-heading mb-4">
        <div>
            <span class="report-eyebrow">SAJINUSA · CATERING & EVENT SERVICE</span>
            <h4 class="fw-bold mb-1">Laporan & Analisis</h4>
            <p class="text-muted mb-0">
                Ringkasan aktivitas pemesanan dan keuangan katering.
            </p>
        </div>
        <div class="report-heading-icon">
            <i class="bi bi-bar-chart-line"></i>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="content-card report-filter mb-4">
        <div class="section-heading mb-3">
            <div class="section-icon">
                <i class="bi bi-funnel"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Filter Laporan</h5>
                <small class="text-muted">Pilih periode laporan yang ingin ditampilkan</small>
            </div>
        </div>

        <form action="{{ route('admin.laporan.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           class="form-control"
                           value="{{ $tanggalMulai }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date"
                           name="tanggal_selesai"
                           class="form-control"
                           value="{{ $tanggalSelesai }}">
                </div>

                <div class="col-md-6">
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-filter">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>

                        <a href="{{ route('admin.laporan.index') }}"
                           class="btn btn-reset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>

                        <button type="button"
                                onclick="window.print()"
                                class="btn btn-print">
                            <i class="bi bi-printer me-1"></i> Cetak
                        </button>

                        <a href="{{ route('admin.laporan.export', request()->query()) }}"
                           class="btn btn-export">
                            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- STATISTIK PEMESANAN --}}
    <div class="section-title mb-3">
        <h5 class="fw-bold mb-0">Ringkasan Pemesanan</h5>
        <small class="text-muted">Informasi aktivitas pesanan pelanggan</small>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="report-stat stat-blue">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <span class="stat-label">TOTAL PESANAN</span>
                </div>
                <h3>{{ $totalPesanan }}</h3>
                <small>Seluruh pemesanan pada periode ini</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-stat stat-green">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <span class="stat-label">PESANAN SELESAI</span>
                </div>
                <h3>{{ $pesananSelesai }}</h3>
                <small>Pesanan dengan status selesai</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-stat stat-orange">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <span class="stat-label">BELUM LUNAS</span>
                </div>
                <h3>{{ $pesananBelumLunas }}</h3>
                <small>Pesanan dengan sisa pembayaran</small>
            </div>
        </div>

    </div>

    {{-- STATISTIK KEUANGAN --}}
    <div class="section-title mb-3">
        <h5 class="fw-bold mb-0">Ringkasan Keuangan</h5>
        <small class="text-muted">Hanya pembayaran yang sudah diterima</small>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="report-stat stat-brown">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <span class="stat-label">TOTAL PENDAPATAN</span>
                </div>
                <h4>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                <small>Total uang yang sudah diterima</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-stat stat-purple">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <span class="stat-label">TOTAL DP</span>
                </div>
                <h4>Rp {{ number_format($totalDP, 0, ',', '.') }}</h4>
                <small>Pendapatan dari uang muka</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-stat stat-teal">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <span class="stat-label">TOTAL PELUNASAN</span>
                </div>
                <h4>Rp {{ number_format($totalPelunasan, 0, ',', '.') }}</h4>
                <small>Pendapatan dari pelunasan</small>
            </div>
        </div>

    </div>

    {{-- GRAFIK PEMBAYARAN --}}
    @php
        $persentaseDP = $totalPendapatan > 0
            ? ($totalDP / $totalPendapatan) * 100
            : 0;

        $persentasePelunasan = $totalPendapatan > 0
            ? ($totalPelunasan / $totalPendapatan) * 100
            : 0;
    @endphp

    <div class="content-card mb-4">
        <div class="section-heading mb-4">
            <div class="section-icon">
                <i class="bi bi-pie-chart"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0">Komposisi Pendapatan</h5>
                <small class="text-muted">Perbandingan pembayaran DP dan pelunasan</small>
            </div>
        </div>

        <div class="row align-items-center g-4">
            <div class="col-md-7">

                <div class="revenue-item mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <span class="revenue-dot dot-dp"></span>
                            <strong>DP</strong>
                        </div>
                        <strong>Rp {{ number_format($totalDP, 0, ',', '.') }}</strong>
                    </div>

                    <div class="progress revenue-progress">
                        <div class="progress-bar progress-dp"
                             style="width: {{ $persentaseDP }}%">
                        </div>
                    </div>
                    <small class="text-muted">{{ number_format($persentaseDP, 1) }}% dari pendapatan</small>
                </div>

                <div class="revenue-item">
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <span class="revenue-dot dot-pelunasan"></span>
                            <strong>Pelunasan</strong>
                        </div>
                        <strong>Rp {{ number_format($totalPelunasan, 0, ',', '.') }}</strong>
                    </div>

                    <div class="progress revenue-progress">
                        <div class="progress-bar progress-pelunasan"
                             style="width: {{ $persentasePelunasan }}%">
                        </div>
                    </div>
                    <small class="text-muted">{{ number_format($persentasePelunasan, 1) }}% dari pendapatan</small>
                </div>

            </div>

            <div class="col-md-5">
                <div class="revenue-total">
                    <i class="bi bi-cash-coin"></i>
                    <small>Total Pendapatan Diterima</small>
                    <h4>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                    <span><i class="bi bi-shield-check me-1"></i>Transaksi terverifikasi</span>
                </div>
            </div>
        </div>
    </div>

    {{-- REKAP PEMESANAN --}}
    <div class="content-card mb-4">
        <div class="table-heading mb-3">
            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Rekap Pemesanan</h5>
                    <small class="text-muted">Ringkasan tagihan setiap pelanggan</small>
                </div>
            </div>

            <span class="count-badge">
                {{ $pemesanans->count() }} Pesanan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Total Harga</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status Pesanan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pemesanans as $pesanan)

                        @php
                            $dibayar = $pesanan->pembayarans
                                ->where('status_verifikasi', 'diterima')
                                ->sum('jumlah_bayar');

                            $sisa = max($pesanan->total_harga - $dibayar, 0);
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $pesanan->pelanggan->name ?? '-' }}
                            </td>

                            <td>{{ $pesanan->paket->nama_paket ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="text-success fw-bold">
                                Rp {{ number_format($dibayar, 0, ',', '.') }}
                            </td>

                            <td class="{{ $sisa > 0 ? 'text-danger' : 'text-success' }} fw-semibold">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($pesanan->status == 'selesai')
                                    <span class="badge bg-success-subtle text-success">Selesai</span>
                                @elseif($pesanan->status == 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                @elseif($pesanan->status == 'siap_diantar')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Siap Diantar</span>
                                @elseif($pesanan->status == 'dalam_pengiriman')
                                    <span class="badge bg-info-subtle text-info-emphasis">Dalam Pengiriman</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data pemesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="content-card">
        <div class="table-heading mb-3">
            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Riwayat Transaksi Pembayaran</h5>
                    <small class="text-muted">Daftar seluruh transaksi termasuk yang menunggu dan ditolak</small>
                </div>
            </div>

            <span class="count-badge">
                {{ $pembayarans->count() }} Transaksi
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Jenis</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status Verifikasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pembayarans as $pembayaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $pembayaran->tanggal_pembayaran
                                    ? $pembayaran->tanggal_pembayaran->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="fw-semibold">
                                {{ $pembayaran->pemesanan->pelanggan->name ?? '-' }}
                            </td>

                            <td>
                                @if($pembayaran->jenis_pembayaran == 'DP')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">DP</span>
                                @else
                                    <span class="badge bg-success-subtle text-success">Pelunasan</span>
                                @endif
                            </td>

                            <td>
                                <span class="method-badge">
                                    <i class="bi bi-credit-card me-1"></i>
                                    {{ $pembayaran->metode_pembayaran ?? '-' }}
                                </span>
                            </td>

                            <td class="fw-bold">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($pembayaran->status_verifikasi == 'diterima')
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="bi bi-check-circle me-1"></i>Diterima
                                    </span>
                                @elseif($pembayaran->status_verifikasi == 'menunggu')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        <i class="bi bi-clock me-1"></i>Menunggu
                                    </span>
                                @elseif($pembayaran->status_verifikasi == 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger">
                                        <i class="bi bi-x-circle me-1"></i>Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-wallet2 fs-2 d-block mb-2"></i>
                                Belum ada transaksi pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    .report-page {
        color: #38251d;
    }

    /* Header Laporan SajiNusa - Solid */
    .report-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #65432E;
        border: none;
        border-radius: 18px;
        padding: 24px 28px;
    }

    .report-eyebrow {
        display: block;
        color: #E8C99B;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 7px;
    }

    .report-heading h4 {
        color: #FFFFFF;
    }

    .report-heading p {
        color: #F0E4D8 !important;
    }

    .report-heading-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: rgba(255,255,255,0.16);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .content-card {
        border-radius: 16px;
        border: 1px solid #eee8e1;
        box-shadow: 0 4px 18px rgba(56, 37, 29, .045);
        padding: 22px;
        background: #fff;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4e9dc;
        color: #79543a;
        font-size: 19px;
    }

    .section-title {
        color: #38251d;
    }

    .report-stat {
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        min-height: 150px;
        border: 1px solid transparent;
        transition: transform .2s, box-shadow .2s;
    }

    .report-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.07);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 21px;
    }

    .stat-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .report-stat h3,
    .report-stat h4 {
        font-weight: 800;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .report-stat h3 {
        font-size: 29px;
    }

    .report-stat h4 {
        font-size: 23px;
    }

    .report-stat small {
        opacity: .75;
    }
    
    /* Warna solid statistik SajiNusa */
    .report-stat.stat-blue {
        background: #8B5E46;
        border: none;
        color: #FFFFFF;
    }

    .report-stat.stat-green {
        background: #47745A;
        border: none;
        color: #FFFFFF;
    }

    .report-stat.stat-orange {
        background: #A65342;
        border: none;
        color: #FFFFFF;
    }

    .report-stat.stat-brown {
        background: #65432E;
        border: none;
        color: #FFFFFF;
    }

    .report-stat.stat-purple {
        background: #B58A3A;
        border: none;
        color: #FFFFFF;
    }

    .report-stat.stat-teal {
        background: #426D70;
        border: none;
        color: #FFFFFF;
    }

    /* Ikon dan tulisan putih */
    .report-stat .stat-icon {
        background: rgba(255, 255, 255, 0.18);
        color: #FFFFFF;
    }

    .report-stat .stat-label,
    .report-stat h3,
    .report-stat h4,
    .report-stat small {
        color: #FFFFFF !important;
    }

    .filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .filter-actions .btn {
        border-radius: 9px;
        font-size: 13px;
        padding: 9px 12px;
    }

    .btn-filter {
        background: #38251d;
        color: white;
    }

    .btn-filter:hover {
        background: #65432e;
        color: white;
    }

    .btn-reset {
        border: 1px solid #ddd1c5;
        color: #65432e;
    }

    .btn-print {
        background: #98704f;
        color: white;
    }

    .btn-print:hover {
        background: #79543a;
        color: white;
    }

    .btn-export {
        background: #287449;
        color: white;
    }

    .btn-export:hover {
        background: #1e6039;
        color: white;
    }

    .report-filter .form-control {
        border-radius: 9px;
        padding: 10px 12px;
        border-color: #e5ddd5;
    }

    .report-filter .form-control:focus {
        border-color: #a47b59;
        box-shadow: 0 0 0 .2rem rgba(164,123,89,.12);
    }

    .revenue-total {
        background: #f7f0e7;
        border: 1px solid #ebdece;
        border-radius: 15px;
        padding: 22px;
        text-align: center;
    }

    .revenue-total > i {
        display: block;
        color: #99704d;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .revenue-total small {
        color: #806a58;
    }

    .revenue-total h4 {
        font-weight: 800;
        color: #38251d;
        margin: 8px 0;
    }

    .revenue-total span {
        font-size: 12px;
        color: #287449;
    }

    .revenue-progress {
        height: 11px;
        border-radius: 20px;
        background: #eee9e3;
        margin-bottom: 7px;
    }

    .progress-bar {
        border-radius: 20px;
    }

    .progress-dp {
        background: #b58a60;
    }

    .progress-pelunasan {
        background: #38866c;
    }

    .revenue-dot {
        width: 9px;
        height: 9px;
        display: inline-block;
        border-radius: 50%;
        margin-right: 5px;
    }

    .dot-dp {
        background: #b58a60;
    }

    .dot-pelunasan {
        background: #38866c;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .count-badge {
        background: #f2e8dd;
        color: #79543a;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-table {
        margin-bottom: 0;
        font-size: 13px;
    }

    .report-table thead th {
        background: #f8f4ef;
        color: #65432e;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #e9dfd5;
        padding: 13px 12px;
    }

    .report-table tbody td {
        padding: 13px 12px;
        border-color: #f0ebe6;
    }

    .report-table tbody tr:hover {
        background: #fdfaf7;
    }

    .method-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 8px;
        background: #f3eee8;
        color: #65432e;
        font-size: 12px;
        white-space: nowrap;
    }

    /* CETAK LAPORAN */
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    @media print {
        .sidebar,
        nav,
        .topbar,
        .report-filter,
        button,
        .btn,
        form {
            display: none !important;
        }

        body,
        .main-content,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: white !important;
        }

        body {
            font-size: 10px !important;
        }

        .report-heading {
            padding: 10px 15px !important;
            margin-bottom: 10px !important;
        }

        .report-heading-icon {
            display: none !important;
        }

        .report-stat {
            padding: 8px !important;
            min-height: auto !important;
            box-shadow: none !important;
        }

        .report-stat h3 {
            font-size: 16px !important;
        }

        .report-stat h4 {
            font-size: 13px !important;
        }

        .stat-icon {
            width: 25px !important;
            height: 25px !important;
            font-size: 13px !important;
        }

        .content-card {
            padding: 9px !important;
            margin-bottom: 8px !important;
            box-shadow: none !important;
            break-inside: avoid !important;
        }

        .report-table {
            font-size: 9px !important;
        }

        .report-table th,
        .report-table td {
            padding: 5px !important;
        }

        .revenue-total {
            padding: 10px !important;
        }

        .report-page * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

    @media (max-width: 768px) {
        .report-heading {
            padding: 18px;
        }

        .report-heading-icon {
            width: 45px;
            height: 45px;
        }

        .filter-actions .btn {
            flex: 1 1 auto;
        }

        .table-heading {
            align-items: flex-start;
        }

        .report-stat h4 {
            font-size: 19px;
        }
    }
</style>

@endsection
