@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Tambah Kategori Baru</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori') }}"
                   placeholder="Contoh: Makanan Utama"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Kategori
        </button>

        <a href="{{ route('admin.kategori.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
