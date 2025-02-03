<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nama_pegawai',
        'nip_pegawai',
        'nama_bank',
        'norek',
    ];
}
