@extends('layouts.pelanggan')

@section('title', 'Custom Menu')

@section('content')
<section class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Custom Menu SajiNusa</h1>
        <p class="text-muted">
            Pilih sendiri hidangan untuk acara spesial Anda.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Minimal pemesanan adalah <strong>20 porsi untuk setiap jenis menu</strong>.
    </div>

    @if($menus->count() > 0)
        <form action="{{ route('pelanggan.custom-menu.store') }}" method="POST">
            @csrf

            <div class="row g-4">
                @foreach($menus as $menu)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            @if($menu->foto)
                                <img
                                    src="{{ asset('storage/' . $menu->foto) }}"
                                    class="card-img-top"
                                    style="height:200px;object-fit:cover"
                                    alt="{{ $menu->nama_menu }}"
                                >
                            @else
                                <div class="d-flex justify-content-center align-items-center bg-light"
                                     style="height:200px">
                                    <i class="bi bi-egg-fried text-secondary"
                                       style="font-size:60px"></i>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold">{{ $menu->nama_menu }}</h5>

                                <p class="text-muted small">
                                    {{ $menu->deskripsi }}
                                </p>

                                <h6 class="fw-bold mb-3">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    <small class="text-muted fw-normal">/ porsi</small>
                                </h6>

                                <label class="form-label">Jumlah porsi</label>
                                <input
                                    type="number"
                                    class="form-control jumlah-menu"
                                    name="menus[{{ $menu->id }}]"
                                    min="20"
                                    value=""
                                    placeholder="Minimal 20 porsi"
                                    data-harga="{{ $menu->harga }}"
                                >

                                <small class="text-muted mt-2">
                                    Kosongkan jika tidak ingin memilih menu ini.
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card shadow-sm mt-5">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">Jadwal dan Pengiriman</h4>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Acara</label>
                            <input type="date" name="tanggal_acara"
                                   class="form-control" min="{{ date('Y-m-d') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Waktu Pengiriman</label>
                            <input type="time" name="waktu_pengiriman"
                                   class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="alamat_pengiriman"
                                      class="form-control" rows="3"
                                      required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control"
                                      rows="2"></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Total Harga</h5>
                        <h4 class="fw-bold mb-0" id="totalHarga">Rp 0</h4>
                    </div>

                    <button type="submit" class="btn btn-catering w-100 mt-4">
                        <i class="bi bi-bag-check"></i>
                        Buat Pesanan Custom
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="text-center py-5">
            <i class="bi bi-egg-fried text-muted" style="font-size:60px"></i>
            <h4 class="mt-3">Menu Belum Tersedia</h4>
            <p class="text-muted">Silakan kembali lagi nanti.</p>
        </div>
    @endif
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.jumlah-menu');
    const totalElement = document.getElementById('totalHarga');

    function hitungTotal() {
        let total = 0;

        inputs.forEach(function (input) {
            const jumlah = parseInt(input.value) || 0;
            const harga = parseFloat(input.dataset.harga) || 0;

            total += jumlah * harga;
        });

        totalElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    inputs.forEach(function (input) {
        input.addEventListener('input', hitungTotal);
    });
});
</script>
@endsection