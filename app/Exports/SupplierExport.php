<?php

namespace App\Exports;

use App\Models\Supplier;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SupplierExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $filter, $start, $end;

    public function __construct($filter, $start, $end)
    {
        $this->filter = $filter;
        $this->start  = $start;
        $this->end    = $end;
    }

    private function getFiltered()
    {
        $query = Supplier::query();

        if ($this->filter === 'hari_ini') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($this->filter === 'bulan_ini') {
            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
        } elseif ($this->filter === 'tahun_ini') {
            $query->whereYear('created_at', now()->year);
        } elseif ($this->filter === 'periode') {
            $query->whereBetween('created_at', [$this->start, $this->end]);
        }

        return $query->get()->map(function ($s) {
            return [
                'Kode'     => $s->kode,
                'Nama'     => $s->name,
                'Alamat'   => $s->address,
                'Kota'     => $s->city,
                'Provinsi' => $s->province,
                'Telepon'  => $s->phone,
            ];
        });
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Supplier Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Supplier Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Supplier Tahun " . now()->year,
            'periode'   => "Laporan Supplier (" .
                Carbon::parse($this->start)->format('d/m/Y') . " - " .
                Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Supplier",
        };
    }

    public function collection()
    {
        // Hanya data supplier, TANPA SUMMARY ROW
        return $this->getFiltered();
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],              // Baris 1
            [$this->getKet()],       // Baris 2
            [''],                    // Baris 3
            ['Kode', 'Nama', 'Alamat', 'Kota', 'Provinsi', 'Telepon'] // Baris 4
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // TOKOKU
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Judul
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header baris 4
        $sheet->getStyle('A4:F4')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => 'center'],
            'fill' => [
                'fillType'    => Fill::FILL_SOLID,
                'startColor'  => ['argb' => 'FFD3D3D3']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);

        // Border seluruh data (hanya sampai data asli, tidak ada summary)
        $last = $sheet->getHighestRow();
        $sheet->getStyle("A4:F{$last}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);

        // Rata kanan kolom telepon
        if ($last >= 5) {
            $sheet->getStyle("F5:F{$last}")
                  ->getAlignment()->setHorizontal('right');
        }
    }

    public function registerEvents(): array
    {
        return [];
    }
}
