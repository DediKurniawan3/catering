<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    private function konversiSatuan($satuan)
    {
        $satuan = strtolower(trim($satuan));

        $daftar = [
            'kg' => ['dasar' => 'gram', 'faktor' => 1000],
            'gram' => ['dasar' => 'gram', 'faktor' => 1],
            'g' => ['dasar' => 'gram', 'faktor' => 1],

            'liter' => ['dasar' => 'ml', 'faktor' => 1000],
            'l' => ['dasar' => 'ml', 'faktor' => 1000],
            'ml' => ['dasar' => 'ml', 'faktor' => 1],

            'buah' => ['dasar' => 'butir', 'faktor' => 1],
            'butir' => ['dasar' => 'butir', 'faktor' => 1],

            'potong' => ['dasar' => 'potong', 'faktor' => 1],
            'bungkus' => ['dasar' => 'bungkus', 'faktor' => 1],
            'sachet' => ['dasar' => 'sachet', 'faktor' => 1],
            'sendok' => ['dasar' => 'sendok', 'faktor' => 1],
        ];

        return $daftar[$satuan] ?? [
            'dasar' => $satuan,
            'faktor' => 1
        ];
    }

    private function hitungKebutuhan($pesanan)
    {
        $kebutuhan = [];

        // Pesanan paket
        if ($pesanan->paket) {

            foreach ($pesanan->paket->menus as $menu) {

                foreach ($menu->bahanBaku as $bahan) {

                    $jumlah = $bahan->pivot->jumlah
                        * $pesanan->jumlah_porsi;

                    $satuan = $this->konversiSatuan(
                        $bahan->pivot->satuan
                    );

                    $key = $bahan->id;

                    if (!isset($kebutuhan[$key])) {
                        $kebutuhan[$key] = [
                            'jumlah' => 0,
                            'dasar' => $satuan['dasar'],
                        ];
                    }

                    if ($kebutuhan[$key]['dasar'] != $satuan['dasar']) {
                        throw ValidationException::withMessages([
                            'status_produksi' =>
                            "Satuan komposisi {$bahan->nama_bahan} tidak konsisten."
                        ]);
                    }

                    $kebutuhan[$key]['jumlah'] +=
                        $jumlah * $satuan['faktor'];
                }
            }
        } else {

            // Pesanan menu custom
            foreach ($pesanan->detail as $detail) {

                if (!$detail->menu) {
                    continue;
                }

                foreach ($detail->menu->bahanBaku as $bahan) {

                    $jumlah = $bahan->pivot->jumlah
                        * $detail->jumlah;

                    $satuan = $this->konversiSatuan(
                        $bahan->pivot->satuan
                    );

                    $key = $bahan->id;

                    if (!isset($kebutuhan[$key])) {
                        $kebutuhan[$key] = [
                            'jumlah' => 0,
                            'dasar' => $satuan['dasar'],
                        ];
                    }

                    if ($kebutuhan[$key]['dasar'] != $satuan['dasar']) {
                        throw ValidationException::withMessages([
                            'status_produksi' =>
                            "Satuan komposisi {$bahan->nama_bahan} tidak konsisten."
                        ]);
                    }

                    $kebutuhan[$key]['jumlah'] +=
                        $jumlah * $satuan['faktor'];
                }
            }
        }

        return $kebutuhan;
    }

    private function kurangiStok($pesanan)
    {
        $kebutuhan = $this->hitungKebutuhan($pesanan);

        if (empty($kebutuhan)) {
            throw ValidationException::withMessages([
                'status_produksi' =>
                'Komposisi bahan untuk pesanan ini belum tersedia.'
            ]);
        }

        // Periksa seluruh stok terlebih dahulu
        $dataPengurangan = [];

        foreach ($kebutuhan as $bahanId => $data) {

            $bahan = BahanBaku::whereKey($bahanId)
                ->lockForUpdate()
                ->firstOrFail();

            $stok = $this->konversiSatuan($bahan->satuan);

            if ($stok['dasar'] != $data['dasar']) {
                throw ValidationException::withMessages([
                    'status_produksi' =>
                    "Satuan stok {$bahan->nama_bahan} tidak sesuai dengan satuan kebutuhan."
                ]);
            }

            $jumlahStokDikurangi =
                $data['jumlah'] / $stok['faktor'];

            if ((float) $bahan->stok < $jumlahStokDikurangi) {
                throw ValidationException::withMessages([
                    'status_produksi' =>
                    "Stok {$bahan->nama_bahan} tidak mencukupi. "
                        . "Dibutuhkan {$jumlahStokDikurangi} {$bahan->satuan}, "
                        . "tersedia {$bahan->stok} {$bahan->satuan}."
                ]);
            }

            $dataPengurangan[] = [
                'bahan' => $bahan,
                'jumlah' => $jumlahStokDikurangi,
            ];
        }

        // Kurangi stok dan catat riwayat
        foreach ($dataPengurangan as $data) {

            $bahan = $data['bahan'];
            $jumlah = $data['jumlah'];

            $bahan->stok = (float) $bahan->stok - $jumlah;
            $bahan->save();

            RiwayatStok::create([
                'bahan_baku_id' => $bahan->id,
                'jenis' => 'keluar',
                'jumlah' => $jumlah,
                'tanggal' => Carbon::today(),
                'keterangan' =>
                'Penggunaan bahan untuk pesanan '
                    . $pesanan->kode_pemesanan,
            ]);
        }
    }

    public function index()
    {
        $pesanans = Pemesanan::with(['user', 'paket'])
            ->where('status', 'diproses')
            ->orderBy('tanggal_acara', 'asc')
            ->get();

        $rekapTanggal = $pesanans->groupBy(function ($pesanan) {
            return Carbon::parse($pesanan->tanggal_acara)
                ->format('Y-m-d');
        });

        return view('dapur.pesanan.index', compact(
            'pesanans',
            'rekapTanggal'
        ));
    }

    public function show($id)
    {
        $pesanan = Pemesanan::with([
            'user',
            'paket.menus',
            'detail.menu'
        ])->findOrFail($id);

        return view('dapur.pesanan.show', compact('pesanan'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_produksi' => [
                'required',
                'in:menunggu,persiapan,sedang_dimasak,packing,selesai'
            ]
        ]);

        DB::transaction(function () use ($request, $id) {

            $pesanan = Pemesanan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Stok dikurangi saat pertama kali masuk persiapan
            if (
                $request->status_produksi == 'persiapan'
                && !$pesanan->stok_dikurangi_at
            ) {
                $pesanan->load([
                    'paket.menus.bahanBaku',
                    'detail.menu.bahanBaku'
                ]);

                $this->kurangiStok($pesanan);

                $pesanan->stok_dikurangi_at = now();
            }

            // Simpan status produksi
            $pesanan->status_produksi = $request->status_produksi;

            // Jika produksi selesai, pesanan siap masuk pengiriman
            if ($request->status_produksi == 'selesai') {
                $pesanan->status = 'siap_diantar';
            }

            $pesanan->save();
        });

        return redirect()
            ->route('dapur.pesanan.show', $id)
            ->with('success', 'Status produksi berhasil diperbarui!');
    }
}
