<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SupplierExport;
use Carbon\Carbon;

class LaporanSupplierController extends Controller
{
    private function getFilteredSupplier($filter, $awal = null, $akhir = null)
    {
        $query = Supplier::query();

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
        $start  = $request->start;
        $end    = $request->end;

        // Ambil data
        $supplier = $this->getFilteredSupplier($filter, $start, $end);

        // Buat keterangan otomatis
        $keterangan = $this->keterangan($filter, $start, $end);

        $pdf = Pdf::loadView('laporan.supplier_pdf', [
            'supplier'   => $supplier,
            'keterangan' => $keterangan
        ]);

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-supplier.pdf"');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new SupplierExport(
                $request->filter,
                $request->start,
                $request->end
            ),
            'laporan-supplier.xlsx'
        );
    }
}