<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'nama_pemohon',
        'nip',
        'unit_kerja',
        'tanggal_laporan',
        'nama_barang',
        'jenis_perbaikan',
        'lokasi_ruang',
        'keterangan',
        'foto',
        'status',
        'tanggal_proses',
        'tanggal_selesai',
        'foto_after',
        'keterangan_status',
    ];
}
