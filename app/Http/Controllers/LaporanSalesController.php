<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesExport;
use Carbon\Carbon;

class LaporanSalesController extends Controller
{
    private function getFilteredSales($filter, $awal = null, $akhir = null)
    {
        $query = Sales::query();

        switch ($filter) {
            case 'hari_ini':
                $query->whereDate('created_at', Carbon::today());
                break;

            case 'bulan_ini':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;

            case 'tahun_ini':
                $query->whereYear('created_at', Carbon::now()->year);
                break;

            case 'periode':
                if ($awal && $akhir) {
                    $query->whereBetween('created_at', [$awal, $akhir]);
                }
                break;
        }

        return $query->get();
    }

    private function keterangan($filter, $awal, $akhir)
    {
        return match ($filter) {
            'hari_ini'  => "Per Hari (" . Carbon::today()->format('d/m/Y') . ")",
            'bulan_ini' => "Per Bulan (" . Carbon::now()->translatedFormat('F Y') . ")",
            'tahun_ini' => "Per Tahun (" . Carbon::now()->year . ")",
            'periode'   => "Periode (" .
                            Carbon::parse($awal)->format('d/m/Y') . " - " .
                            Carbon::parse($akhir)->format('d/m/Y') . ")",
            default     => "Semua Data",
        };
    }

    public function exportPDF(Request $request)
    {
        $filter = $request->filter;
        $start = $request->start;
        $end   = $request->end;

        $sales = $this->getFilteredSales($filter, $start, $end);
        $keterangan = $this->keterangan($filter, $start, $end);

        $pdf = \PDF::loadView('laporan.sales_pdf', [
            'sales'      => $sales,
            'keterangan' => $keterangan
        ]);

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-sales.pdf"');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new SalesExport(
                $request->filter,
                $request->start,
                $request->end
            ),
            'laporan-sales.xlsx'
        );
    }
}