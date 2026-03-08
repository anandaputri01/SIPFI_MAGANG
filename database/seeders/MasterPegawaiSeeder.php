<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\MasterPegawai::updateOrCreate(['nip' => '198501012010121001'], [
            'nama' => 'Ahmad Subarjo, ST',
            'unit_kerja' => 'Subag Umum dan Kepegawaian',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '199205152015032002'], [
            'nama' => 'Siti Aminah, SE',
            'unit_kerja' => 'Bagian Keuangan',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '197603082006042016'], [
            'nama' => 'Tantri Swasining, SP, M.Eng',
            'unit_kerja' => 'Ka Subag Umum dan Kepegawaian',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '198106202008011005'], [
            'nama' => 'Bambang Hermanto, SH',
            'unit_kerja' => 'Sekretariat',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '198804122011012010'], [
            'nama' => 'Dewi Sartika, S.Sos',
            'unit_kerja' => 'Subag Umum dan Kepegawaian',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '197909252006041003'], [
            'nama' => 'Hendra Kurniawan, ST, MT',
            'unit_kerja' => 'Bidang Bina Marga',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '199502282020122015'], [
            'nama' => 'Putri Indah Sari, A.Md',
            'unit_kerja' => 'Subag Prolap',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '198311102009031002'], [
            'nama' => 'Agus Setiawan, S.Kom',
            'unit_kerja' => 'Seksi Data dan Informasi',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '191005152014022008'], [
            'nama' => 'Rina Widiyawati, SE',
            'unit_kerja' => 'Bidang Cipta Karya',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '197508022005011001'], [
            'nama' => 'Ir. Mulyono, M.Si',
            'unit_kerja' => 'Bidang Tata Ruang',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '199012302015031005'], [
            'nama' => 'Dedi Wijaya, ST',
            'unit_kerja' => 'Bidang Sumber Daya Air',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '198707142010122003'], [
            'nama' => 'Lestari Handayani, S.Ak',
            'unit_kerja' => 'Bagian Keuangan',
        ]);

        \App\Models\MasterPegawai::updateOrCreate(['nip' => '199301202019031004'], [
            'nama' => 'Fajar Ramadhan, S.T.',
            'unit_kerja' => 'Seksi Jembatan',
        ]);
    }
}
