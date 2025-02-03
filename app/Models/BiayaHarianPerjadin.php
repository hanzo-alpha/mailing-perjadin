<?php

namespace App\Models;

use App\Traits\HasWilayah;
use Illuminate\Database\Eloquent\Model;

class BiayaHarianPerjadin extends Model
{
    use HasWilayah;

    protected $table = 'biaya_harian_perjadin';

    protected $fillable = [
        'provinsi',
        'satuan',
        'luar_kota',
        'dalam_kota',
        'diklat',
        'deskripsi',
    ];
}
