@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Pesanan Produksi Dapur</h2>
        <p class="text-muted">
            Daftar pesanan yang sudah disetujui Admin dan siap dikerjakan.
        </p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- REKAP PRODUKSI PER TANGGAL --}}
            <h5 class="mb-3">Rekap Produksi Berdasarkan Tanggal</h5>

            <div class="row mb-4">

                @forelse ($rekapTanggal as $tanggal => $dataPesanan)

                    @php
                        $totalPorsi = $dataPesanan->sum('jumlah_porsi');
                        $totalPesanan = $dataPesanan->count();

                        $rekapPaket = $dataPesanan->groupBy(function ($pesanan) {
                            return $pesanan->paket->nama_paket ?? 'Paket Tidak Diketahui';
                        });
                    @endphp

                    <div class="col-md-6 col-lg-4 mb-3">

                        <div class="card border-primary shadow-sm h-100">

                            <div class="card-header bg-primary text-white">
                                <strong>
                                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                </strong>
                            </div>

                            <div class="card-body">

                                <h6>
                                    Total Pesanan:
                                    <span class="badge bg-secondary">
                                        {{ $totalPesanan }} pesanan
                                    </span>
                                </h6>

                                <h5 class="text-success">
                                    Total Produksi: {{ number_format($totalPorsi) }} porsi
                                </h5>

                                <hr>

                                <strong>Rincian Paket:</strong>

                                <ul class="mt-2 mb-0">

                                    @foreach ($rekapPaket as $namaPaket => $pesananPaket)

                                        <li>
                                            {{ $namaPaket }}:
                                            <strong>
                                                {{ number_format($pesananPaket->sum('jumlah_porsi')) }}
                                                porsi
                                            </strong>
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info">
                            Belum ada pesanan produksi.
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Jumlah Porsi</th>
                            <th>Tanggal Acara</th>
                            <th>Waktu Pengantaran</th>
                            <th>Status</th>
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
                                    {{ $pesanan->jumlah_porsi }} porsi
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
                                    <span class="badge bg-primary">
                                        Diproses
                                    </span>

                                    <a href="{{ route('dapur.pesanan.show', $pesanan->id) }}"
                                        class="btn btn-sm btn-info mt-1">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada pesanan yang harus diproduksi.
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