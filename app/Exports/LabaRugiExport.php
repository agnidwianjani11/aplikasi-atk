<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LabaRugiExport implements FromArray, WithStyles, WithEvents
{
    protected $data;
    protected $periode;

    public function __construct($data, $periode)
    {
        $this->data = $data;
        $this->periode = $periode;
    }

    public function array(): array
    {
        $rows = [];

        // HEADER
        $rows[] = ["TOKOKU"];                     // 1
        $rows[] = ["Laporan Laba Rugi"];         // 2
        $rows[] = ["Periode", $this->periode];   // 3
        $rows[] = [""];                          // 4

        // SALDO AWAL
        $rows[] = ["Saldo Awal"];                            // 5
        $rows[] = ["Total Saldo Awal", "", $this->data['saldo_awal']];  // 6
        $rows[] = [""];                                      // 7

        // Pendapatan
        $rows[] = ["Pendapatan"];                            // 8
        $rows[] = ["Total Pendapatan", "", $this->data['pendapatan_total']]; // 9
        $rows[] = [""];                                      // 10

        // HPP
        $rows[] = ["Harga Pokok Penjualan (HPP)"];           // 11
        $rows[] = ["Total HPP", "", $this->data['hpp_total']]; // 12
        $rows[] = [""];                                      // 13

        // Beban
        $rows[] = ["Beban"];                                 // 14
        $rows[] = ["Total Beban", "", $this->data['beban_total']]; // 15
        $rows[] = [""];                                      // 16

        // Laba Bersih
        $rows[] = ["Laba Bersih", "", $this->data['laba_bersih']]; // 17
        $rows[] = [""];                                      // 18

        // SALDO AKHIR
        $rows[] = ["Saldo Akhir", "", $this->data['saldo_akhir']]; // 19

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                // Merge header
                $sheet->mergeCells("A1:C1");
                $sheet->mergeCells("A2:C2");
                $sheet->mergeCells("B3:C3");

                // Center header title (TOKOKU & Laporan Laba Rugi)
                $sheet->getStyle("A1:C2")->applyFromArray([
                       'alignment' => [
                       'horizontal' => Alignment::HORIZONTAL_CENTER,
                       'vertical' => Alignment::VERTICAL_CENTER
                        ],
                        'font' => ['bold' => true]
                    ]);


                // Style PERIODE row
                $sheet->getStyle("A3:C3")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['argb' => 'FFB0C4DE']
                    ],
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ]
                ]);

                // AUTO WIDTH
                foreach (range('A', 'C') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $highest = $sheet->getHighestRow();

                // BORDER FULL
                $sheet->getStyle("A1:C{$highest}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // BOLD section titles
                foreach ([5, 8, 11, 14] as $row) {
                    $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'color' => ['argb' => 'FFF2F2F2']
                        ]
                    ]);
                }

                // BOLD total rows
                foreach ([6, 9, 12, 15, 17, 19] as $row) {
                    $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'color' => ['argb' => 'FFFAFAFA']
                        ]
                    ]);
                }

                // Column C align right
                $sheet->getStyle("C1:C{$highest}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
        ];
    }
}
