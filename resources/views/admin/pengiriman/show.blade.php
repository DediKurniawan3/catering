
@extends('layouts.admin')

@section('title', 'Detail Pengiriman')
@section('page-title', 'Detail Pengiriman')

@section('content')

<div class="container-fluid">

    <div class="mb-3">
        <a href="{{ route('admin.pengiriman.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Informasi Pesanan</h5>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Kode Pemesanan</strong>
                    <p>{{ $pesanan->kode_pemesanan ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Jenis Pemesanan</strong>
                    <p>
                        @if($pesanan->jenis_pemesanan === 'custom')
                            <span class="badge bg-info text-dark">Custom Menu</span>
                        @else
                            <span class="badge bg-warning text-dark">Paket Katering</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Nama Pelanggan</strong>
                    <p>{{ $pesanan->user->name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Nama Paket</strong>
                    <p>{{ $pesanan->paket->nama_paket ?? '-' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Jumlah Total Porsi</strong>
                    <p>{{ number_format($pesanan->jumlah_porsi) }} Porsi</p>
                </div>

                <div class="col-md-6">
                    <strong>Tanggal Acara</strong>
                    <p>
                        {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Waktu Pengantaran</strong>
                    <p>
                        {{ $pesanan->waktu_pengiriman
                            ? \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i')
                            : '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <strong>Total Harga</strong>
                    <p>
                        <strong>
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </strong>
                    </p>
                </div>
            </div>

            <div class="mb-3">
                <strong>Alamat Pengantaran</strong>
                <p>{{ $pesanan->alamat_pengiriman ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <strong>Catatan</strong>
                <p>{{ $pesanan->catatan ?: '-' }}</p>
            </div>

        </div>
    </div>

    {{-- DAFTAR MENU --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Menu yang Dikirim</h5>
        </div>

        <div class="card-body">

            @if($pesanan->jenis_pemesanan === 'custom')

                @if($pesanan->detail && $pesanan->detail->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Jumlah Porsi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pesanan->detail as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $detail->nama_menu }}</td>
                                        <td>{{ number_format($detail->jumlah) }} porsi</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <div class="alert alert-warning">
                        Belum ada rincian menu pesanan.
                    </div>
                @endif

            @else

                @if($pesanan->paket && $pesanan->paket->menus->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Jumlah Porsi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pesanan->paket->menus as $menu)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $menu->nama_menu }}</td>
                                        <td>{{ number_format($pesanan->jumlah_porsi) }} porsi</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <div class="alert alert-warning">
                        Belum ada menu yang terdaftar dalam paket ini.
                    </div>
                @endif

            @endif

        </div>
    </div>

    {{-- STATUS PENGIRIMAN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Status Pengiriman</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($pesanan->status == 'siap_diantar')

                <span class="badge bg-primary mb-3">Siap Diantar</span>

                <form action="{{ route('admin.pengiriman.status', $pesanan->id) }}"
                      method="POST">
                    @csrf
                    <input type="hidden" name="status" value="dalam_pengiriman">

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-truck"></i>
                        Mulai Pengiriman
                    </button>
                </form>

            @elseif($pesanan->status == 'dalam_pengiriman')

                <span class="badge bg-warning text-dark mb-3">
                    Dalam Pengiriman
                </span>

                <form action="{{ route('admin.pengiriman.status', $pesanan->id) }}"
                      method="POST">
                    @csrf
                    <input type="hidden" name="status" value="selesai">

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Yakin pesanan sudah sampai?')">
                        <i class="bi bi-check-circle"></i>
                        Selesaikan Pengiriman
                    </button>
                </form>

            @elseif($pesanan->status == 'selesai')

                <span class="badge bg-success">
                    Pengiriman Selesai
                </span>

                <div class="alert alert-success mt-3">
                    <i class="bi bi-check-circle-fill"></i>
                    Pesanan telah berhasil diantarkan kepada pelanggan.
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
