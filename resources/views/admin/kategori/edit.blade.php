@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Edit Kategori</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.kategori.update', $kategori->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.kategori.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
