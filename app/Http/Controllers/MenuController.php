<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $menus = Menu::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%");
        })->latest()->get();

        return view('manajer.menu.index', compact('menus', 'search'));
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->route('manajer.menu')->with('success', 'Menu berhasil dihapus!');
    }
}

