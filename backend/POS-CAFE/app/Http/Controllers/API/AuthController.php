<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba untuk login
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401); // Unauthorized
        }

        // Jika berhasil, ambil data user
        $user = User::where('email', $request->email)->firstOrFail();

        // Buat token menggunakan Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // Kembalikan response yang berisi token DAN role
        return response()->json([
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role, // <-- Ini yang paling penting
            ]
        ]);
    }

    
}
