<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
 public function index(Request $request)
{
    $perPage = $request->input('perPage', 10); // default 10
    $search  = $request->input('search', '');

    $query = Pelanggan::query()
        ->when($search, function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('kode', 'like', "%$search%");
        })
        ->orderBy('id', 'desc');

    $pelanggans = $query->paginate($perPage);

    return response()->json($pelanggans);
}


 public function generateKode()
     {

      $last = Pelanggan::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 3)) + 1 : 1;
      $kode = 'PEL' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

      return response()->json(['kode' => $kode]);
      }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:20',
            'city' => 'required|string|max:25',
            'province' => 'required|string|max:25',
            'phone' => 'required|string|max:25',
        ]);
        
      $last = Pelanggan::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 3)) + 1 : 1;
      $kode = 'PEL' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $pelanggan= Pelanggan::create([
            'kode' => $kode,
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'province' => $request->province,
            'phone' => $request->phone,
        ]);

        return response()->json($pelanggan, 201);
    }

    public function show(Pelanggan $pelanggan)
    {
        return $pelanggan;
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:20',
            'city' => 'required|string|max:25',
            'province' => 'required|string|max:25',
            'phone' => 'required|string|max:25',
        ]);

        $pelanggan->update($request->all());
        return $pelanggan;
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return response()->json(['message' => 'Pelanggan dihapus']);
    }
}
