
@extends('layouts.pelanggan')

@section('title', 'Detail Pesanan')

@section('content')

<div class="container py-5">

    <a href="{{ route('pelanggan.pesanan.index') }}"
       class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pesanan Saya
    </a>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4 p-md-5">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h2 class="fw-bold mb-1">Detail Pesanan</h2>
                    <p class="text-muted mb-0">
                        {{ $pesanan->kode_pemesanan }}
                    </p>
                </div>

                @php
                    $warna = match($pesanan->status) {
                        'menunggu' => 'warning',
                        'diproses' => 'primary',
                        'sedang_dimasak' => 'warning',
                        'siap_diantar' => 'info',
                        'dalam_pengiriman' => 'primary',
                        'selesai' => 'success',
                        'ditolak' => 'danger',
                        default => 'secondary'
                    };

                    $statusLabel = match($pesanan->status) {
                        'menunggu' => 'Menunggu Konfirmasi',
                        'diproses' => 'Pesanan Diproses',
                        'sedang_dimasak' => 'Sedang Dimasak',
                        'siap_diantar' => 'Siap Diantar',
                        'dalam_pengiriman' => 'Dalam Pengiriman',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                        default => ucfirst(str_replace('_', ' ', $pesanan->status))
                    };
                @endphp

                <span class="badge bg-{{ $warna }} fs-6">
                    {{ $statusLabel }}
                </span>

            </div>

            <hr>

            {{-- TIMELINE STATUS --}}
            <h5 class="fw-bold mb-4">
                <i class="bi bi-clock-history me-2"></i>
                Progres Pesanan
            </h5>

            @if($pesanan->status == 'ditolak')

                <div class="alert alert-danger">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Mohon maaf, pesanan Anda ditolak oleh pihak katering.
                </div>

            @else

                @php
                    $urutanStatus = [
                        'menunggu' => 0,
                        'diproses' => 1,
                        'sedang_dimasak' => 2,
                        'siap_diantar' => 3,
                        'dalam_pengiriman' => 4,
                        'selesai' => 5
                    ];

                    $posisi = $urutanStatus[$pesanan->status] ?? 0;

                    $timeline = [
                        [
                            'judul' => 'Pesanan Diterima',
                            'deskripsi' => 'Pesanan Anda berhasil masuk ke sistem.'
                        ],
                        [
                            'judul' => 'Pesanan Dikonfirmasi',
                            'deskripsi' => 'Pesanan telah dikonfirmasi dan sedang diproses.'
                        ],
                        [
                            'judul' => 'Sedang Dimasak',
                            'deskripsi' => 'Tim dapur sedang menyiapkan pesanan Anda.'
                        ],
                        [
                            'judul' => 'Siap Diantar',
                            'deskripsi' => 'Pesanan telah selesai dibuat dan siap dikirim.'
                        ],
                        [
                            'judul' => 'Dalam Pengiriman',
                            'deskripsi' => 'Pesanan sedang menuju alamat Anda.'
                        ],
                        [
                            'judul' => 'Pesanan Selesai',
                            'deskripsi' => 'Pesanan telah berhasil diantarkan.'
                        ]
                    ];
                @endphp

                <div class="timeline-pesanan mb-5">

                    @foreach($timeline as $index => $item)

                        <div class="timeline-item
                            {{ $index <= $posisi ? 'timeline-active' : '' }}">

                            <div class="timeline-icon">

                                @if($index <= $posisi)
                                    <i class="bi bi-check-lg"></i>
                                @else
                                    <i class="bi bi-circle"></i>
                                @endif

                            </div>

                            <div class="timeline-content">

                                <h6 class="fw-bold mb-1">
                                    {{ $item['judul'] }}
                                </h6>

                                <p class="text-muted mb-0">
                                    {{ $item['deskripsi'] }}
                                </p>

                                @if($index == $posisi)
                                    <span class="badge bg-success mt-2">
                                        Status Saat Ini
                                    </span>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

            <hr>

            {{-- INFORMASI PAKET --}}
            <div class="row g-4">

                <div class="col-md-6">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-box-seam me-2"></i>
                        Informasi Paket
                    </h5>

                    <div class="mb-3">
                        <small class="text-muted">Nama Paket</small>
                        <div class="fw-semibold">
                            {{ $pesanan->paket?->nama_paket
                                ?? $pesanan->detail->first()?->nama_menu
                                ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Jumlah Porsi</small>
                        <div class="fw-semibold">
                            {{ number_format($pesanan->jumlah_porsi) }} porsi
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Jenis Pemesanan</small>
                        <div class="fw-semibold">
                            {{ ucfirst($pesanan->jenis_pemesanan ?? 'Paket') }}
                        </div>
                    </div>

                </div>

                {{-- INFORMASI ACARA --}}
                <div class="col-md-6">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-calendar-event me-2"></i>
                        Informasi Acara
                    </h5>

                    <div class="mb-3">
                        <small class="text-muted">Tanggal Acara</small>
                        <div class="fw-semibold">
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d F Y') }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Waktu Pengiriman</small>
                        <div class="fw-semibold">
                            {{ $pesanan->waktu_pengiriman ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Alamat Pengiriman</small>
                        <div class="fw-semibold">
                            {{ $pesanan->alamat_pengiriman ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

            <hr>


            {{-- RINCIAN MENU PESANAN --}}
            <h5 class="fw-bold mb-3">
                <i class="bi bi-basket me-2"></i>
                Rincian Menu Pesanan
            </h5>

            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle table-pesanan">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan->detail as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->nama_menu }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            @if($pesanan->paket)
                                @foreach($pesanan->paket->menus as $menu)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $menu->nama_menu }}</td>
                                        <td colspan="3">
                                            Termasuk dalam paket katering
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Belum ada rincian menu.
                                    </td>
                                </tr>
                            @endif
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- CATATAN --}}
            <h5 class="fw-bold mb-3">
                <i class="bi bi-chat-left-text me-2"></i>
                Catatan Tambahan
            </h5>

            <div class="bg-light rounded-3 p-3 mb-4">
                {{ $pesanan->catatan ?: 'Tidak ada catatan tambahan.' }}
            </div>

            {{-- RINGKASAN PEMBAYARAN --}}
            @php
                $totalDibayar = $pesanan->pembayarans
                    ->where('status_verifikasi', 'diterima')
                    ->sum('jumlah_bayar');

                $sisaPembayaran = max(0, $pesanan->total_harga - $totalDibayar
                );

                if ($sisaPembayaran <= 0) {
                    $statusPembayaran = 'Lunas';
                    $warnaPembayaran = 'success';
                } elseif ($totalDibayar > 0) {
                    $statusPembayaran = 'DP Dibayar';
                    $warnaPembayaran = 'warning';
                } else {
                    $statusPembayaran = 'Belum Bayar';
                    $warnaPembayaran = 'danger';
                }
            @endphp

            <h5 class="fw-bold mb-3">
                <i class="bi bi-wallet2 me-2"></i>
                Ringkasan Pembayaran
            </h5>

            <div class="card border-0 bg-light rounded-3 mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Pesanan</span>
                        <strong>
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Dibayar</span>
                        <strong class="text-success">
                            Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Sisa Pembayaran</span>
                        <strong class="text-danger">
                            Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Status Pembayaran</strong>
                        <span class="badge bg-{{ $warnaPembayaran }}">
                            {{ $statusPembayaran }}
                        </span>
                    </div>

                </div>
            </div>

            <h5 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Pembayaran
            </h5>

            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle table-pesanan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Pembayaran</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanan->pembayarans as $pembayaran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pembayaran->jenis_pembayaran }}</td>
                                <td>{{ $pembayaran->metode_pembayaran }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d M Y') }}
                                </td>
                                <td>
                                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            
            {{-- TOMBOL PEMBAYARAN DP --}}
            @php
                $dpDibayar = $pesanan->pembayarans
                    ->where('jenis_pembayaran', 'DP')
                    ->where('status_verifikasi', 'diterima')
                    ->sum('jumlah_bayar');

                $dpMenunggu = $pesanan->pembayarans
                    ->where('jenis_pembayaran', 'DP')
                    ->where('status_verifikasi', 'menunggu')
                    ->isNotEmpty();

                $targetDP = $pesanan->total_harga * 0.40;
            @endphp

            @if($dpDibayar < $targetDP && !$dpMenunggu && $pesanan->status != 'ditolak')
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-2">
                            <i class="bi bi-wallet2 me-2"></i>
                            Pembayaran DP
                        </h5>

                        <p class="text-muted">
                            Silakan bayar uang muka sebesar 40% dari total pesanan.
                        </p>

                        <a href="{{ route('pelanggan.pembayaran.create', $pesanan->id) }}"
                        class="btn btn-catering">
                            <i class="bi bi-credit-card me-2"></i>
                            Bayar DP Sekarang
                        </a>
                    </div>
                </div>
            @elseif($dpMenunggu)
                <div class="alert alert-warning">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Bukti pembayaran DP sedang menunggu verifikasi admin.
                </div>
            @elseif($dpDibayar >= $targetDP)
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Pembayaran DP 40% sudah terpenuhi.
                </div>
            @endif

            {{-- TOMBOL PEMBAYARAN PELUNASAN --}}
            @php
                $pelunasanDibayar = $pesanan->pembayarans
                    ->where('jenis_pembayaran', 'Pelunasan')
                    ->where('status_verifikasi', 'diterima')
                    ->sum('jumlah_bayar');

                $pelunasanMenunggu = $pesanan->pembayarans
                    ->where('jenis_pembayaran', 'Pelunasan')
                    ->where('status_verifikasi', 'menunggu')
                    ->isNotEmpty();

                $sisaPelunasan = max(
                    0,
                    $pesanan->total_harga - $totalDibayar
                );
            @endphp

            @if(
                $dpDibayar >= $targetDP &&
                $sisaPelunasan > 0 &&
                !$pelunasanMenunggu &&
                !in_array($pesanan->status, ['ditolak', 'dalam_pengiriman', 'selesai'])
            )
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-2">
                            <i class="bi bi-credit-card me-2"></i>
                            Pembayaran Pelunasan
                        </h5>

                        <p class="text-muted">
                            DP sudah terpenuhi. Silakan lunasi sisa pembayaran
                            sebelum pesanan dikirim.
                        </p>

                        <h4 class="fw-bold text-success mb-3">
                            Rp {{ number_format($sisaPelunasan, 0, ',', '.') }}
                        </h4>

                        <a href="{{ route('pelanggan.pelunasan.create', $pesanan->id) }}"
                        class="btn btn-catering">
                            <i class="bi bi-wallet2 me-2"></i>
                            Bayar Pelunasan Sekarang
                        </a>

                    </div>
                </div>

            @elseif($pelunasanMenunggu)
                <div class="alert alert-warning">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Bukti pelunasan sedang menunggu verifikasi Admin.
                </div>

            @elseif($sisaPelunasan <= 0 && $dpDibayar >= $targetDP)
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Seluruh pembayaran pesanan sudah lunas.
                </div>
            @endif

            {{-- RINCIAN HARGA --}}
            <h5 class="fw-bold mb-3">
                <i class="bi bi-receipt me-2"></i>
                Rincian Harga
            </h5>

            <div class="card bg-light border-0 rounded-3">

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Jumlah Porsi</span>
                        <span>
                            {{ number_format($pesanan->jumlah_porsi) }} porsi
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Harga per Porsi</span>
                        <span>
                            Rp {{ number_format(
                                $pesanan->jumlah_porsi > 0
                                ? $pesanan->total_harga / $pesanan->jumlah_porsi
                                : 0,
                                0, ',', '.'
                            ) }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="fw-bold fs-5">
                            Total Pesanan
                        </span>

                        <span class="fw-bold fs-4 text-success">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- INFORMASI STATUS --}}
            <div class="alert alert-info mt-4 mb-0">

                <i class="bi bi-info-circle me-2"></i>

                @if($pesanan->status == 'menunggu')
                    Pesanan Anda sedang menunggu konfirmasi dari pihak katering.

                @elseif($pesanan->status == 'diproses')
                    Pesanan Anda telah dikonfirmasi dan sedang diproses.

                @elseif($pesanan->status == 'sedang_dimasak')
                    Pesanan Anda sedang dimasak oleh tim dapur.

                @elseif($pesanan->status == 'siap_diantar')
                    Pesanan Anda sudah siap dan menunggu proses pengiriman.

                @elseif($pesanan->status == 'dalam_pengiriman')
                    Pesanan Anda sedang dalam perjalanan menuju alamat pengiriman.

                @elseif($pesanan->status == 'selesai')
                    Pesanan Anda telah berhasil diantarkan. Terima kasih telah memesan!

                @elseif($pesanan->status == 'ditolak')
                    Mohon maaf, pesanan Anda ditolak.

                @endif

            </div>

        </div>

    </div>

