<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\KasKeluar;
use App\Models\SaldoAwal;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LabaRugiExport;
use Carbon\Carbon;

class LaporanLabaRugiController extends Controller
{
    private function getRangeFromFilter($filter, $startInput, $endInput)
    {
        $today = Carbon::today();

        switch ($filter) {
            case 'hari_ini':
                return [$today->copy()->startOfDay(), $today->copy()->endOfDay()];
            case 'bulan_ini':
                return [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()];
            case 'tahun_ini':
                return [$today->copy()->startOfYear(), $today->copy()->endOfYear()];
            case 'periode':
                try {
                    return [
                        Carbon::parse($startInput)->startOfDay(),
                        Carbon::parse($endInput)->endOfDay()
                    ];
                } catch (\Exception $e) {
                    return [$today->copy()->startOfDay(), $today->copy()->endOfDay()];
                }
            default:
                return [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()];
        }
    }


    private function getData(Request $request)
    {
        $filter = $request->get('filter', 'bulan_ini');
        $startInput = $request->get('tanggal_awal') ?? $request->get('start');
        $endInput   = $request->get('tanggal_akhir') ?? $request->get('end');

        [$start, $end] = $this->getRangeFromFilter($filter, $startInput, $endInput);

        // 1. HITUNG PENDAPATAN
        $penjualan = Penjualan::with(['items'])
            ->whereBetween('tanggal_transaksi', [$start, $end])
            ->get();

        $pendapatanTotal = 0;

        foreach ($penjualan as $p) {
            foreach ($p->items as $item) {
                $pendapatanTotal += $item->total ?? ($item->qty * $item->harga);
            }
        }

        // 2. HITUNG HPP
        $hppTotal = 0;

        foreach ($penjualan as $p) {
            foreach ($p->items as $item) {
                $hpp   = optional($item->product)->harga_pokok ?? 0;
                $qty   = $item->qty ?? 0;
                $hppTotal += ($hpp * $qty);
            }
        }

        // 3. HITUNG BEBAN (Kas Keluar)
        $bebanTotal = KasKeluar::whereBetween('tanggal', [$start, $end])
            ->sum('jumlah');

        // 4. HITUNG LABA BERSIH
        $totalBeban = $hppTotal + $bebanTotal;
        $labaBersih = $pendapatanTotal - $totalBeban;

        // 5. AMBIL SALDO AWAL
        $saldoAwal = SaldoAwal::where('tanggal', '<=', $start)
            ->orderBy('tanggal', 'desc')
            ->value('jumlah') ?? 0;

        // 6. SALDO AKHIR
        $saldoAkhir = $saldoAwal + $labaBersih;

        // FORMAT PERIODE
        $periodeText = $start->format('d-m-Y') . " s/d " . $end->format('d-m-Y');

        return [
            'periode_text'     => $periodeText,

            'pendapatan_total' => (float)$pendapatanTotal,
            'hpp_total'        => (float)$hppTotal,
            'beban_total'      => (float)$bebanTotal,

            'laba_bersih'      => (float)$labaBersih,

            'saldo_awal'       => (float)$saldoAwal,
            'saldo_akhir'      => (float)$saldoAkhir,
        ];
    }

    // API JSON
    public function index(Request $request)
    {
        $data = $this->getData($request);

        return response()->json($data);
    }

    // PDF
    public function exportPDF(Request $request)
    {
        $data = $this->getData($request);

        $pdf = Pdf::loadView('laporan.labarugi_pdf', compact('data'))
            ->setPaper('a4', 'portrait');

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="laporan-laba-rugi.pdf"');
    }

    // EXCEL
    public function exportExcel(Request $request)
    {
        $data = $this->getData($request);
        return Excel::download(
            new LabaRugiExport($data, $data['periode_text']),
            "laporan-laba-rugi.xlsx"
        );
    }
}
