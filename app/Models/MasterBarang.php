<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterBarang extends Model
{
    protected $table = 'master_barang';

    protected $fillable = [
        'nama_barang',
        'tipe_merk',
    ];
}
