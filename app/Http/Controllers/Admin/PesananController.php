<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Menampilkan semua pesanan
    public function index()
    {
        $pesanans = Pemesanan::with(['user', 'paket'])
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pemesanan::with(['user', 'paket'])
            ->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,ditolak',
        ]);

        $pesanan = Pemesanan::with('pembayarans')->findOrFail($id);

        if ($request->status == 'diproses') {

            $dpDibayar = $pesanan->pembayarans
                ->where('jenis_pembayaran', 'DP')
                ->where('status_verifikasi', 'diterima')
                ->sum('jumlah_bayar');

            $targetDP = $pesanan->total_harga * 0.40;

            if ($dpDibayar < $targetDP) {
                return redirect()
                    ->route('admin.pesanan.show', $id)
                    ->with('error', 'DP 40% belum diterima atau belum terpenuhi. Admin harus memverifikasi pembayaran terlebih dahulu.');
            }
        }

        $pesanan->status = $request->status;
        $pesanan->save();

        return redirect()
            ->route('admin.pesanan.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
