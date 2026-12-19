@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')

<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-1">Detail Pembayaran</h4>
        <p class="text-muted mb-0">Informasi tagihan dan transaksi pelanggan.</p>
    </div>

    <a href="{{ route('admin.pembayaran.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- INFORMASI PESANAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="content-card h-100">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-receipt me-2"></i>Informasi Pesanan
            </h5>

            <table class="table table-borderless">
                <tr>
                    <td class="text-muted">Kode Pesanan</td>
                    <td class="fw-semibold">{{ $pemesanan->kode_pemesanan }}</td>
                </tr>

                <tr>
                    <td class="text-muted">Pelanggan</td>
                    <td>{{ $pemesanan->pelanggan->name ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="text-muted">Paket</td>
                    <td>{{ $pemesanan->paket->nama_paket ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="text-muted">Jumlah Porsi</td>
                    <td>{{ $pemesanan->jumlah_porsi }} Porsi</td>
                </tr>

                <tr>
                    <td class="text-muted">Tanggal Acara</td>
                    <td>
                        {{ $pemesanan->tanggal_acara
                            ? $pemesanan->tanggal_acara->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- RINGKASAN TAGIHAN --}}
    <div class="col-md-6">
        <div class="content-card h-100">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-wallet2 me-2"></i>Ringkasan Tagihan
            </h5>

            <div class="mb-3">
                <small class="text-muted">Total Tagihan</small>
                <h3 class="fw-bold">
                    Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                </h3>
            </div>

            <div class="mb-3">
                <small class="text-muted">Total Dibayar</small>
                <h4 class="fw-bold text-success">
                    Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                </h4>
            </div>

            <div class="mb-3">
                <small class="text-muted">Sisa Tagihan</small>
                <h4 class="fw-bold text-danger">
                    Rp {{ number_format(max($sisaPembayaran, 0), 0, ',', '.') }}
                </h4>
            </div>

            @if($sisaPembayaran <= 0)
                <span class="badge bg-success px-3 py-2">
                    <i class="bi bi-check-circle me-1"></i> LUNAS
                </span>
            @elseif($totalDibayar > 0)
                <span class="badge bg-warning text-dark px-3 py-2">
                    <i class="bi bi-clock me-1"></i> BELUM LUNAS
                </span>
            @else
                <span class="badge bg-danger px-3 py-2">
                    <i class="bi bi-exclamation-circle me-1"></i> BELUM BAYAR
                </span>
            @endif

        </div>
    </div>

</div>


{{-- FORM TAMBAH PEMBAYARAN --}}
@if($sisaPembayaran > 0)

<div class="content-card mb-4">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-plus-circle me-2"></i>Catat Pelunasan Tunai
    </h5>

    <div class="alert alert-info">
        Pembayaran ini digunakan Admin untuk mencatat pelunasan
        secara tunai yang diterima langsung dari pelanggan.
    </div>

    <form action="{{ route('admin.pembayaran.store', $pemesanan->id) }}"
          method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jumlah Pembayaran</label>
                <input type="number"
                       name="jumlah_bayar"
                       class="form-control"
                       min="1"
                       max="{{ $sisaPembayaran }}"
                       required
                       placeholder="Masukkan nominal">

                <small class="text-muted">
                    Maksimal Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                </small>

                @error('jumlah_bayar')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Pembayaran</label>
                <input type="date"
                       name="tanggal_pembayaran"
                       class="form-control"
                       value="{{ date('Y-m-d') }}"
                       required>

                @error('tanggal_pembayaran')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="catatan"
                          class="form-control"
                          rows="3"
                          placeholder="Catatan pembayaran (opsional)"></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Pelunasan Tunai
                </button>
            </div>
        </div>
    </form>
</div>

@endif


{{-- VERIFIKASI BUKTI TRANSFER --}}
@php
    $pembayaranMenunggu = $pemesanan->pembayarans
        ->where('status_verifikasi', 'menunggu');
@endphp

<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Ada {{ $pembayaranMenunggu->count() }} pembayaran yang menunggu verifikasi.
    Pastikan bukti transfer sudah diperiksa sebelum menerima pembayaran.
</div>
@php
    $pembayaranMenunggu = $pemesanan->pembayarans
        ->where('status_verifikasi', 'menunggu');
@endphp

@if($pembayaranMenunggu->isNotEmpty())
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-shield-check me-2"></i>
            Verifikasi Bukti Transfer
        </h5>

        @foreach($pembayaranMenunggu as $pembayaran)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="badge bg-warning text-dark">
                            Menunggu Verifikasi
                        </span>

                        <h6 class="fw-bold mt-2 mb-1">
                            {{ $pembayaran->jenis_pembayaran }}
                        </h6>

                        <small class="text-muted d-block">
                            Metode:
                            <strong>{{ $pembayaran->metode_pembayaran ?? '-' }}</strong>
                        </small>

                        <small class="text-muted">
                            {{ $pembayaran->tanggal_pembayaran->format('d-m-Y') }}
                        </small>
                    </div>

                    <h5 class="fw-bold text-success">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </h5>
                </div>

                @if($pembayaran->bukti_pembayaran)
                    <p class="fw-semibold mb-2">Bukti Transfer:</p>

                    <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                       target="_blank">
                        <img
                            src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                            alt="Bukti Transfer"
                            class="img-thumbnail mb-3"
                            style="max-width: 300px; max-height: 300px; object-fit: contain;">
                    </a>
                @else
                    <div class="alert alert-danger">
                        Bukti transfer tidak ditemukan.
                    </div>
                @endif

                <div class="d-flex gap-2 flex-wrap">

                    <form action="{{ route('admin.pembayaran.terima', $pembayaran->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menerima pembayaran ini?')">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Terima Pembayaran
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-danger"
                            data-bs-toggle="collapse"
                            data-bs-target="#tolakPembayaran{{ $pembayaran->id }}">
                        <i class="bi bi-x-circle me-1"></i>
                        Tolak Pembayaran
                    </button>

                </div>

                <div class="collapse mt-3"
                     id="tolakPembayaran{{ $pembayaran->id }}">

                    <form action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                          method="POST">
                        @csrf

                        <label class="form-label fw-semibold">
                            Alasan Penolakan
                        </label>

                        <textarea name="catatan_admin"
                                  class="form-control mb-2"
                                  rows="3"
                                  required
                                  placeholder="Contoh: Bukti transfer tidak sesuai dengan nominal pembayaran."></textarea>

                        <button type="submit" class="btn btn-danger">
                            Kirim Penolakan
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

    </div>
@endif

{{-- RIWAYAT PEMBAYARAN --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-clock-history me-2"></i>Riwayat Pembayaran
    </h5>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pemesanan->pembayarans->sortBy('tanggal_pembayaran') as $pembayaran)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $pembayaran->tanggal_pembayaran->format('d-m-Y') }}
                        </td>

                        <td>
                            @if($pembayaran->jenis_pembayaran == 'DP')
                                <span class="badge bg-info">DP</span>
                            @else
                                <span class="badge bg-success">Pelunasan</span>
                            @endif
                        </td>

                        <td>
                            <i class="bi bi-{{ $pembayaran->metode_pembayaran == 'Transfer' ? 'bank' : 'cash' }} me-1"></i>
                            {{ $pembayaran->metode_pembayaran }}
                        </td>

                        <td class="fw-semibold text-success">
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($pembayaran->status_verifikasi == 'diterima')
                                <span class="badge bg-success">Diterima</span>
                            @elseif($pembayaran->status_verifikasi == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($pembayaran->status_verifikasi == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                        <td>
                            {{ $pembayaran->catatan ?? '-' }}

                            @if($pembayaran->status_verifikasi == 'ditolak' && $pembayaran->catatan_admin)
                                <div class="text-danger small mt-1">
                                    Alasan: {{ $pembayaran->catatan_admin }}
                                </div>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-wallet2 fs-3"></i>
                            <p class="mb-0 mt-2">Belum ada transaksi pembayaran.</p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection