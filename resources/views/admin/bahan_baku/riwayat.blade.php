
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Riwayat Stok Bahan Baku</h2>
            <p class="text-muted">Catatan seluruh stok masuk dan keluar</p>
        </div>

        <a href="{{ route('admin.bahan_baku.transaksi') }}"
           class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Bahan</th>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayatStok as $riwayat)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d/m/Y') }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $riwayat->bahanBaku->nama_bahan ?? '-' }}
                                </td>

                                <td>
                                    @if($riwayat->jenis == 'masuk')
                                        <span class="badge bg-success">
                                            <i class="bi bi-arrow-down-circle"></i>
                                            Stok Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-arrow-up-circle"></i>
                                            Stok Keluar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="fw-bold
                                        {{ $riwayat->jenis == 'masuk' ? 'text-success' : 'text-danger' }}">
                                        {{ $riwayat->jenis == 'masuk' ? '+' : '-' }}
                                        {{ number_format($riwayat->jumlah, 2, ',', '.') }}
                                        {{ $riwayat->bahanBaku->satuan ?? '' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $riwayat->keterangan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">
                                        Belum ada riwayat transaksi stok.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
