<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model{
    use HasFactory;

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'kondisi',
        'satuan_tarif',
        'stok',
        'keterangan',
    ];
}