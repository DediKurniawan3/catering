<?php

namespace App\Exports;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class LaporanExport
{
    public function download($tanggalMulai = null, $tanggalSelesai = null)
    {
        $queryPesanan = Pemesanan::with([
            'pelanggan',
            'paket',
            'pembayarans'
        ]);

        if ($tanggalMulai && $tanggalSelesai) {
            $queryPesanan->whereBetween('created_at', [
                $tanggalMulai . ' 00:00:00',
                $tanggalSelesai . ' 23:59:59'
            ]);
        }

        $pemesanans = $queryPesanan->latest()->get();

        $queryPembayaran = Pembayaran::with('pemesanan.pelanggan');

        if ($tanggalMulai && $tanggalSelesai) {
            $queryPembayaran->whereBetween('tanggal_pembayaran', [
                $tanggalMulai,
                $tanggalSelesai
            ]);
        }

        $pembayarans = $queryPembayaran->latest()->get();

        $diterima = $pembayarans->where('status_verifikasi', 'diterima');

        $totalPendapatan = $diterima->sum('jumlah_bayar');
        $totalDP = $diterima->where('jenis_pembayaran', 'DP')->sum('jumlah_bayar');
        $totalPelunasan = $diterima->where('jenis_pembayaran', 'Pelunasan')->sum('jumlah_bayar');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Katering');

        // JUDUL
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'LAPORAN MANAJEMEN KATERING');

        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', 'Periode: ' . ($tanggalMulai ?: 'Semua') . ' s/d ' . ($tanggalSelesai ?: 'Semua'));

        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '38251D']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        $sheet->getStyle('A2:G2')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // RINGKASAN KEUANGAN
        $sheet->setCellValue('A4', 'RINGKASAN KEUANGAN');
        $sheet->mergeCells('A4:B4');

        $sheet->setCellValue('A5', 'Total Pendapatan');
        $sheet->setCellValue('B5', $totalPendapatan);

        $sheet->setCellValue('A6', 'Total DP');
        $sheet->setCellValue('B6', $totalDP);

        $sheet->setCellValue('A7', 'Total Pelunasan');
        $sheet->setCellValue('B7', $totalPelunasan);

        $sheet->getStyle('A4:B4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '98704F']
            ]
        ]);

        $sheet->getStyle('B5:B7')->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // REKAP PEMESANAN
        $row = 10;

        $sheet->setCellValue("A{$row}", 'REKAP PEMESANAN');
        $sheet->mergeCells("A{$row}:G{$row}");

        $row++;

        $headers = [
            'No',
            'Pelanggan',
            'Paket',
            'Total Harga',
            'Dibayar',
            'Sisa',
            'Status Pesanan'
        ];

        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . $row, $header);
        }

        $headerRow = $row;

        $sheet->getStyle("A{$headerRow}:G{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '65432E']
            ]
        ]);

        $row++;


        $totalHargaPesanan = 0;
        $totalDibayarPesanan = 0;
        $totalSisaPesanan = 0;

        foreach ($pemesanans as $index => $pesanan) {
            $dibayar = $pesanan->pembayarans
                ->where('status_verifikasi', 'diterima')
                ->sum('jumlah_bayar');

            $sisa = max($pesanan->total_harga - $dibayar, 0);

            $statusPesanan = ucfirst(str_replace('_', ' ', $pesanan->status));

            $sheet->fromArray([
                $index + 1,
                $pesanan->pelanggan->name ?? '-',
                $pesanan->paket->nama_paket ?? '-',
                $pesanan->total_harga,
                $dibayar,
                $sisa,
                $statusPesanan
            ], null, "A{$row}");

            $totalHargaPesanan += $pesanan->total_harga;
            $totalDibayarPesanan += $dibayar;
            $totalSisaPesanan += $sisa;

            $row++;
        }

        // BARIS TOTAL PEMESANAN
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("D{$row}", $totalHargaPesanan);
        $sheet->setCellValue("E{$row}", $totalDibayarPesanan);
        $sheet->setCellValue("F{$row}", $totalSisaPesanan);

        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '65432E']
            ]
        ]);

        $row++;


        $sheet->getStyle("D11:F{$row}")
            ->getNumberFormat()->setFormatCode('"Rp" #,##0');

        // RIWAYAT TRANSAKSI
        $row += 2;

        $sheet->setCellValue("A{$row}", 'RIWAYAT TRANSAKSI PEMBAYARAN');
        $sheet->mergeCells("A{$row}:G{$row}");

        $row++;

        $headers = [
            'No',
            'Tanggal',
            'Pelanggan',
            'Jenis',
            'Metode',
            'Jumlah',
            'Status Verifikasi'
        ];

        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . $row, $header);
        }

        $transactionHeader = $row;

        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '65432E']
            ]
        ]);

        $row++;

        foreach ($pembayarans as $index => $pembayaran) {
            $sheet->fromArray([
                $index + 1,
                $pembayaran->tanggal_pembayaran
                    ? $pembayaran->tanggal_pembayaran->format('d/m/Y')
                    : '-',
                $pembayaran->pemesanan->pelanggan->name ?? '-',
                $pembayaran->jenis_pembayaran,
                $pembayaran->metode_pembayaran,
                $pembayaran->jumlah_bayar,
                $pembayaran->status_verifikasi
            ], null, "A{$row}");

            $row++;
        }


        // TOTAL TRANSAKSI
        $totalTransaksi = $pembayarans->sum('jumlah_bayar');

        $sheet->setCellValue("A{$row}", 'TOTAL TRANSAKSI');
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->setCellValue("F{$row}", $totalTransaksi);

        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '65432E']
            ]
        ]);

        $row++;


        $sheet->getStyle("F" . ($transactionHeader + 1) . ":F{$row}")
            ->getNumberFormat()->setFormatCode('"Rp" #,##0');

        // BORDER DAN PERAPIAN
        $sheet->getStyle("A{$headerRow}:G" . ($row - 1))
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);


        // LEBAR KOLOM
        $widths = [
            'A' => 16,
            'B' => 25,
            'C' => 23,
            'D' => 20,
            'E' => 20,
            'F' => 20,
            'G' => 23,
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        // FORMAT ANGKA
        $sheet->getStyle("B5:B7")
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle("D11:F{$row}")
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // RATA TENGAH HEADER
        $sheet->getStyle("A11:G11")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("A{$transactionHeader}:G{$transactionHeader}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // RATA TENGAH ISI
        $sheet->getStyle("A11:G{$row}")
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);

        // BORDER
        $sheet->getStyle("A11:G{$row}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // FREEZE HEADER
        $sheet->freezePane('A12');


        // DOWNLOAD XLSX
        $filename = 'laporan_katering_' . date('Y-m-d') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
