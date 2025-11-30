<?php

namespace App\Exports;

use App\Models\KasMasuk;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KasMasukExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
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
        $query = KasMasuk::with(['penjualan.pelanggan', 'penjualan.items.product']);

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

        return $query->get()->map(function ($k) {

            $produk = $k->penjualan->items->map(function ($item) {
                return $item->product->nama . ' x' . $item->qty;
            })->implode(', ');

            return [
                'Tanggal'     => Carbon::parse($k->tanggal)->format('d/m/Y'),
                'Pelanggan'   => $k->penjualan->pelanggan->name ?? '-',
                'Produk'      => $produk,
                'Jumlah'      => $k->jumlah,
                'Keterangan'  => $k->keterangan_kas,
            ];
        });
    }

    private function getKet()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Kas Masuk Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Kas Masuk Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Kas Masuk Tahun " . now()->year,
            'periode'   => "Laporan Kas Masuk (" .
                            Carbon::parse($this->start)->format('d/m/Y') . " - " .
                            Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Kas Masuk"
        };
    }

    public function collection()
    {
        $data = $this->getFiltered();

        $total = $data->sum('Jumlah');

        $data->push([
            'Tanggal'     => '',
            'Pelanggan'   => '',
            'Produk'      => '',
            'Jumlah'      => "TOTAL: $total",
            'Keterangan'  => '',
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],
            [$this->getKet()],
            ['', '', '', '', ''],
            ['Tanggal', 'Pelanggan', 'Produk', 'Jumlah', 'Keterangan'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge header
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');

        // TOKOKU
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Judul laporan
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Header kolom
        $sheet->getStyle('A4:E4')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD3D3D3'],
            ],
        ]);

        $last = $sheet->getHighestRow();

        // Border untuk semua data
        $sheet->getStyle("A4:E{$last}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        // Align jumlah ke kanan
        $sheet->getStyle("D5:D{$last}")
              ->getAlignment()->setHorizontal('right');

        // Total row styling
        $sheet->getStyle("A{$last}:E{$last}")->getFont()->setBold(true);
        $sheet->getStyle("A{$last}:E{$last}")->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF2F2F2'],
            ],
        ]);
    }

    public function registerEvents(): array
    {
        return [];
    }
}
