
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('admin.pesanan.index') }}"
           class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h2>Detail Pesanan</h2>
        <p class="text-muted">Informasi lengkap pesanan pelanggan.</p>
    </div>

    {{-- NOTIFIKASI --}}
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

    {{-- INFORMASI PELANGGAN --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="mb-3">Informasi Pelanggan</h5>

            <table class="table">
                <tr>
                    <th width="200">Nama Pelanggan</th>
                    <td>{{ $pesanan->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $pesanan->user->email ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="mb-3">Informasi Pesanan</h5>

            <table class="table">
                <tr>
                    <th width="200">Kode Pemesanan</th>
                    <td>
                        <strong>{{ $pesanan->kode_pemesanan }}</strong>
                    </td>
                </tr>

                <tr>
                    <th>Jenis Pemesanan</th>
                    <td>
                        @if($pesanan->jenis_pemesanan === 'custom')
                            <span class="badge bg-info text-dark">Custom Menu</span>
                        @else
                            <span class="badge bg-warning text-dark">Paket Katering</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Paket Katering</th>
                    <td>{{ $pesanan->paket->nama_paket ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Jumlah Total Porsi</th>
                    <td>{{ number_format($pesanan->jumlah_porsi) }} porsi</td>
                </tr>

                <tr>
                    <th>Tanggal Acara</th>
                    <td>
                        {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d F Y') }}
                    </td>
                </tr>

                <tr>
                    <th>Waktu Pengantaran</th>
                    <td>
                        {{ $pesanan->waktu_pengiriman
                            ? \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i')
                            : '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Alamat Pengantaran</th>
                    <td>{{ $pesanan->alamat_pengiriman ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Catatan</th>
                    <td>{{ $pesanan->catatan ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Total Harga</th>
                    <td>
                        <strong class="text-success">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>

                <tr>
                    <th>Status Pesanan</th>
                    <td>
                        <span class="badge bg-primary">
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Status Produksi</th>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status_produksi ?? 'menunggu')) }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- DAFTAR MENU --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h5 class="mb-3">Rincian Menu Pesanan</h5>

            @if($pesanan->jenis_pemesanan === 'custom')

                @if($pesanan->detail && $pesanan->detail->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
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
                                @foreach($pesanan->detail as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $detail->nama_menu }}</td>
                                        <td>{{ number_format($detail->jumlah) }} porsi</td>
                                        <td>
                                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>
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
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pesanan->paket->menus as $menu)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $menu->nama_menu }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <div class="alert alert-warning">
                        Belum ada menu dalam paket ini.
                    </div>
                @endif

            @endif

        </div>
    </div>

    {{-- TOMBOL TERIMA / TOLAK --}}
    @if($pesanan->status == 'menunggu')

        <div class="d-flex gap-2 mb-4">

            <form action="{{ route('admin.pesanan.status', $pesanan->id) }}"
                  method="POST">
                @csrf
                <input type="hidden" name="status" value="diproses">

                <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Terima pesanan ini?')">
                    <i class="bi bi-check-circle"></i>
                    Terima Pesanan
                </button>
            </form>

            <form action="{{ route('admin.pesanan.status', $pesanan->id) }}"
                  method="POST">
                @csrf
                <input type="hidden" name="status" value="ditolak">

                <button type="submit"
                        class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menolak pesanan ini?')">
                    <i class="bi bi-x-circle"></i>
                    Tolak Pesanan
                </button>
            </form>

        </div>

    @endif

</div>

@endsection
