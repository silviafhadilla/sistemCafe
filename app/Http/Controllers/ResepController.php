<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Resep;
use App\Models\Bahan; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        $bahans = Bahan::all();
        $bahanMap = $bahans->pluck('harga', 'nama_bahan');

        $dataResepMenu = [];

        foreach ($menus as $menu) {
            $reseps = Resep::where('menu_id', $menu->id)->get();
            $totalHpp = 0;

            foreach ($reseps as $r) {
                $hargaSatuan = $bahanMap[$r->bahan] ?? 0;
                $totalHpp += ($r->takaran * $hargaSatuan);
            }

            $hargaJual = $menu->harga ?? $menu->harga_jual ?? 0;
            $margin = $hargaJual - $totalHpp;

            $menu->update([
                'hpp' => $totalHpp,
                'margin' => $margin,
                'resep' => $reseps->count() > 0 ? 'Tersedia' : 'Tidak Tersedia'
            ]);

            $dataResepMenu[] = [
                'menu' => $menu,
                'reseps' => $reseps,
                'totalHpp' => $totalHpp,
                'margin' => $margin,
            ];
        }

        return view('manajer.resep.index', compact('dataResepMenu', 'bahans', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
            'bahan'   => 'required|string',
            'takaran' => 'required|numeric',
            'satuan'  => 'required|string|max:50',
        ]);

        Resep::create([
            'menu_id' => $request->menu_id,
            'bahan'   => $request->bahan,
            'takaran' => $request->takaran,
            'satuan'  => $request->satuan,
        ]);

        return redirect()->route('manajer.resep.index')
                         ->with('success', 'Bahan resep berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $resep = Resep::findOrFail($id);
        $resep->delete();

        return redirect()->route('manajer.resep.index')
                         ->with('success', 'Bahan resep berhasil dihapus!');
    }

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

    // Hapus header baris pertama
    array_shift($data);

    DB::transaction(function () use ($data) {
        foreach ($data as $row) {
            if (count($row) >= 4) {
                // Bersihkan spasi tak kasat mata
                $kodeCsv   = trim(str_replace("\xEF\xBB\xBF", '', $row[0])); // Menghapus BOM Excel jika ada
                $namaBahan = trim($row[1]); 
                $takaran   = trim($row[2]); 
                $satuan    = trim($row[3]); 

                // Lewati jika baris terbaca sebagai header
                if (strtolower($kodeCsv) === 'kode_menu' || strtolower($kodeCsv) === 'kode') {
                    continue;
                }

                // Cari menu berdasarkan kolom kode yang sekarang sudah rapi di database
                $menu = Menu::where('kode', $kodeCsv)->first();

                if ($menu) {
                    Resep::updateOrCreate(
                        [
                            'menu_id' => $menu->id,
                            'bahan'   => $namaBahan,
                        ],
                        [
                            'takaran' => $takaran !== '' ? (float)$takaran : 0,
                            'satuan'  => $satuan,
                        ]
                    );
                }
            }
        }
    });

    return redirect()->route('manajer.resep.index')
                     ->with('success', 'Data resep berhasil diimpor dan dicocokkan dengan kode menu!');
}
}