<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Bahan;
use App\Models\StokMasuk;
use Illuminate\Support\Facades\DB;

class BahanController extends Controller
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

    // Hapus header
    array_shift($data);

    DB::transaction(function () use ($data) {
        foreach ($data as $row) {
            if (count($row) >= 5) {
                $kode      = trim($row[0]); // Kolom ke-1: kode
                $namaBahan = trim($row[1]); // Kolom ke-2: nama_bahan
                $stokAwal  = trim($row[2]); // Kolom ke-3: stok_awal
                $satuan    = strtolower(trim($row[3])); // Kolom ke-4: satuan
                $hargaAwal = trim($row[4]); // Kolom ke-5: harga_per_satuan (misal: harga per kg/liter)

                $stokFinal = $stokAwal !== '' ? (float)$stokAwal : 0;
                $hargaFinal = $hargaAwal !== '' ? (float)$hargaAwal : 0;
                $satuanFinal = $satuan;

                // Konversi otomatis jika satuan dari KG atau Liter
                if ($satuan === 'kg') {
                    $satuanFinal = 'g';
                    $stokFinal = $stokFinal * 1000; // Konversi stok kg ke gram
                    $hargaFinal = $hargaFinal / 1000; // Konversi harga dari per kg menjadi per gram
                } elseif ($satuan === 'liter' || $satuan === 'l') {
                    $satuanFinal = 'ml';
                    $stokFinal = $stokFinal * 1000; // Konversi stok liter ke ml
                    $hargaFinal = $hargaFinal / 1000; // Konversi harga dari per liter menjadi per ml
                }

                if (!empty($kode)) {
                    Bahan::updateOrCreate(
                        ['kode_bahan' => $kode],
                        [
                            'nama_bahan'    => $namaBahan,
                            'stok'          => $stokFinal,
                            'satuan'        => $satuanFinal,
                            'harga'         => $hargaFinal, // Harga sudah otomatis jadi per gram/ml
                            'batas_minimum' => 0,
                        ]
                    );
                }
            }
        }
    });

    return redirect()->back()->with('success', 'Data bahan, konversi satuan, dan harga otomatis berhasil diimpor!');
}
    public function index()
    {
        $bahans = Bahan::all();
        return view('manajer.bahan.index', compact('bahans'));
    }

    public function sinkronisasiHargaBahan()
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => env('KAFE_API_KEY'),
            ])->timeout(5)->get(env('KAFE_API_URL') . '/harga-bahan');

            if ($response->successful()) {
                $result = $response->json();

                $dataBahannya = $result['data'] ?? [];
                $tanggalUpdate = $result['diperbarui'] ?? null;

                foreach ($dataBahannya as $item) {
                    Bahan::updateOrCreate(
                        ['kode_bahan' => $item['kode']],
                        [
                            'nama_bahan' => $item['nama'],
                            'satuan' => $item['satuan_dasar'],
                            'harga' => $item['harga_per_satuan'],
                            'diperbarui' => $tanggalUpdate,      
                        ]
                    );
                }

                return redirect()->back()->with('success', 'Harga dan tanggal bahan berhasil disinkronkan!');
            }

            return redirect()->back()->with('error', 'Gagal menyinkronkan data dari supplier.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('warning', 'Layanan supplier tidak tersedia. Menggunakan data lokal.');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric',
            'satuan' => 'required|string|max:50',
        ]);

        Bahan::create($request->all());

        return redirect()->route('manajer.bahan')->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        $bahan->delete();

        return redirect()->route('manajer.bahan')->with('success', 'Bahan baku berhasil dihapus!');
    }

    private function fallbackHargaBahan($message)
    {
        return redirect()->back()->with('warning', $message);
    }

    public function indexStokMasuk()
    {
        $bahans = Bahan::all();
        $stokMasuks = StokMasuk::with('bahan')->latest()->get(); 

        return view('manajer.bahan.stok-masuk', compact('bahans', 'stokMasuks'));
    }

    public function storeStokMasuk(Request $request)
    {
        $request->validate([
            'bahan_id' => 'required|exists:bahans,id',
            'jumlah' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            StokMasuk::create([
                'bahan_id' => $request->bahan_id,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
            ]);

            $bahan = Bahan::findOrFail($request->bahan_id);
            $bahan->stok += $request->jumlah;
            $bahan->save();
        });

        return redirect()->route('manajer.stok-masuk.index')
                 ->with('success', 'Stok masuk berhasil dicatat dan stok bahan bertambah!');
    }

public function editBahan($id)
{
    $bahan = Bahan::findOrFail($id);
    return view('manajer.bahan.edit', compact('bahan'));
}
public function updateBahan(Request $request, $id)
{
    $request->validate([
        'nama_bahan' => 'required|string|max:255',
        'stok' => 'required|numeric',
        'satuan' => 'required|string|max:50',
        'batas_minimum' => 'required|numeric',
        'harga' => 'required|numeric',
    ]);

    $bahan = Bahan::findOrFail($id);
    $bahan->update([
        'nama_bahan' => $request->nama_bahan,
        'stok' => $request->stok,
        'satuan' => $request->satuan,
        'batas_minimum' => $request->batas_minimum,
        'harga' => $request->harga,
    ]);

    return redirect()->route('manajer.bahan')->with('success', 'Data bahan berhasil diperbarui!');
}

}