<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        $role = null;
        if ($inputPassword === 'manajer123') {
            $role = 'Manajer';
        } elseif ($inputPassword === 'kasir123') {
            $role = 'Kasir';
        }

        if (!$role) {
            return back()->withErrors([
                'name' => 'Password salah! Gunakan manajer123 atau kasir123.',
            ])->withInput();
        }

        $user = \App\Models\User::where('name', $inputName)->first();

        if (!$user) {
            $user = \App\Models\User::create([
                'name' => $inputName,
                'password' => Hash::make($inputPassword),
                'role' => $role
            ]);
        } else {

            $user->update([
                'role' => $role,
                'password' => Hash::make($inputPassword)
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'Manajer') {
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