<?php

namespace App\Http\Controllers;

use App\Models\KasMasuk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KasMasukExport;
use Carbon\Carbon;

class LaporanKasMasukController extends Controller
{
    private function getFilteredKasMasuk($filter, $awal = null, $akhir = null)
    {
        $query = KasMasuk::with(['penjualan.pelanggan', 'penjualan.items.product']);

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

    public function index(Request $request)
    {
        $filter = $request->filter ?? 'hari_ini';
        $awal = $request->start ?? $request->tanggal_awal;
        $akhir = $request->end ?? $request->tanggal_akhir;

        $kasMasuk = $this->getFilteredKasMasuk($filter, $awal, $akhir)
            ->map(function ($k) {

                $produk = $k->penjualan->items->map(function ($item) {
                    return $item->product->nama . ' x' . $item->qty;
                })->implode(', ');

                return [
                    'tanggal'    => $k->tanggal,
                    'pelanggan'  => $k->penjualan->pelanggan->name ?? '-',
                    'produk'     => $produk,
                    'jumlah'     => $k->jumlah,
                    'keterangan' => $k->keterangan_kas, // FIX
                ];
            });

        return response()->json($kasMasuk);
    }

    public function exportPdf(Request $request)
    {
        $filter = $request->filter;
        $awal = $request->start ?? $request->tanggal_awal;
        $akhir = $request->end ?? $request->tanggal_akhir;

        $kasMasuk = $this->getFilteredKasMasuk($filter, $awal, $akhir);
        $keterangan = $this->keterangan($filter, $awal, $akhir);

        $pdf = Pdf::loadView('laporan.kasmasuk_pdf', [
            'kasMasuk'   => $kasMasuk,
            'keterangan' => $keterangan
        ])->setPaper('a4', 'portrait');

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-kasmasuk.pdf"');

    }

    public function exportExcel(Request $request)
    {
        $awal = $request->start ?? $request->tanggal_awal;
        $akhir = $request->end ?? $request->tanggal_akhir;

        return Excel::download(
            new KasMasukExport($request->filter, $awal, $akhir),
            'laporan-kasmasuk.xlsx'
        );
    }
}
