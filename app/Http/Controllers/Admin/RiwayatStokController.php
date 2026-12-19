<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatStokController extends Controller
{
    // Menampilkan riwayat transaksi stok
    public function index()
    {
        $riwayatStok = RiwayatStok::with('bahanBaku')
            ->latest()
            ->get();

        return view('admin.bahan_baku.riwayat', compact('riwayatStok'));
    }

    // Menampilkan form transaksi stok
    public function create()
    {
        $bahanBakus = BahanBaku::orderBy('nama_bahan')->get();

        return view('admin.bahan_baku.transaksi', compact('bahanBakus'));
    }

    // Menyimpan transaksi dan memperbarui stok
    public function store(Request $request)
    {
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jenis' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {

            $bahanBaku = BahanBaku::where('id', $request->bahan_baku_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Validasi stok keluar
            if ($request->jenis === 'keluar' && $request->jumlah > $bahanBaku->stok) {
                throw new \Exception('Stok bahan baku tidak mencukupi!');
            }

            // Menambah stok
            if ($request->jenis === 'masuk') {
                $bahanBaku->increment('stok', $request->jumlah);
            }

            // Mengurangi stok
            if ($request->jenis === 'keluar') {
                $bahanBaku->decrement('stok', $request->jumlah);
            }

            // Menyimpan riwayat transaksi
            RiwayatStok::create([
                'bahan_baku_id' => $bahanBaku->id,
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);
        });

        return redirect()
            ->route('admin.bahan_baku.riwayat')
            ->with('success', 'Transaksi stok berhasil dicatat!');
    }
}
