@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Edit Menu Makanan</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menu.update', $menu->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- KATEGORI -->
        <div class="mb-3">
            <label class="form-label">Kategori</label>

            <select name="kategori_id" class="form-select" required>

                @foreach($kategoris as $kategori)

                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $menu->kategori_id) == $kategori->id ? 'selected' : '' }}>

                        {{ $kategori->nama_kategori }}

                    </option>

                @endforeach

            </select>
        </div>

        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">Nama Menu</label>

            <input type="text"
                   name="nama_menu"
                   class="form-control"
                   value="{{ old('nama_menu', $menu->nama_menu) }}"
                   required>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <!-- HARGA -->
        <div class="mb-3">
            <label class="form-label">Harga per Porsi (Rp)</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   min="0"
                   value="{{ old('harga', $menu->harga) }}"
                   required>
        </div>

        <!-- FOTO LAMA -->
        <div class="mb-3">

            <label class="form-label">Foto Saat Ini</label>

            @if($menu->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $menu->foto) }}"
                         width="150"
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

        <!-- STATUS -->
        <div class="mb-3">
            <label class="form-label">Status Menu</label>

            <select name="tersedia" class="form-select" required>

                <option value="1"
                    {{ old('tersedia', $menu->tersedia) == 1 ? 'selected' : '' }}>
                    Tersedia
                </option>

                <option value="0"
                    {{ old('tersedia', $menu->tersedia) == 0 ? 'selected' : '' }}>
                    Tidak Tersedia
                </option>

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.menu.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
