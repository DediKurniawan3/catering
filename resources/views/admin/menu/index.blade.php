@extends('layouts.admin')

@section('title', 'Menu Makanan')
@section('page-title', 'Menu Makanan')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Data Menu Makanan</h5>
            <small class="text-muted">
                Kelola makanan dan minuman katering.
            </small>
        </div>

        <a href="{{ route('admin.menu.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Menu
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

    <!-- PENCARIAN -->
    <form action="{{ route('admin.menu.index') }}"
          method="GET"
          class="mb-3">

        <div class="input-group" style="max-width:400px">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama menu..."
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
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($menus as $menu)

                    <tr>

                        <td>
                            {{ $menus->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($menu->foto)
                                <img src="{{ asset('storage/' . $menu->foto) }}"
                                     width="65"
                                     height="65"
                                     style="object-fit:cover;border-radius:8px">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:65px;height:65px">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $menu->nama_menu }}
                        </td>

                        <td>
                            {{ $menu->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($menu->tersedia)
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </td>

                        <td>

                            <!-- KOMPOSISI BAHAN -->
                            <a href="{{ route('admin.komposisi_bahan.index', $menu->id) }}"
                            class="btn btn-sm btn-info text-white"
                            title="Komposisi Bahan">
                                <i class="bi bi-basket"></i>
                            </a>

                            <!-- EDIT -->
                            <a href="{{ route('admin.menu.edit', $menu->id) }}"
                            class="btn btn-sm btn-warning"
                            title="Edit Menu">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- HAPUS -->
                            <form action="{{ route('admin.menu.destroy', $menu->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        title="Hapus Menu">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-4">
                            Belum ada data menu makanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $menus->links('pagination::bootstrap-5') }}

</div>

@endsection
