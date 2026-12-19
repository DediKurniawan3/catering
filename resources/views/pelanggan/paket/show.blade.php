@extends('layouts.pelanggan')

@section('title', $paket->nama_paket)

@section('content')

<div class="container py-5">

    <!-- KEMBALI -->
    <a href="{{ route('pelanggan.paket.index') }}"
       class="btn btn-outline-secondary mb-4">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Katalog

    </a>


    <div class="row g-4">

        <!-- FOTO -->
        <div class="col-lg-6">

            @if($paket->foto)

                <img src="{{ asset('storage/' . $paket->foto) }}"
                     class="img-fluid rounded-4 shadow"
                     style="width:100%;height:400px;object-fit:cover"
                     alt="{{ $paket->nama_paket }}">

            @else

                <div class="rounded-4 d-flex align-items-center justify-content-center shadow"
                     style="height:400px;background:linear-gradient(135deg,#8d5e42,#3e2723)">

                    <i class="bi bi-cup-hot-fill text-white"
                       style="font-size:100px"></i>

                </div>

            @endif

        </div>


        <!-- INFORMASI -->
        <div class="col-lg-6">

            <span class="badge bg-warning text-dark mb-3">
                {{ $paket->jenis_acara }}
            </span>

            <h1 class="fw-bold">
                {{ $paket->nama_paket }}
            </h1>


            <!-- HARGA -->
            <h2 class="price mt-3">

                Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}

                <small class="text-muted fs-5">
                    / porsi
                </small>

            </h2>


            <!-- MINIMAL -->
            <div class="alert alert-light border mt-3">

                <i class="bi bi-people"></i>

                Minimal pemesanan:

                <strong>
                    {{ number_format($paket->minimal_porsi) }} porsi
                </strong>

            </div>


            <!-- DESKRIPSI -->
            <h5 class="fw-bold mt-4">
                Deskripsi Paket
            </h5>

            <p class="text-muted">
                {{ $paket->deskripsi ?: 'Belum tersedia deskripsi paket.' }}
            </p>


            <!-- MENU -->
            <h5 class="fw-bold mt-4">
                Menu yang Termasuk
            </h5>

            <div class="list-group mb-4">

                @forelse($paket->menus as $menu)

                    <div class="list-group-item d-flex justify-content-between align-items-center">

                        <span>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            {{ $menu->nama_menu }}
                        </span>

                        <span class="text-muted">

                            Rp {{ number_format($menu->harga, 0, ',', '.') }}

                        </span>

                    </div>

                @empty

                    <div class="list-group-item text-muted">
                        Menu paket belum ditentukan.
                    </div>

                @endforelse

            </div>


            {{-- FORM PEMESANAN --}}
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">
                        <i class="bi bi-cart-check me-2"></i>
                        Pesan Paket Ini
                    </h4>

                    <form action="{{ route('pelanggan.paket.pesan', $paket->id) }}"
                        method="POST">

                        @csrf

                        {{-- JUMLAH PORSI --}}
                        <div class="mb-3">
                            <label for="jumlah_porsi" class="form-label fw-semibold">
                                Jumlah Porsi
                            </label>

                            <input type="number"
                                name="jumlah_porsi"
                                id="jumlah_porsi"
                                class="form-control"
                                value="{{ old('jumlah_porsi', $paket->minimal_porsi) }}"
                                min="{{ $paket->minimal_porsi }}"
                                required>

                            <small class="text-muted">
                                Minimal {{ number_format($paket->minimal_porsi) }} porsi
                            </small>

                            @error('jumlah_porsi')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- TANGGAL ACARA --}}
                        <div class="mb-3">
                            <label for="tanggal_acara" class="form-label fw-semibold">
                                Tanggal Acara
                            </label>

                            <input type="date"
                                name="tanggal_acara"
                                id="tanggal_acara"
                                class="form-control"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('tanggal_acara') }}"
                                required>

                            @error('tanggal_acara')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- WAKTU PENGIRIMAN --}}
                        <div class="mb-3">
                            <label for="waktu_pengiriman" class="form-label fw-semibold">
                                Waktu Pengiriman
                            </label>

                            <input type="time"
                                name="waktu_pengiriman"
                                id="waktu_pengiriman"
                                class="form-control"
                                value="{{ old('waktu_pengiriman') }}"
                                required>

                            @error('waktu_pengiriman')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label fw-semibold">
                                Alamat Pengiriman
                            </label>

                            <textarea name="alamat_pengiriman"
                                    id="alamat_pengiriman"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap pengiriman..."
                                    required>{{ old('alamat_pengiriman') }}</textarea>

                            @error('alamat_pengiriman')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- CATATAN --}}
                        <div class="mb-3">
                            <label for="catatan" class="form-label fw-semibold">
                                Catatan Tambahan
                                <span class="text-muted">(Opsional)</span>
                            </label>

                            <textarea name="catatan"
                                    id="catatan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Contoh: makanan jangan terlalu pedas...">{{ old('catatan') }}</textarea>
                        </div>

                        {{-- RINGKASAN HARGA --}}
                        <div class="bg-light rounded-3 p-3 mb-3">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Harga per porsi</span>

                                <strong>
                                    Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah porsi</span>

                                <strong id="ringkasan_porsi">
                                    {{ old('jumlah_porsi', $paket->minimal_porsi) }} porsi
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Total Pesanan</span>

                                <h4 class="fw-bold text-success mb-0" id="total_harga">
                                    Rp {{ number_format(
                                        $paket->harga_per_porsi * old('jumlah_porsi', $paket->minimal_porsi),
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </h4>
                            </div>

                        </div>

                        {{-- TOMBOL PESAN --}}
                        <button type="submit"
                                class="btn btn-catering btn-lg w-100">

                            <i class="bi bi-cart-check me-2"></i>
                            Buat Pemesanan

                        </button>

                        <small class="text-muted d-block text-center mt-2">
                            Pastikan tanggal dan alamat pengiriman sudah benar.
                        </small>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputPorsi = document.getElementById('jumlah_porsi');
    const ringkasanPorsi = document.getElementById('ringkasan_porsi');
    const totalHarga = document.getElementById('total_harga');

    const hargaPerPorsi = {{ $paket->harga_per_porsi }};
    const minimalPorsi = {{ $paket->minimal_porsi }};

    function hitungTotal() {

        let jumlah = parseInt(inputPorsi.value) || minimalPorsi;

        if (jumlah < minimalPorsi) {
            jumlah = minimalPorsi;
            inputPorsi.value = minimalPorsi;
        }

        let total = jumlah * hargaPerPorsi;

        ringkasanPorsi.innerText = jumlah.toLocaleString('id-ID') + ' porsi';

        totalHarga.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    inputPorsi.addEventListener('input', hitungTotal);
    inputPorsi.addEventListener('change', hitungTotal);

    hitungTotal();

});
</script>

@endsection
