<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductExport;
use Carbon\Carbon;

class LaporanProductController extends Controller
{
    private function getFilteredProduct($filter, $awal = null, $akhir = null)
    {
        $query = Product::with('supplier');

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

            default:
                // semua data product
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
            default     => "Semua Data Product",
        };
    }

   public function exportPDF(Request $request)
{
    $filter = $request->filter;
    $start  = $request->start;
    $end    = $request->end;

    $product = $this->getFilteredProduct($filter, $start, $end);
    $keterangan = $this->keterangan($filter, $start, $end);

    // ===== SUMMARY =====
    $total_stok = $product->sum('stok');
    $total_harga_jual = $product->sum('harga_jual');

    $pdf = Pdf::loadView('laporan.product_pdf', [
        'product'     => $product,
        'keterangan'  => $keterangan,
        'total_stok'  => $total_stok,
        'total_harga_jual' => $total_harga_jual
    ]);

return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-product.pdf"');

}

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new ProductExport(
                $request->filter,
                $request->start,
                $request->end
            ),
            'laporan-product.xlsx'
        );
    }
}