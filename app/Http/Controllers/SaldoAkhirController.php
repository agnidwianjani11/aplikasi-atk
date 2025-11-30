<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaldoAkhir;

class SaldoAkhirController extends Controller
{
    public function index()
    {
        return SaldoAkhir::orderBy('tanggal', 'asc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric',
        ]);

        return SaldoAkhir::create($request->all());
    }

    public function show($id)
    {
        return SaldoAkhir::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $saldoAkhir = SaldoAkhir::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric',
        ]);

        $saldoAkhir->update($request->all());
        return $saldoAkhir;
    }

    public function destroy($id)
    {
        $saldoAkhir = SaldoAkhir::findOrFail($id);
        $saldoAkhir->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}