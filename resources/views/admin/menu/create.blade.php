@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Tambah Menu Makanan</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menu.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- KATEGORI -->
        <div class="mb-3">
            <label class="form-label">Kategori</label>

            <select name="kategori_id" class="form-select" required>

                <option value="">-- Pilih Kategori --</option>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>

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
                   value="{{ old('nama_menu') }}"
                   placeholder="Contoh: Ayam Bakar"
                   required>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Deskripsi makanan">{{ old('deskripsi') }}</textarea>
        </div>

        <!-- HARGA -->
        <div class="mb-3">
            <label class="form-label">Harga per Porsi (Rp)</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   min="0"
                   value="{{ old('harga') }}"
                   placeholder="Contoh: 25000"
                   required>
        </div>

        <!-- FOTO -->
        <div class="mb-3">
            <label class="form-label">Foto Menu</label>

            <input type="file"
                   name="foto"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp">

            <small class="text-muted">
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>
        </div>

        <!-- STATUS -->
        <div class="mb-3">
            <label class="form-label">Status Menu</label>

            <select name="tersedia" class="form-select" required>
                <option value="1">Tersedia</option>
                <option value="0">Tidak Tersedia</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Menu
        </button>

        <a href="{{ route('admin.menu.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
