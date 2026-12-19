@extends('layouts.admin')

@section('title', 'Tambah Paket')
@section('page-title', 'Tambah Paket')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Tambah Paket Katering</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.paket.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- NAMA PAKET -->
        <div class="mb-3">
            <label class="form-label">Nama Paket</label>

            <input type="text"
                   name="nama_paket"
                   class="form-control"
                   value="{{ old('nama_paket') }}"
                   placeholder="Contoh: Paket Pernikahan Premium"
                   required>
        </div>

        <!-- JENIS ACARA -->
        <div class="mb-3">
            <label class="form-label">Jenis Acara</label>

            <select name="jenis_acara" class="form-select" required>

                <option value="">-- Pilih Jenis Acara --</option>

                @foreach([
                    'Pernikahan',
                    'Ulang Tahun',
                    'Rapat',
                    'Seminar',
                    'Arisan',
                    'Syukuran',
                    'Acara Keluarga',
                    'Prasmanan',
                    'Lainnya'
                ] as $jenis)

                    <option value="{{ $jenis }}"
                        {{ old('jenis_acara') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>

                @endforeach

            </select>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label">Deskripsi Paket</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Jelaskan isi dan keunggulan paket">{{ old('deskripsi') }}</textarea>
        </div>

        <!-- HARGA -->
        <div class="mb-3">
            <label class="form-label">Harga per Porsi (Rp)</label>

            <input type="number"
                   name="harga_per_porsi"
                   class="form-control"
                   min="0"
                   value="{{ old('harga_per_porsi') }}"
                   placeholder="Contoh: 55000"
                   required>
        </div>

        <!-- MINIMAL PORSI -->
        <div class="mb-3">
            <label class="form-label">Minimal Pemesanan (Porsi)</label>

            <input type="number"
                   name="minimal_porsi"
                   class="form-control"
                   min="1"
                   value="{{ old('minimal_porsi', 50) }}"
                   required>
        </div>

        <!-- FOTO -->
        <div class="mb-3">
            <label class="form-label">Foto Paket</label>

            <input type="file"
                   name="foto"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp">

            <small class="text-muted">
                JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
            </small>
        </div>

        <!-- PILIH MENU -->
        <div class="mb-3">

            <label class="form-label fw-bold">
                Pilih Menu dalam Paket
            </label>

            <div class="border rounded p-3">

                @forelse($menus as $menu)

                    <div class="form-check mb-2">

                        <input class="form-check-input"
                               type="checkbox"
                               name="menus[]"
                               value="{{ $menu->id }}"
                               id="menu{{ $menu->id }}"
                               {{ in_array($menu->id, old('menus', [])) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="menu{{ $menu->id }}">

                            {{ $menu->nama_menu }}

                            <span class="text-muted">
                                - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </span>

                        </label>

                    </div>

                @empty

                    <p class="text-muted mb-0">
                        Belum ada menu tersedia. Buat menu makanan terlebih dahulu.
                    </p>

                @endforelse

            </div>

            <small class="text-muted">
                Pilih minimal satu menu.
            </small>

        </div>

        <!-- STATUS -->
        <div class="mb-4">
            <label class="form-label">Status Paket</label>

            <select name="tersedia" class="form-select" required>
                <option value="1">Tersedia</option>
                <option value="0">Tidak Tersedia</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Paket
        </button>

        <a href="{{ route('admin.paket.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
