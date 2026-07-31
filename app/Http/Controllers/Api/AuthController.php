<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('mobile-app')->plainTextToken;

        $mahasiswa = $user->mahasiswa;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,
                'mahasiswa' => $mahasiswa ? [
                    'nama'     => $mahasiswa->nama,
                    'fakultas' => $mahasiswa->fakultas,
                    'prodi'    => $mahasiswa->prodi,
                    'nim'      => $mahasiswa->nim,
                ] : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }

    public function user(Request $request)
    {
        $user = $request->user();
        $mahasiswa = $user->mahasiswa;

        return response()->json([
            'user' => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,
                'mahasiswa' => $mahasiswa ? [
                    'nama'     => $mahasiswa->nama,
                    'fakultas' => $mahasiswa->fakultas,
                    'prodi'    => $mahasiswa->prodi,
                    'nim'      => $mahasiswa->nim,
                ] : null,
            ],
        ]);
    }
}
