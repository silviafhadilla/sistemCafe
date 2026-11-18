<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    public function index()
    {
        return view('manajer.import.index');
    }

    public function importBahan(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt',
        ]);

        $file = $request->file('file_csv');
        $path = $file->getRealPath();

        $data = array_map('str_getcsv', file($path));
        $header = array_shift($data); 

        DB::transaction(function () use ($data, $header) {
            foreach ($data as $row) {
                if (count($row) >= count($header)) {
                    $rowData = array_combine($header, $row);

                    Bahan::updateOrCreate(
                        ['nama_bahan' => trim($rowData['nama_bahan'])],
                        [
                            'jumlah' => $rowData['jumlah'] ?? 0,
                            'satuan' => trim($rowData['satuan'] ?? ''),
                            'harga' => $rowData['harga'] ?? 0,
                            'batas_minimum' => 0, 
                        ]
                    );
                }
            }
        });

        return redirect()->back()->with('success', 'Data bahan dari CSV berhasil diimpor!');
    }
}