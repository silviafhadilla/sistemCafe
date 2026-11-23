<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'phone.unique'       => 'Nomor HP sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'                 => $validated['name'],
            'phone'                => $validated['phone'],
            'password'             => $validated['password'],
            'role'                 => 'pelanggan',
            'must_change_password' => false,
        ]);

        $token = $user->createToken('pelanggan-token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Pendaftaran berhasil.',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }
    public function login(Request $request)
    {
        $validated = $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'pelanggan')
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Nomor HP atau password salah.',
            ], 401);
        }

        $token = $user->createToken('pelanggan-token')->plainTextToken;

        return response()->json([
            'status'               => 'success',
            'message'              => 'Login berhasil.',
            'token'                => $token,
            'must_change_password' => (bool) $user->must_change_password,
            'user'                 => $user,
        ]);
    }

    public function lupaPassword(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::where('phone', $request->phone)
            ->where('role', 'pelanggan')
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Nomor HP tidak terdaftar sebagai pelanggan.',
            ], 404);
        }

        $user->update([
            'forgot_password_requested' => true,
            'forgot_password_note' => $request->catatan ?: 'Pelanggan mengajukan reset password',
        ]);

        return response()->json([
            'message' => 'Permintaan lupa password berhasil dikirim ke kasir.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil.',
        ]);
    }
}