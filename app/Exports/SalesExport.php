<?php

namespace App\Exports;

use App\Models\Sales;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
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
        $query = Sales::query();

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

        return $query->get()->map(function ($s) {
            return [
                'Kode'      => $s->kode,
                'Nama'      => $s->nama,
                'Alamat'    => $s->alamat,
                'Kota'      => $s->kota,
                'Provinsi'  => $s->provinsi,
                'Telepon'   => $s->telepon,
            ];
        });
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Sales Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Sales Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Sales Tahun " . now()->year,
            'periode'   => "Laporan Sales (" .
                            Carbon::parse($this->start)->format('d/m/Y') . " - " .
                            Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Sales Semua Data",
        };
    }

    public function collection()
    {
        // === HANYA DATA, TANPA SUMMARY ===
        return $this->getFiltered();
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],  
            [$this->getKet()],
            [''],
            ['Kode', 'Nama', 'Alamat', 'Kota', 'Provinsi', 'Telepon']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Baris 1 → TOKOKU
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Baris 2 → Judul Laporan
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header tabel baris 4
        $sheet->getStyle('A4:F4')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => 'center'],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD3D3D3']
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Border seluruh data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:F{$lastRow}")->applyFromArray([
            "borders" => [
                "allBorders" => [
                    "borderStyle" => Border::BORDER_THIN
                ]
            ]
        ]);

        // Rata kanan kolom telepon
        if ($lastRow >= 5) {
            $sheet->getStyle("F5:F{$lastRow}")
                ->getAlignment()->setHorizontal('right');
        }
    }

    public function registerEvents(): array
    {
        return [];
    }
}
