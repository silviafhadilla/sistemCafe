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
        $pesanans = Pesanan::with('detailPesanans.menu')->where('status', $status)->latest()->get();

        return view('kasir.pesanan_index', compact('pesanans', 'status'));
    }

    public function create()
    {
        $menus = Menu::where('status', 'Aktif')->has('reseps')->with('reseps')->get();

        $normalizeBahan = function ($nama) {
            $s = mb_strtolower(trim((string) $nama));
            $s = preg_replace('/\s+/', ' ', $s);
            return str_replace('arabica', 'arabika', $s);
        };

        $bahanByKey = [];
        foreach (Bahan::all() as $b) {
            $bahanByKey[$normalizeBahan($b->nama_bahan)] = $b;
        }

        foreach ($menus as $menu) {
            $isHabis = false;
            foreach ($menu->reseps as $resep) {
                $bahan = $bahanByKey[$normalizeBahan($resep->bahan)] ?? null;
                if (!$bahan || $bahan->stok < $resep->takaran) {
                    $isHabis = true;
                    break;
                }
            }
            $menu->is_habis = $isHabis;
        }

        return view('kasir.pesanan_create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer|between:1,10',
            'metode_bayar' => 'required|in:Tunai,QRIS',
            'menu' => 'required|array',
        ]);

        $normalizeBahan = function ($nama) {
            $s = mb_strtolower(trim((string) $nama));
            $s = preg_replace('/\s+/', ' ', $s);
            return str_replace('arabica', 'arabika', $s);
        };

        DB::beginTransaction();
        try {
            $bahans = Bahan::all();
            $bahanByKey = [];
            foreach ($bahans as $b) {
                $bahanByKey[$normalizeBahan($b->nama_bahan)] = $b;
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
                    $bahan = $bahanByKey[$normalizeBahan($resepItem->bahan)] ?? null;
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
                $key = $normalizeBahan($namaBahan);
                $bahan = $bahanByKey[$key] ?? null;
                $daftarMenu = implode(', ', array_unique($menuPerBahan[$namaBahan] ?? []));

                if (!$bahan) {
                    $stokErrors[] = "Bahan '{$namaBahan}' tidak ditemukan (menu: {$daftarMenu}).";
                } elseif ($bahan->stok < $totalKebutuhan) {
                    $stokErrors[] = "Stok bahan '{$namaBahan}' tidak cukup (butuh {$totalKebutuhan}, tersedia {$bahan->stok}) untuk menu: {$daftarMenu}.";
                }
            }

            if (!empty($stokErrors)) {
                DB::rollback();
                return back()->withErrors($stokErrors)->withInput();
            }

            if ($subtotal == 0) {
                DB::rollback();
                return back()->withErrors(['error' => 'Minimal pilih 1 menu yang tersedia untuk dipesan!'])->withInput();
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

                $menu = Menu::with('reseps')->findOrFail($menuId);

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $qty,
                    'harga_saat_pesan' => $menu->harga,
                ]);

                foreach ($menu->reseps as $resepItem) {
                    $kebutuhan = $resepItem->takaran * $qty;
                    $key = $normalizeBahan($resepItem->bahan);
                    $bahan = $bahanByKey[$key] ?? null;
                    if ($bahan) {
                        $bahan->stok -= $kebutuhan;
                        $bahan->save();
                    }
                }
            }

            DB::commit();
            return redirect()->route('kasir.pesanan.show', $pesanan->id)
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

    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanans.menu')->findOrFail($id);
        return view('kasir.pesanan_show', compact('pesanan'));
    }

    public function struk($id)
    {
        $pesanan = Pesanan::with('detailPesanans.menu')->findOrFail($id);
        return view('kasir.pesanan_struk', compact('pesanan'));
    }
}