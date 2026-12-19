<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;

class KebutuhanBahanController extends Controller
{
    public function index()
    {
        $pesanan = Pemesanan::with([
            'detail.menu.bahanBaku',
            'paket.menus.bahanBaku',
            'user'
        ])
            ->whereIn('status', [
                'diproses',
                'sedang_dimasak'
            ])
            ->orderBy('tanggal_acara')
            ->orderBy('waktu_pengiriman')
            ->get();

        $kebutuhanBahan = [];

        // Konversi satuan ke satuan dasar
        $konversi = [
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

        foreach ($pesanan as $order) {

            // Pesanan paket
            if ($order->paket) {

                foreach ($order->paket->menus as $menu) {

                    foreach ($menu->bahanBaku as $bahan) {

                        $jumlah = $bahan->pivot->jumlah
                            * $order->jumlah_porsi;

                        $satuan = strtolower($bahan->pivot->satuan);

                        $info = $konversi[$satuan] ?? [
                            'dasar' => $satuan,
                            'faktor' => 1
                        ];

                        $jumlahDasar = $jumlah * $info['faktor'];

                        $key = $bahan->id . '_' . $info['dasar'];

                        if (!isset($kebutuhanBahan[$key])) {

                            $stokSatuan = strtolower($bahan->satuan);

                            $infoStok = $konversi[$stokSatuan] ?? [
                                'dasar' => $stokSatuan,
                                'faktor' => 1
                            ];

                            $stokDasar = $bahan->stok
                                * $infoStok['faktor'];

                            $kebutuhanBahan[$key] = [
                                'nama_bahan' => $bahan->nama_bahan,
                                'jumlah' => 0,
                                'satuan' => $info['dasar'],
                                'stok' => $stokDasar,
                                'stok_satuan' => $infoStok['dasar'],
                                'kategori' => $bahan->kategori,
                            ];
                        }

                        $kebutuhanBahan[$key]['jumlah'] += $jumlahDasar;
                    }
                }
            }

            // Pesanan custom
            elseif ($order->detail && $order->detail->count() > 0) {

                foreach ($order->detail as $detail) {

                    if (!$detail->menu) {
                        continue;
                    }

                    foreach ($detail->menu->bahanBaku as $bahan) {

                        $jumlah = $bahan->pivot->jumlah
                            * $detail->jumlah;

                        $satuan = strtolower($bahan->pivot->satuan);

                        $info = $konversi[$satuan] ?? [
                            'dasar' => $satuan,
                            'faktor' => 1
                        ];

                        $jumlahDasar = $jumlah * $info['faktor'];

                        $key = $bahan->id . '_' . $info['dasar'];

                        if (!isset($kebutuhanBahan[$key])) {

                            $stokSatuan = strtolower($bahan->satuan);

                            $infoStok = $konversi[$stokSatuan] ?? [
                                'dasar' => $stokSatuan,
                                'faktor' => 1
                            ];

                            $stokDasar = $bahan->stok
                                * $infoStok['faktor'];

                            $kebutuhanBahan[$key] = [
                                'nama_bahan' => $bahan->nama_bahan,
                                'jumlah' => 0,
                                'satuan' => $info['dasar'],
                                'stok' => $stokDasar,
                                'stok_satuan' => $infoStok['dasar'],
                                'kategori' => $bahan->kategori,
                            ];
                        }

                        $kebutuhanBahan[$key]['jumlah'] += $jumlahDasar;
                    }
                }
            }
        }

        // Tentukan status stok
        foreach ($kebutuhanBahan as &$bahan) {

            if ($bahan['satuan'] != $bahan['stok_satuan']) {

                $bahan['status'] = 'Periksa Satuan';
                $bahan['kurang'] = 0;
            } elseif ($bahan['stok'] >= $bahan['jumlah']) {

                $bahan['status'] = 'Stok Cukup';
                $bahan['kurang'] = 0;
            } else {

                $bahan['status'] = 'Stok Kurang';
                $bahan['kurang'] = $bahan['jumlah'] - $bahan['stok'];
            }
        }

        unset($bahan);

        $kebutuhanBahan = collect($kebutuhanBahan)
            ->sortBy('nama_bahan')
            ->values();

        // Ringkasan kebutuhan bahan
        $totalJenisBahan = $kebutuhanBahan->count();

        $totalStokCukup = $kebutuhanBahan
            ->where('status', 'Stok Cukup')
            ->count();

        $totalStokKurang = $kebutuhanBahan
            ->where('status', 'Stok Kurang')
            ->count();

        $totalPeriksaSatuan = $kebutuhanBahan
            ->where('status', 'Periksa Satuan')
            ->count();

        return view(
            'dapur.kebutuhan_bahan.index',
            compact(
                'pesanan',
                'totalJenisBahan',
                'totalStokCukup',
                'totalStokKurang',
                'totalPeriksaSatuan',
                'kebutuhanBahan'
            )
        );
    }
}
