<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\PembelianItem;
use App\Models\Product;
use App\Models\KasKeluar;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{

    // GET DATA PEMBELIAN (LIST)
   public function index()
{
    return Pembelian::with(['supplier', 'items.product'])
        ->orderBy('id', 'DESC')
        ->get();
}


    // GENERATE KODE OTOMATIS
    public function generateKode()
    {
        $last = Pembelian::orderBy('id', 'desc')->first();
        $nextNumber = $last ? ((int)substr($last->kode, 3)) + 1 : 1;
        $kode = 'PMB' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return response()->json(['kode' => $kode]);
    }

   // === CREATE DRAFT PEMBELIAN ===
public function createDraft()
{
    // Buat kode otomatis draft
    $kode = 'DRAFT-' . now()->timestamp;

    // Simpan draft pembelian (belum lengkap)
    $pembelian = Pembelian::create([
        'kode' => $kode,
        'tanggal' => now()->toDateString(),
        'supplier_id' => null,
        'total_harga' => 0,
        'pembayaran' => 0,
        'kembalian' => 0,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Draft pembelian berhasil dibuat',
        'id' => $pembelian->id,
        'kode' => $pembelian->kode
    ]);
}



    // TAMBAH ITEM DRAFT (langsung masuk database, stok belum berubah)
public function addItemDraft(Request $request)
{
    $request->validate([
        'pembelian_id' => 'required|exists:pembelians,id',
        'product_id' => 'required|exists:products,id',
        'qty' => 'required|integer|min:1'
    ]);

    $product = Product::findOrFail($request->product_id);

    // Hitung subtotal sementara (tanpa diskon)
    $subtotal = $product->harga_pokok * $request->qty;

    // Simpan draft item ke tabel pembelian_items
    $item = PembelianItem::create([
        'pembelian_id' => $request->pembelian_id,
        'product_id' => $product->id,
        'qty' => $request->qty,
        'harga_pokok' => $product->harga_pokok,
        'diskon' => 0,
        'subtotal' => $subtotal
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Item draft berhasil ditambahkan',
        'item' => $item
    ]);
}


    // SIMPAN TRANSAKSI PEMBELIAN
    public function store(Request $request)
    {
        // VALIDASI INPUT
        $request->validate([
            'kode' => 'required',
            'tanggal' => 'required',
            'supplier_id' => 'required|exists:suppliers,id',
            'detail' => 'required|array|min:1',
            'detail.*.product_id' => 'required|exists:products,id',
            'detail.*.qty' => 'required|integer|min:1',
            'pembayaran' => 'required|numeric|min:0',
        ]);

        // PROSES DALAM DATABASE TRANSACTION
        return DB::transaction(function () use ($request) {

            // HITUNG TOTAL HARGA
            $total_harga = 0;

           foreach ($request->detail as $item) {

    // 🔥 Gunakan harga beli kiriman front-end, BUKAN harga lama dari database
    $subtotal = $item['harga_pokok'] * $item['qty'];

    if (isset($item['diskon'])) {
        $subtotal -= ($subtotal * ($item['diskon'] / 100));
    }

    $total_harga += $subtotal;
}


            // VALIDASI PEMBAYARAN
            if ($request->pembayaran < $total_harga) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pembayaran kurang!'
                ], 422);
            }

            $kembalian = $request->pembayaran - $total_harga;

            // SIMPAN PEMBELIAN HEADER
            $pembelian = Pembelian::create([
                'kode' => $request->kode,
                'tanggal' => $request->tanggal,
                'supplier_id' => $request->supplier_id,
                'total_harga' => $total_harga,
                'pembayaran' => $request->pembayaran,
                'kembalian' => $kembalian,
            ]);

            // SIMPAN ITEM – ITEM PEMBELIAN
            foreach ($request->detail as $item) {
                $product = Product::findOrFail($item['product_id']);

                PembelianItem::create([
                    'pembelian_id' => $pembelian->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga_pokok' => $item['harga_pokok'], 
                    'diskon' => $item['diskon'] ?? 0,
                     'subtotal' => $item['harga_pokok'] * $item['qty'],
                ]);

                // UPDATE STOK PRODUK
                $product->stok += $item['qty'];
                $product->save();
            }

            // AMBIL NAMA PRODUK (UNTUK KAS KELUAR)
            $namaProduk = [];
            foreach ($request->detail as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $namaProduk[] = $product->nama;
                }
            }

            $listProduk = implode(', ', $namaProduk);

            // SIMPAN KE KAS KELUAR
            KasKeluar::create([
                'pembelian_id' => $pembelian->id,
                'nama_penerima' => $pembelian->supplier->name,
                'tanggal' => $pembelian->tanggal,
                'jumlah' => $total_harga,
                'keterangan' => 'Kas keluar untuk pembelian: ' . $listProduk,
            ]);

            // RESPONSE BERHASIL
            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil disimpan',
                'id' => $pembelian->id   // penting untuk cetak
            ]);
        });
    }

    // DETAIL PEMBELIAN (SHOW)
    public function show($id)
    {
        return Pembelian::with(['supplier', 'items.product'])->findOrFail($id);
    }

    // HAPUS TRANSAKSI PEMBELIAN
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $pembelian = Pembelian::findOrFail($id);

            // Hapus item-detail pembelian
            PembelianItem::where('pembelian_id', $pembelian->id)->delete();

            // Hapus header pembelian
            $pembelian->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data pembelian berhasil dihapus'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // CETAK STRUK
    public function struk($id)
    {
        $pembelian = Pembelian::with(['items.product', 'supplier'])->findOrFail($id);
        return view('pdf.struk_pembelian', compact('pembelian'));
    }

    // CETAK HALAMAN 
    public function cetak($id)
    {
        $data = Pembelian::with('items.product', 'supplier')->findOrFail($id);
        return view('cetak.pembelian', compact('data'));
    }
}