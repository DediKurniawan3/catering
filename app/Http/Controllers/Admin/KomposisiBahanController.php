<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\MenuBahanBaku;
use Illuminate\Http\Request;

class KomposisiBahanController extends Controller
{
    // Menampilkan komposisi bahan dari suatu menu
    public function index($menuId)
    {
        $menu = Menu::findOrFail($menuId);

        $komposisi = $menu->bahanBaku()->get();

        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('admin.komposisi_bahan.index', compact(
            'menu',
            'komposisi',
            'bahanBaku'
        ));
    }

    // Menambahkan bahan ke komposisi menu
    public function store(Request $request, $menuId)
    {
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah' => 'required|numeric|min:0.01',
            'satuan' => 'required|string|max:50',
        ]);

        MenuBahanBaku::updateOrCreate(
            [
                'menu_id' => $menuId,
                'bahan_baku_id' => $request->bahan_baku_id,
            ],
            [
                'jumlah' => $request->jumlah,
                'satuan' => $request->satuan,
            ]
        );

        return redirect()
            ->route('admin.komposisi_bahan.index', $menuId)
            ->with('success', 'Komposisi bahan berhasil disimpan!');
    }

    // Menghapus bahan dari komposisi menu
    public function destroy($menuId, $bahanId)
    {
        MenuBahanBaku::where('menu_id', $menuId)
            ->where('bahan_baku_id', $bahanId)
            ->delete();

        return redirect()
            ->route('admin.komposisi_bahan.index', $menuId)
            ->with('success', 'Bahan berhasil dihapus dari komposisi menu!');
    }
}
