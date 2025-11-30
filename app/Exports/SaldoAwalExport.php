<?php

namespace App\Exports;

use App\Models\KasMasuk;
use App\Models\KasKeluar;
use App\Models\SaldoAwal;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SaldoAwalExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $filter, $start, $end;

    public function __construct($filter, $start = null, $end = null)
    {
        $this->filter = $filter;
        $this->start  = $start;
        $this->end    = $end;
    }

    private function getJudul()
    {
        return match ($this->filter) {
            'hari_ini'  => "Laporan Saldo Kas Hari Ini (" . now()->format('d/m/Y') . ")",
            'bulan_ini' => "Laporan Saldo Kas Bulan " . now()->translatedFormat('F Y'),
            'tahun_ini' => "Laporan Saldo Kas Tahun " . now()->year,
            'periode'   => "Laporan Saldo Kas (" .
                            Carbon::parse($this->start)->format('d/m/Y') . " - " .
                            Carbon::parse($this->end)->format('d/m/Y') . ")",
            default     => "Laporan Saldo Kas",
        };
    }

    private function getMutasi()
    {
        $saldoAwal = SaldoAwal::orderBy('created_at', 'DESC')->value('jumlah') ?? 0;

        $kasMasuk  = KasMasuk::orderBy('created_at')->get();
        $kasKeluar = KasKeluar::orderBy('created_at')->get();

        $mutasi = new Collection();

        foreach ($kasMasuk as $item) {
            $mutasi->push([
                'tanggal'    => $item->created_at->format('d/m/Y'),
                'keterangan' => $item->keterangan_kas ?? 'Kas Masuk',
                'masuk'      => $item->jumlah,
                'keluar'     => 0,
            ]);
        }

        foreach ($kasKeluar as $item) {
            $mutasi->push([
                'tanggal'    => $item->created_at->format('d/m/Y'),
                'keterangan' => $item->keterangan ?? 'Kas Keluar',
                'masuk'      => 0,
                'keluar'     => $item->jumlah,
            ]);
        }

        $mutasi = $mutasi->sortBy('tanggal')->values();

        $saldo = $saldoAwal;

        $mutasi = $mutasi->map(function ($row) use (&$saldo) {
            $saldo += $row['masuk'] - $row['keluar'];
            $row['saldo'] = $saldo;
            return $row;
        });

        return [
            'awal'   => $saldoAwal,
            'mutasi' => $mutasi,
            'totalMasuk'  => $mutasi->sum('masuk'),
            'totalKeluar' => $mutasi->sum('keluar'),
            'akhir'       => $saldo,
        ];
    }

    public function collection()
    {
        $dataMutasi = $this->getMutasi();

        $rows = collect();

        foreach ($dataMutasi['mutasi'] as $r) {
            $rows->push([
                $r['tanggal'],
                $r['keterangan'],
                $r['masuk'],
                $r['keluar'],
                $r['saldo'],
            ]);
        }

        // Tambah total
        $rows->push([
            '',
            'TOTAL MASUK',
            $dataMutasi['totalMasuk'],
            '',
            '',
        ]);

        $rows->push([
            '',
            'TOTAL KELUAR',
            $dataMutasi['totalKeluar'],
            '',
            '',
        ]);

        $rows->push([
            '',
            'SALDO AKHIR',
            $dataMutasi['akhir'],
            '',
            '',
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            ["TOKOKU"],              // Row 1
            [$this->getJudul()],     // Row 2
            [''],                    // Row 3
            ['Tanggal', 'Keterangan', 'Masuk', 'Keluar', 'Saldo'], // Row 4
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // --- HEADER TOKOKU ---
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // --- JUDUL LAPORAN ---
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // --- HEADER TABEL (ROW 4) ---
        $sheet->getStyle('A4:E4')->applyFromArray([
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

        // --- BORDER TABEL ---
        $last = $sheet->getHighestRow();

        $sheet->getStyle("A4:E{$last}")->applyFromArray([
            'alignment' => ['horizontal' => 'center'],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ],
        ]);

        // --- TOTAL BARIS TERAKHIR ---
        $sheet->getStyle("A{$last}:E{$last}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color' => ['argb' => 'FFFAFAFA']
            ]
        ]);
    }
}
