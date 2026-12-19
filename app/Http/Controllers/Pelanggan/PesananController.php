<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pemesanan::with('paket')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.pesanan.index', compact('pesanans'));
    }

    public function show($id)
    {
        $pesanan = Pemesanan::with([
            'paket.menus',
            'detail.menu',
            'pembayarans'
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }
}
