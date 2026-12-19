@extends('layouts.admin')

@section('title', 'Edit Paket')
@section('page-title', 'Edit Paket')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Edit Paket Katering</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.paket.update', $paket->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">Nama Paket</label>

            <input type="text"
                   name="nama_paket"
                   class="form-control"
                   value="{{ old('nama_paket', $paket->nama_paket) }}"
                   required>
        </div>

        <!-- JENIS ACARA -->
        <div class="mb-3">
            <label class="form-label">Jenis Acara</label>

            <select name="jenis_acara" class="form-select" required>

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
                        {{ old('jenis_acara', $paket->jenis_acara) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>

                @endforeach

            </select>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
        </div>

        <!-- HARGA -->
        <div class="mb-3">
            <label class="form-label">Harga per Porsi (Rp)</label>

            <input type="number"
                   name="harga_per_porsi"
                   class="form-control"
                   min="0"
                   value="{{ old('harga_per_porsi', $paket->harga_per_porsi) }}"
                   required>
        </div>

        <!-- MINIMAL PORSI -->
        <div class="mb-3">
            <label class="form-label">Minimal Pemesanan</label>

            <input type="number"
                   name="minimal_porsi"
                   class="form-control"
                   min="1"
                   value="{{ old('minimal_porsi', $paket->minimal_porsi) }}"
                   required>
        </div>

        <!-- FOTO LAMA -->
        <div class="mb-3">

            <label class="form-label">Foto Paket Saat Ini</label>

            @if($paket->foto)

                <div class="mb-2">
                    <img src="{{ asset('storage/' . $paket->foto) }}"
                         width="180"
                         style="object-fit:cover;border-radius:10px">
                </div>

            @else

                <p class="text-muted">Belum ada foto.</p>

            @endif

        </div>

        <!-- FOTO BARU -->
        <div class="mb-3">
            <label class="form-label">Ganti Foto</label>

            <input type="file"
                   name="foto"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto.
            </small>
        </div>

        <!-- PILIH MENU -->
        <div class="mb-3">

            <label class="form-label fw-bold">
                Menu dalam Paket
            </label>

            <div class="border rounded p-3">

                @forelse($menus as $menu)

                    <div class="form-check mb-2">

                        <input class="form-check-input"
                               type="checkbox"
                               name="menus[]"
                               value="{{ $menu->id }}"
                               id="menu{{ $menu->id }}"
                               {{ in_array(
                                    $menu->id,
                                    old('menus', $paket->menus->pluck('id')->toArray())
                                ) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="menu{{ $menu->id }}">

                            {{ $menu->nama_menu }}

                            <span class="text-muted">
                                - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </span>

                        </label>

                    </div>

                @empty

                    <p class="text-muted">
                        Belum ada menu tersedia.
                    </p>

                @endforelse

            </div>

        </div>

        <!-- STATUS -->
        <div class="mb-4">
            <label class="form-label">Status</label>

            <select name="tersedia" class="form-select" required>

                <option value="1"
                    {{ old('tersedia', $paket->tersedia) == 1 ? 'selected' : '' }}>
                    Tersedia
                </option>

                <option value="0"
                    {{ old('tersedia', $paket->tersedia) == 0 ? 'selected' : '' }}>
                    Tidak Tersedia
                </option>

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.paket.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
