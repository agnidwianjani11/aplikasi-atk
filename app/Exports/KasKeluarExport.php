<?php

namespace App\Exports;

use App\Models\KasKeluar;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KasKeluarExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $filter, $start, $end;

    public function __construct($filter, $start = null, $end = null)
    {
        $this->filter = $filter;
        $this->start = $start;
        $this->end = $end;
    }

    private function getFiltered()
    {
        $query = KasKeluar::with(['pembelian.supplier', 'pembelian.items.product']);

        if ($this->filter === 'hari_ini') {
            $query->whereDate('tanggal', Carbon::today());
        } elseif ($this->filter === 'bulan_ini') {
            $query->whereMonth('tanggal', now()->month)
                  ->whereYear('tanggal', now()->year);
        } elseif ($this->filter === 'tahun_ini') {
            $query->whereYear('tanggal', now()->year);
        } elseif ($this->filter === 'periode') {
            $query->whereBetween('tanggal', [$this->start, $this->end]);
        }

        $rows = [];

        foreach ($query->get() as $k) {

            $supplier = $k->pembelian->supplier->name ?? '-';

            $produk = '-';
            if ($k->pembelian && $k->pembelian->items->count() > 0) {
                $produk = $k->pembelian->items->pluck('product.nama')->implode(', ');
            }

            $rows[] = [
                Carbon::parse($k->tanggal)->format('d/m/Y'),
                $k->nama_penerima,
                $k->keterangan,
                $supplier,
                $produk,
                $k->jumlah,
            ];
        }

        return collect($rows);
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Kas Keluar Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Kas Keluar Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Kas Keluar Tahun " . now()->year,
            'periode'   => "Laporan Kas Keluar Periode (" .
                           Carbon::parse($this->start)->format('d/m/Y') . " - " .
                           Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Kas Keluar Semua Data",
        };
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],
            [$this->getKet()],
            [''],
            ['Tanggal', 'Penerima', 'Keterangan', 'Supplier', 'Produk', 'Jumlah'],
        ];
    }

    public function collection()
    {
        $data = $this->getFiltered();

        $total = $data->sum(function ($r) {
            return $r[5] ?? 0;
        });

        $data->push([
            '',
            '',
            '',
            '',
            'TOTAL',
            $total
        ]);

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        // Merge header
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');

        // TOKOKU
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Judul laporan
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header tabel (row 4)
        $sheet->getStyle('A4:F4')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => 'center'],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD3D3D3']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
            ],
        ]);

        // Border semua data
        $last = $sheet->getHighestRow();
        $sheet->getStyle("A4:F{$last}")->applyFromArray([
            'alignment' => ['horizontal' => 'center'],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ],
        ]);

        // Format ribuan untuk kolom jumlah
        $sheet->getStyle("F5:F{$last}")
              ->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle("F5:F{$last}")
              ->getAlignment()->setHorizontal('right');

        // Baris total
        $sheet->getStyle("A{$last}:F{$last}")->getFont()->setBold(true);
        $sheet->getStyle("A{$last}:F{$last}")->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF7F7F7']
            ],
        ]);
    }
}
