<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PembelianExport;
use Carbon\Carbon;

class LaporanPembelianController extends Controller
{
    private function getFilteredPembelian($filter, $awal = null, $akhir = null)
{
    $query = Pembelian::with(['supplier', 'items.product']);

    switch ($filter) {
        case 'hari_ini':
            $query->whereDate('tanggal', Carbon::today());
            break;

        case 'bulan_ini':
            $query->whereMonth('tanggal', Carbon::now()->month)
                  ->whereYear('tanggal', Carbon::now()->year);
            break;

        case 'tahun_ini':
            $query->whereYear('tanggal', Carbon::now()->year);
            break;

        case 'periode':
            if ($awal && $akhir) {
                $query->whereBetween('tanggal', [$awal, $akhir]);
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

    public function exportPdf(Request $request)
    {
        $filter = $request->filter;

        // FIX → otomatis ambil salah satu field
        $start = $request->start ?? $request->tanggal_awal;
        $end   = $request->end   ?? $request->tanggal_akhir;

        $pembelian = $this->getFilteredPembelian($filter, $start, $end);

        $keterangan = $this->keterangan($filter, $start, $end);

        $pdf = Pdf::loadView('laporan.pembelian_pdf', [
            'pembelian'  => $pembelian,
            'keterangan' => $keterangan
        ])->setPaper('a4', 'portrait');

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-pembelian.pdf"');

    }

    public function exportExcel(Request $request)
    {
        $start = $request->start ?? $request->tanggal_awal;
        $end   = $request->end   ?? $request->tanggal_akhir;

        return Excel::download(
            new PembelianExport(
                $request->filter,
                $start,
                $end
            ),
            'laporan-pembelian.xlsx'
        );
    }
}
