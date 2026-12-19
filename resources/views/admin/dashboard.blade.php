
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .dashboard-welcome {
        background: linear-gradient(135deg, #38251d, #76513c);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-welcome::after {
        content: "";
        position: absolute;
        right: 35px;
        top: 50%;
        transform: translateY(-50%);
        width: 110px;
        height: 110px;
        background: url('/images/logo-light.svg') center/contain no-repeat;
        filter: brightness(0) invert(1);
        opacity: 0.95;
    }

    .dashboard-welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .dashboard-welcome p {
        color: #e4d5c8;
        margin-bottom: 0;
    }

    .modern-stat {
        background: white;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
        border: 1px solid #eee8e2;
        transition: .25s;
    }

    .modern-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(56,37,29,.08);
    }

    /* Warna penuh kartu statistik SajiNusa */
    .modern-stat.stat-orders {
        background: #8B5E46;
        border: none;
    }

    .modern-stat.stat-customers {
        background: #47745A;
        border: none;
    }

    .modern-stat.stat-packages {
        background: #B58A3A;
        border: none;
    }

    .modern-stat.stat-revenue {
        background: #555D8B;
        border: none;
    }

    .modern-stat.stat-pending {
        background: #A65342;
        border: none;
    }

    /* Semua tulisan putih */
    .modern-stat.stat-orders *,
    .modern-stat.stat-customers *,
    .modern-stat.stat-packages *,
    .modern-stat.stat-revenue *,
    .modern-stat.stat-pending * {
        color: #FFFFFF;
    }

    /* Ikon dibuat sedikit transparan */
    .modern-stat.stat-orders .stat-icon-modern,
    .modern-stat.stat-customers .stat-icon-modern,
    .modern-stat.stat-packages .stat-icon-modern,
    .modern-stat.stat-revenue .stat-icon-modern,
    .modern-stat.stat-pending .stat-icon-modern {
        background: rgba(255,255,255,0.18) !important;
        color: #FFFFFF !important;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .stat-label {
        color: #888;
        font-size: 13px;
        font-weight: 500;
    }

    .stat-value {
        font-size: 27px;
        font-weight: 750;
        color: #38251d;
        margin-bottom: 5px;
    }

    .stat-description {
        font-size: 12px;
        color: #999;
    }

    .stat-icon-modern {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 18px;
        padding: 24px;
        height: 100%;
    }

    .panel-title {
        font-weight: 700;
        color: #38251d;
    }

    .panel-subtitle {
        color: #999;
        font-size: 13px;
    }

    .chart-container {
        position: relative;
        height: 280px;
    }

    .status-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 0;
        border-bottom: 1px solid #f1ece7;
    }

    .status-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .status-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .status-number {
        font-weight: 700;
        font-size: 16px;
        color: #38251d;
        background: #f8f5f2;
        min-width: 35px;
        text-align: center;
        padding: 5px 10px;
        border-radius: 9px;
    }

    .status-item small {
        font-size: 11px;
    }

    @media(max-width: 768px) {
        .dashboard-welcome {
            padding: 22px;
        }

        .dashboard-welcome::after {
            font-size: 75px;
            right: 15px;
            top: 0;
        }

        .stat-value {
            font-size: 23px;
        }

        .dashboard-panel {
            padding: 18px;
        }

        .chart-container {
            height: 230px;
        }
    }

    .dashboard-table {
        min-width: 1050px;
        white-space: nowrap;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 12px 10px;
        vertical-align: middle;
    }

    .dashboard-table th {
        font-size: 13px;
    }

    .dashboard-table .kode-pesanan {
        min-width: 160px;
    }

    .dashboard-table .nama-pelanggan {
        min-width: 120px;
    }

    .dashboard-table .nama-paket {
        min-width: 130px;
    }

    .dashboard-table .aksi-column {
        min-width: 90px;
    }

    /* WARNA KARTU RINGKASAN OPERASIONAL */
    .modern-stat.stat-paid {
        background: #47745A;
        border: none;
    }

    .modern-stat.stat-active {
        background: #58658F;
        border: none;
    }

    .modern-stat.stat-done {
        background: #8B5E46;
        border: none;
    }

    .modern-stat.stat-waiting {
        background: #B58A3A;
        border: none;
    }

    /* Tulisan kartu */
    .stat-paid *,
    .stat-active *,
    .stat-done *,
    .stat-waiting * {
        color: #fff !important;
    }

    /* Ikon kartu */
    .stat-paid .stat-icon-modern,
    .stat-active .stat-icon-modern,
    .stat-done .stat-icon-modern,
    .stat-waiting .stat-icon-modern {
        background: rgba(255,255,255,.18) !important;
        color: #fff !important;
    }

    /* HEADER TABEL */
    .dashboard-table thead th {
        background: #65432E;
        color: white;
        border-color: #65432E;
        padding: 14px 10px;
    }

    .dashboard-table tbody tr:hover {
        background: #f5eee8;
    }

    /* Dark mode */
    body.dark-mode .dashboard-panel {
        background: #252525 !important;
        border-color: #3c3c3c !important;
        color: #fff;
    }

    body.dark-mode .panel-title {
        color: #f5e6d8;
    }

    body.dark-mode .dashboard-table tbody tr:hover {
        background: #38302c;
    }

