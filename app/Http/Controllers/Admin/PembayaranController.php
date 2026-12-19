<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // Menampilkan semua pemesanan beserta pembayaran
    public function index()
    {
        $pemesanans = Pemesanan::with([
            'pelanggan',
            'paket',
            'pembayarans'
        ])->latest()->get();

        return view('admin.pembayaran.index', compact('pemesanans'));
    }

    // Menampilkan detail pembayaran suatu pemesanan
    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'pelanggan',
            'paket',
            'pembayarans'
        ])->findOrFail($id);

        $totalDibayar = $pemesanan->pembayarans
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $sisaPembayaran = $pemesanan->total_harga - $totalDibayar;

        return view('admin.pembayaran.show', compact(
            'pemesanan',
            'totalDibayar',
            'sisaPembayaran'
        ));
    }

    // Menyimpan pembayaran
    public function store(Request $request, $id)
    {
        $pemesanan = Pemesanan::with('pembayarans')->findOrFail($id);

        $totalDibayar = $pemesanan->pembayarans
            ->where('status_verifikasi', 'diterima')
            ->sum('jumlah_bayar');

        $sisaPembayaran = $pemesanan->total_harga - $totalDibayar;

        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1|max:' . $sisaPembayaran,
            'jenis_pembayaran' => 'required|in:DP,Pelunasan',
            'metode_pembayaran' => 'required|in:Tunai,Transfer',
            'tanggal_pembayaran' => 'required|date',
            'catatan' => 'nullable|string',
        ], [
            'jumlah_bayar.max' => 'Jumlah pembayaran melebihi sisa tagihan.',
        ]);

        DB::transaction(function () use ($request, $pemesanan) {
            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'jumlah_bayar' => $request->jumlah_bayar,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
                'catatan' => $request->catatan,
            ]);
        });

        return redirect()
            ->route('admin.pembayaran.show', $id)
            ->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function terima($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $pembayaran->update([
            'status_verifikasi' => 'diterima',
            'catatan_admin' => 'Pembayaran telah diverifikasi dan diterima.',
        ]);

        return back()->with('success', 'Pembayaran berhasil diterima.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $pembayaran->update([
            'status_verifikasi' => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }
}
