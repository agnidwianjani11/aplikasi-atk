<?php

namespace App\Http\Controllers;

use App\Models\KasKeluar;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\KasKeluarExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanKasKeluarController extends Controller
{
    private function filterKas($filter, $start, $end)
    {
        $query = KasKeluar::with(['pembelian.supplier', 'pembelian.items.product']);

        if ($filter === 'hari_ini') {
            $query->whereDate('tanggal', Carbon::today());
        }
        elseif ($filter === 'bulan_ini') {
            $query->whereMonth('tanggal', now()->month)
                  ->whereYear('tanggal', now()->year);
        }
        elseif ($filter === 'tahun_ini') {
            $query->whereYear('tanggal', now()->year);
        }
        elseif ($filter === 'periode') {
            $query->whereBetween('tanggal', [$start, $end]);
        }

        return $query->get();
    }

    private function generateKet($filter, $start, $end)
    {
        return match ($filter) {
            'hari_ini'  => 'Hari Ini (' . now()->format('d/m/Y') . ')',
            'bulan_ini' => 'Per Bulan ' . now()->translatedFormat('F Y'),
            'tahun_ini' => 'Per Tahun ' . now()->year,
            'periode'   => 'Periode (' .
                           Carbon::parse($start)->format('d/m/Y') . ' - ' .
                           Carbon::parse($end)->format('d/m/Y') . ')',
            default     => 'Semua data',
        };
    }


    //  EXPORT PDF
    public function ExportPdf(Request $request)
    {
        $filter = $request->filter;
        $start  = $request->start;
        $end    = $request->end;

        $kas = $this->filterKas($filter, $start, $end);
        $keterangan = $this->generateKet($filter, $start, $end);

        // View PDF sesuai folder
        $pdf = Pdf::loadView('laporan.kaskeluar_pdf', [
            'kas' => $kas,
            'keterangan' => $keterangan
        ])->setPaper('A4', 'portrait');

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-kaskeluar.pdf"');

    }

    //  EXPORT EXCEL
    public function ExportExcel(Request $request)
    {
        return Excel::download(
            new KasKeluarExport($request->filter, $request->start, $request->end),
            'laporan-kaskeluar.xlsx'
        );
    }
}
