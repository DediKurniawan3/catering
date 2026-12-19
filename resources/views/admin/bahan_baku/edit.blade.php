@extends('layouts.admin')

@section('title', 'Edit Bahan Baku')
@section('page-title', 'Edit Bahan Baku')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Edit Bahan Baku</h4>
        <p class="text-muted mb-0">
            Perbarui informasi dan persediaan bahan baku.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.bahan_baku.update', $bahanBaku->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- NAMA BAHAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Bahan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_bahan"
                               class="form-control @error('nama_bahan') is-invalid @enderror"
                               value="{{ old('nama_bahan', $bahanBaku->nama_bahan) }}"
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
                               value="{{ old('kategori', $bahanBaku->kategori) }}">
                    </div>

                    {{-- STOK --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Stok <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="stok"
                               class="form-control"
                               value="{{ old('stok', $bahanBaku->stok) }}"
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

                            <option value="kg" {{ old('satuan', $bahanBaku->satuan) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="gram" {{ old('satuan', $bahanBaku->satuan) == 'gram' ? 'selected' : '' }}>Gram</option>
                            <option value="liter" {{ old('satuan', $bahanBaku->satuan) == 'liter' ? 'selected' : '' }}>Liter</option>
                            <option value="ml" {{ old('satuan', $bahanBaku->satuan) == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                            <option value="pcs" {{ old('satuan', $bahanBaku->satuan) == 'pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="buah" {{ old('satuan', $bahanBaku->satuan) == 'buah' ? 'selected' : '' }}>Buah</option>
                            <option value="pack" {{ old('satuan', $bahanBaku->satuan) == 'pack' ? 'selected' : '' }}>Pack</option>
                            <option value="karung" {{ old('satuan', $bahanBaku->satuan) == 'karung' ? 'selected' : '' }}>Karung</option>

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
                               value="{{ old('stok_minimum', $bahanBaku->stok_minimum) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>

                    {{-- HARGA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Harga per Satuan <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="harga_satuan"
                               class="form-control"
                               value="{{ old('harga_satuan', $bahanBaku->harga_satuan) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3">{{ old('keterangan', $bahanBaku->keterangan) }}</textarea>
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
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection