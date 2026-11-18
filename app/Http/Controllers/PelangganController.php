<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pelanggans = User::where('role', 'pelanggan')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('kasir.pelanggan_index', compact('pelanggans', 'search'));
    }

    public function resetPassword($id)
    {
        $pelanggan = User::findOrFail($id);

        $passwordBaru = '12345678';
        $pelanggan->password = bcrypt($passwordBaru);
        $pelanggan->save();

        return back()->with('success', "Password akun <b>{$pelanggan->name}</b> berhasil direset menjadi: <code>{$passwordBaru}</code>");
    }
}