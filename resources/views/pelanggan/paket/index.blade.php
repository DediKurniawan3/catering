@extends('layouts.pelanggan')

@section('title', 'Katalog Paket')

@section('content')

<!-- HERO -->
<section class="hero-section">

    <div class="container text-center">

        <h1 class="display-5 fw-bold">
            SajiNusa untuk Setiap Momen
        </h1>

        <p class="lead mt-3">
            Sajian lezat dan berkualitas untuk acara spesial Anda.
        </p>

        <a href="#katalog" class="btn btn-light btn-lg mt-3">
            Lihat Paket Katering
        </a>

    </div>

</section>


<!-- KATALOG -->
<section class="container py-5" id="katalog">

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Paket Katering Kami
        </h2>

        <p class="text-muted">
            Pilih paket yang sesuai dengan kebutuhan acara Anda.
        </p>

        <div class="mt-3">
            <a href="{{ route('pelanggan.custom-menu.index') }}"
                class="btn btn-catering btn-lg">
                    <i class="bi bi-sliders"></i>
                    Buat Custom Menu
            </a>
        </div>

    </div>


    @if($pakets->count() > 0)

        <div class="row g-4">

            @foreach($pakets as $paket)

                <div class="col-md-6 col-lg-4">

                    <div class="card package-card h-100">

                        <!-- FOTO -->
                        @if($paket->foto)

                            <img src="{{ asset('storage/' . $paket->foto) }}"
                                 class="package-image"
                                 alt="{{ $paket->nama_paket }}">

                        @else

                            <div class="package-image d-flex align-items-center justify-content-center"
                                 style="background:linear-gradient(135deg,#8d5e42,#3e2723)">

                                <i class="bi bi-cup-hot-fill text-white"
                                   style="font-size:70px"></i>

                            </div>

                        @endif


                        <div class="card-body d-flex flex-column">

                            <!-- JENIS ACARA -->
                            <span class="badge bg-warning text-dark mb-2"
                                  style="width:fit-content">

                                {{ $paket->jenis_acara }}

                            </span>


                            <!-- NAMA -->
                            <h5 class="fw-bold">
                                {{ $paket->nama_paket }}
                            </h5>


                            <!-- DESKRIPSI -->
                            <p class="text-muted">
                                {{ Str::limit($paket->deskripsi, 120) }}
                            </p>


                            <!-- HARGA -->
                            <div class="price mb-2">

                                Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}

                                <small class="text-muted fs-6">
                                    / porsi
                                </small>

                            </div>


                            <!-- MINIMAL -->
                            <p class="mb-2">

                                <i class="bi bi-people"></i>

                                Minimal
                                {{ number_format($paket->minimal_porsi) }}
                                porsi

                            </p>


                            <!-- MENU -->
                            <p class="small text-muted">

                                <i class="bi bi-egg-fried"></i>

                                {{ $paket->menus->count() }} pilihan menu

                            </p>


                            <!-- BUTTON -->
                            <div class="mt-auto">

                                <a href="{{ route('pelanggan.paket.show', $paket->id) }}"
                                   class="btn btn-catering w-100">

                                    <i class="bi bi-eye"></i>
                                    Lihat Detail Paket

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="text-center py-5">

            <i class="bi bi-box-seam text-muted"
               style="font-size:70px"></i>

            <h4 class="mt-3">
                Paket Katering Belum Tersedia
            </h4>

            <p class="text-muted">
                Saat ini belum ada paket yang tersedia.
                Silakan kembali lagi nanti.
            </p>

        </div>

    @endif

</section>

@endsection
