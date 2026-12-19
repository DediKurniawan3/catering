@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Tombol kembali --}}
    <a href="{{ route('dapur.pesanan.index') }}"
       class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="mb-4">
        <h2>Detail Pesanan Produksi</h2>
        <p class="text-muted">
            Informasi lengkap pesanan untuk keperluan produksi dapur.
        </p>
    </div>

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

                <tr>
                    <th>Alamat Pengantaran</th>
                    <td>{{ $pesanan->alamat_pengiriman ?? '-' }}</td>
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
                    <th width="200">Paket Katering</th>
                    <td>{{ $pesanan->paket->nama_paket ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Jumlah Porsi</th>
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
                    <th>Catatan Pelanggan</th>
                    <td>{{ $pesanan->catatan ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-primary">
                            {{ ucfirst($pesanan->status) }}
                        </span>
                    </td>
                </tr>

            </table>

        </div>
    </div>
    
    {{-- DAFTAR MENU PESANAN --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                {{ $pesanan->jenis_pemesanan === 'custom'
                    ? 'Daftar Custom Menu'
                    : 'Daftar Menu dalam Paket' }}
            </h5>

            @if($pesanan->jenis_pemesanan === 'custom')

                @if($pesanan->detail && $pesanan->detail->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Jumlah Porsi</th>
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
                        Belum ada detail menu dalam pesanan ini.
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
                        Belum ada menu yang terdaftar dalam paket ini.
                    </div>
                @endif

            @endif

        </div>
    </div>

</div>

{{-- UPDATE STATUS PRODUKSI --}}
<div class="card shadow-sm mt-4 border-0">
    <div class="card-body">

        <h4 class="mb-3">
            <i class="bi bi-clipboard-check me-2"></i>
            Status Produksi
        </h4>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $statusProduksi = $pesanan->status_produksi ?? 'menunggu';

            $statusLabel = [
                'menunggu' => 'Menunggu',
                'persiapan' => 'Persiapan',
                'sedang_dimasak' => 'Sedang Dimasak',
                'packing' => 'Packing',
                'selesai' => 'Selesai',
            ];

            $statusWarna = [
                'menunggu' => 'secondary',
                'persiapan' => 'warning',
                'sedang_dimasak' => 'primary',
                'packing' => 'info',
                'selesai' => 'success',
            ];
        @endphp

        <p>
            Status saat ini:
            <span class="badge bg-{{ $statusWarna[$statusProduksi] ?? 'secondary' }}">
                {{ $statusLabel[$statusProduksi] ?? ucfirst($statusProduksi) }}
                </span>
        </p>

        <form action="{{ route('dapur.pesanan.status', $pesanan->id) }}"
              method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Ubah Status Produksi
                </label>

                <select name="status_produksi" class="form-select" required>
                    <option value="menunggu"
                        {{ $statusProduksi == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="persiapan"
                        {{ $statusProduksi == 'persiapan' ? 'selected' : '' }}>
                        Persiapan
                    </option>

                    <option value="sedang_dimasak"
                        {{ $statusProduksi == 'sedang_dimasak' ? 'selected' : '' }}>
                        Sedang Dimasak
                    </option>

                    <option value="packing"
                        {{ $statusProduksi == 'packing' ? 'selected' : '' }}>
                        Packing
                    </option>

                    <option value="selesai"
                        {{ $statusProduksi == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-arrow-repeat me-1"></i>
                Update Status Produksi
            </button>
        </form>

    </div>
</div>

@endsection