<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // REGISTER
public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'user',
        'status' => 'pending'
    ]);

    return response()->json([
        'message' => 'Register berhasil, menunggu approval admin'
    ], 201);
}


    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        // **cek status**
        if ($user->status !== 'active') {
            return response()->json([
                'message' => $user->status === 'pending'
                    ? 'Akun belum diverifikasi oleh admin'
                    : 'Akun tidak aktif'
            ], 403);
        }

        // hapus token lama
        $user->tokens()->delete();

        // buat token baru
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'role'  => $user->role,
            'token' => $token,
        ]);
    }

    // LOGOUT tetap sama...
    public function logout(Request $request)
    {
       $request->user()->tokens()->delete();
       return response()->json(['message' => 'Logout berhasil']);
    }
}
