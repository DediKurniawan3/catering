<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    // Daftar pesanan siap diantar
    public function index()
    {
        $pesanans = Pemesanan::with(['user', 'paket'])
            ->where('status', 'siap_diantar')
            ->latest()
            ->get();

        return view('admin.pengiriman.index', compact('pesanans'));
    }

    // Detail pengiriman
    public function show($id)
    {
        $pesanan = Pemesanan::with(['user', 'paket'])
            ->findOrFail($id);

        return view('admin.pengiriman.show', compact('pesanan'));
    }

    // Update status pengiriman
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:dalam_pengiriman,selesai'
        ]);

        $pesanan = Pemesanan::with('pembayarans')->findOrFail($id);

        // Status harus siap diantar atau sedang dalam pengiriman
        if (
            $pesanan->status != 'siap_diantar' &&
            $pesanan->status != 'dalam_pengiriman'
        ) {
            return redirect()->back()
                ->with('error', 'Status pesanan tidak dapat diubah.');
        }

        // Hitung total pembayaran
        $totalDibayar = $pesanan->pembayarans->sum('jumlah_bayar');

        // Hitung sisa tagihan
        $sisaPembayaran = $pesanan->total_harga - $totalDibayar;

        // Pengiriman wajib lunas
        if ($sisaPembayaran > 0) {
            return redirect()->back()
                ->with('error', 'Pesanan belum lunas. Pengiriman tidak dapat dilakukan.');
        }

        // Update status pengiriman
        $pesanan->status = $request->status;
        $pesanan->save();

        return redirect()
            ->route('admin.pengiriman.show', $id)
            ->with('success', 'Status pengiriman berhasil diperbarui!');
    }

    // Cetak surat jalan
    public function suratJalan($id)
    {
        $pesanan = Pemesanan::with([
            'user',
            'paket.menus',
            'detail'
        ])->findOrFail($id);

        return view('admin.pengiriman.surat_jalan', compact('pesanan'));
    }
}
