<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Penjualan;
use App\Models\SaldoAwal;
use Carbon\Carbon;
use DB;

class DashboardAdminController extends Controller
{
    public function summary()
    {
        // hitung jumlah data produk di tabel product
        $totalProduk = Product::count();

        // hitung jumlah data supplier di tabel supplier
        $totalSupplier = Supplier::count();

        // jumlahkan total penjualan uang untuk transaksi pada tanggal hari ini
        $totalPenjualanHariIni = Penjualan::whereDate('tanggal_transaksi', Carbon::today())
            ->sum('total'); // hanya menjumlahkan kolom total

        // hitung total seluruh stok produk
        $totalStok = Product::sum('stok');

        // ambil saldo awal di bulan & tahun berjalan
        $saldoAwal = SaldoAwal::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->value('jumlah') // ambil hanya kolom jumlah
            ?? 0; // jika tidak ada data → default 0

        // kembalikan data dalam bentuk JSON untuk ditampilkan di dashboard
        return response()->json([
            'totalProduk' => $totalProduk,
            'totalSupplier' => $totalSupplier,
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'totalStok' => $totalStok,
            'saldoAwal' => $saldoAwal,
        ]);
    }

    public function topProducts()
    {
        // ambil data item penjualan dan gabungkan dengan tabel produk
        $topProducts = DB::table('penjualan_items')
            ->join('products', 'penjualan_items.product_id', '=', 'products.id') // relasi item ke produk
            ->select('products.nama', DB::raw('SUM(penjualan_items.qty) as total_terjual')) // total item terjual
            ->groupBy('products.nama') // kelompokkan berdasarkan nama produk
            ->orderByDesc('total_terjual') // urutkan dari terbanyak
            ->limit(5) // hanya ambil 5 produk teratas
            ->get();

        // kembalikan data produk terlaris untuk chart bar
        return response()->json($topProducts);
    }

    public function stockPercentage()
    {
        // ambil nama dan stok dari semua produk
        $produk = Product::select('nama', 'stok')->get();

        // hitung total seluruh stok yang tersedia
        $totalStok = $produk->sum('stok');

        // hitung persentase stok per produk
        $data = $produk->map(function ($p) use ($totalStok) {
            return [
                'nama' => $p->nama,
                // hitung persentase stok per produk (jika total 0, maka 0)
                'persentase' => $totalStok > 0 ? round(($p->stok / $totalStok) * 100) : 0,
            ];
        });

        // kembalikan data dalam format JSON untuk digunakan chart pie
        return response()->json($data);
    }

    public function salesTrend()
    {
        // ambil tahun berjalan
        $tahun = Carbon::now()->year;

        // ambil total penjualan uang per bulan pada tahun berjalan
        $trend = Penjualan::select(
                DB::raw('MONTH(tanggal_transaksi) as bulan'), // ambil angka bulan
                DB::raw('SUM(total) as total') // hitung total uang per bulan
            )
            ->whereYear('tanggal_transaksi', $tahun) // filter berdasarkan tahun
            ->groupBy('bulan') // kelompokkan per bulan
            ->orderBy('bulan', 'asc') // urutkan Januari → Desember
            ->get();

        // siapkan array 12 bulan untuk memastikan bulan tanpa transaksi tetap muncul
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            // cek apakah bulan memiliki data dari query sebelumnya
            $bulanData = $trend->firstWhere('bulan', $i);

            // tambahkan data ke array
            $data[] = [
                // ubah nomor bulan menjadi nama bulan lokal (contoh: Maret)
                'bulan' => Carbon::create()->month($i)->locale('id')->monthName,
                // total penjualan bulan (0 jika tidak ada transaksi)
                'total' => $bulanData ? $bulanData->total : 0
            ];
        }

        // kirim seluruh data tren penjualan untuk chart line
        return response()->json($data);
    }
}