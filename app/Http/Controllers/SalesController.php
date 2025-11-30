<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use Illuminate\Http\Request;

class SalesController extends Controller
{
        public function index(Request $request)
{
    $perPage = $request->input('perPage', 10); // default 10
    $search  = $request->input('search', '');

    $query = Sales::query()
        ->when($search, function($q) use ($search) {
            $q->where('nama', 'like', "%$search%")
              ->orWhere('kode', 'like', "%$search%");
        })
        ->orderBy('id', 'desc');

    $sales = $query->paginate($perPage);

    return response()->json($sales);
}


     public function generateKode()
     {

      $last = Sales::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 3)) + 1 : 1;
      $kode = 'SLS' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

      return response()->json(['kode' => $kode]);
      }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:20',
            'kota' => 'required|string|max:25',
            'provinsi' => 'required|string|max:25',
            'telepon' => 'required|string|max:25',
        ]);

      $last = Sales::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 3)) + 1 : 1;
      $kode = 'SLS' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $sales= Sales::create([
            'kode' => $kode,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'telepon' => $request->telepon,
        ]);

        return response()->json($sales, 201);
    }

    public function show(Sales $sale)
    {
        return $sale;
    }

    public function update(Request $request, Sales $sale)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $sale->update($request->all());
        return $sale;
    }

    public function destroy(Sales $sale)
    {
        $sale->delete();
        return response()->json(['message' => 'Sales dihapus']);
    }
}
