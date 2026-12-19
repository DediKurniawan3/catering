@extends('layouts.pelanggan')

@section('title', 'Pembayaran DP')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <a href="{{ route('pelanggan.pesanan.show', $pesanan->id) }}"
               class="btn btn-outline-secondary mb-4">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Detail Pesanan
            </a>

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header text-white p-4"
                     style="background: #3e2723;">

                    <h4 class="fw-bold mb-1">
                        <i class="bi bi-wallet2 me-2"></i>
                        Pembayaran Uang Muka (DP)
                    </h4>

                    <small>Silakan lakukan pembayaran DP sebesar 40%.</small>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">
                        <small class="text-muted">Kode Pemesanan</small>
                        <h5 class="fw-bold">
                            {{ $pesanan->kode_pemesanan }}
                        </h5>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4">

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Pesanan</span>
                            <strong>
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Ketentuan DP</span>
                            <strong>40%</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total DP</span>
                            <strong>
                                Rp {{ number_format($nominalDP, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>DP Sudah Dibayar</span>
                            <strong class="text-success">
                                Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">DP yang Harus Dibayar</span>

                            <span class="fw-bold fs-4 text-success">
                                Rp {{ number_format($sisaDP, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Pembayaran DP hanya dapat dilakukan melalui transfer.
                        Bukti pembayaran akan diperiksa oleh admin.
                    </div>

                    <form action="{{ route('pelanggan.pembayaran.store', $pesanan->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="jumlah_bayar"
                               value="{{ $sisaDP }}">

                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Metode Pembayaran</label>

                            <select name="metode_pembayaran"
                                    id="metodePembayaran"
                                    class="form-select"
                                    required>
                                <option value="BCA">Bank BCA</option>
                                <option value="BRI">Bank BRI</option>
                                <option value="BNI">Bank BNI</option>
                                <option value="Mandiri">Bank Mandiri</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>

                        <div class="rounded-3 p-3 mb-4" id="informasiPembayaran"
                            style="background:#f8f3ee; border:1px solid #e5d5c7;">

                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-bank me-2"></i>
                                Informasi Rekening Tujuan
                            </h6>

                            <div id="infoBank">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Bank</span>
                                    <strong id="namaBank">BCA</strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Nomor Rekening</span>
                                    <div>
                                        <strong id="nomorRekening">1234567890</strong>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary ms-1"
                                                onclick="salinRekening()">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Atas Nama</span>
                                    <strong>SajiNusa</strong>
                                </div>
                            </div>

                            <div id="infoQRIS" class="text-center d-none">
                                <div class="bg-white rounded-3 p-4">
                                    <i class="bi bi-qr-code display-1"></i>
                                    <h6 class="fw-bold mt-2">QRIS DEMO</h6>
                                    <p class="text-muted small mb-0">
                                        Gambar QRIS simulasi akan ditempatkan di sini.
                                    </p>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-3 mb-0 py-2 small">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Data rekening dan QRIS ini hanya untuk simulasi tugas kuliah,
                                bukan untuk pembayaran sungguhan.
                            </div>
                        </div>


                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Bukti Transfer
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
                                onclick="return confirm('Yakin ingin mengirim bukti pembayaran?')">

                            <i class="bi bi-send me-2"></i>
                            Kirim Bukti Pembayaran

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
const metode = document.getElementById('metodePembayaran');

const rekening = {
    BCA: '1234567890',
    BRI: '2345678901',
    BNI: '3456789012',
    Mandiri: '4567890123'
};

metode.addEventListener('change', function () {
    const pilihan = this.value;

    const infoBank = document.getElementById('infoBank');
    const infoQRIS = document.getElementById('infoQRIS');

    if (pilihan === 'QRIS') {
        infoBank.classList.add('d-none');
        infoQRIS.classList.remove('d-none');
    } else {
        infoBank.classList.remove('d-none');
        infoQRIS.classList.add('d-none');

        document.getElementById('namaBank').textContent = pilihan;
        document.getElementById('nomorRekening').textContent =
            rekening[pilihan];
    }
});

function salinRekening() {
    const nomor = document.getElementById('nomorRekening').textContent;

    navigator.clipboard.writeText(nomor).then(() => {
        alert('Nomor rekening berhasil disalin!');
    });
}
</script>

@endsection
