<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PenjualanExport;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    private function getFilteredPenjualan($filter, $awal = null, $akhir = null)
    {
        $query = Penjualan::with(['items.product', 'pelanggan', 'sales']);

        switch ($filter) {

            case 'hari_ini':
                $query->whereDate('tanggal_transaksi', Carbon::today());
                break;

            case 'bulan_ini':
                $query->whereMonth('tanggal_transaksi', Carbon::now()->month)
                      ->whereYear('tanggal_transaksi', Carbon::now()->year);
                break;

            case 'tahun_ini':
                $query->whereYear('tanggal_transaksi', Carbon::now()->year);
                break;

            case 'periode':
                if ($awal && $akhir) {
                    $query->whereBetween('tanggal_transaksi', [$awal, $akhir]);
                }
                break;
        }

        return $query->orderBy('tanggal_transaksi', 'desc')->get();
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
        $awal = $request->start;
        $akhir = $request->end;

        $penjualan = $this->getFilteredPenjualan($filter, $awal, $akhir);
        $keterangan = $this->keterangan($filter, $awal, $akhir);

        $pdf = Pdf::loadView('laporan.penjualan_pdf', [
            'penjualan' => $penjualan,
            'keterangan' => $keterangan
        ])->setPaper('A4', 'portrait');

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-penjualan.pdf"');

    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new PenjualanExport(
                $request->filter,
                $request->tanggal_awal,
                $request->tanggal_akhir
            ),
            'laporan-penjualan.xlsx'
        );
    }
}
