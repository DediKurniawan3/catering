<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pesanan aktif
        $totalPesanan = Pemesanan::whereIn('status', [
            'diproses',
            'sedang_dimasak',
            'siap_diantar'
        ])->count();

        // Pesanan menunggu produksi
        $menungguProduksi = Pemesanan::where('status', 'diproses')->count();

        // Pesanan sedang dimasak
        $sedangDimasak = Pemesanan::where('status', 'sedang_dimasak')->count();

        // Pesanan siap diantar
        $siapDiantar = Pemesanan::where('status', 'siap_diantar')->count();

        // Total porsi yang sudah selesai diproduksi
        $totalPorsiSelesai = Pemesanan::where(
            'status',
            'siap_diantar'
        )->sum('jumlah_porsi');

        // Total porsi yang perlu diproduksi
        $totalPorsi = Pemesanan::whereIn('status', [
            'diproses',
            'sedang_dimasak'
        ])->sum('jumlah_porsi');

        // Total porsi untuk acara hari ini
        $totalPorsiHariIni = Pemesanan::whereDate(
            'tanggal_acara',
            Carbon::today()
        )
            ->whereIn('status', ['diproses', 'sedang_dimasak'])
            ->sum('jumlah_porsi');

        // Total pesanan selesai produksi
        $totalSelesaiProduksi = Pemesanan::whereIn('status', [
            'siap_diantar',
            'dalam_pengiriman',
            'selesai'
        ])->count();

        // Total porsi pesanan mendatang
        $totalPorsiMendatang = Pemesanan::whereDate(
            'tanggal_acara',
            '>',
            Carbon::today()
        )
            ->whereIn('status', ['diproses', 'sedang_dimasak'])
            ->sum('jumlah_porsi');

        // Pesanan hari ini
        $pesananHariIni = Pemesanan::whereDate('tanggal_acara', Carbon::today())
            ->whereIn('status', [
                'diproses',
                'sedang_dimasak',
                'siap_diantar'
            ])
            ->with(['user', 'paket'])
            ->orderBy('waktu_pengiriman', 'asc')
            ->get();

        // Pesanan mendatang
        $pesananMendatang = Pemesanan::whereDate('tanggal_acara', '>', Carbon::today())
            ->whereIn('status', [
                'diproses',
                'sedang_dimasak',
                'siap_diantar'
            ])
            ->with(['user', 'paket'])
            ->orderBy('tanggal_acara', 'asc')
            ->limit(5)
            ->get();

        return view('dapur.dashboard', compact(
            'totalPesanan',
            'menungguProduksi',
            'sedangDimasak',
            'siapDiantar',
            'totalPorsi',
            'pesananHariIni',
            'totalPorsiHariIni',
            'totalSelesaiProduksi',
            'totalPorsiMendatang',
            'totalPorsiSelesai',
            'pesananMendatang'
        ));
    }
}
