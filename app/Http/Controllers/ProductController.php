<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;

class ProductController extends Controller
{
    // GET /api/products → semua user bisa lihat
public function index(Request $request)
{
    $perPage = $request->input('perPage', 10);
    $search = $request->input('search');

    $query = Product::with('supplier')->orderBy('id', 'desc');

    if ($search) {
        $query->where('nama', 'like', "%$search%")
              ->orWhere('kode', 'like', "%$search%");
    }

    $products = $query->paginate($perPage);

    return response()->json([
        'data'         => $products->items(),
        'current_page' => $products->currentPage(),
        'last_page'    => $products->lastPage(),
        'per_page'     => $products->perPage(),
        'total'        => $products->total(),
    ]);
}


    // POST /api/products → admin tambah
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'satuan' => 'required|string',
            'stok' => 'required|integer|min:0',
            'harga_pokok' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $product = Product::create([
            'kode' => $request->kode ?? $this->generateKodeInternal(),
            'nama' => $request->nama,
            'supplier_id' => $request->supplier_id,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'harga_pokok' => $request->harga_pokok,
            'harga_jual' => $request->harga_jual,
        ]);

        return response()->json($product);
    }

    // PUT /api/products/{id} → admin edit
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'satuan' => 'required|string',
            'stok' => 'required|integer|min:0',
            'harga_pokok' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'nama' => $request->nama,
            'supplier_id' => $request->supplier_id,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'harga_pokok' => $request->harga_pokok,
            'harga_jual' => $request->harga_jual,
        ]);

        return response()->json($product);
    }

    // DELETE /api/products/{id} → admin hapus
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }

    // GET /api/generate-kode-product → admin dapat kode baru
    public function generateKode()
    {
        $kode = $this->generateKodeInternal();
        return response()->json(['kode' => $kode]);
    }

    // Fungsi internal generate kode
    private function generateKodeInternal()
    {
        $last = Product::orderBy('id', 'desc')->first();
        $number = $last ? (int)substr($last->kode, 1) + 1 : 1;
        return 'P' . str_pad($number, 3, '0', STR_PAD_LEFT); // PRD00001
    }
}
