<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomMenuController extends Controller
{
    // Menampilkan daftar menu untuk custom order
    public function index()
    {
        $menus = Menu::with('kategori')
            ->where('tersedia', true)
            ->orderBy('nama_menu')
            ->get();

        return view('pelanggan.custom-menu.index', compact('menus'));
    }

    // Menyimpan pesanan custom menu
    public function store(Request $request)
    {
        $request->validate([
            'menus' => 'required|array|min:1',
            'menus.*' => 'nullable|integer|min:20',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'waktu_pengiriman' => 'required',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'menus.required' => 'Pilih minimal satu jenis menu.',
            'menus.min' => 'Pilih minimal satu jenis menu.',
            'menus.*.min' => 'Setiap jenis makanan minimal dipesan 20 porsi.',
            'tanggal_acara.after_or_equal' => 'Tanggal acara tidak boleh sebelum hari ini.',
        ]);

        $pilihanMenu = collect($request->menus)
            ->filter(fn($jumlah) => $jumlah !== null && $jumlah !== '');

        if ($pilihanMenu->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Pilih minimal satu menu.');
        }

        DB::beginTransaction();

        try {
            $menuIds = $pilihanMenu->keys()->map(fn($id) => (int) $id);

            $menus = Menu::whereIn('id', $menuIds)
                ->where('tersedia', true)
                ->get()
                ->keyBy('id');

            if ($menus->count() !== $menuIds->count()) {
                throw new \Exception('Ada menu yang sudah tidak tersedia. Silakan periksa pilihan Anda.');
            }

            $totalPorsi = 0;
            $totalHarga = 0;

            foreach ($pilihanMenu as $menuId => $jumlah) {
                $menu = $menus->get($menuId);

                if (!$menu || (int) $jumlah < 20) {
                    throw new \Exception('Setiap jenis makanan minimal dipesan 20 porsi.');
                }

                $totalPorsi += (int) $jumlah;
                $totalHarga += (float) $menu->harga * (int) $jumlah;
            }

            $pemesanan = Pemesanan::create([
                'user_id' => auth()->id(),
                'paket_id' => null,
                'kode_pemesanan' => 'CAT-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'jenis_pemesanan' => 'custom',
                'jumlah_porsi' => $totalPorsi,
                'total_harga' => $totalHarga,
                'tanggal_acara' => $request->tanggal_acara,
                'waktu_pengiriman' => $request->waktu_pengiriman,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->catatan,
                'status' => 'menunggu',
            ]);

            foreach ($pilihanMenu as $menuId => $jumlah) {
                $menu = $menus->get($menuId);
                $subtotal = (float) $menu->harga * (int) $jumlah;

                DetailPemesanan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'menu_id' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'jumlah' => (int) $jumlah,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pelanggan.pesanan.index')
                ->with('success', 'Pesanan Custom Menu berhasil dibuat! Kode pesanan: ' . $pemesanan->kode_pemesanan);
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Pemesanan gagal dibuat: ' . $e->getMessage());
        }
    }
}
