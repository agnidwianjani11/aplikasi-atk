<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KasMasuk;
use App\Models\Penjualan;

class KasMasukController extends Controller
{
    // ========================
    // INDEX METHOD
    // Menampilkan semua data kas masuk, diurutkan dari tanggal terbaru ke lama
    // ========================
    public function index()
    {
        return KasMasuk::orderBy('tanggal', 'desc')->get();
    }

    // ========================
    // STORE FROM PENJUALAN
    // Membuat data kas masuk otomatis dari transaksi penjualan
    // Mengambil semua item, membuat keterangan, lalu menyimpan data
    // ========================
    public function storeFromPenjualan(Penjualan $penjualan)
    {
        $items = $penjualan->items->map(function ($item) {
            return $item->product->nama_product . ' x' . $item->qty;
        })->implode(', ');

        KasMasuk::create([
            'penjualan_id' => $penjualan->id,
            'nama_pelanggan' => $penjualan->pelanggan->name,
            'tanggal' => $penjualan->tanggal,
            'jumlah' => $penjualan->total_harga,
            'keterangan_kas' => $items,
        ]);
    }

    // ========================
    // STORE METHOD
    // Menyimpan data kas masuk secara manual lewat form/API
    // Validasi input sebelum disimpan
    // ========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan_kas' => 'nullable|string',
        ]);

        return KasMasuk::create($request->all());
    }

    // ========================
    // UPDATE METHOD
    // Mengubah data kas masuk berdasarkan ID
    // Jika ID tidak ditemukan, akan error 404
    // ========================
    public function update(Request $request, $id)
    {
        $kas = KasMasuk::findOrFail($id);

        $kas->update($request->all());

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }

    // ========================
    // DESTROY METHOD
    // Menghapus data kas masuk berdasarkan ID
    // Jika ID tidak ditemukan, akan error 404
    // ========================
    public function destroy($id)
    {
        KasMasuk::findOrFail($id)->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}