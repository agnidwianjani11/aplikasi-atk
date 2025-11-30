<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaldoAwal;

class SaldoAwalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        return SaldoAwal::when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%");
            })
            ->orderBy('tanggal', 'asc')
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date'
        ]);

        return SaldoAwal::create($request->all());
    }

    public function show($id)
    {
        return SaldoAwal::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date'
        ]);

        $saldo = SaldoAwal::findOrFail($id);
        $saldo->update($request->all());

        return $saldo;
    }

    public function destroy($id)
    {
        $saldo = SaldoAwal::findOrFail($id);
        $saldo->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}