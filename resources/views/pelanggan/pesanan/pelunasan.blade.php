
@extends('layouts.pelanggan')

@section('title', 'Pembayaran Pelunasan')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <a href="{{ route('pelanggan.pesanan.show', $pesanan->id) }}"
                       class="btn btn-outline-secondary mb-4">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <h3 class="fw-bold mb-2">Pembayaran Pelunasan</h3>
                    <p class="text-muted mb-4">
                        Silakan selesaikan sisa pembayaran pesanan Anda.
                    </p>

                    <div class="bg-light rounded-3 p-4 mb-4">
                        <div class="mb-3">
                            <small class="text-muted">Kode Pesanan</small>
                            <div class="fw-bold">
                                {{ $pesanan->kode_pemesanan }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Total Pesanan</small>
                            <div class="fw-semibold">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <small class="text-muted">Sisa Pembayaran</small>
                            <h3 class="fw-bold text-success mb-0">
                                Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Pilih metode pembayaran, lakukan pembayaran simulasi,
                        kemudian unggah bukti untuk diperiksa Admin.
                    </div>

                    <form action="{{ route('pelanggan.pelunasan.store', $pesanan->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nominal Pelunasan
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Pilih Metode Pembayaran
                            </label>

                            <select name="metode_pembayaran"
                                    id="metodePembayaranPelunasan"
                                    class="form-select"
                                    required>
                                <option value="BCA">Bank BCA</option>
                                <option value="BRI">Bank BRI</option>
                                <option value="BNI">Bank BNI</option>
                                <option value="Mandiri">Bank Mandiri</option>
                                <option value="QRIS">QRIS</option>
                            </select>

                            @error('metode_pembayaran')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="rounded-3 p-3 mb-4"
                             style="background:#f8f3ee; border:1px solid #e5d5c7;">

                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-bank me-2"></i>
                                Informasi Rekening Tujuan
                            </h6>

                            <div id="infoBankPelunasan">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Bank</span>
                                    <strong id="namaBankPelunasan">BCA</strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Nomor Rekening</span>
                                    <div>
                                        <strong id="nomorRekeningPelunasan">1234567890</strong>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary ms-1"
                                                id="salinRekeningPelunasan">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Atas Nama</span>
                                    <strong>SajiNusa</strong>
                                </div>
                            </div>

                            <div id="infoQRISPelunasan"
                                 class="text-center d-none">

                                <div class="bg-white rounded-3 p-4">
                                    <i class="bi bi-qr-code display-1"></i>
                                    <h6 class="fw-bold mt-2">QRIS DEMO</h6>
                                    <p class="text-muted small mb-0">
                                        QRIS simulasi untuk demonstrasi tugas kuliah.
                                    </p>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-3 mb-0 py-2 small">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Rekening dan QRIS hanya data simulasi,
                                bukan untuk pembayaran sungguhan.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="bukti_pembayaran"
                                   class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                                   accept="image/jpeg,image/png"
                                   required>

                            @error('bukti_pembayaran')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        <button type="submit"
                                class="btn btn-catering w-100 py-2"
                                onclick="return confirm('Yakin ingin mengirim bukti pelunasan?')">
                            <i class="bi bi-upload me-2"></i>
                            Kirim Bukti Pelunasan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .btn-catering {
        background: #8d5e42;
        color: white;
        border: none;
        border-radius: 8px;
    }

    .btn-catering:hover {
        background: #6d4530;
        color: white;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const metode = document.getElementById('metodePembayaranPelunasan');

    const rekening = {
        BCA: '1234567890',
        BRI: '2345678901',
        BNI: '3456789012',
        Mandiri: '4567890123'
    };

    function ubahMetode() {
        const pilihan = metode.value;

        const infoBank = document.getElementById('infoBankPelunasan');
        const infoQRIS = document.getElementById('infoQRISPelunasan');

        if (pilihan === 'QRIS') {
            infoBank.classList.add('d-none');
            infoQRIS.classList.remove('d-none');
        } else {
            infoBank.classList.remove('d-none');
            infoQRIS.classList.add('d-none');

            document.getElementById('namaBankPelunasan').textContent = pilihan;
            document.getElementById('nomorRekeningPelunasan').textContent =
                rekening[pilihan];
        }
    }

    metode.addEventListener('change', ubahMetode);

    document.getElementById('salinRekeningPelunasan')
        .addEventListener('click', function () {

            const nomor = document.getElementById(
                'nomorRekeningPelunasan'
            ).textContent;

            navigator.clipboard.writeText(nomor)
                .then(() => alert('Nomor rekening berhasil disalin!'))
                .catch(() => alert('Gagal menyalin nomor rekening.'));
        });

    ubahMetode();
});
</script>

@endsection