</style>
@endpush

@section('content')

{{-- SAMBUTAN --}}
<div class="dashboard-welcome">
    <h3>Selamat datang, {{ auth()->user()->name }} 👋</h3>
    <p>Kelola dan pantau aktivitas katering Anda hari ini.</p>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="modern-stat stat-orders">
            <div class="stat-top">
                <span class="stat-label">Total Pesanan</span>
                <div class="stat-icon-modern" style="background:#f0e4d9;color:#8b5e46">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalPesanan }}</div>
            <div class="stat-description">Seluruh pesanan masuk</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="modern-stat stat-customers">
            <div class="stat-top">
                <span class="stat-label">Pelanggan</span>
                <div class="stat-icon-modern" style="background:#e4f2e9;color:#41845b">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalPelanggan }}</div>
            <div class="stat-description">Pelanggan terdaftar</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="modern-stat stat-packages">
            <div class="stat-top">
                <span class="stat-label">Paket Katering</span>
                <div class="stat-icon-modern" style="background:#fff1d6;color:#c28b26">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalPaket }}</div>
            <div class="stat-description">Paket yang tersedia</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="modern-stat stat-revenue">
            <div class="stat-top">
                <span class="stat-label">Pendapatan</span>
                <div class="stat-icon-modern" style="background:#e5e9f9;color:#586db7">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <div class="stat-value" style="font-size:22px">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
            <div class="stat-description">Dari pesanan selesai</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="modern-stat stat-pending">
            <div class="stat-top">
                <span class="stat-label">Pembayaran Menunggu</span>
                <div class="stat-icon-modern"
                    style="background:#fff1d6;color:#c28b26">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="stat-value">{{ $pembayaranMenunggu }}</div>

            <div class="stat-description">
                Transaksi perlu diverifikasi
            </div>

            <a href="{{ route('admin.pembayaran.index') }}"
            class="btn btn-sm btn-outline-warning mt-3">
                Periksa Pembayaran
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

