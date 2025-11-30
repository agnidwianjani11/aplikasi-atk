<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KasKeluar;
use App\Models\Pembelian;

class KasKeluarController extends Controller
{
    public function index()
    {
        return KasKeluar::orderBy('tanggal', 'desc')->get();
    }

    public function storeFromPembelian(Pembelian $pembelian)
    {
        $items = $pembelian->items->map(function ($item) {
            return $item->product->nama_product . ' x' . $item->qty;
        })->implode(', ');

        KasKeluar::create([
            'pembelian_id' => $pembelian->id,
            'nama_penerima' => $pembelian->supplier->name,
            'tanggal' => $pembelian->tanggal,
            'jumlah' => $pembelian->total_harga,
            'keterangan' => $items, 
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        return KasKeluar::create($request->all());
    }

    public function update(Request $request, $id)
    {
        $kas = KasKeluar::findOrFail($id);

        $kas->update($request->all());

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }

    public function destroy($id)
    {
        KasKeluar::findOrFail($id)->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}