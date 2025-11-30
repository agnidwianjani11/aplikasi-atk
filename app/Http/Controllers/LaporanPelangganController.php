<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PelangganExport;
use Carbon\Carbon;

class LaporanPelangganController extends Controller
{

    // FILTER DATA PELANGGAN BERDASARKAN PILIHAN (HARI/BULAN/PERIODE)
    private function getFilteredPelanggan($filter, $awal = null, $akhir = null)
{
    $query = Pelanggan::query();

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
                $query->whereBetween('created_at', [
                    Carbon::parse($awal)->startOfDay(),
                    Carbon::parse($akhir)->endOfDay()
                ]);
            }
            break;

        default:
            break;
    }

    return $query->get();
}

    // MEMBUAT TULISAN KETERANGAN SESUAI FILTER (UNTUK PDF)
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

    // EXPORT PDF LAPORAN PELANGGAN
    public function exportPDF(Request $request)
    {
        $filter = $request->filter; 
        $start  = $request->start;  
        $end    = $request->end;    

        // Ambil data berdasarkan filter
        $pelanggan = $this->getFilteredPelanggan($filter, $start, $end);
        $keterangan = $this->keterangan($filter, $start, $end);
        

        // Load tampilan PDF
        $pdf = Pdf::loadView('laporan.pelanggan_pdf', [
            'pelanggan'   => $pelanggan,
            'keterangan'  => $keterangan
        ]);

        // Tampilkan PDF di browser
        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-pelanggan.pdf"');
    }

    // EXPORT EXCEL LAPORAN PELANGGAN
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new PelangganExport(
                $request->filter,          // filter laporan
                $request->tanggal_awal,    // tanggal awal
                $request->tanggal_akhir    // tanggal akhir
            ),
            'laporan-pelanggan.xlsx'       // nama file Excel
        );
    }
}