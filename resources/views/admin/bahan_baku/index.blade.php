
@extends('layouts.admin')

@section('title', 'Bahan Baku')
@section('page-title', 'Bahan Baku')

@section('content')

<style>
/* Statistik Bahan Baku - SajiNusa */
.stat-bahan-total {
    background: #8B5E46 !important;
    border: none !important;
}

.stat-bahan-menipis {
    background: #A65342 !important;
    border: none !important;
}

.stat-bahan-nilai {
    background: #47745A !important;
    border: none !important;
}

/* Warna teks seluruh kartu */
.stat-bahan-total *,
.stat-bahan-menipis *,
.stat-bahan-nilai * {
    color: #FFFFFF !important;
}

/* Tinggi dan tampilan kartu */
.stat-bahan-total,
.stat-bahan-menipis,
.stat-bahan-nilai {
    border-radius: 12px !important;
    min-height: 105px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-bahan-total:hover,
.stat-bahan-menipis:hover,
.stat-bahan-nilai:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15) !important;
}
</style>


<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Bahan Baku</h4>
            <p class="text-muted mb-0">
                Kelola persediaan bahan baku katering
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('admin.bahan_baku.riwayat') }}"
               class="btn btn-outline-dark">
                <i class="bi bi-clock-history me-1"></i>
                Riwayat Stok
            </a>

            <a href="{{ route('admin.bahan_baku.transaksi') }}"
               class="btn btn-success">
                <i class="bi bi-arrow-left-right me-1"></i>
                Transaksi Stok
            </a>

            <a href="{{ route('admin.bahan_baku.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Bahan
            </a>

        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card stat-bahan-total shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Total Jenis Bahan</small>
                    <h3 class="fw-bold mb-0">
                        {{ $bahanBakus->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-bahan-menipis shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Menipis</small>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $bahanBakus->filter(function($bahan) {
                            return $bahan->stok <= $bahan->stok_minimum;
                        })->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-bahan-nilai shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Total Nilai Persediaan</small>
                    <h3 class="fw-bold text-success mb-0">
                        Rp {{ number_format(
                            $bahanBakus->sum(function($bahan) {
                                return $bahan->stok * $bahan->harga_satuan;
                            }),
                            0, ',', '.'
                        ) }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- PENCARIAN DAN FILTER --}}
            <div class="row mb-3">

                <div class="col-md-5 mb-2">
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               id="searchBahan"
                               class="form-control"
                               placeholder="Cari nama bahan baku...">
                    </div>
                </div>

                <div class="col-md-4 mb-2">
                    <select id="filterKategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($bahanBakus->pluck('kategori')->filter()->unique()->sort() as $kategori)
                            <option value="{{ strtolower($kategori) }}">
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <select id="filterStok" class="form-select">
                        <option value="">Semua Status Stok</option>
                        <option value="aman">Stok Aman</option>
                        <option value="menipis">Stok Menipis</option>
                    </select>
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <small class="text-muted">
                    Menampilkan <span id="jumlahData">{{ $bahanBakus->count() }}</span> bahan baku
                </small>

                <button type="button"
                        class="btn btn-sm btn-outline-secondary"
                        id="resetFilter">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset Filter
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Bahan</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga/Satuan</th>
                            <th>Nilai Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelBahan">

                        @forelse($bahanBakus as $index => $bahan)

                            @php
                                $statusStok = $bahan->stok <= $bahan->stok_minimum
                                    ? 'menipis'
                                    : 'aman';
                            @endphp

                            <tr class="bahan-row"
                                data-nama="{{ strtolower($bahan->nama_bahan) }}"
                                data-kategori="{{ strtolower($bahan->kategori ?? '') }}"
                                data-status="{{ $statusStok }}">

                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $bahan->nama_bahan }}
                                </td>

                                <td>
                                    {{ $bahan->kategori ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($bahan->stok, 2, ',', '.') }}
                                    {{ $bahan->satuan }}
                                </td>

                                <td>
                                    Rp {{ number_format($bahan->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format(
                                        $bahan->stok * $bahan->harga_satuan,
                                        0, ',', '.'
                                    ) }}
                                </td>

                                <td>
                                    @if($statusStok == 'menipis')
                                        <span class="badge bg-danger">
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Aman
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.bahan_baku.edit', $bahan->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.bahan_baku.destroy', $bahan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada data bahan baku.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                        {{-- DATA TIDAK DITEMUKAN --}}
                        <tr id="dataTidakDitemukan" style="display: none;">
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-search fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Bahan baku tidak ditemukan.
                                </p>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

{{-- JAVASCRIPT SEARCH DAN FILTER --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchBahan');
    const filterKategori = document.getElementById('filterKategori');
    const filterStok = document.getElementById('filterStok');
    const resetFilter = document.getElementById('resetFilter');

    const rows = document.querySelectorAll('.bahan-row');
    const jumlahData = document.getElementById('jumlahData');
    const dataTidakDitemukan = document.getElementById('dataTidakDitemukan');

    function filterData() {

        const keyword = searchInput.value.toLowerCase().trim();
        const kategori = filterKategori.value;
        const status = filterStok.value;

        let jumlahTampil = 0;

        rows.forEach(function(row) {

            const nama = row.dataset.nama;
            const kategoriBahan = row.dataset.kategori;
            const statusBahan = row.dataset.status;

            const cocokNama = nama.includes(keyword);
            const cocokKategori = kategori === '' || kategoriBahan === kategori;
            const cocokStatus = status === '' || statusBahan === status;

            if (cocokNama && cocokKategori && cocokStatus) {
                row.style.display = '';
                jumlahTampil++;
            } else {
                row.style.display = 'none';
            }

        });

        jumlahData.textContent = jumlahTampil;

        if (jumlahTampil === 0 && rows.length > 0) {
            dataTidakDitemukan.style.display = '';
        } else {
            dataTidakDitemukan.style.display = 'none';
        }
    }

    searchInput.addEventListener('input', filterData);
    filterKategori.addEventListener('change', filterData);
    filterStok.addEventListener('change', filterData);

    resetFilter.addEventListener('click', function() {
        searchInput.value = '';
        filterKategori.value = '';
        filterStok.value = '';

        filterData();
    });

});
</script>

@endsection
