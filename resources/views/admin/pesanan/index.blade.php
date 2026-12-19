@extends('layouts.admin')

@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Daftar Pesanan</h2>
            <p class="text-muted">Kelola seluruh pesanan katering pelanggan.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Jumlah Porsi</th>
                            <th>Tanggal Acara</th>
                            <th>Waktu Pengiriman</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $pesanan->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->paket->nama_paket ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->jumlah_porsi ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $pesanan->waktu_pengiriman
                                        ? \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($pesanan->total_harga ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($pesanan->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($pesanan->status == 'diproses')
                                        <span class="badge bg-primary">Diproses</span>
                                    @elseif ($pesanan->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif ($pesanan->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($pesanan->status ?? 'Tidak diketahui') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada pesanan masuk.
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