{{-- GRAFIK DAN STATUS --}}
<div class="row g-3 mb-4">

    {{-- GRAFIK --}}
    <div class="col-lg-8">
        <div class="dashboard-panel">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="panel-title mb-1">Statistik Penjualan</h5>
                    <span class="panel-subtitle">Pendapatan 6 bulan terakhir</span>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#f0e4d9;color:#8b5e46">
                    <i class="bi bi-graph-up me-1"></i> Penjualan
                </span>
            </div>

            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>

        </div>
    </div>

    {{-- STATUS PESANAN --}}
    <div class="col-lg-4">
        <div class="dashboard-panel">

            <h5 class="panel-title mb-1">Status Pesanan</h5>
            <p class="panel-subtitle mb-3">Ringkasan proses pesanan</p>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#e5a52c"></div>
                    <div>
                        <div class="fw-semibold small">Menunggu Konfirmasi</div>
                        <small class="text-muted">Menunggu admin</small>
                    </div>
                </div>
                <div class="status-number">{{ $menunggu }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#6288cf"></div>
                    <div>
                        <div class="fw-semibold small">Diproses</div>
                        <small class="text-muted">Pesanan dikonfirmasi</small>
                    </div>
                </div>
                <div class="status-number">{{ $diproses }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#e67e22"></div>
                    <div>
                        <div class="fw-semibold small">Sedang Dimasak</div>
                        <small class="text-muted">Proses dapur</small>
                    </div>
                </div>
                <div class="status-number">{{ $sedangDimasak }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#9b59b6"></div>
                    <div>
                        <div class="fw-semibold small">Siap Diantar</div>
                        <small class="text-muted">Menunggu kurir</small>
                    </div>
                </div>
                <div class="status-number">{{ $siapDiantar }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#3498db"></div>
                    <div>
                        <div class="fw-semibold small">Dalam Pengiriman</div>
                        <small class="text-muted">Menuju pelanggan</small>
                    </div>
                </div>
                <div class="status-number">{{ $dalamPengiriman }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#4d9970"></div>
                    <div>
                        <div class="fw-semibold small">Selesai</div>
                        <small class="text-muted">Pesanan selesai</small>
                    </div>
                </div>
                <div class="status-number">{{ $selesai }}</div>
            </div>

            <div class="status-item">
                <div class="status-left">
                    <div class="status-dot" style="background:#dc3545"></div>
                    <div>
                        <div class="fw-semibold small">Ditolak</div>
                        <small class="text-muted">Pesanan ditolak</small>
                    </div>
                </div>
                <div class="status-number">{{ $ditolak }}</div>
            </div>

        </div>
    </div>

    {{-- RINGKASAN OPERASIONAL --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL PEMBAYARAN DITERIMA --}}
        <div class="col-xl-3 col-md-6">
            <div class="modern-stat stat-paid">
                <div class="stat-top">
                    <span class="stat-label">Pembayaran Diterima</span>
                    <div class="stat-icon-modern"
                        style="background:#e4f2e9;color:#41845b">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>

                <div class="stat-value" style="font-size:21px">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <div class="stat-description">Total uang yang sudah diterima</div>
            </div>
        </div>

        {{-- PESANAN AKTIF --}}
        <div class="col-xl-3 col-md-6">
            <div class="modern-stat stat-active">
                <div class="stat-top">
                    <span class="stat-label">Pesanan Aktif</span>
                    <div class="stat-icon-modern"
                        style="background:#e5e9f9;color:#586db7">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                </div>

                <div class="stat-value">{{ $pesananAktif }}</div>
                <div class="stat-description">Pesanan belum selesai atau ditolak</div>
            </div>
        </div>

        {{-- PESANAN SELESAI --}}
        <div class="col-xl-3 col-md-6">
            <div class="modern-stat stat-done">
                <div class="stat-top">
                    <span class="stat-label">Pesanan Selesai</span>
                    <div class="stat-icon-modern"
                        style="background:#e4f2e9;color:#41845b">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>

                <div class="stat-value">{{ $totalPesananSelesai }}</div>
                <div class="stat-description">Pesanan berhasil diantarkan</div>
            </div>
        </div>

        {{-- PEMBAYARAN MENUNGGU --}}
        <div class="col-xl-3 col-md-6">
            <div class="modern-stat stat-waiting">
                <div class="stat-top">
                    <span class="stat-label">Nominal Menunggu</span>
                    <div class="stat-icon-modern"
                        style="background:#fff1d6;color:#c28b26">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>

                <div class="stat-value" style="font-size:21px">
                    Rp {{ number_format($totalPembayaranMenunggu, 0, ',', '.') }}
                </div>
                <div class="stat-description">Belum diverifikasi admin</div>
            </div>
        </div>

    </div>

    {{-- PESANAN TERBARU --}}
    <div class="dashboard-panel mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Pesanan Terbaru</h5>
                <small class="text-muted">5 pesanan terakhir yang masuk</small>
            </div>

            <a href="{{ route('admin.pesanan.index') }}"
            class="btn btn-sm btn-outline-secondary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle dashboard-table">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Tanggal Acara</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Sisa Tagihan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="fw-semibold">
                                {{ $pesanan->kode_pemesanan }}
                            </td>

                            <td>
                                {{ $pesanan->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $pesanan->paket->nama_paket ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d/m/Y') }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>

                            @php
                                $totalDibayar = $pesanan->pembayarans
                                    ->where('status_verifikasi', 'diterima')
                                    ->sum('jumlah_bayar');

                                $sisaTagihan = max(0, $pesanan->total_harga - $totalDibayar);
                            @endphp

                            <td>
                                @if($totalDibayar >= $pesanan->total_harga)
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($totalDibayar > 0)
                                    <span class="badge bg-warning text-dark">DP Dibayar</span>
                                @elseif($pesanan->pembayarans->where('status_verifikasi', 'menunggu')->isNotEmpty())
                                    <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                @else
                                    <span class="badge bg-danger">Belum Bayar</span>
                                @endif
                            </td>

                            <td class="fw-semibold text-danger">
                                Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $statusBadge = [
                                        'menunggu' => 'warning',
                                        'diproses' => 'primary',
                                        'sedang_dimasak' => 'info',
                                        'siap_diantar' => 'success',
                                        'dalam_pengiriman' => 'secondary',
                                        'selesai' => 'success',
                                        'ditolak' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $statusBadge[$pesanan->status] ?? 'secondary' }}">
                                    {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
                                class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>

                            <td class="fw-semibold kode-pesanan">
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',

    data: {
        labels: @json($labels),

        datasets: [{
            label: 'Pendapatan',
            data: @json($dataPenjualan),

            borderColor: '#8b5e46',
            backgroundColor: 'rgba(139,94,70,0.10)',
            borderWidth: 3,
            pointRadius: 4,
            pointHoverRadius: 7,
            pointBackgroundColor: '#8b5e46',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            },

            tooltip: {
                backgroundColor: '#38251d',
                padding: 12,
                displayColors: false,

                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },

        scales: {
            x: {
                grid: {
                    display: false
                }
            },

            y: {
                beginAtZero: true,

                grid: {
                    color: '#f1ece7'
                },

                ticks: {
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000) + ' jt';
                        }

                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endpush
