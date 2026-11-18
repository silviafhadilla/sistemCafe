<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;

class ImportDataAwal extends Command
{
    protected $signature = 'import:data-awal';
    protected $description = 'Mengimpor bahan.csv, menu.csv, dan resep.csv ke database';

    public function handle()
    {
        $this->info('=== Memulai Proses Impor Data Awal Varian C Kafe ===');

        $basePath = base_path('database/data/Varian_C_Kafe');

        $bahanFile = $basePath . '/bahan.csv';
        if (file_exists($bahanFile)) {
            $data = array_map('str_getcsv', file($bahanFile));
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
            $this->info('Data bahan.csv berhasil diimpor!');
        }

        $menuFile = $basePath . '/menu.csv';
        if (file_exists($menuFile)) {
            $data = array_map('str_getcsv', file($menuFile));
            $header = array_shift($data);

            DB::transaction(function () use ($data, $header) {
                foreach ($data as $row) {
                    if (count($row) >= count($header)) {
                        $rowData = array_combine($header, $row);
                        Menu::updateOrCreate(
                            ['nama_menu' => trim($rowData['nama_menu'] ?? $rowData['nama'] ?? '')],
                            [
                                'harga' => $rowData['harga'] ?? 0,
                                'kategori' => trim($rowData['kategori'] ?? 'Umum'),
                                'is_active' => 1,
                            ]
                        );
                    }
                }
            });
            $this->info('Data menu.csv berhasil diimpor!');
        }

        $resepFile = $basePath . '/resep.csv';
        if (file_exists($resepFile)) {
            $data = array_map('str_getcsv', file($resepFile));
            $header = array_shift($data);
            $semuaBahan = Bahan::all();

            DB::transaction(function () use ($data, $header, $semuaBahan) {
                foreach ($data as $row) {
                    if (count($row) >= count($header)) {
                        $rowData = array_combine($header, $row);
                        
                        $namaMenu = trim($rowData['nama_menu'] ?? $rowData['menu'] ?? '');
                        $namaBahanMentah = trim($rowData['nama_bahan'] ?? $rowData['bahan'] ?? '');
                        $jumlahKebutuhan = $rowData['jumlah'] ?? $rowData['jumlah_kebutuhan'] ?? 0;

                        $menu = Menu::where('nama_menu', $namaMenu)->first();

                        if ($menu && $namaBahanMentah) {
                            $bahanTerkait = $semuaBahan->first(function ($b) use ($namaBahanMentah) {
                                return strtolower(trim($b->nama_bahan)) === strtolower(trim($namaBahanMentah));
                            });

                            if (!$bahanTerkait) {
                                $highestSimilarity = 0;
                                foreach ($semuaBahan as $b) {
                                    similar_text(strtolower($b->nama_bahan), strtolower($namaBahanMentah), $percent);
                                    if ($percent > $highestSimilarity && $percent >= 75) {
                                        $highestSimilarity = $percent;
                                        $bahanTerkait = $b;
                                    }
                                }
                            }

                            if ($bahanTerkait) {
                                Resep::updateOrCreate(
                                    [
                                        'menu_id' => $menu->id,
                                        'bahan_id' => $bahanTerkait->id,
                                    ],
                                    [
                                        'jumlah_kebutuhan' => $jumlahKebutuhan,
                                    ]
                                );
                            }
                        }
                    }
                }
            });
            $this->info('✔ Data resep.csv berhasil diimpor dengan pencocokan cerdas!');
        }

        $this->info('=== Semua Proses Impor Selesai! ===');
    }
}