
@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Pesanan Saya</h2>
        <p class="text-muted">
            Lihat riwayat dan status pemesanan katering Anda.
        </p>
    </div>

    @if($pesanans->count() > 0)

        <div class="row g-4">

            @foreach($pesanans as $pesanan)

                @php
                    $status = $pesanan->status;

                    $statusLabel = match($status) {
                        'menunggu' => 'Menunggu Konfirmasi',
                        'diproses' => 'Pesanan Diproses',
                        'sedang_dimasak' => 'Sedang Dimasak',
                        'siap_diantar' => 'Siap Diantar',
                        'dalam_pengiriman' => 'Dalam Pengiriman',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Pesanan Ditolak',
                        default => ucfirst(str_replace('_', ' ', $status))
                    };

                    $warna = match($status) {
                        'menunggu' => 'warning',
                        'diproses' => 'primary',
                        'sedang_dimasak' => 'warning',
                        'siap_diantar' => 'info',
                        'dalam_pengiriman' => 'primary',
                        'selesai' => 'success',
                        'ditolak' => 'danger',
                        default => 'secondary'
                    };

                    $progress = match($status) {
                        'menunggu' => 10,
                        'diproses' => 25,
                        'sedang_dimasak' => 50,
                        'siap_diantar' => 75,
                        'dalam_pengiriman' => 90,
                        'selesai' => 100,
                        default => 0
                    };
                @endphp

                <div class="col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body p-4">

                            {{-- KODE DAN STATUS --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <small class="text-muted">
                                    {{ $pesanan->kode_pemesanan }}
                                </small>

                                <span class="badge bg-{{ $warna }}">
                                    {{ $statusLabel }}
                                </span>

                            </div>

                            {{-- NAMA PAKET --}}
                            <h5 class="fw-bold">
                                {{ $pesanan->paket->nama_paket ?? 'Paket Katering' }}
                            </h5>

                            <hr>

                            {{-- PROGRESS PESANAN --}}
                            @if($status != 'ditolak')

                                <div class="mb-4">

                                    <small class="text-muted">
                                        Progres Pesanan
                                    </small>

                                    <div class="progress mt-2"
                                         style="height: 10px; border-radius: 10px;">

                                        <div class="progress-bar bg-success"
                                             role="progressbar"
                                             style="width: {{ $progress }}%;"
                                             aria-valuenow="{{ $progress }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>

                                    </div>

                                    <small class="text-muted">
                                        {{ $progress }}% selesai
                                    </small>

                                </div>

                            @else

                                <div class="alert alert-danger">
                                    Pesanan Anda ditolak.
                                </div>

                            @endif

                            {{-- JUMLAH PORSI --}}
                            <div class="mb-2">
                                <small class="text-muted">Jumlah Porsi</small>
                                <div class="fw-semibold">
                                    {{ number_format($pesanan->jumlah_porsi) }} porsi
                                </div>
                            </div>

                            {{-- TANGGAL ACARA --}}
                            <div class="mb-2">
                                <small class="text-muted">Tanggal Acara</small>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d M Y') }}
                                </div>
                            </div>

                            {{-- WAKTU PENGIRIMAN --}}
                            <div class="mb-2">
                                <small class="text-muted">Waktu Pengiriman</small>
                                <div class="fw-semibold">
                                    {{ $pesanan->waktu_pengiriman ?? '-' }}
                                </div>
                            </div>

                            {{-- TOTAL HARGA --}}
                            <div class="mb-3">
                                <small class="text-muted">Total Harga</small>
                                <div class="fw-bold text-success fs-5">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </div>
                            </div>

                            {{-- ALAMAT --}}
                            <div>
                                <small class="text-muted">Alamat Pengiriman</small>
                                <div>
                                    {{ $pesanan->alamat_pengiriman ?? '-' }}
                                </div>
                            </div>

                            {{-- DETAIL --}}
                            <a href="{{ route('pelanggan.pesanan.show', $pesanan->id) }}"
                               class="btn btn-catering w-100 mt-3">

                                <i class="bi bi-eye me-1"></i>
                                Lihat Detail Pesanan

                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="card border-0 shadow-sm rounded-4 text-center p-5">

            <div class="mb-3">
                <i class="bi bi-cart-x text-muted"
                   style="font-size: 60px"></i>
            </div>

            <h4 class="fw-bold">Belum Ada Pesanan</h4>

            <p class="text-muted">
                Anda belum melakukan pemesanan katering.
            </p>

            <a href="{{ route('pelanggan.paket.index') }}"
               class="btn btn-catering mt-2">
                Lihat Paket Katering
            </a>

        </div>

    @endif

</div>

@endsection
