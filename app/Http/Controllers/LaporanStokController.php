<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PembelianItem;
use App\Models\PenjualanItem;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StokExport;
use Carbon\Carbon;

class LaporanStokController extends Controller
{
    public function getData(Request $request)
    {
        $filter = $request->filter ?? 'hari_ini';

        // Tentukan range tanggal
        $awal = $akhir = Carbon::now();
        switch ($filter) {
            case 'hari_ini':
                $awal = $akhir = Carbon::today();
                break;
            case 'bulan_ini':
                $awal = Carbon::now()->startOfMonth();
                $akhir = Carbon::now()->endOfMonth();
                break;
            case 'tahun_ini':
                $awal = Carbon::now()->startOfYear();
                $akhir = Carbon::now()->endOfYear();
                break;
            case 'periode':
                $awal = Carbon::parse($request->tanggal_awal);
                $akhir = Carbon::parse($request->tanggal_akhir);
                break;
        }

        $produk = Product::with('supplier')->get();
        $data = [];

        foreach ($produk as $p) {

            // --- HITUNG STOK AWAL ---
            $totalPembelianSebelum = PembelianItem::where('product_id', $p->id)
                ->whereHas('pembelian', function ($q) use ($awal) {
                    $q->where('tanggal', '<', $awal);
                })
                ->sum('qty');

            $totalPenjualanSebelum = PenjualanItem::where('product_id', $p->id)
                ->whereHas('penjualan', function($q) use ($awal) {
                    $q->where('tanggal_transaksi', '<', $awal);
                })
                ->sum('qty');

            $stokAwal = $p->stok + $totalPenjualanSebelum - $totalPembelianSebelum;

            // --- STOK MASUK PER PERIODE ---
            $masukList = PembelianItem::where('product_id', $p->id)
                ->whereHas('pembelian', function ($q) use ($awal, $akhir) {
                    $q->whereBetween('tanggal', [$awal, $akhir]);
                })
                ->with('pembelian:id,tanggal')
                ->get()
                ->map(function ($item) {
                    return [
                        'tanggal' => $item->pembelian->tanggal,
                        'qty' => $item->qty,
                        'harga_satuan' => $item->harga_pokok,
                    ];
                });

            $stokMasuk = $masukList->sum('qty');

            // --- STOK KELUAR PER PERIODE ---
            $keluarList = PenjualanItem::where('product_id', $p->id)
                ->whereHas('penjualan', function($q) use ($awal, $akhir) {
                    $q->whereBetween('tanggal_transaksi', [$awal, $akhir]);
                })
                ->with('penjualan:id,tanggal_transaksi')
                ->get()
                ->map(function ($item) {
                    return [
                        'tanggal' => $item->penjualan->tanggal_transaksi,
                        'qty' => $item->qty,
                        'harga_satuan' => $item->harga,
                    ];
                });

            $stokKeluar = $keluarList->sum('qty');

            // --- STOK AKHIR ---
            $stokAkhir = $stokAwal + $stokMasuk - $stokKeluar;

            $data[] = [
                'kode' => $p->kode,
                'nama' => $p->nama,
                'satuan' => $p->satuan,
                'harga_pokok' => $p->harga_pokok,
                'harga_jual' => $p->harga_jual,
                'stok_awal' => $stokAwal,
                'stok_masuk' => $stokMasuk,
                'stok_keluar' => $stokKeluar,
                'stok_masuk_list' => $masukList,
                'stok_keluar_list' => $keluarList,
                'stok_akhir' => $stokAkhir,
            ];
        }

        return [
            'awal' => $awal->format('Y-m-d'),
            'akhir' => $filter === 'hari_ini' ? null : $akhir->format('Y-m-d'),
            'produk' => $data
        ];
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getData($request);

        $pdf = PDF::loadView('laporan.stok_pdf', [
            'produk' => $data['produk'],
            'awal' => $data['awal'],
            'akhir' => $data['akhir']
        ])->setPaper('A4', 'landscape');

        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-stok.pdf"');

    }

    public function exportExcel(Request $request)
    {
        $data = $this->getData($request);
        return Excel::download(
            new StokExport($data['awal'], $data['akhir'], $data['produk']),
            "laporan-stok.xlsx"
        );
    }
}
