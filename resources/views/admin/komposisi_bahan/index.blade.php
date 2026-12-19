@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <a href="{{ route('admin.menu.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Menu
        </a>

        <h2 class="fw-bold">Komposisi Bahan</h2>

        <p class="text-muted mb-0">
            Atur kebutuhan bahan baku untuk setiap porsi menu.
        </p>
    </div>

    <!-- INFORMASI MENU -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-1">
                {{ $menu->nama_menu }}
            </h5>

            <p class="text-muted mb-0">
                {{ $menu->deskripsi ?? 'Tidak ada deskripsi menu.' }}
            </p>
        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH BAHAN -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Komposisi Bahan
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.komposisi_bahan.store', $menu->id) }}"
                  method="POST">

                @csrf

                <div class="row">

                    <!-- BAHAN -->
                    <div class="col-md-5 mb-3">
                        <label class="form-label fw-semibold">
                            Bahan Baku
                        </label>

                        <select name="bahan_baku_id"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Bahan --</option>

                            @foreach($bahanBaku as $bahan)

                                <option value="{{ $bahan->id }}"
                                    {{ old('bahan_baku_id') == $bahan->id ? 'selected' : '' }}>

                                    {{ $bahan->nama_bahan }}
                                    (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- JUMLAH -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah per Porsi
                        </label>

                        <input type="number"
                               name="jumlah"
                               class="form-control"
                               step="0.01"
                               min="0.01"
                               placeholder="Contoh: 100"
                               value="{{ old('jumlah') }}"
                               required>
                    </div>

                    <!-- SATUAN -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-semibold">
                            Satuan
                        </label>

                        <select name="satuan"
                                class="form-select"
                                required>

                            <option value="">Pilih</option>
                            <option value="gram">Gram</option>
                            <option value="kg">Kilogram</option>
                            <option value="ml">Mililiter</option>
                            <option value="liter">Liter</option>
                            <option value="buah">Buah</option>
                            <option value="potong">Potong</option>
                            <option value="bungkus">Bungkus</option>
                            <option value="butir">Butir</option>
                            <option value="sachet">Sachet</option>
                            <option value="sendok">Sendok</option>

                        </select>
                    </div>

                    <!-- BUTTON -->
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-save me-1"></i>
                            Simpan

                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- DAFTAR KOMPOSISI -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Daftar Komposisi Bahan
            </h5>
        </div>

        <div class="card-body">

            @if($komposisi->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Bahan</th>
                                <th>Kebutuhan per Porsi</th>
                                <th>Stok Saat Ini</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($komposisi as $index => $bahan)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $bahan->nama_bahan }}
                                    </td>

                                    <td>
                                        {{ number_format($bahan->pivot->jumlah, 2, ',', '.') }}
                                        {{ $bahan->pivot->satuan }}
                                    </td>

                                    <td>
                                        {{ number_format($bahan->stok, 2, ',', '.') }}
                                        {{ $bahan->satuan }}
                                    </td>

                                    <td>

                                        <form action="{{ route(
                                            'admin.komposisi_bahan.destroy',
                                            [$menu->id, $bahan->id]
                                        ) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus bahan ini dari komposisi menu?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">

                                                <i class="bi bi-trash"></i>
                                                Hapus

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-basket text-muted"
                       style="font-size: 50px;"></i>

                    <h5 class="mt-3">
                        Belum Ada Komposisi Bahan
                    </h5>

                    <p class="text-muted">
                        Silakan tambahkan bahan baku untuk menu ini.
                    </p>

                </div>

            @endif

        </div>
    </div>

</div>

@endsection