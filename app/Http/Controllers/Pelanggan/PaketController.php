<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    // Menampilkan katalog paket
    public function index()
    {
        $pakets = Paket::with('menus')
            ->where('tersedia', true)
            ->latest()
            ->get();

        return view('pelanggan.paket.index', compact('pakets'));
    }

    // Detail paket
    public function show($id)
    {
        $paket = Paket::with('menus')
            ->where('tersedia', true)
            ->findOrFail($id);

        return view('pelanggan.paket.show', compact('paket'));
    }

    // Proses pemesanan paket
    public function pesan(Request $request, $id)
    {
        $paket = Paket::where('tersedia', true)
            ->findOrFail($id);

        $request->validate([
            'jumlah_porsi' => [
                'required',
                'integer',
                'min:' . $paket->minimal_porsi,
            ],
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'waktu_pengiriman' => 'required',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'jumlah_porsi.min' => 'Minimal pemesanan ' . $paket->minimal_porsi . ' porsi.',
            'tanggal_acara.after_or_equal' => 'Tanggal acara tidak boleh sebelum hari ini.',
        ]);

        DB::beginTransaction();

        try {
            $jumlahPorsi = $request->jumlah_porsi;

            $totalHarga = $paket->harga_per_porsi * $jumlahPorsi;

            $pemesanan = Pemesanan::create([
                'user_id' => auth()->id(),
                'paket_id' => $paket->id,
                'kode_pemesanan' => 'CAT-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'jenis_pemesanan' => 'paket',
                'jumlah_porsi' => $jumlahPorsi,
                'total_harga' => $totalHarga,
                'tanggal_acara' => $request->tanggal_acara,
                'waktu_pengiriman' => $request->waktu_pengiriman,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->catatan,
                'status' => 'menunggu',
            ]);

            DetailPemesanan::create([
                'pemesanan_id' => $pemesanan->id,
                'menu_id' => null,
                'nama_menu' => $paket->nama_paket,
                'jumlah' => $jumlahPorsi,
                'harga_satuan' => $paket->harga_per_porsi,
                'subtotal' => $totalHarga,
            ]);

            DB::commit();

            return redirect()
                ->route('pelanggan.paket.index')
                ->with('success', 'Pemesanan berhasil dibuat! Kode pesanan: ' . $pemesanan->kode_pemesanan);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Pemesanan gagal dibuat: ' . $e->getMessage());
        }
    }
}
