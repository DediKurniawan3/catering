<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // Menghitung total DP yang sudah diterima
    private function hitungDP(Pemesanan $pesanan)
    {
        return $pesanan->pembayarans()
            ->where('jenis_pembayaran', 'DP')
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');
    }

    // Memeriksa pengajuan DP yang masih menunggu
    private function dpMenunggu(Pemesanan $pesanan)
    {
        return $pesanan->pembayarans()
            ->where('jenis_pembayaran', 'DP')
            ->where('status_verifikasi', 'menunggu')
            ->exists();
    }

    // Menampilkan halaman pembayaran
    public function create($id)
    {
        $pesanan = Pemesanan::where('user_id', Auth::id())
            ->findOrFail($id);

        if (in_array($pesanan->status, ['ditolak', 'selesai'])) {
            return redirect()
                ->route('pelanggan.pesanan.show', $id)
                ->with('error', 'Pesanan ini tidak dapat menerima pembayaran DP.');
        }

        $totalDibayar = $this->hitungDP($pesanan);

        $nominalDP = round($pesanan->total_harga * 0.40, 2);

        $sisaDP = max(0, $nominalDP - $totalDibayar);

        if ($sisaDP <= 0) {
            return redirect()
                ->route('pelanggan.pesanan.show', $id)
                ->with('info', 'DP pesanan Anda sudah terpenuhi.');
        }

        if ($this->dpMenunggu($pesanan)) {
            return redirect()
                ->route('pelanggan.pesanan.show', $id)
                ->with('info', 'Pengajuan DP Anda sedang menunggu verifikasi admin.');
        }

        return view('pelanggan.pesanan.pembayaran', compact(
            'pesanan',
            'nominalDP',
            'totalDibayar',
            'sisaDP'
        ));
    }

    // Menyimpan pengajuan pembayaran DP
    public function store(Request $request, $id)
    {
        $pesanan = Pemesanan::where('user_id', Auth::id())
            ->findOrFail($id);

        if (in_array($pesanan->status, ['ditolak', 'selesai'])) {
            return redirect()
                ->route('pelanggan.pesanan.show', $id)
                ->with('error', 'Pesanan ini tidak dapat menerima pembayaran DP.');
        }

        $totalDibayar = $this->hitungDP($pesanan);

        $nominalDP = round($pesanan->total_harga * 0.40, 2);

        $sisaDP = max(0, $nominalDP - $totalDibayar);

        $request->validate([
            'jumlah_bayar' => 'required|numeric|in:' . $sisaDP,
            'metode_pembayaran' => 'required|in:BCA,BRI,BNI,Mandiri,QRIS',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        DB::transaction(function () use (
            $pesanan,
            $sisaDP,
            $request,
            &$path
        ) {
            // Mencegah pengajuan DP ganda
            $sudahMenunggu = Pembayaran::where('pemesanan_id', $pesanan->id)
                ->where('jenis_pembayaran', 'DP')
                ->where('status_verifikasi', 'menunggu')
                ->lockForUpdate()
                ->exists();

            if ($sudahMenunggu) {
                throw new \Exception(
                    'Pengajuan DP sebelumnya masih menunggu verifikasi admin.'
                );
            }

            $path = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');

            Pembayaran::create([
                'pemesanan_id' => $pesanan->id,
                'jumlah_bayar' => $sisaDP,
                'jenis_pembayaran' => 'DP',
                'metode_pembayaran' => $request->metode_pembayaran,
                'tanggal_pembayaran' => now()->toDateString(),
                'bukti_pembayaran' => $path,
                'status_verifikasi' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('pelanggan.pesanan.show', $id)
            ->with('success', 'Bukti pembayaran DP berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function createPelunasan($id)
    {
        $pesanan = Pemesanan::where('user_id', Auth::id())
            ->with('pembayarans')
            ->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $dpDibayar = $pesanan->pembayarans
            ->where('jenis_pembayaran', 'DP')
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $targetDP = $pesanan->total_harga * 0.40;
        $sisaPembayaran = max(0, $pesanan->total_harga - $totalDibayar);

        if ($dpDibayar < $targetDP) {
            return back()->with('error', 'DP harus diterima terlebih dahulu.');
        }

        if ($sisaPembayaran <= 0) {
            return back()->with('info', 'Pesanan sudah lunas.');
        }

        if (in_array($pesanan->status, ['ditolak', 'dalam_pengiriman', 'selesai'])) {
            return back()->with('error', 'Pelunasan transfer tidak dapat dilakukan pada status pesanan ini.');
        }

        $menunggu = $pesanan->pembayarans
            ->where('jenis_pembayaran', 'Pelunasan')
            ->where('status_verifikasi', 'menunggu')
            ->isNotEmpty();

        if ($menunggu) {
            return back()->with('info', 'Pelunasan sedang menunggu verifikasi admin.');
        }

        return view('pelanggan.pesanan.pelunasan', compact(
            'pesanan',
            'sisaPembayaran'
        ));
    }

    public function storePelunasan(Request $request, $id)
    {
        $pesanan = Pemesanan::where('user_id', Auth::id())
            ->with('pembayarans')
            ->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $dpDibayar = $pesanan->pembayarans
            ->where('jenis_pembayaran', 'DP')
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $targetDP = $pesanan->total_harga * 0.40;
        $sisaPembayaran = max(0, $pesanan->total_harga - $totalDibayar);

        if ($dpDibayar < $targetDP || $sisaPembayaran <= 0) {
            return back()->with('error', 'Pelunasan tidak dapat dilakukan.');
        }

        if (in_array($pesanan->status, ['ditolak', 'dalam_pengiriman', 'selesai'])) {
            return back()->with('error', 'Pelunasan transfer tidak dapat dilakukan pada status pesanan ini.');
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:BCA,BRI,BNI,Mandiri,QRIS',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $menunggu = Pembayaran::where('pemesanan_id', $pesanan->id)
            ->where('jenis_pembayaran', 'Pelunasan')
            ->where('status_verifikasi', 'menunggu')
            ->exists();

        if ($menunggu) {
            return back()->with('error', 'Pelunasan sebelumnya masih menunggu verifikasi.');
        }

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        Pembayaran::create([
            'pemesanan_id' => $pesanan->id,
            'jumlah_bayar' => $sisaPembayaran,
            'jenis_pembayaran' => 'Pelunasan',
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_pembayaran' => now()->toDateString(),
            'bukti_pembayaran' => $path,
            'status_verifikasi' => 'menunggu',
        ]);

        return redirect()
            ->route('pelanggan.pesanan.show', $id)
            ->with('success', 'Bukti pelunasan berhasil dikirim. Menunggu verifikasi admin.');
    }
}
