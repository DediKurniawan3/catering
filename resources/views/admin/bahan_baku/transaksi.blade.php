@extends('layouts.admin')

@section('title', 'Transaksi Stok')
@section('page-title', 'Transaksi Stok')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Transaksi Stok</h4>
        <p class="text-muted mb-0">
            Catat stok bahan baku masuk atau keluar.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.bahan_baku.transaksi.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    {{-- BAHAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Pilih Bahan Baku <span class="text-danger">*</span>
                        </label>

                        <select name="bahan_baku_id"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Bahan --</option>

                            @foreach($bahanBakus as $bahan)
                                <option value="{{ $bahan->id }}"
                                    {{ old('bahan_baku_id') == $bahan->id ? 'selected' : '' }}>

                                    {{ $bahan->nama_bahan }}
                                    (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})

                                </option>
                            @endforeach

                        </select>

                        @error('bahan_baku_id')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- JENIS TRANSAKSI --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jenis Transaksi <span class="text-danger">*</span>
                        </label>

                        <select name="jenis"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Jenis --</option>

                            <option value="masuk"
                                {{ old('jenis') == 'masuk' ? 'selected' : '' }}>
                                Stok Masuk
                            </option>

                            <option value="keluar"
                                {{ old('jenis') == 'keluar' ? 'selected' : '' }}>
                                Stok Keluar
                            </option>

                        </select>

                        @error('jenis')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- JUMLAH --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah"
                               class="form-control"
                               min="0.01"
                               step="0.01"
                               value="{{ old('jumlah') }}"
                               placeholder="Masukkan jumlah"
                               required>

                        @error('jumlah')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- TANGGAL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Transaksi <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ old('tanggal', date('Y-m-d')) }}"
                               required>

                        @error('tanggal')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Contoh: Pembelian beras dari supplier">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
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
                        Simpan Transaksi
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection