@extends('layouts.admin')

@section('content')

<style>
    .stock-welcome {
        background: linear-gradient(120deg, #38251d, #76513c);
        color: white;
        border-radius: 18px;
        padding: 27px 30px;
        margin-bottom: 24px;
    }

    .stock-welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .stock-welcome p {
        color: #eadbd0;
        margin: 0;
    }

    
    .stock-stat {
        border: none;
        border-radius: 17px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(50,30,20,.08);
        color: #fff;
    }

    /* Warna kartu pertama */
    .row.g-3.mb-4 > div:nth-child(1) .stock-stat {
        background: #8B5E46;
    }

    /* Warna kartu kedua */
    .row.g-3.mb-4 > div:nth-child(2) .stock-stat {
        background: #58658F;
    }

    /* Warna kartu ketiga */
    .row.g-3.mb-4 > div:nth-child(3) .stock-stat {
        background: #47745A;
    }

    /* Warna kartu keempat */
    .row.g-3.mb-4 > div:nth-child(4) .stock-stat {
        background: #A65342;
    }

    .stock-stat-label {
        color: rgba(255,255,255,.9);
        font-size: 13px;
    }

    .stock-stat-value {
        color: #fff;
        font-size: 28px;
        font-weight: 750;
        margin: 12px 0 5px;
    }

    .stock-stat small {
        color: rgba(255,255,255,.85) !important;
    }

    .stock-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        background: rgba(255,255,255,.18) !important;
        color: #fff !important;
    }


    .stock-panel {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
    }

    .stock-panel-title {
        color: #38251d;
        font-weight: 700;
    }

    .stock-table {
        min-width: 850px;
    }

    .stock-table th {
        font-size: 12px;
        color: #777;
        white-space: nowrap;
        padding: 14px 12px;
    }

    .stock-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    @media(max-width:768px) {
        .stock-welcome {
            padding: 22px;
        }

        .stock-panel {
            padding: 17px;
        }
    }
</style>

{{-- HEADER --}}
<div class="stock-welcome">
    <h3>Manajemen Kebutuhan Bahan 👨‍🍳</h3>
    <p>
        Pantau kebutuhan bahan baku dan ketersediaan stok untuk seluruh pesanan produksi.
    </p>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="stock-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="stock-stat-label">Pesanan Aktif</span>
                <div class="stock-stat-icon" style="background:#f0e4d9;color:#8b5e46">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <div class="stock-stat-value">{{ $pesanan->count() }}</div>
            <small class="text-muted">Pesanan dalam proses produksi</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stock-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="stock-stat-label">Jenis Bahan</span>
                <div class="stock-stat-icon" style="background:#e5e9f9;color:#586db7">
                    <i class="bi bi-basket"></i>
                </div>
            </div>
            <div class="stock-stat-value">{{ $totalJenisBahan }}</div>
            <small class="text-muted">Jenis bahan yang dibutuhkan</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stock-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="stock-stat-label">Stok Cukup</span>
                <div class="stock-stat-icon" style="background:#e4f2e9;color:#41845b">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <div class="stock-stat-value">{{ $totalStokCukup }}</div>
            <small class="text-muted">Bahan tersedia mencukupi</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stock-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="stock-stat-label">Stok Kurang</span>
                <div class="stock-stat-icon" style="background:#fbe8e5;color:#c45b4d">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stock-stat-value">{{ $totalStokKurang }}</div>
            <small class="text-muted">Bahan perlu ditambah</small>
        </div>
    </div>

</div>

@if($totalPeriksaSatuan > 0)
    <div class="alert alert-warning border-0">
        <i class="bi bi-exclamation-circle me-2"></i>
        Ada {{ $totalPeriksaSatuan }} jenis bahan yang perlu diperiksa satuannya.
    </div>
