<?php

namespace App\Exports;

use App\Models\Pelanggan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PelangganExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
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
        $query = Pelanggan::query();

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

        return $query->get()->map(function ($p) {
            return [
                'Kode'      => $p->kode,
                'Nama'      => $p->name,
                'Alamat'    => $p->address,
                'Kota'      => $p->city,
                'Telepon'   => $p->phone,
                'Dibuat'    => Carbon::parse($p->created_at)->format('d/m/Y'),
            ];
        });
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Pelanggan Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Pelanggan Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Pelanggan Tahun " . now()->year,
            'periode'   => "Laporan Pelanggan (" .
                            Carbon::parse($this->start)->format('d/m/Y') . " - " .
                            Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Pelanggan",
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
            ['Kode', 'Nama', 'Alamat', 'Kota', 'Telepon', 'Dibuat'],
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

        // Header row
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

        // Border semua data (tanpa baris total)
        $last = $sheet->getHighestRow();
        $sheet->getStyle("A4:F{$last}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Rata kanan untuk Telepon & Dibuat
        if ($last >= 5) {
            $sheet->getStyle("E5:F{$last}")
                  ->getAlignment()->setHorizontal('right');
        }
    }
}
