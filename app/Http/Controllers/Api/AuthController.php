<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // ... isi kode tetap sama seperti sebelumnya ...
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'identifier' => 'required|string|unique:users',
            'role' => 'required|in:Mahasiswa,Dosen,Admin',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'identifier' => $request->identifier,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user' => $user
        ], 201);
    }

/**
     * Endpoint untuk mengambil vector wajah dosen
     */
    public function getUserVector($identifier)
    {
        try {
            // Cari user berdasarkan NIP/Identifier
            $user = User::where('identifier', $identifier)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User dengan identifier tersebut tidak ditemukan.'
                ], 404);
            }

            // Cek apakah kolom face_vector ada isinya
            if (!$user->face_vector) {
                return response()->json([
                    'success' => false,
                    'message' => 'User ditemukan, tetapi belum mendaftarkan biometrik wajah.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'face_vector' => $user->face_vector
            ], 200);

        } catch (Exception $e) {
            // Jika ada error internal, kirimkan pesan errornya ke console
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login via Biometrik (Tanpa Password)
     */
    public function loginBiometric(Request $request)
    {
        try {
            $user = User::where('identifier', $request->identifier)->first();

            if (!$user) {
                return response()->json(['message' => 'Akses ditolak.'], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;
            $isFirstLogin = Hash::check($user->identifier, $user->password);

            return response()->json([
                'message' => 'Login Berhasil',
                'access_token' => $token,
                'user' => $user,
                'is_first_login' => $isFirstLogin
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

   public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identifier' => 'required',
            'password' => 'required',
            'role' => 'required|in:Mahasiswa,Dosen,Admin'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Inisialisasi query dasar berdasarkan Role yang dipilih
        $query = User::where('role', $request->role);

        // Jika Dosen, berikan dispensasi pencarian menggunakan Nama atau Identifier
        if ($request->role === 'Dosen') {
            $query->where(function ($q) use ($request) {
                $q->where('identifier', $request->identifier)
                  ->orWhere('name', $request->identifier);
            });
        } else {
            // Jika Mahasiswa atau Admin, wajib saklek menggunakan Identifier (NIM/NIP)
            $query->where('identifier', $request->identifier);
        }

        $user = $query->first();

        if (!$user) {
            return response()->json([
                'message' => 'Username/NIP tidak terdaftar.'
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Kata sandi salah.'
            ], 401);
        }

        $isFirstLogin = Hash::check($user->identifier, $user->password);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login Berhasil',
            'access_token' => $token,
            'user' => $user,
            'is_first_login' => $isFirstLogin
        ]);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = $request->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Kata sandi lama salah'], 400);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui!'
        ], 200);
    }
}