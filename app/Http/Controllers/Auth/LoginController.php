<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        $inputName = trim($request->name);
        $inputPassword = $request->password;

        // Tentukan role berdasarkan password yang dimasukkan
        $role = null;
        if ($inputPassword === 'manajer123') {
            $role = 'Manajer';
        } elseif ($inputPassword === 'kasir123') {
            $role = 'Kasir';
        }

        // Jika password bukan manajer123 atau kasir123, tolak
        if (!$role) {
            return back()->withErrors([
                'name' => 'Password salah! Gunakan manajer123 atau kasir123.',
            ])->withInput();
        }

        // Cek apakah user dengan nama ini sudah ada di database
        $user = User::where('name', $inputName)->first();

        if (!$user) {
            // Jika belum ada, otomatis daftarkan akun baru dengan nama tersebut & role sesuai password
            $user = User::create([
                'name' => $inputName,
                'password' => Hash::make($inputPassword),
                'role' => $role,
            ]);
        } else {
            // Jika user sudah ada, pastikan role-nya cocok dengan password yang diinput
            if ($user->role !== $role) {
                // Update role jika password-nya beda peruntukan
                $user->update([
                    'role' => $role,
                    'password' => Hash::make($inputPassword)
                ]);
            }
        }

        // Lakukan proses login
        Auth::login($user);

        // Arahkan ke dashboard masing-masing
        if ($user->role == 'Manajer') {
            return redirect()->route('dashboard.manajer');
        } else {
            return redirect()->route('dashboard.kasir');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}