<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // LIST DATA PENJUALAN
    public function index(Request $request)
    {
        $query = Penjualan::query()
            ->select([
                'id',
                'kode_transaksi',
                'tanggal_transaksi',
                'pelanggan_id'
            ])
            ->with('pelanggan:id,name'); // relasi pelanggan

        // FILTER TANGGAL
        if ($request->tanggal) {
            $query->whereDate('tanggal_transaksi', $request->tanggal);
        }

        // SEARCH berdasarkan nama pelanggan (relasi)
        if ($request->search) {
            $s = $request->search;

            $query->whereHas('pelanggan', function ($q) use ($s) {
                $q->where('name', 'like', "%$s%");
            })
            ->orWhere('kode_transaksi', 'like', "%$s%");
        }

        $penjualans = $query->orderBy('tanggal_transaksi', 'desc')->get();

        return response()->json($penjualans);
    }

    // HAPUS PENJUALAN + ITEM
    public function destroy($id)
    {
        DB::transaction(function() use ($id) {
            $penjualan = Penjualan::findOrFail($id);
            $penjualan->items()->delete();
            $penjualan->delete();
        });

        return response()->json(['message' => 'Data transaksi berhasil dihapus']);
    }
}