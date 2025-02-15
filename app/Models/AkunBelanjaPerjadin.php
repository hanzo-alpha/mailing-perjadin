<?php

namespace App\Models;

use App\Enums\KategoriAkun;
use Illuminate\Database\Eloquent\Model;

class AkunBelanjaPerjadin extends Model
{
    protected $table = 'akun_belanja_perjadin';

    protected $fillable = [
        'kode_akun',
        'kategori',
        'deskripsi',
        'jumlah_pagu',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriAkun::class,
        ];
    }
}
