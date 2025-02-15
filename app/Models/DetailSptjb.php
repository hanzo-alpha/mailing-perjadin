<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSptjb extends Model
{
    public $timestamps = false;

    protected $table = 'detail_sptjb';

    protected $fillable = [
        'sptjb_id',
        'kode_akun',
        'penerima',
        'uraian',
        'jumlah',
        'ppn',
        'pph',
        'total',
        'perjadin_id',
    ];

    public function sptjb(): BelongsTo
    {
        return $this->belongsTo(Sptjb::class);
    }

    public function perjadin(): BelongsTo
    {
        return $this->belongsTo(Perjadin::class);
    }
}
