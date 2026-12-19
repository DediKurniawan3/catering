@extends('layouts.admin')

@section('title', 'Paket Katering')
@section('page-title', 'Paket Katering')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h5 class="fw-bold mb-1">Data Paket Katering</h5>
            <small class="text-muted">
                Kelola paket katering dan paket acara.
            </small>
        </div>

        <a href="{{ route('admin.paket.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Paket
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- PENCARIAN -->
    <form action="{{ route('admin.paket.index') }}"
          method="GET"
          class="mb-3">

        <div class="input-group" style="max-width:400px">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari paket..."
                   value="{{ request('search') }}">

            <button class="btn btn-dark">
                <i class="bi bi-search"></i> Cari
            </button>

        </div>

    </form>

    <!-- TABEL -->
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Paket</th>
                    <th>Jenis Acara</th>
                    <th>Harga/Porsi</th>
                    <th>Minimal</th>
                    <th>Menu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pakets as $paket)

                    <tr>

                        <td>
                            {{ $pakets->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($paket->foto)

                                <img src="{{ asset('storage/' . $paket->foto) }}"
                                     width="65"
                                     height="65"
                                     style="object-fit:cover;border-radius:8px">

                            @else

                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:65px;height:65px">
                                    <i class="bi bi-image fs-4 text-muted"></i>
                                </div>

                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $paket->nama_paket }}
                        </td>

                        <td>
                            {{ $paket->jenis_acara }}
                        </td>

                        <td>
                            Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($paket->minimal_porsi) }} porsi
                        </td>

                        <td>
                            {{ $paket->menus->count() }} menu
                        </td>

                        <td>

                            @if($paket->tersedia)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Tidak Tersedia</span>
                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.paket.edit', $paket->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.paket.destroy', $paket->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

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
                        <td colspan="9" class="text-center py-4">
                            Belum ada paket katering.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $pakets->links('pagination::bootstrap-5') }}

</div>

@endsection
