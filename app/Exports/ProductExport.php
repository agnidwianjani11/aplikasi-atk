<?php

namespace App\Exports;

use App\Models\Product;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProductExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $filter, $start, $end;

    public function __construct($filter, $start = null, $end = null)
    {
        $this->filter = $filter;
        $this->start  = $start;
        $this->end    = $end;
    }

    private function getFiltered()
    {
        $query = Product::with('supplier');

        if ($this->filter === 'hari_ini') {
            $query->whereDate('created_at', Carbon::today());
        }
        elseif ($this->filter === 'bulan_ini') {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        }
        elseif ($this->filter === 'tahun_ini') {
            $query->whereYear('created_at', Carbon::now()->year);
        }
        elseif ($this->filter === 'periode') {
            $query->whereBetween('created_at', [$this->start, $this->end]);
        }

        return $query->get()->map(function ($p) {
            return [
                'Kode'        => $p->kode,
                'Nama'        => $p->nama,
                'Stok'        => $p->stok,
                'Satuan'      => $p->satuan,
                'Harga Pokok'  => $p->harga_pokok,
                'Harga Jual'  => $p->harga_jual,
                'Supplier'    => $p->supplier->name ?? '-',
            ];
        });
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Product Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Product Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Product Tahun " . now()->year,
            'periode'   => "Laporan Product (" .
                            Carbon::parse($this->start)->format('d/m/Y') . " - " .
                            Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Product",
        };
    }

public function headings(): array
{
    return [
        ["TOKOKU"], // judul besar
        [$this->getKet()], // judul laporan
        [''], // spacing
        ['Kode', 'Nama', 'Stok', 'Satuan', 'Harga Pokok', 'Harga Jual', 'Supplier'],
    ];
}

public function collection()
{
    $data = $this->getFiltered();

    $totalStok = $data->sum('Stok');
    $totalHargaJual = $data->sum('Harga Jual');

    // Baris TOTAL -> sejajar seperti PDF
    $data->push([
        'Kode'        => 'Total',
        'Nama'        => '',
        'Stok'        => $totalStok,
        'Satuan'      => '',
        'Harga Pokok' => '',
        'Harga Jual'  => $totalHargaJual,
        'Supplier'    => '',
    ]);

    return $data;
}

public function styles(Worksheet $sheet)
{
    // Merge header seperti Kas Keluar
    $sheet->mergeCells('A1:G1'); // TOKOKU
    $sheet->mergeCells('A2:G2'); // judul laporan

    // TOKOKU
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

    // Judul laporan
    $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
    $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

    // Header tabel (row 4)
    $sheet->getStyle('A4:G4')->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => 'center'],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['argb' => 'FFD3D3D3']
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN
            ]
        ]
    ]);

    // Border semua data
    $last = $sheet->getHighestRow();
    $sheet->getStyle("A4:G{$last}")->applyFromArray([
        'borders' => [
            'allBorders' => ['borderStyle' => Border::BORDER_THIN]
        ],
    ]);

    // Alignment kolom angka
    $sheet->getStyle("C5:C{$last}")->getAlignment()->setHorizontal('center'); // Stok
    $sheet->getStyle("E5:E{$last}")->getAlignment()->setHorizontal('right');  // Harga pokok
    $sheet->getStyle("F5:F{$last}")->getAlignment()->setHorizontal('right');  // Harga jual

    // Format angka ribuan
    $sheet->getStyle("E5:E{$last}")
        ->getNumberFormat()->setFormatCode('#,##0');

    $sheet->getStyle("F5:F{$last}")
        ->getNumberFormat()->setFormatCode('#,##0');

    // Baris total
    $sheet->getStyle("A{$last}:G{$last}")->getFont()->setBold(true);
    $sheet->getStyle("A{$last}:G{$last}")->applyFromArray([
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['argb' => 'FFF7F7F7']
        ]
    ]);
}


    public function registerEvents(): array
    {
        return [];
    }
}