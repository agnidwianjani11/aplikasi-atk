<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\KasMasuk;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiPenjualanController extends Controller
{

    // =====================================================================
    // 1. CREATE DRAFT PENJUALAN (dibenerin: kode seragam, ga bentrok)
    // =====================================================================
    public function createDraft()
    {
        $last = Penjualan::where('kode_transaksi', 'LIKE', 'DRAFT-%')
            ->orderBy('id', 'desc')->first();

        $next = $last ? $last->id + 1 : 1;

        $kode = 'DRAFT-' . str_pad($next, 5, '0', STR_PAD_LEFT);

        $penjualan = Penjualan::create([
            'kode_transaksi'    => $kode,
            'pelanggan_id'      => null,
            'sales_id'          => null,
            'tanggal_transaksi' => now(),
            'keterangan'        => null,
            'total'             => 0,
            'diterima'          => 0,
            'kembalian'         => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Draft penjualan berhasil dibuat',
            'id'      => $penjualan->id,
            'kode'    => $penjualan->kode_transaksi
        ]);
    }


    // =====================================================================
    // 2. TAMBAH ITEM KE DRAFT
    // =====================================================================
    public function addItemDraft(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'product_id'   => 'required|exists:products,id',
            'qty'          => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        $subtotal = $product->harga_jual * $request->qty;

        $item = PenjualanItem::create([
            'penjualan_id' => $request->penjualan_id,
            'product_id'   => $product->id,
            'qty'          => $request->qty,
            'harga'        => $product->harga_jual,
            'disc'         => 0,
            'total'        => $subtotal,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Item draft penjualan ditambahkan',
            'item'    => $item
        ]);
    }


    // =====================================================================
    // 3. SIMPAN TRANSAKSI + LOG ERROR (PERBAIKAN UTAMA)
    // =====================================================================
    public function store(Request $request)
    {
        try {

            \Log::info('REQUEST STORE PENJUALAN', $request->all());

            $request->validate([
                'kode_transaksi'            => 'required|unique:penjualans,kode_transaksi',
                'tanggal_transaksi'         => 'required|date',

                'pelanggan_id'              => 'nullable|integer|exists:pelanggans,id',
                'pelanggan_nama'            => 'nullable|string',

                'sales_id'                  => 'required|integer|exists:sales,id',
                'keterangan'                => 'nullable|string',

                'items'                     => 'required|array|min:1',
                'items.*.product_id'        => 'required|integer|exists:products,id',
                'items.*.qty'               => 'required|integer|min:1',
                'items.*.harga'             => 'required|numeric|min:0',
                'items.*.disc'              => 'nullable|numeric|min:0',
            ]);

            // pelanggan harus salah satu
            if (!$request->pelanggan_id && !$request->pelanggan_nama) {
                return response()->json([
                    'message' => 'Harap pilih pelanggan atau isi pelanggan manual.'
                ], 422);
            }

            // Buat pelanggan baru bila manual
            if ($request->pelanggan_id) {
                $pelanggan_id = $request->pelanggan_id;
            } else {
                $last = \App\Models\Pelanggan::orderBy('id', 'desc')->first();
                $next = $last ? $last->id + 1 : 1;

                $kodeP = 'PEL-' . str_pad($next, 4, '0', STR_PAD_LEFT);

                $baru = \App\Models\Pelanggan::create([
                    'kode' => $kodeP,
                    'name' => $request->pelanggan_nama,
                ]);

                $pelanggan_id = $baru->id;
            }

            $penjualan = null;
            $total_transaksi = 0;

            // Simpan transaksi
            DB::transaction(function () use ($request, &$penjualan, &$total_transaksi, $pelanggan_id) {

                foreach ($request->items as $item) {
                    $discPercent = $item['disc'] ?? 0;
                    $diskon = ($item['harga'] * $item['qty']) * ($discPercent / 100);
                    $subtotal = ($item['harga'] * $item['qty']) - $diskon;

                    $total_transaksi += $subtotal;
                }

                $penjualan = Penjualan::create([
                    'kode_transaksi'    => $request->kode_transaksi,
                    'pelanggan_id'      => $pelanggan_id,
                    'sales_id'          => $request->sales_id,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'keterangan'        => $request->keterangan,
                    'total'             => $total_transaksi,
                    'diterima'          => $request->diterima ?? 0,
                    'kembalian'         => ($request->diterima ?? 0) - $total_transaksi,
                ]);

                // simpan item + update stok
                foreach ($request->items as $item) {
                    $discPercent = $item['disc'] ?? 0;
                    $diskon = ($item['harga'] * $item['qty']) * ($discPercent / 100);
                    $subtotal = ($item['harga'] * $item['qty']) - $diskon;

                    $penjualan->items()->create([
                        'product_id' => $item['product_id'],
                        'qty'        => $item['qty'],
                        'harga'      => $item['harga'],
                        'disc'       => $diskon,
                        'total'      => $subtotal,
                    ]);

                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $product->stok -= $item['qty'];

                        if ($product->stok < 0) {
                            throw new \Exception("Stok produk {$product->nama} tidak mencukupi");
                        }

                        $product->save();
                    }
                }
            });

            // ======================
            // CATAT KE KAS MASUK
            // ======================
            $produks = Product::whereIn(
                'id',
                array_column($request->items, 'product_id')
            )->pluck('nama')->toArray();

            KasMasuk::create([
                'penjualan_id'   => $penjualan->id,
                'nama_pelanggan' => $penjualan->pelanggan->name ?? '-',
                'tanggal'        => $penjualan->tanggal_transaksi,
                'jumlah'         => $total_transaksi,
                'keterangan_kas' => 'Kas masuk dari penjualan: ' . implode(', ', $produks),
            ]);

            return response()->json([
                'message' => 'Transaksi berhasil disimpan',
                'id'      => $penjualan->id
            ]);

        } catch (\Exception $e) {

            \Log::error('ERROR SIMPAN TRANSAKSI: ' . $e->getMessage());
            \Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // =====================================================================
    // 4. HAPUS
    // =====================================================================
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $penjualan = Penjualan::findOrFail($id);

            $penjualan->items()->delete();
            $penjualan->delete();
        });

        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }


    // =====================================================================
    // 5. DETAIL
    // =====================================================================
    public function show($id)
    {
        $penjualan = Penjualan::with('items.product', 'pelanggan', 'sales')
            ->findOrFail($id);

        return response()->json($penjualan);
    }


    // =====================================================================
    // 6. FIX GENERATE KODE (PEMBOCOR ERROR KAMU SEBELUMNYA)
    // =====================================================================
    public function generateKode()
    {
        $last = Penjualan::where('kode_transaksi', 'LIKE', 'PJ%')
            ->orderBy('id', 'desc')->first();

        if ($last && preg_match('/PJ(\d+)/', $last->kode_transaksi, $m)) {
            $next = (int)$m[1] + 1;
        } else {
            $next = 1;
        }

        $kode = 'PJ' . str_pad($next, 5, '0', STR_PAD_LEFT);

        return response()->json(['kode_transaksi' => $kode]);
    }


    // =====================================================================
    // 7. CETAK STRUK
    // =====================================================================
    public function struk($id)
    {
        $transaksi = Penjualan::with('items')->findOrFail($id);
        return view('pdf.struk', compact('transaksi'));
    }


    // =====================================================================
    // 8. CETAK DETAIL
    // =====================================================================
    public function cetak($id)
    {
        $data = Penjualan::with('items.product', 'pelanggan', 'sales')
            ->findOrFail($id);

        return view('cetak.penjualan', compact('data'));
    }
}
