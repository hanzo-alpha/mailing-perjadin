<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sptjb extends Model
{
    protected $table = 'sptjb';

    protected $fillable = [
        'nomor_sptjb',
        'kode_satker',
        'nama_satker',
        'tanggal_dipa',
        'nomor_dipa',
        'akun_belanja_perjadin_id',
    ];

    public function akunBelanjaPerjadin(): BelongsTo
    {
        return $this->belongsTo(AkunBelanjaPerjadin::class);
    }

    public function detail(): HasOne
    {
        return $this->hasOne(DetailSptjb::class);
    }

    public function detailSptjb(): BelongsToMany
    {
        return $this->belongsToMany(DetailSptjb::class, 'sptjb_detail_sptjb', 'sptjb_id', 'detail_sptjb_id');
    }

    protected function casts(): array
    {
        return [
            'tanggal_dipa' => 'date',
        ];
    }
}
