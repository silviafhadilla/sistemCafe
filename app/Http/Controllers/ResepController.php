<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Resep;
use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public static function normalizeBahan(?string $nama): string
    {
        $s = mb_strtolower(trim((string) $nama));
        $s = preg_replace('/\s+/', ' ', $s);
        return match ($s) {
            'g', 'gr', 'gram' => 'g',
            'kg', 'kilogram' => 'kg',
            'ml', 'milliliter' => 'ml',
            'l', 'lt', 'liter' => 'l',
            'pcs', 'pc', 'buah' => 'pcs',
            default => $s,
        };
    }

    public static function hitungUlangSemuaMenu(): array
    {
        $menus = Menu::all();
        $bahans = Bahan::all();

        $hargaBahanByKey = [];
        foreach ($bahans as $bahan) {
            $hargaBahanByKey[self::normalizeBahan($bahan->nama_bahan)] = (float) ($bahan->harga ?? 0);
        }

        $dataResepMenu = [];

        foreach ($menus as $menu) {
            $reseps = Resep::where('menu_id', $menu->id)->get();
            $totalHpp = 0;

            foreach ($reseps as $r) {
                $key = self::normalizeBahan($r->bahan);
                $hargaSatuan = $hargaBahanByKey[$key] ?? 0;
                $totalHpp += ((float) $r->takaran * $hargaSatuan);
            }

            $hargaJual = (float) ($menu->harga ?? $menu->harga_jual ?? 0);
            $margin = $hargaJual - $totalHpp;

            $menu->update([
                'hpp' => $totalHpp,
                'margin' => $margin,
                'resep' => $reseps->count() > 0 ? 'Tersedia' : 'Tidak Tersedia',
            ]);

            $dataResepMenu[] = [
                'menu' => $menu,
                'reseps' => $reseps,
                'totalHpp' => $totalHpp,
                'margin' => $margin,
            ];
        }

        return $dataResepMenu;
    }

    public function index()
    {
        $menus = Menu::all();
        $bahans = Bahan::all();
        $dataResepMenu = self::hitungUlangSemuaMenu();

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

        self::hitungUlangSemuaMenu();

        return redirect()->route('manajer.resep.index')
                         ->with('success', 'Bahan resep berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $resep = Resep::findOrFail($id);
        $resep->delete();

        self::hitungUlangSemuaMenu();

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

        $data = array_map('str_getcsv', array_filter($lines, function ($line) {
            return !empty(trim($line));
        }));

        array_shift($data);

        $bahanValidByKey = [];
        foreach (Bahan::all() as $bahan) {
            $bahanValidByKey[self::normalizeBahan($bahan->nama_bahan)] = $bahan;
        }

        $diimpor = 0;
        $dilewati = 0;

        DB::transaction(function () use ($data, $bahanValidByKey, &$diimpor, &$dilewati) {
            foreach ($data as $row) {
                if (count($row) >= 4) {
                    $kodeCsv   = trim(str_replace("\xEF\xBB\xBF", '', $row[0]));
                    $namaBahan = trim($row[1]);
                    $takaran   = trim($row[2]);
                    $bahan    = self::normalizeBahan($row[3]);

                    if (
                        strtolower($kodeCsv) === 'kode_menu' ||
                        strtolower($kodeCsv) === 'kode' ||
                        $namaBahan === ''
                    ) {
                        continue;
                    }

                    $menu = Menu::where('kode', $kodeCsv)->first();
                    $bahanMatch = $bahanValidByKey[self::normalizeBahan($namaBahan)] ?? null;

                    if (!$menu || !$bahanMatch) {
                        $dilewati++;
                        continue;
                    }

                    Resep::updateOrCreate(
                        [
                            'menu_id' => $menu->id,
                            'bahan'   => $bahanMatch->nama_bahan,
                        ],
                        [
                            'takaran' => $takaran !== '' ? (float) $takaran : 0,
                            'satuan'  => $bahan,
                        ]
                    );

                    $diimpor++;
                }
            }
        });

        self::hitungUlangSemuaMenu();

        return redirect()->route('manajer.resep.index')
                         ->with('success', "Impor resep selesai: {$diimpor} data diproses, {$dilewati} baris dilewati (bahan tidak dikenal / kode tidak cocok).");
    }
}