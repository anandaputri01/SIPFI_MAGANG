<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_barang' => 'Meja', 'tipe_merk' => '-'],
            ['nama_barang' => 'Meja Podcast', 'tipe_merk' => '-'],
            ['nama_barang' => 'Meja Kerja', 'tipe_merk' => '-'],
            ['nama_barang' => 'Meja Komputer', 'tipe_merk' => '-'],
            ['nama_barang' => 'Kursi Putar', 'tipe_merk' => '-'],
            ['nama_barang' => 'Kursi Merah', 'tipe_merk' => 'Chitose'],
            ['nama_barang' => 'Speaker', 'tipe_merk' => 'Bare Tone'],
            ['nama_barang' => 'Speaker', 'tipe_merk' => 'Kevin'],
            ['nama_barang' => 'Mixer', 'tipe_merk' => 'Yamaha'],
            ['nama_barang' => 'Standmic meja', 'tipe_merk' => '-'],
            ['nama_barang' => 'Standmic berdiri', 'tipe_merk' => '-'],
            ['nama_barang' => 'Stand Reklame', 'tipe_merk' => '-'],
            ['nama_barang' => 'AC 2 PK', 'tipe_merk' => 'DAIKIN'],
            ['nama_barang' => 'AC 1 PK', 'tipe_merk' => 'TCL'],
            ['nama_barang' => 'PC AIO', 'tipe_merk' => 'HP i3'],
            ['nama_barang' => 'PC AIO', 'tipe_merk' => 'HP'],
            ['nama_barang' => 'Printer', 'tipe_merk' => 'EPSON L3110'],
            ['nama_barang' => 'Printer', 'tipe_merk' => 'Brother DCP-T700W'],
            ['nama_barang' => 'Printer', 'tipe_merk' => 'Epson L5190'],
            ['nama_barang' => 'Printer', 'tipe_merk' => 'Epson L5290'],
            ['nama_barang' => 'Headset', 'tipe_merk' => 'DBE DJ80'],
            ['nama_barang' => 'Backdrop', 'tipe_merk' => '-'],
            ['nama_barang' => 'Jam dinding', 'tipe_merk' => '-'],
            ['nama_barang' => 'Monitor', 'tipe_merk' => 'LG'],
            ['nama_barang' => 'Filling Kabinet', 'tipe_merk' => '-'],
            ['nama_barang' => 'UPS', 'tipe_merk' => 'Vertiv'],
            ['nama_barang' => 'UPS', 'tipe_merk' => 'ICA'],
            ['nama_barang' => 'PC & Monitor', 'tipe_merk' => 'Dell i5'],
            ['nama_barang' => 'PC', 'tipe_merk' => 'Rakitan'],
            ['nama_barang' => 'Dispenser', 'tipe_merk' => 'SANKEN'],
            ['nama_barang' => 'White Board', 'tipe_merk' => '-'],
        ];

        foreach ($data as $item) {
            \App\Models\MasterBarang::updateOrCreate(
                ['nama_barang' => $item['nama_barang'], 'tipe_merk' => $item['tipe_merk']],
                $item
            );
        }
    }
}
