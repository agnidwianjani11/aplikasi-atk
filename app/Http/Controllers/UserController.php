<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // GET /users (paginate + search)
   public function index(Request $request)
{
    $perPage = $request->get('per_page', 10);
    $search  = $request->get('search');

    $users = User::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
        })
        ->orderBy('id', 'desc')
        ->paginate($perPage);

    // FORMAT AGAR SESUAI DENGAN VUE MU
    return response()->json([
        'data'         => $users->items(),
        'current_page' => $users->currentPage(),
        'last_page'    => $users->lastPage(),
        'per_page'     => $users->perPage(),
        'total'        => $users->total(),
        'next_page_url' => $users->nextPageUrl(),
        'prev_page_url' => $users->previousPageUrl(),
    ]);
}


    // POST /users
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,user',
            'status'   => 'required|in:pending,active,inactive',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan',
            'user'    => $user
        ], 201);
    }

    // PUT /users/{id}
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,user',
            'status'   => 'required|in:pending,active,inactive',
        ]);

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->role   = $request->role;
        $user->status = $request->status;

        // if ganti password
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'message' => 'User berhasil diperbarui',
            'user'    => $user
        ]);
    }

    // DELETE /users/{id}
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $id) {
            return response()->json([
                'message' => 'Tidak dapat menghapus diri sendiri'
            ], 403);
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus']);
    }

    // PATCH /users/{id}/status
    public function setStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,active,inactive',
        ]);

        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return response()->json([
            'message' => 'Status user berhasil diperbarui',
            'user'    => $user
        ]);
    }
}
