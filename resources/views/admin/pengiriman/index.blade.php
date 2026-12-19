
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4">Daftar Pengiriman</h1>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Pesanan Siap Diantar
            </h6>
        </div>

        <div class="card-body">

            @if($pesanans->count() > 0)

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Paket</th>
                                <th>Jumlah Porsi</th>
                                <th>Tanggal Acara</th>
                                <th>Waktu Pengantaran</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $pesanan->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->paket->nama_paket ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->jumlah_porsi }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d F Y') }}
                                </td>

                                <td>
                                    {{ $pesanan->waktu_pengiriman
                                        ? \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->alamat_pengiriman ?? '-' }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.pengiriman.show', $pesanan->id) }}"
                                        class="btn btn-sm btn-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.pengiriman.surat_jalan', $pesanan->id) }}"
                                        class="btn btn-sm btn-success">
                                            <i class="bi bi-printer"></i> Surat Jalan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="alert alert-info">
                    Belum ada pesanan yang siap diantar.
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
