<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Penting buat Hashing!
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // PASTIIN NAMA FUNGSINYA "register" (lowercase)
    public function register(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // Simpan User Baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Implementasi Hashing [cite: 9]
            'role' => $request->role ?? 'user', // Default user jika role kosong
        ]);

        return response()->json([
            'message' => 'User successfully registered',
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (!$token = auth()->guard('api')->attempt($credentials)) {
                return response()->json(['error' => 'Email atau Password salah'], 401);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Sistem JWT bermasalah: ' . $e->getMessage()], 500);
        }

        return response()->json([
            'success' => true,
            'token'   => $token
        ]);
    }
}