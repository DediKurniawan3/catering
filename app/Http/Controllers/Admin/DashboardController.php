<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Paket;
use App\Models\User;
use App\Models\Pembayaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // =====================================
        // STATISTIK UTAMA
        // =====================================

        $totalPesanan = Pemesanan::count();

        $totalPelanggan = User::where('role', 'pelanggan')->count();

        $totalPaket = Paket::count();

        // Hanya pembayaran yang sudah diterima
        $totalPendapatan = Pembayaran::where(
            'status_verifikasi',
            'diterima'
        )->sum('jumlah_bayar');

        // Pembayaran menunggu verifikasi
        $pembayaranMenunggu = Pembayaran::where(
            'status_verifikasi',
            'menunggu'
        )->count();

        // =====================================
        // STATISTIK STATUS PESANAN
        // =====================================

        $menunggu = Pemesanan::where('status', 'menunggu')->count();

        $diproses = Pemesanan::where('status', 'diproses')->count();

        $sedangDimasak = Pemesanan::where(
            'status',
            'sedang_dimasak'
        )->count();

        $siapDiantar = Pemesanan::where(
            'status',
            'siap_diantar'
        )->count();

        $dalamPengiriman = Pemesanan::where(
            'status',
            'dalam_pengiriman'
        )->count();

        $selesai = Pemesanan::where('status', 'selesai')->count();

        $ditolak = Pemesanan::where('status', 'ditolak')->count();

        // =====================================
        // GRAFIK PENDAPATAN 6 BULAN TERAKHIR
        // Berdasarkan tanggal pembayaran diterima
        // =====================================

        $labels = [];
        $dataPenjualan = [];

        for ($i = 5; $i >= 0; $i--) {

            $bulan = Carbon::now()->subMonths($i);

            $labels[] = $bulan->translatedFormat('F');

            $pendapatan = Pembayaran::where(
                'status_verifikasi',
                'diterima'
            )
                ->whereYear('tanggal_pembayaran', $bulan->year)
                ->whereMonth('tanggal_pembayaran', $bulan->month)
                ->sum('jumlah_bayar');

            $dataPenjualan[] = $pendapatan;
        }

        // =====================================
        // RINGKASAN OPERASIONAL
        // =====================================

        // Pesanan aktif: belum selesai dan tidak ditolak
        $pesananAktif = Pemesanan::whereNotIn(
            'status',
            ['selesai', 'ditolak']
        )->count();

        // Total pesanan selesai
        $totalPesananSelesai = Pemesanan::where(
            'status',
            'selesai'
        )->count();

        // Total pembayaran yang masih menunggu verifikasi
        $totalPembayaranMenunggu = Pembayaran::where(
            'status_verifikasi',
            'menunggu'
        )->sum('jumlah_bayar');

        // =====================================
        // 5 PESANAN TERBARU
        // =====================================

        $pesananTerbaru = Pemesanan::with([
            'user',
            'paket',
            'pembayarans'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan',
            'totalPelanggan',
            'totalPaket',
            'totalPendapatan',
            'pembayaranMenunggu',
            'menunggu',
            'diproses',
            'sedangDimasak',
            'siapDiantar',
            'dalamPengiriman',
            'selesai',
            'ditolak',
            'labels',
            'dataPenjualan',
            'pesananAktif',
            'totalPesananSelesai',
            'totalPembayaranMenunggu',
            'pesananTerbaru'
        ));
    }
}
