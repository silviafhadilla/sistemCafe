<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\DetailPesanan;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $penjualanMenu = DetailPesanan::with('menu')
            ->whereHas('pesanan', function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                      ->whereIn('status', ['Baru', 'Diproses', 'Selesai']); 
            })
            ->select('menu_id', \DB::raw('SUM(jumlah) as total_terjual'), \DB::raw('SUM(jumlah * harga_saat_pesan) as total_pendapatan'))
            ->groupBy('menu_id')
            ->get();

        $bahanMenipis = Bahan::whereColumn('stok', '<=', 'batas_minimum')->get();

        $menus = Menu::with('reseps')->get();
        $marginMenus = $menus->map(function($menu) {
            $hpp = 0;
            foreach ($menu->reseps as $resep) {
                $bahan = Bahan::where('nama_bahan', $resep->bahan ?? $resep->nama_bahan)->first();
                
                $hargaSatuanBahan = 0;
                if ($bahan) {
                    $hargaSatuanBahan = $bahan->harga ?? $bahan->harga_satuan ?? 0;
                }
                
                $takaran = $resep->takaran ?? 0;
                $hpp += $takaran * $hargaSatuanBahan;
            }
            $margin = $menu->harga - $hpp;

            return [
                'nama_menu' => $menu->nama_menu,
                'harga_jual' => $menu->harga,
                'hpp' => $hpp,
                'margin' => $margin
            ];
        });

        return view('manajer.laporan_index', compact('penjualanMenu', 'bahanMenipis', 'marginMenus', 'startDate', 'endDate'));
    }
}