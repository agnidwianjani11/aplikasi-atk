<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StokExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $awal, $akhir, $produk;

    public function __construct($awal, $akhir, $produk)
    {
        $this->awal  = $awal;
        $this->akhir = $akhir;
        $this->produk = $produk;
    }

    private function getKet()
    {
        return $this->akhir
            ? "Laporan Stok Barang (" . $this->awal . " - " . $this->akhir . ")"
            : "Laporan Stok Barang (" . $this->awal . ")";
    }

public function collection()
{
    $rows = [];

    foreach ($this->produk as $p) {
        $rows[] = [
            $p['kode'],
            $p['nama'],
            $p['satuan'],
            $p['harga_pokok'] ?? 0,
            $p['harga_jual'] ?? 0,
            $p['stok_awal'] ?? 0,
            $p['stok_masuk'] ?? 0,
            $p['stok_keluar'] ?? 0,
            $p['stok_akhir'] ?? 0,
        ];
    }

    return collect($rows);
}


    public function headings(): array
    {
        return [
            ["TOKOKU"],                    // Row 1
            [$this->getKet()],             // Row 2
            [''],                          // Row 3
            [                               // Row 4 — header tabel
                "Kode",
                "Nama Barang",
                "Satuan",
                "Harga Pokok",
                "Harga Jual",
                "Stok Awal",
                "Stok Masuk",
                "Stok Keluar",
                "Stok Akhir"
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge judul
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        // Style toko
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Style laporan
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header tabel (row 4)
        $sheet->getStyle('A4:I4')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => 'center'],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color'    => ['argb' => 'FFF2F2F2']
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Border semua data
        $last = $sheet->getHighestRow();
        $sheet->getStyle("A4:I{$last}")->applyFromArray([
            'alignment' => ['horizontal' => 'center'],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

    }
}
