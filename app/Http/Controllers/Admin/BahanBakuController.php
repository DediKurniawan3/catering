<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    // Menampilkan daftar bahan baku
    public function index()
    {
        $bahanBakus = BahanBaku::latest()->get();

        return view('admin.bahan_baku.index', compact('bahanBakus'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('admin.bahan_baku.create');
    }

    // Menyimpan bahan baku baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        BahanBaku::create($request->all());

        return redirect()
            ->route('admin.bahan_baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(BahanBaku $bahanBaku)
    {
        return view('admin.bahan_baku.edit', compact('bahanBaku'));
    }

    // Memperbarui bahan baku
    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $bahanBaku->update($request->all());

        return redirect()
            ->route('admin.bahan_baku.index')
            ->with('success', 'Bahan baku berhasil diperbarui!');
    }

    // Menghapus bahan baku
    public function destroy(BahanBaku $bahanBaku)
    {
        $bahanBaku->delete();

        return redirect()
            ->route('admin.bahan_baku.index')
            ->with('success', 'Bahan baku berhasil dihapus!');
    }
}
