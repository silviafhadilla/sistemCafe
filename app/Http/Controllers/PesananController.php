<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Bahan;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'Baru');
        $pesanans = Pesanan::where('status', $status)->latest()->get();

        return view('kasir.pesanan_index', compact('pesanans', 'status'));
    }

    public function create()
    {
        $menus = Menu::where('status', 'Aktif')->has('reseps')->get();
        return view('kasir.pesanan_create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer|between:1,10', 
            'metode_bayar' => 'required|in:Tunai,QRIS',  
            'menu' => 'required|array',                  
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;

            foreach ($request->menu as $menuId => $qty) {
                if ($qty <= 0) continue;

                $menu = Menu::with('reseps')->findOrFail($menuId);
                
                foreach ($menu->reseps as $resepItem) {
                    $kebutuhan = $resepItem->takaran * $qty;
                    $bahan = Bahan::where('nama_bahan', $resepItem->bahan)->first();

                    if (!$bahan || $bahan->stok < $kebutuhan) {
                        return back()->withErrors(['error' => "Stok bahan '{$resepItem->bahan}' tidak cukup untuk menu {$menu->nama_menu}!"]);
                    }
                }

                $subtotal += $menu->harga * $qty;
            }

            if ($subtotal == 0) {
                return back()->withErrors(['error' => 'Minimal pilih 1 menu untuk dipesan!']);
            }

            $serviceCharge = $subtotal * 0.05;
            $pajak = ($subtotal + $serviceCharge) * 0.10;
            $totalHarga = $subtotal + $serviceCharge + $pajak;

            $pesanan = Pesanan::create([
                'nomor_meja' => $request->nomor_meja,
                'metode_bayar' => $request->metode_bayar,
                'subtotal' => $subtotal,
                'service' => $serviceCharge,
                'pajak' => $pajak,
                'total' => $totalHarga,
                'status' => 'Baru', 
            ]);

            foreach ($request->menu as $menuId => $qty) {
                if ($qty <= 0) continue;

                // SUDAH DIUBAH MENJADI 'reseps' DI SINI:
                $menu = Menu::with('reseps')->findOrFail($menuId);

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $qty,
                    'harga_saat_pesan' => $menu->harga, 
                ]);

                foreach ($menu->reseps as $resepItem) {
                    $kebutuhan = $resepItem->takaran * $qty;
                    $bahan = Bahan::where('nama_bahan', $resepItem->bahan)->first();
                    if ($bahan) {
                        $bahan->stok -= $kebutuhan;
                        $bahan->save();
                    }
                }
            }

            DB::commit();
            return redirect()->route('kasir.pesanan.index', ['status' => 'Baru'])
                             ->with('success', 'Pesanan berhasil dibuat dan stok dipotong otomatis!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status === 'Baru') {
            $pesanan->status = 'Diproses';
        } elseif ($pesanan->status === 'Diproses') {
            $pesanan->status = 'Selesai';
        }
        
        $pesanan->save();
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $pesanan = Pesanan::with('detailPesanans.menu.reseps')->findOrFail($id);

            if ($pesanan->status !== 'Baru') {
                return back()->withErrors(['error' => 'Pesanan yang sudah diproses tidak dapat dibatalkan!']);
            }

            foreach ($pesanan->detailPesanans as $detail) {
                foreach ($detail->menu->reseps as $resep) {
                    $pengembalian = $resep->takaran * $detail->jumlah;
                    $bahan = Bahan::where('nama_bahan', $resep->bahan)->first();
                    if ($bahan) {
                        $bahan->stok += $pengembalian;
                        $bahan->save();
                    }
                }
            }

            $pesanan->status = 'Dibatalkan';
            $pesanan->save();

            DB::commit();
            return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal membatalkan pesanan: ' . $e->getMessage()]);
        }
    }
}