@endif

    
    {{-- TABEL KEBUTUHAN BAHAN --}}
    <div class="stock-panel">

        <div class="mb-4">
            <h5 class="stock-panel-title mb-1">
                <i class="bi bi-box-seam me-2"></i>
                Rekap Kebutuhan Bahan
            </h5>
            <small class="text-muted">
                Perbandingan kebutuhan produksi dengan stok gudang
            </small>
        </div>

        <div>

            @if($kebutuhanBahan->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle stock-table">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Bahan</th>
                                <th>Kategori</th>
                                <th>Total Kebutuhan</th>
                                <th>Stok Saat Ini</th>
                                <th>Status Stok</th>
                                <th>Kekurangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($kebutuhanBahan as $index => $bahan)
                                @php
                                    // Format kebutuhan
                                    $pembagi = 1;
                                    $satuanTampil = $bahan['satuan'];

                                    if ($bahan['satuan'] == 'gram') {
                                        $pembagi = 1000;
                                        $satuanTampil = 'Kg';
                                    } elseif ($bahan['satuan'] == 'ml') {
                                        $pembagi = 1000;
                                        $satuanTampil = 'Liter';
                                    }

                                    $jumlahTampil = $bahan['jumlah'] / $pembagi;
                                    $kurangTampil = $bahan['kurang'] / $pembagi;

                                    // Format stok
                                    $pembagiStok = 1;
                                    $satuanStokTampil = $bahan['stok_satuan'];

                                    if ($bahan['stok_satuan'] == 'gram') {
                                        $pembagiStok = 1000;
                                        $satuanStokTampil = 'Kg';
                                    } elseif ($bahan['stok_satuan'] == 'ml') {
                                        $pembagiStok = 1000;
                                        $satuanStokTampil = 'Liter';
                                    }

                                    $stokTampil = $bahan['stok'] / $pembagiStok;
                                @endphp

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $bahan['nama_bahan'] }}
                                    </td>

                                    <td>
                                        {{ $bahan['kategori'] ?? '-' }}
                                    </td>

                                    <td class="fw-bold text-primary">
                                        {{ number_format($jumlahTampil, 2, ',', '.') }}
                                        {{ $satuanTampil }}
                                    </td>

                                    <td>
                                        {{ number_format($stokTampil, 2, ',', '.') }}
                                        {{ $satuanStokTampil }}
                                    </td>

                                    <td>
                                        @if($bahan['status'] == 'Stok Cukup')

                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Stok Cukup
                                            </span>

                                        @elseif($bahan['status'] == 'Stok Kurang')

                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-circle me-1"></i>
                                                Stok Kurang
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Periksa Satuan
                                            </span>

                                        @endif
                                    </td>

                                    <td>

                                        @if($bahan['status'] == 'Stok Kurang')

                                            <span class="text-danger fw-bold">
                                                {{ number_format($kurangTampil, 2, ',', '.') }}
                                                {{ $satuanTampil }}
                                            </span>

                                        @elseif($bahan['status'] == 'Stok Cukup')

                                            <span class="text-success">
                                                0
                                            </span>

                                        @else

                                            <span class="text-muted">-</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Kebutuhan dan stok ditampilkan dalam satuan yang mudah dibaca. 
                    Sistem melakukan konversi otomatis untuk memastikan perhitungan ketersediaan bahan tetap akurat.
                </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-basket text-muted" style="font-size: 60px;"></i>

                    <h5 class="mt-3 fw-bold">
                        Belum Ada Kebutuhan Bahan
                    </h5>

                    <p class="text-muted">
                        Belum ada pesanan aktif yang memiliki komposisi bahan baku.
                    </p>

                </div>

            @endif

        </div>

    </div>

    
    {{-- STYLE CETAK DAFTAR BELANJA --}}
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #print-daftar-belanja,
            #print-daftar-belanja * {
                visibility: visible !important;
            }

            #print-daftar-belanja {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
                padding: 20px !important;
            }

            .no-print {
                display: none !important;
            }

            #print-daftar-belanja table {
                width: 100%;
                border-collapse: collapse;
            }

            #print-daftar-belanja th,
            #print-daftar-belanja td {
                border: 1px solid #333 !important;
                padding: 10px !important;
                color: #000 !important;
            }
        }
    </style>

    {{-- DAFTAR BELANJA BAHAN --}}
    @php
        $daftarBelanja = $kebutuhanBahan->where('status', 'Stok Kurang');
    @endphp

    <div class="stock-panel mb-4" id="print-daftar-belanja">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h5 class="stock-panel-title mb-1">
                    <i class="bi bi-cart3 me-2"></i>
                    Daftar Belanja Bahan
                </h5>
                <small class="text-muted no-print">
                    Daftar bahan baku yang perlu dibeli karena stok tidak mencukupi
                </small>
            </div>

            @if($daftarBelanja->count() > 0)
                <button type="button"
                        onclick="window.print()"
                        class="btn btn-dark no-print">
                    <i class="bi bi-printer me-2"></i>
                    Cetak Daftar Belanja
                </button>
            @endif
        </div>

        {{-- HEADER KHUSUS CETAK --}}
        <div class="text-center mb-4 d-none d-print-block">
            <h3 class="fw-bold">SAJINUSA</h3>
            <h4>DAFTAR BELANJA BAHAN BAKU</h4>
            <p>Tanggal Cetak: {{ now()->format('d-m-Y') }}</p>
            <hr>
        </div>

        @if($daftarBelanja->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle stock-table">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Bahan</th>
                            <th>Kategori</th>
                            <th>Jumlah Perlu Dibeli</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($daftarBelanja as $bahan)
                            @php
                                $pembagi = 1;
                                $satuanTampil = $bahan['satuan'];

                                if ($bahan['satuan'] == 'gram') {
                                    $pembagi = 1000;
                                    $satuanTampil = 'Kg';
                                } elseif ($bahan['satuan'] == 'ml') {
                                    $pembagi = 1000;
                                    $satuanTampil = 'Liter';
                                }

                                $jumlahBeli = $bahan['kurang'] / $pembagi;
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $bahan['nama_bahan'] }}</td>
                                <td>{{ $bahan['kategori'] ?? '-' }}</td>
                                <td class="fw-bold">
                                    {{ number_format($jumlahBeli, 2, ',', '.') }}
                                    {{ $satuanTampil }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- TANDA TANGAN --}}
            <div class="row mt-5 d-none d-print-flex">
                <div class="col-6 text-center">
                    <p>Disiapkan oleh,</p>
                    <br><br><br>
                    <p>(................................)</p>
                    <p>Bagian Dapur</p>
                </div>

                <div class="col-6 text-center">
                    <p>Disetujui oleh,</p>
                    <br><br><br>
                    <p>(................................)</p>
                    <p>Admin</p>
                </div>
            </div>

        @else
            <div class="text-center py-4 no-print">
                <i class="bi bi-cart-check text-success" style="font-size: 48px;"></i>
                <h6 class="fw-bold mt-3">Tidak Ada Bahan yang Perlu Dibeli</h6>
                <p class="text-muted mb-0">
                    Semua stok bahan sudah mencukupi atau belum ada kebutuhan produksi.
                </p>
            </div>
        @endif

    </div>

    {{-- DAFTAR PESANAN --}}
    <div class="stock-panel">

        <div class="mb-4">
            <h5 class="stock-panel-title mb-1">
                <i class="bi bi-calendar-check me-2"></i>
                Pesanan yang Menjadi Dasar Perhitungan
            </h5>
            <small class="text-muted">
                Daftar pesanan yang digunakan untuk menghitung kebutuhan bahan baku
            </small>
        </div>

        <div class="card-body">

            @if($pesanan->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle stock-table">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Paket</th>
                                <th>Jumlah Porsi</th>
                                <th>Tanggal Acara</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($pesanan as $index => $order)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $order->kode_pemesanan }}
                                    </td>

                                    <td>
                                        {{ $order->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $order->paket->nama_paket ?? 'Menu Custom' }}
                                    </td>

                                    <td>
                                        {{ number_format($order->jumlah_porsi) }} porsi
                                    </td>

                                    <td>
                                        {{ $order->tanggal_acara?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        @if($order->status == 'diproses')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Produksi
                                            </span>
                                        @elseif($order->status == 'sedang_dimasak')
                                            <span class="badge bg-primary">
                                                Sedang Dimasak
                                            </span>
                                        @elseif($order->status == 'siap_diantar')
                                            <span class="badge bg-success">
                                                Siap Diantar
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $order->status }}
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Tidak ada pesanan aktif.
                    </p>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection