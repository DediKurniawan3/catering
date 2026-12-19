@extends('layouts.admin')

@section('title', 'Tambah Bahan Baku')
@section('page-title', 'Tambah Bahan Baku')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Bahan Baku</h4>
        <p class="text-muted mb-0">
            Tambahkan bahan baru ke inventaris katering.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.bahan_baku.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    {{-- NAMA BAHAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Bahan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_bahan"
                               class="form-control @error('nama_bahan') is-invalid @enderror"
                               value="{{ old('nama_bahan') }}"
                               placeholder="Contoh: Beras"
                               required>

                        @error('nama_bahan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- KATEGORI --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kategori
                        </label>

                        <input type="text"
                               name="kategori"
                               class="form-control"
                               value="{{ old('kategori') }}"
                               placeholder="Contoh: Bahan Pokok">
                    </div>

                    {{-- STOK --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Stok Awal <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="stok"
                               class="form-control"
                               value="{{ old('stok', 0) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>

                    {{-- SATUAN --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Satuan <span class="text-danger">*</span>
                        </label>

                        <select name="satuan"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Satuan --</option>
                            <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>Gram</option>
                            <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>Liter</option>
                            <option value="ml" {{ old('satuan') == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                            <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="buah" {{ old('satuan') == 'buah' ? 'selected' : '' }}>Buah</option>
                            <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>Pack</option>
                            <option value="karung" {{ old('satuan') == 'karung' ? 'selected' : '' }}>Karung</option>

                        </select>
                    </div>

                    {{-- STOK MINIMUM --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Stok Minimum <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="stok_minimum"
                               class="form-control"
                               value="{{ old('stok_minimum', 5) }}"
                               min="0"
                               step="0.01"
                               required>

                        <small class="text-muted">
                            Batas untuk peringatan stok menipis.
                        </small>
                    </div>

                    {{-- HARGA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Harga per Satuan <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="harga_satuan"
                               class="form-control"
                               value="{{ old('harga_satuan', 0) }}"
                               min="0"
                               step="0.01"
                               required>

                        <small class="text-muted">
                            Contoh: harga per kg, liter, atau pcs.
                        </small>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.bahan_baku.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Bahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection