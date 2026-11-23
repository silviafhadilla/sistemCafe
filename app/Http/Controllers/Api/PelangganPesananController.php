<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganPesananController extends Controller
{
    private function normalizeBahan($nama): string
    {
        $s = mb_strtolower(trim((string) $nama));
        $s = preg_replace('/\s+/', ' ', $s);
        return str_replace('arabica', 'arabika', $s);
    }

    public function menus()
    {
        $menus = Menu::where('status', 'Aktif')->has('reseps')->with('reseps')->get();

        $bahanByKey = [];
        foreach (Bahan::all() as $b) {
            $bahanByKey[$this->normalizeBahan($b->nama_bahan)] = $b;
        }

        foreach ($menus as $menu) {
            $isHabis = false;
            foreach ($menu->reseps as $resep) {
                $bahan = $bahanByKey[$this->normalizeBahan($resep->bahan)] ?? null;
                if (!$bahan || $bahan->stok < $resep->takaran) {
                    $isHabis = true;
                    break;
                }
            }
            $menu->is_habis = $isHabis;
        }

        return response()->json([
            'status' => 'success',
            'data' => $menus,
        ]);
    }

    public function index(Request $request)
    {
        $pesanans = Pesanan::with('detailPesanans.menu')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $pesanans,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer|between:1,10',
            'metode_bayar' => 'required|in:Tunai,QRIS',
            'menu' => 'required|array',
        ]);

        $user = $request->user();

        // Aturan Butir 13: hanya boleh 1 pesanan berstatus 'Baru' pada satu waktu
        $pesananBaruAktif = Pesanan::where('user_id', $user->id)
            ->where('status', 'Baru')
            ->first();

        if ($pesananBaruAktif) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda masih memiliki pesanan berstatus Baru. Selesaikan atau batalkan pesanan tersebut sebelum membuat pesanan baru.',
                'pesanan_aktif' => $pesananBaruAktif,
            ], 422);
        }

        DB::beginTransaction();
        try {
            $bahanByKey = [];
            foreach (Bahan::all() as $b) {
                $bahanByKey[$this->normalizeBahan($b->nama_bahan)] = $b;
            }

            $subtotal = 0;
            $kebutuhanBahan = [];
            $menuPerBahan = [];
            $menuHabisDipilih = [];

            foreach ($request->menu as $menuId => $qty) {
                if ($qty <= 0) continue;

                $menu = Menu::with('reseps')->findOrFail($menuId);

                $isHabis = false;
                foreach ($menu->reseps as $resepItem) {
                    $bahan = $bahanByKey[$this->normalizeBahan($resepItem->bahan)] ?? null;
                    if (!$bahan || $bahan->stok < $resepItem->takaran) {
                        $isHabis = true;
                        break;
                    }
                }

                if ($isHabis) {
                    $menuHabisDipilih[] = $menu->nama_menu;
                    continue;
                }

                foreach ($menu->reseps as $resepItem) {
                    $namaBahan = trim($resepItem->bahan);
                    $kebutuhan = $resepItem->takaran * $qty;

                    $kebutuhanBahan[$namaBahan] = ($kebutuhanBahan[$namaBahan] ?? 0) + $kebutuhan;
                    $menuPerBahan[$namaBahan][] = $menu->nama_menu;
                }

                $subtotal += $menu->harga * $qty;
            }

            $stokErrors = [];
            foreach (array_unique($menuHabisDipilih) as $namaMenuHabis) {
                $stokErrors[] = "Menu '{$namaMenuHabis}' sedang Habis (bahan tidak cukup untuk 1 porsi).";
            }

            foreach ($kebutuhanBahan as $namaBahan => $totalKebutuhan) {
                $key = $this->normalizeBahan($namaBahan);
                $bahan = $bahanByKey[$key] ?? null;
                $daftarMenu = implode(', ', array_unique($menuPerBahan[$namaBahan] ?? []));

                if (!$bahan) {
                    $stokErrors[] = "Bahan '{$namaBahan}' tidak ditemukan (menu: {$daftarMenu}).";
                } elseif ($bahan->stok < $totalKebutuhan) {
                    $stokErrors[] = "Stok bahan '{$namaBahan}' tidak cukup (butuh {$totalKebutuhan}, tersedia {$bahan->stok}) untuk menu: {$daftarMenu}.";
                }
            }

            if (!empty($stokErrors)) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => implode(' ', $stokErrors),
                    'errors' => $stokErrors,
                ], 422);
            }

            if ($subtotal == 0) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Minimal pilih 1 menu yang tersedia untuk dipesan!',
                ], 422);
            }

            $serviceCharge = $subtotal * 0.05;
            $pajak = ($subtotal + $serviceCharge) * 0.10;
            $totalHarga = $subtotal + $serviceCharge + $pajak;

            $pesanan = Pesanan::create([
                'user_id' => $user->id,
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

                $menu = Menu::with('reseps')->findOrFail($menuId);

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $qty,
                    'harga_saat_pesan' => $menu->harga,
                ]);

                foreach ($menu->reseps as $resepItem) {
                    $kebutuhan = $resepItem->takaran * $qty;
                    $key = $this->normalizeBahan($resepItem->bahan);
                    $bahan = $bahanByKey[$key] ?? null;
                    if ($bahan) {
                        $bahan->stok -= $kebutuhan;
                        $bahan->save();
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pesanan berhasil dibuat.',
                'data' => $pesanan->load('detailPesanans.menu'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }
}