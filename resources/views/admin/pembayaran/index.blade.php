@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@section('content')

<style>
    /* Statistik Pembayaran SajiNusa */
    .stat-card.stat-payment-total {
        background: #8B5E46;
        border: none;
    }

    .stat-card.stat-payment-unpaid {
        background: #A65342;
        border: none;
    }

    .stat-card.stat-payment-paid {
        background: #47745A;
        border: none;
    }

    /* Tulisan dan angka putih */
    .stat-card.stat-payment-total *,
    .stat-card.stat-payment-unpaid *,
    .stat-card.stat-payment-paid * {
        color: #FFFFFF !important;
    }

    /* Ikon transparan */
    .stat-card.stat-payment-total .stat-icon,
    .stat-card.stat-payment-unpaid .stat-icon,
    .stat-card.stat-payment-paid .stat-icon {
        background: rgba(255,255,255,0.18) !important;
        border-radius: 12px;
    }

    /* Efek hover */
    .stat-card.stat-payment-total,
    .stat-card.stat-payment-unpaid,
    .stat-card.stat-payment-paid {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card.stat-payment-total:hover,
    .stat-card.stat-payment-unpaid:hover,
    .stat-card.stat-payment-paid:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
</style>

<div class="mb-4">
    <h4 class="fw-bold mb-1">Manajemen Pembayaran</h4>
    <p class="text-muted mb-0">
        Kelola pembayaran DP dan pelunasan pesanan katering.
    </p>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card stat-payment-total">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Pemesanan</small>
                    <h3 class="fw-bold mt-2">{{ $pemesanans->count() }}</h3>
                </div>

                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-payment-unpaid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Belum Lunas</small>
                    <h3 class="fw-bold mt-2">
                        {{ $pemesanans->filter(function($p) {
                            return $p->pembayarans
                                ->where('status_verifikasi', 'diterima')
                                ->sum('jumlah_bayar') < $p->total_harga;
                        })->count() }}
                    </h3>
                </div>

                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-payment-paid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Sudah Lunas</small>
                    <h3 class="fw-bold mt-2">
                        {{ $pemesanans->filter(function($p) {
                            return $p->pembayarans
                                ->where('status_verifikasi', 'diterima')
                                ->sum('jumlah_bayar') >= $p->total_harga;
                        })->count() }}
                    </h3>
                </div>

                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- TABEL PEMBAYARAN --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                <i class="bi bi-credit-card me-2"></i>
                Data Pembayaran
            </h5>

            <small class="text-muted">
                Daftar tagihan dan pembayaran pelanggan
            </small>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Total Tagihan</th>
                    <th>Terbayar</th>
                    <th>Sisa</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Verifikasi</th>
                    <th>Status Tagihan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pemesanans as $pemesanan)

                    @php
                        $totalDibayar = $pemesanan->pembayarans
                            ->where('status_verifikasi', 'diterima')
                            ->sum('jumlah_bayar');

                        $sisa = max($pemesanan->total_harga - $totalDibayar, 0);

                        $adaMenunggu = $pemesanan->pembayarans
                            ->where('status_verifikasi', 'menunggu')
                            ->isNotEmpty();

                        $adaDitolak = $pemesanan->pembayarans
                            ->where('status_verifikasi', 'ditolak')
                            ->isNotEmpty();

                        if ($totalDibayar <= 0) {
                            $status = 'Belum Bayar';
                            $badge = 'danger';
                        } elseif ($sisa > 0) {
                            $status = 'Belum Lunas';
                            $badge = 'warning';
                        } else {
                            $status = 'Lunas';
                            $badge = 'success';
                        }
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="fw-semibold">
                                {{ $pemesanan->kode_pemesanan }}
                            </span>
                        </td>

                        <td>
                            {{ $pemesanan->pelanggan->name ?? '-' }}
                        </td>

                        <td>
                            {{ $pemesanan->paket->nama_paket ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                        </td>

                        <td class="text-success fw-semibold">
                            Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                        </td>

                        <td class="text-danger fw-semibold">
                            Rp {{ number_format($sisa, 0, ',', '.') }}
                        </td>

                        {{-- METODE PEMBAYARAN --}}
                        <td>
                            @forelse($pemesanan->pembayarans as $pembayaran)
                                <div class="mb-1">
                                    <small class="fw-semibold">
                                        {{ $pembayaran->jenis_pembayaran }}:
                                    </small>
                                    <span class="badge bg-info text-dark">
                                        {{ $pembayaran->metode_pembayaran ?? '-' }}
                                    </span>
                                </div>
                            @empty
                                <span class="text-muted">Belum ada</span>
                            @endforelse
                        </td>

                        {{-- STATUS VERIFIKASI --}}
                        <td>
                            @forelse($pemesanan->pembayarans as $pembayaran)
                                <div class="mb-1">
                                    @if($pembayaran->status_verifikasi == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($pembayaran->status_verifikasi == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($pembayaran->status_verifikasi == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </div>
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </td>

                        <td>
                            <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} px-3 py-2">
                                {{ $status }}
                            </span>

                            @if($adaMenunggu)
                                <div class="mt-1">
                                    <span class="badge bg-warning text-dark">
                                        Ada Verifikasi Menunggu
                                    </span>
                                </div>
                            @elseif($adaDitolak)
                                <div class="mt-1">
                                    <span class="badge bg-danger">
                                        Ada Pembayaran Ditolak
                                    </span>
                                </div>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.pembayaran.show', $pemesanan->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="11" class="text-center py-5">
                            <i class="bi bi-receipt fs-1 text-muted"></i>

                            <p class="mt-3 mb-0 text-muted">
                                Belum ada data pemesanan.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection