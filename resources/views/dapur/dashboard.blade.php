
@extends('layouts.admin')

@section('content')

<style>
    .kitchen-welcome {
        background: linear-gradient(120deg, #38251d, #76513c);
        color: white;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .kitchen-welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .kitchen-welcome p {
        color: #eadbd0;
        margin: 0;
    }

    .kitchen-stat {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 17px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(50, 30, 20, .035);
    }

    .kitchen-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .kitchen-stat-label {
        color: #888;
        font-size: 13px;
    }

    .kitchen-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .kitchen-stat-value {
        font-size: 28px;
        font-weight: 750;
        color: #38251d;
        margin-bottom: 5px;
    }

    .kitchen-stat-description {
        color: #999;
        font-size: 12px;
    }

    .kitchen-panel {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .kitchen-panel-title {
        color: #38251d;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .kitchen-panel-subtitle {
        color: #999;
        font-size: 13px;
    }

    .kitchen-table {
        min-width: 750px;
    }

    .kitchen-table th {
        color: #777;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        padding: 13px 10px;
    }

    .kitchen-table td {
        padding: 14px 10px;
        vertical-align: middle;
    }

    .upcoming-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #f0ebe6;
        padding: 16px 0;
    }

    .upcoming-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .upcoming-date {
        background: #f8f1eb;
        color: #80583f;
        border-radius: 11px;
        padding: 9px 12px;
        text-align: center;
        min-width: 85px;
        font-weight: 700;
        font-size: 13px;
    }

    @media(max-width: 768px) {
        .kitchen-welcome {
            padding: 22px;
        }

        .kitchen-panel {
            padding: 17px;
        }
    }

    /* WARNA SOLID STATISTIK SAJINUSA */

    /* Statistik utama */
    .kitchen-stat.stat-active {
        background: #8B5E46;
    }

    .kitchen-stat.stat-waiting {
        background: #B58A3A;
    }

    .kitchen-stat.stat-cooking {
        background: #A65342;
    }

    .kitchen-stat.stat-ready {
        background: #47745A;
    }

    /* Ringkasan produksi */
    .kitchen-stat.stat-needed {
        background: #65432E;
    }

    .kitchen-stat.stat-today {
        background: #555D8B;
    }

    .kitchen-stat.stat-finished {
        background: #47745A;
    }

    .kitchen-stat.stat-upcoming {
        background: #426D70;
    }

    /* Tulisan putih */
    .kitchen-stat.stat-active .kitchen-stat-label,
    .kitchen-stat.stat-active .kitchen-stat-value,
    .kitchen-stat.stat-active .kitchen-stat-description,
    .kitchen-stat.stat-waiting .kitchen-stat-label,
    .kitchen-stat.stat-waiting .kitchen-stat-value,
    .kitchen-stat.stat-waiting .kitchen-stat-description,
    .kitchen-stat.stat-cooking .kitchen-stat-label,
    .kitchen-stat.stat-cooking .kitchen-stat-value,
    .kitchen-stat.stat-cooking .kitchen-stat-description,
    .kitchen-stat.stat-ready .kitchen-stat-label,
    .kitchen-stat.stat-ready .kitchen-stat-value,
    .kitchen-stat.stat-ready .kitchen-stat-description,
    .kitchen-stat.stat-needed .kitchen-stat-label,
    .kitchen-stat.stat-needed .kitchen-stat-value,
    .kitchen-stat.stat-needed .kitchen-stat-description,
    .kitchen-stat.stat-today .kitchen-stat-label,
    .kitchen-stat.stat-today .kitchen-stat-value,
    .kitchen-stat.stat-today .kitchen-stat-description,
    .kitchen-stat.stat-finished .kitchen-stat-label,
    .kitchen-stat.stat-finished .kitchen-stat-value,
    .kitchen-stat.stat-finished .kitchen-stat-description,
    .kitchen-stat.stat-upcoming .kitchen-stat-label,
    .kitchen-stat.stat-upcoming .kitchen-stat-value,
    .kitchen-stat.stat-upcoming .kitchen-stat-description {
        color: #FFFFFF !important;
    }

    /* Ikon putih dengan background transparan */
    .kitchen-stat[class*="stat-"] .kitchen-stat-icon {
        background: rgba(255,255,255,0.18) !important;
        color: #FFFFFF !important;
    }

    /* Efek hover */
    .kitchen-stat[class*="stat-"] {
        border: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .kitchen-stat[class*="stat-"]:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,.15);
    }

    .kitchen-stat[class*="stat-"] .kitchen-stat-icon {
        background: rgba(255,255,255,0.18) !important;
        color: #FFFFFF !important;
    }

</style>

{{-- SAMBUTAN --}}
<div class="kitchen-welcome">
    <h3>Selamat datang, Tim Dapur 👨‍🍳</h3>
    <p>
        Pantau jadwal produksi, persiapan makanan, dan kebutuhan katering hari ini.
    </p>
</div>

{{-- STATISTIK UTAMA --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-active">
            <div class="kitchen-stat-top">
                <span class="kitchen-stat-label">Total Pesanan Aktif</span>
                <div class="kitchen-stat-icon" style="background:#f0e4d9;color:#8b5e46">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
            <div class="kitchen-stat-value">{{ $totalPesanan }}</div>
            <div class="kitchen-stat-description">Pesanan dalam proses produksi</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-waiting">
            <div class="kitchen-stat-top">
                <span class="kitchen-stat-label">Menunggu Produksi</span>
                <div class="kitchen-stat-icon" style="background:#fff1d6;color:#c28b26">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="kitchen-stat-value">{{ $menungguProduksi }}</div>
            <div class="kitchen-stat-description">Pesanan menunggu dikerjakan</div>
        </div>
    </div>

    
    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-cooking">
            <div class="kitchen-stat-top">
                <span class="kitchen-stat-label">Sedang Dimasak</span>
                <div class="kitchen-stat-icon">
                    <i class="bi bi-fire"></i>
                </div>
            </div>

            <div class="kitchen-stat-value">{{ $sedangDimasak }}</div>
            <div class="kitchen-stat-description">
                Produksi sedang berlangsung
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-ready">
            <div class="kitchen-stat-top">
                <span class="kitchen-stat-label">Siap Diantar</span>
                <div class="kitchen-stat-icon">
                    <i class="bi bi-truck"></i>
                </div>
            </div>

            <div class="kitchen-stat-value">{{ $siapDiantar }}</div>
            <div class="kitchen-stat-description">
                Produksi sudah selesai
            </div>
        </div>
    </div>


</div>

{{-- RINGKASAN PRODUKSI --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-needed">
            <div class="kitchen-stat-label mb-2">Porsi Perlu Diproduksi</div>
            <div class="kitchen-stat-value">
                {{ number_format($totalPorsi, 0, ',', '.') }}
            </div>
            <div class="kitchen-stat-description">Porsi belum selesai dimasak</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-today">
            <div class="kitchen-stat-label mb-2">Porsi Hari Ini</div>
            <div class="kitchen-stat-value">
                {{ number_format($totalPorsiHariIni, 0, ',', '.') }}
            </div>
            <div class="kitchen-stat-description">Kebutuhan produksi hari ini</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-finished">
            <div class="kitchen-stat-label mb-2">Produksi Selesai</div>
            <div class="kitchen-stat-value">
                {{ number_format($totalPorsiSelesai, 0, ',', '.') }}
            </div>
            <div class="kitchen-stat-description">Porsi sudah selesai diproduksi</div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kitchen-stat stat-upcoming">
            <div class="kitchen-stat-label mb-2">Porsi Mendatang</div>
            <div class="kitchen-stat-value">
                {{ number_format($totalPorsiMendatang, 0, ',', '.') }}
            </div>
            <div class="kitchen-stat-description">Kebutuhan acara berikutnya</div>
        </div>
    </div>

</div>

{{-- JADWAL PRODUKSI HARI INI --}}
<div class="kitchen-panel">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h5 class="kitchen-panel-title">
                <i class="bi bi-calendar-day me-2"></i>
                Jadwal Produksi Hari Ini
            </h5>
            <div class="kitchen-panel-subtitle">
                Daftar pesanan yang perlu diperhatikan tim dapur
            </div>
        </div>

        <a href="{{ route('dapur.pesanan.index') }}"
           class="btn btn-sm"
           style="background:#8b5e46;color:white">
            Lihat Semua Pesanan
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if($pesananHariIni->count() > 0)

        <div class="table-responsive">
            <table class="table table-hover align-middle kitchen-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Jumlah Porsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pesananHariIni as $pesanan)
                        <tr>
                            <td class="fw-semibold">
                                {{ \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i') }}
                            </td>

                            <td>{{ $pesanan->user->name ?? '-' }}</td>

                            <td>{{ $pesanan->paket->nama_paket ?? '-' }}</td>

                            <td class="fw-semibold">
                                {{ number_format($pesanan->jumlah_porsi, 0, ',', '.') }} Porsi
                            </td>

                            <td>
                                @if($pesanan->status == 'diproses')
                                    <span class="badge bg-warning text-dark">Menunggu Produksi</span>
                                @elseif($pesanan->status == 'sedang_dimasak')
                                    <span class="badge bg-danger">Sedang Dimasak</span>
                                @elseif($pesanan->status == 'siap_diantar')
                                    <span class="badge bg-success">Siap Diantar</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($pesanan->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('dapur.pesanan.show', $pesanan->id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="text-center py-5">
            <i class="bi bi-calendar-check fs-1" style="color:#b99b83"></i>
            <h6 class="fw-bold mt-3">Tidak Ada Produksi Hari Ini</h6>
            <p class="text-muted small mb-0">
                Belum ada pesanan yang dijadwalkan untuk hari ini.
            </p>
        </div>
    @endif

</div>

{{-- PESANAN MENDATANG --}}
<div class="kitchen-panel">

    <div class="mb-3">
        <h5 class="kitchen-panel-title">
            <i class="bi bi-calendar-event me-2"></i>
            Pesanan Mendatang
        </h5>
        <div class="kitchen-panel-subtitle">
            Persiapkan kebutuhan produksi untuk acara berikutnya
        </div>
    </div>

    @if($pesananMendatang->count() > 0)

        @foreach($pesananMendatang as $pesanan)
            <div class="upcoming-item">

                <div>
                    <div class="fw-bold">
                        {{ $pesanan->paket->nama_paket ?? 'Paket Katering' }}
                    </div>

                    <small class="text-muted">
                        {{ $pesanan->user->name ?? '-' }}
                        &bull;
                        {{ number_format($pesanan->jumlah_porsi, 0, ',', '.') }} Porsi
                    </small>
                </div>

                <div class="upcoming-date">
                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d M Y') }}
                    <div class="small fw-normal">
                        {{ \Carbon\Carbon::parse($pesanan->waktu_pengiriman)->format('H:i') }}
                    </div>
                </div>

            </div>
        @endforeach

    @else
        <div class="text-center py-4">
            <i class="bi bi-calendar-x fs-1 text-muted"></i>
            <p class="text-muted mt-2 mb-0">
                Belum ada pesanan mendatang.
            </p>
        </div>
    @endif

</div>

@endsection
