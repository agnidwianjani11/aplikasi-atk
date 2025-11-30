<?php

namespace App\Exports;

use App\Models\Penjualan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PenjualanExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $filter, $start, $end;

    public function __construct($filter, $start, $end)
    {
        $this->filter = $filter;
        $this->start = $start;
        $this->end = $end;
    }

    private function getFiltered()
    {
        $query = Penjualan::with(['items.product', 'pelanggan', 'sales']);

        // === FILTER BARU SESUAI FIELD === //
        if ($this->filter === 'hari_ini') {
            $query->whereDate('tanggal_transaksi', Carbon::today());
        } 
        elseif ($this->filter === 'bulan_ini') {
            $query->whereMonth('tanggal_transaksi', Carbon::now()->month)
                  ->whereYear('tanggal_transaksi', Carbon::now()->year);
        } 
        elseif ($this->filter === 'tahun_ini') {
            $query->whereYear('tanggal_transaksi', Carbon::now()->year);
        } 
        elseif ($this->filter === 'periode') {
            $query->whereBetween('tanggal_transaksi', [$this->start, $this->end]);
        }

        $rows = collect();

        foreach ($query->get() as $p) {
            foreach ($p->items as $item) {
                $rows->push([
                    'Tanggal'       => Carbon::parse($p->tanggal_transaksi)->format('d/m/Y'),
                    'Kode'          => $p->kode_transaksi,
                    'Pelanggan'     => $p->pelanggan->name ?? '-',
                    'Produk'        => $item->product->nama ?? '-',
                    'Sales'         => $p->sales->nama ?? '-',
                    'Jumlah'        => $item->qty,
                    'Harga Satuan'  => $item->harga,
                    'Total'         => $item->total,
                ]);
            }
        }

        return $rows;
    }

    private function getKet()
    {
        if ($this->filter === 'hari_ini') {
            return "Laporan Penjualan Hari Ini (" . now()->format('d/m/Y') . ")";
        }
        if ($this->filter === 'bulan_ini') {
            return "Laporan Penjualan Bulan " . now()->translatedFormat('F Y');
        }
        if ($this->filter === 'tahun_ini') {
            return "Laporan Penjualan Tahun " . now()->year;
        }
        if ($this->filter === 'periode') {
            return "Laporan Penjualan (" .
                Carbon::parse($this->start)->format('d/m/Y') . " - " .
                Carbon::parse($this->end)->format('d/m/Y') . ")";
        }
        return "Laporan Penjualan Semua Data";
    }

    public function collection()
    {
        $data = $this->getFiltered();

        // Hitung total keseluruhan
        $grandTotal = $data->sum('Total');

        // Tambah baris Grand Total
        $data->push([
            'Tanggal'      => '',
            'Kode'         => '',
            'Pelanggan'    => '',
            'Produk'       => '',
            'Sales'        => '',
            'Jumlah'       => '',
            'Harga Satuan' => 'TOTAL KESELURUHAN',
            'Total'        => $grandTotal,
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],
            [$this->getKet()], 
            ['Tanggal', 'Kode', 'Pelanggan', 'Produk', 'Sales', 'Jumlah', 'Harga Satuan', 'Total']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');

        // TOKOKU
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Judul laporan
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header tabel
        $sheet->getStyle('A3:H3')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD3D3D3']
            ],
        ]);

        $lastRow = $sheet->getHighestRow();

        // Border seluruh tabel
        $sheet->getStyle("A3:H{$lastRow}")->applyFromArray([
            "borders" => [
                "allBorders" => [
                    "borderStyle" => Border::BORDER_THIN
                ]
            ]
        ]);

        // Rata kanan kolom angka
        $sheet->getStyle("F4:H{$lastRow}")
              ->getAlignment()->setHorizontal('right');

        // Style total akhir
        $sheet->getStyle("A{$lastRow}:H{$lastRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$lastRow}:H{$lastRow}")->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF2F2F2']
            ],
        ]);
    }

    public function registerEvents(): array
    {
        return [];
    }
}
