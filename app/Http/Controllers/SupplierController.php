<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('perPage', 10); // default 10
    $search  = $request->input('search', '');

    $query = Supplier::query()
        ->when($search, function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('kode', 'like', "%$search%");
        })
        ->orderBy('id', 'desc');

    $suppliers = $query->paginate($perPage);

    return response()->json($suppliers);
}


        public function generateKode()
     {

      $last = Supplier::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 4)) + 1 : 1;
      $kode = 'SUPP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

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

      $last = Supplier::orderBy('id', 'desc')->first();
      $nextNumber = $last ? ((int)substr($last->kode, 4)) + 1 : 1;
      $kode = 'SUPP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $supplier= Supplier::create([
            'kode' => $kode,
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'province' => $request->province,
            'phone' => $request->phone,
        ]);

        return response()->json($supplier, 201);
    }

    public function show(Supplier $supplier)
    {
        return $supplier;
    }

    public function update(Request $request, Supplier $supplier)
    {
            $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:20',
            'city' => 'required|string|max:25',
            'province' => 'required|string|max:25',
            'phone' => 'required|string|max:25',
        ]);
        $supplier->update($request->all());
        return $supplier;
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->noContent();
    }
}
