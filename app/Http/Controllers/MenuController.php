<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{

    public function import(Request $request)
{
    $request->validate([
        'file_csv' => 'required|mimes:csv,txt',
    ]);

    $file = $request->file('file_csv');
    $path = $file->getRealPath();

    $content = file_get_contents($path);
    $lines = preg_split('/\r\n|\r|\n/', $content);
    
    $data = array_map('str_getcsv', array_filter($lines, function($line) {
        return !empty(trim($line));
    }));

    array_shift($data);

    DB::transaction(function () use ($data) {
        foreach ($data as $row) {
            if (count($row) >= 4) {
                $kode      = trim($row[0]); 
                $namaMenu  = trim($row[1]); 
                $kategori  = trim($row[2]); 
                $hargaJual = trim($row[3]); 

                if (!empty($namaMenu)) {
                    Menu::updateOrCreate(
                        ['nama_menu' => $namaMenu],
                        [
                            'kode'     => $kode, 
                            'harga'    => $hargaJual !== '' ? $hargaJual : 0,
                            'kategori' => $kategori,
                            'resep'    => 'Tersedia',
                            'status'   => 'Aktif',
                        ]
                    );
                }
            }
        }
    });

    return redirect()->back()->with('success', 'Data menu dan kode berhasil diimpor!');
}
    public function index(Request $request)
    {
        $search = $request->input('search');

        $menus = Menu::when($search, function ($query, $search) {
            return $query->where('nama_menu', 'like', "%{$search}%");
        })->latest()->get();

        return view('manajer.menu.index', compact('menus', 'search'));
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->route('manajer.menu')->with('success', 'Menu berhasil dihapus!');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'kategori' => 'required|in:Makanan,Minuman', // Tambahan validasi kategori
            'resep' => 'required|in:Tersedia,Tidak Tersedia',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori, // Simpan kategori
            'resep' => $request->resep,     
            'status' => $request->status,   
            'hpp' => 0,
            'margin' => $request->harga,
        ]);

        return redirect()->route('manajer.menu')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return response()->json($menu);
    }

    public function update(Request $request, $id)
{
    $menu = Menu::findOrFail($id);

    $request->validate([
        'nama_menu' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'kategori' => 'required|in:Makanan,Minuman',
        'resep' => 'required|in:Tersedia,Tidak Tersedia',
        'status' => 'required|in:Aktif,Nonaktif',
    ]);

    $menu->update([
        'nama_menu' => $request->nama_menu,
        'harga' => $request->harga,
        'kategori' => $request->kategori, 
        'resep' => $request->resep,
        'status' => $request->status,
        'hpp' => $request->hpp ?? $menu->hpp,
        'margin' => $request->margin ?? $menu->margin,
    ]);

    return redirect()->route('manajer.menu')->with('success', 'Menu Berhasil Diperbarui');
}
}