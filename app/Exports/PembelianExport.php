<?php

namespace App\Exports;

use App\Models\Pembelian;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PembelianExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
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
        $query = Pembelian::with(['supplier', 'items.product']);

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

        foreach ($query->get() as $p) {
            foreach ($p->items as $item) {
                $subtotal = $item->qty * $item->harga_pokok;

                $rows[] = [
                    $p->tanggal ? Carbon::parse($p->tanggal)->format('d/m/Y') : '-',
                    $p->kode,
                    $p->supplier->name ?? '-',
                    $item->product->nama ?? '-',
                    $item->qty,
                    $item->harga_pokok,
                    $subtotal,
                ];
            }
        }

        return collect($rows);
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Pembelian Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Pembelian Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Pembelian Tahun " . now()->year,
            'periode'   => "Laporan Pembelian (" .
                           Carbon::parse($this->start)->format('d/m/Y') . " - " .
                           Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Pembelian",
        };
    }

    public function collection()
    {
        $data = $this->getFiltered();
        $grand = $data->sum(function ($r) {
            return $r[6] ?? 0;
        });

        $data->push([
            '', '', '', '',
            '',
            'TOTAL KESELURUHAN',
            $grand
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],                   // Row 1
            [$this->getKet()],            // Row 2
            [''],                         // Row 3
            ['Tanggal', 'Kode', 'Supplier', 'Produk', 'Qty', 'Harga Pokok', 'Subtotal'], // Row 4
        ];
    }

   public function styles(Worksheet $sheet)
{
    // Merge judul
    $sheet->mergeCells('A1:G1');
    $sheet->mergeCells('A2:G2');

    // Style TokoKu
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

    // Style Judul Laporan
    $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
    $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

    // HEADER TABLE (Row 4)
    $sheet->getStyle('A4:G4')->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => 'center'],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'color' => ['argb' => 'FFF2F2F2']  
        ],
        'borders' => [
            'allBorders' => ['borderStyle' => Border::BORDER_THIN]
        ]
    ]);

    // Border seluruh tabel
    $last = $sheet->getHighestRow();
    $sheet->getStyle("A4:G{$last}")->applyFromArray([
        'alignment' => ['horizontal' => 'center'],
        'borders' => [
            'allBorders' => ['borderStyle' => Border::BORDER_THIN]
        ],
    ]);

    // TOTAL ROW (Row terakhir)
    $sheet->getStyle("A{$last}:G{$last}")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'color' => ['argb' => 'FFFAFAFA'] 
        ]
    ]);
}

}
