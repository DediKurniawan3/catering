<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    // Daftar paket
    public function index(Request $request)
    {
        $pakets = Paket::with('menus')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_paket', 'like', "%{$search}%")
                    ->orWhere('jenis_acara', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.paket.index', compact('pakets'));
    }

    // Form tambah paket
    public function create()
    {
        $menus = Menu::where('tersedia', true)
            ->orderBy('nama_menu')
            ->get();

        return view('admin.paket.create', compact('menus'));
    }

    // Menyimpan paket
    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_acara' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_per_porsi' => 'required|numeric|min:0',
            'minimal_porsi' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tersedia' => 'required|boolean',
            'menus' => 'required|array|min:1',
            'menus.*' => 'exists:menus,id',
        ]);

        $data = $request->except(['foto', 'menus']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('paket', 'public');
        }

        $paket = Paket::create($data);

        $paket->menus()->sync($request->menus);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket katering berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Paket $paket)
    {
        $menus = Menu::where('tersedia', true)
            ->orderBy('nama_menu')
            ->get();

        $paket->load('menus');

        return view('admin.paket.edit', compact('paket', 'menus'));
    }

    // Update paket
    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_acara' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_per_porsi' => 'required|numeric|min:0',
            'minimal_porsi' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tersedia' => 'required|boolean',
            'menus' => 'required|array|min:1',
            'menus.*' => 'exists:menus,id',
        ]);

        $data = $request->except(['foto', 'menus']);

        if ($request->hasFile('foto')) {

            if ($paket->foto && Storage::disk('public')->exists($paket->foto)) {
                Storage::disk('public')->delete($paket->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('paket', 'public');
        }

        $paket->update($data);

        $paket->menus()->sync($request->menus);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket katering berhasil diperbarui.');
    }

    // Hapus paket
    public function destroy(Paket $paket)
    {
        if ($paket->foto && Storage::disk('public')->exists($paket->foto)) {
            Storage::disk('public')->delete($paket->foto);
        }

        $paket->menus()->detach();

        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket katering berhasil dihapus.');
    }
}