</div>

{{-- CSS TIMELINE --}}
<style>

    .timeline-pesanan {
        position: relative;
        padding-left: 10px;
    }

    .timeline-item {
        display: flex;
        gap: 18px;
        position: relative;
        padding-bottom: 30px;
        color: #adb5bd;
    }

    .timeline-item:not(:last-child)::before {
        content: "";
        position: absolute;
        left: 17px;
        top: 38px;
        width: 3px;
        height: calc(100% - 38px);
        background: #dee2e6;
    }

    .timeline-active:not(:last-child)::before {
        background: #198754;
    }

    .timeline-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e9ecef;
        color: #adb5bd;
        z-index: 1;
    }

    .timeline-active .timeline-icon {
        background: #198754;
        color: white;
    }

    .timeline-active .timeline-content {
        color: #212529;
    }

    .timeline-content {
        padding-top: 5px;
    }

    /* TABEL RINCIAN MENU */
    .table-pesanan {
        border: 1px solid #e5d5c8;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-pesanan thead th {
        background: #3e2723;
        color: #ffffff;
        border-color: #5d4037;
        padding: 14px;
        font-weight: 600;
    }

    .table-pesanan tbody td {
        background: #fffaf5;
        color: #3e2723;
        padding: 13px;
        border-color: #eadfd5;
    }

    .table-pesanan tbody tr:hover td {
        background: #f3e6d8;
    }

    .table-pesanan tbody tr:last-child td {
        border-bottom: none;
    }

</style>

@endsection
