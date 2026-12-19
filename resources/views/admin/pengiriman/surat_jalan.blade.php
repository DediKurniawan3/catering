
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan - {{ $pesanan->kode_pemesanan }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f3f3;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .surat {
            max-width: 850px;
            margin: 30px auto;
            padding: 45px;
            background: white;
            border: 1px solid #ddd;
        }

        .judul {
            text-align: center;
            border-bottom: 3px solid #493329;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .judul h2 {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .data-pesanan td {
            padding: 7px 5px;
            vertical-align: top;
        }

        .tabel-menu th,
        .tabel-menu td {
            border: 1px solid #333;
            padding: 10px;
        }

        .tanda-tangan {
            margin-top: 65px;
            text-align: center;
        }

        .garis {
            margin-top: 75px;
            border-bottom: 1px solid #333;
            width: 190px;
            margin-left: auto;
            margin-right: auto;
        }

        @media print {
            body {
                background: white;
            }

            .surat {
                margin: 0;
                max-width: 100%;
                border: none;
                padding: 15px;
            }

            .no-print {
                display: none !important;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

<div class="surat">

    <div class="d-flex justify-content-between mb-3 no-print">
        <a href="{{ route('admin.pengiriman.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-dark">
            Cetak Surat Jalan
        </button>
    </div>

    {{-- KOP SURAT --}}
    <div class="judul">
        <h2>SAJINUSA</h2>
        <p class="mb-0">SURAT JALAN PENGIRIMAN</p>
    </div>

    {{-- NOMOR SURAT --}}
    <div class="d-flex justify-content-between mb-4">
        <div>
            <strong>Nomor Surat Jalan:</strong>
            SJ/{{ now()->format('Ymd') }}/{{ $pesanan->id }}
        </div>

        <div>
            <strong>Tanggal Cetak:</strong>
            {{ now()->format('d-m-Y') }}
        </div>
    </div>

    {{-- INFORMASI PELANGGAN --}}
    <h5 class="fw-bold mb-3">Informasi Pengiriman</h5>

    <table class="data-pesanan w-100 mb-4">
        <tr>
            <td width="180">Kode Pesanan</td>
            <td width="15">:</td>
            <td>{{ $pesanan->kode_pemesanan }}</td>
        </tr>

        <tr>
            <td>Nama Penerima</td>
            <td>:</td>
            <td>{{ $pesanan->user->name ?? '-' }}</td>
        </tr>

        <tr>
            <td>Alamat Pengantaran</td>
            <td>:</td>
            <td>{{ $pesanan->alamat_pengiriman ?? '-' }}</td>
        </tr>

        <tr>
            <td>Tanggal Acara</td>
            <td>:</td>
            <td>
                {{ $pesanan->tanggal_acara
                    ? \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d-m-Y')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <td>Waktu Pengantaran</td>
            <td>:</td>
            <td>{{ $pesanan->waktu_pengiriman
                ? \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i')
                : '-' }}
            </td>
        </tr>

        <tr>
            <td>Jumlah Porsi</td>
            <td>:</td>
            <td>{{ number_format($pesanan->jumlah_porsi) }} porsi</td>
        </tr>
    </table>

    {{-- RINCIAN MENU --}}
    <h5 class="fw-bold mb-3">Rincian Pesanan</h5>

    <table class="table tabel-menu mb-4">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Menu</th>
                <th width="150">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pesanan->detail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->nama_menu }}</td>
                    <td>{{ $detail->jumlah }}</td>
                </tr>
            @empty
                @if($pesanan->paket && $pesanan->paket->menus->count())
                    @foreach($pesanan->paket->menus as $menu)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $menu->nama_menu }}</td>
                            <td>Termasuk paket</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">
                            Tidak ada rincian menu.
                        </td>
                    </tr>
                @endif
            @endforelse
        </tbody>
    </table>

    {{-- CATATAN --}}
    <div class="mb-4">
        <strong>Catatan Pesanan:</strong>
        <p class="mt-2">
            {{ $pesanan->catatan ?: 'Tidak ada catatan tambahan.' }}
        </p>
    </div>

    <p class="mt-4">
        Demikian surat jalan ini dibuat sebagai bukti pengiriman pesanan dari SajiNusa.
    </p>

    {{-- TANDA TANGAN --}}
    <div class="row tanda-tangan">
        <div class="col-6">
            <p>Petugas Pengirim,</p>
            <div class="garis"></div>
            <p>Nama dan tanda tangan</p>
        </div>

        <div class="col-6">
            <p>Penerima,</p>
            <div class="garis"></div>
            <p>Nama dan tanda tangan</p>
        </div>
    </div>

</div>

</body>
</html>

