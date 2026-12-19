<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\LaporanExport;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        // ==============================
        // DATA PEMESANAN
        // ==============================
        $queryPemesanan = Pemesanan::with([
            'pelanggan',
            'paket',
            'pembayarans'
        ]);

        if ($tanggalMulai && $tanggalSelesai) {
            $queryPemesanan->whereBetween('created_at', [
                $tanggalMulai . ' 00:00:00',
                $tanggalSelesai . ' 23:59:59'
            ]);
        }

        $pemesanans = $queryPemesanan->latest()->get();

        $totalPesanan = $pemesanans->count();

        $pesananSelesai = $pemesanans
            ->where('status', 'selesai')
            ->count();

        // Hanya pembayaran diterima yang dihitung
        $pesananBelumLunas = $pemesanans->filter(function ($pesanan) {
            $totalDibayar = $pesanan->pembayarans
                ->where('status_verifikasi', 'diterima')
                ->sum('jumlah_bayar');

            return $totalDibayar < $pesanan->total_harga;
        })->count();

        // ==============================
        // DATA PEMBAYARAN
        // ==============================

        // Query semua transaksi untuk riwayat
        $queryPembayaran = Pembayaran::query();

        if ($tanggalMulai && $tanggalSelesai) {
            $queryPembayaran->whereBetween('tanggal_pembayaran', [
                $tanggalMulai,
                $tanggalSelesai
            ]);
        }

        // Riwayat tetap menampilkan semua status
        $pembayarans = (clone $queryPembayaran)
            ->with('pemesanan.pelanggan')
            ->latest()
            ->get();

        // Query khusus pendapatan yang sudah diterima
        $queryPembayaranDiterima = (clone $queryPembayaran)
            ->where('status_verifikasi', 'diterima');

        $totalPendapatan = (clone $queryPembayaranDiterima)
            ->sum('jumlah_bayar');

        $totalDP = (clone $queryPembayaranDiterima)
            ->where('jenis_pembayaran', 'DP')
            ->sum('jumlah_bayar');

        $totalPelunasan = (clone $queryPembayaranDiterima)
            ->where('jenis_pembayaran', 'Pelunasan')
            ->sum('jumlah_bayar');

        return view('admin.laporan.index', compact(
            'pemesanans',
            'pembayarans',
            'totalPesanan',
            'pesananSelesai',
            'pesananBelumLunas',
            'totalPendapatan',
            'totalDP',
            'totalPelunasan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }


    public function export(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $export = new LaporanExport();

        return $export->download(
            $request->tanggal_mulai,
            $request->tanggal_selesai
        );
    }
}
