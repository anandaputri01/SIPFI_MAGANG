<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin SIPFI',
                'email' => 'admin@sipfi.com',
                'password' => bcrypt('password'),
            ]
        );

        $this->call([
            MasterPegawaiSeeder::class,
            MasterBarangSeeder::class,
        ]);

        $statuses = ['Menunggu', 'Diproses', 'Selesai'];

        for ($i = 1; $i <= 15; $i++) {
            $status = $statuses[array_rand($statuses)];

            \App\Models\Report::create([
                'nama_pemohon' => 'Anonim ' . $i,
                'nip' => '198' . rand(1000000000000, 9999999999999),
                'unit_kerja' => 'Subag Umum dan Kepegawaian',
                'tanggal_laporan' => now()->subDays(rand(1, 30)),
                'nama_barang' => ['Komputer', 'AC', 'Printer', 'Meja', 'Kursi Direktur'][array_rand(['Komputer', 'AC', 'Printer', 'Meja', 'Kursi Direktur'])],
                'jenis_perbaikan' => ['Mati Total', 'Tidak Dingin', 'Tinta Habis', 'Patah', 'Roda Rusak'][array_rand(['Mati Total', 'Tidak Dingin', 'Tinta Habis', 'Patah', 'Roda Rusak'])],
                'lokasi_ruang' => 'Ruang ' . rand(101, 305),
                'keterangan' => 'Tolong segera diperbaiki karena barang sangat penting.',
                'status' => $status,
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
