@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Data Kategori Menu</h5>
            <small class="text-muted">Kelola kategori makanan dan minuman.</small>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.kategori.index') }}"
          method="GET" class="mb-3">

        <div class="input-group" style="max-width:400px">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari kategori..."
                   value="{{ request('search') }}">

            <button class="btn btn-dark">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $loop->index }}</td>

                        <td class="fw-semibold">
                            {{ $kategori->nama_kategori }}
                        </td>

                        <td>{{ $kategori->deskripsi ?? '-' }}</td>

                        <td>{{ $kategori->created_at->format('d/m/Y') }}</td>

                        <td>
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{ $kategoris->links('pagination::bootstrap-5') }}

</div>

@endsection
