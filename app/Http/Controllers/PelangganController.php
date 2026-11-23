<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pelanggans = User::where('role', 'pelanggan')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('forgot_password_requested')
            ->latest()
            ->get();

        return view('kasir.pelanggan_index', compact('pelanggans', 'search'));
    }

    public function resetPassword($id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $passwordBaru = Str::random(8);
        $pelanggan->password = Hash::make($passwordBaru);
        $pelanggan->temp_password = $passwordBaru;
        $pelanggan->must_change_password = true;
        $pelanggan->forgot_password_requested = false;
        $pelanggan->forgot_password_note = null;
        $pelanggan->save();

        return back()->with(
            'success',
            "Password baru untuk <b>{$pelanggan->name}</b>: <strong class='fs-5'>{$passwordBaru}</strong>. Berikan password ini ke pelanggan (wajib diganti saat login)."
        );
    }
}