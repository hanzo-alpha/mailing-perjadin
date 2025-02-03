<?php

namespace App\Models;

use App\Enums\KategoriBiaya;
use App\Enums\StatusPerjadin;
use App\Traits\HasWilayah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perjadin extends Model
{
    use HasWilayah;

    protected $table = 'perjadin';

    protected $fillable = [
        'uuid_perjadin',
        'no_kuitansi',
        'no_surat_tugas',
        'tgl_surat_tugas',
        'start_dinas',
        'end_dinas',
        'provinsi',
        'kabupaten',
        'tujuan_dinas',
        'pegawai_id',
        'tgl_pergi',
        'tgl_pulang',
        'biaya_transportasi',
        'biaya_tiket',
        'biaya_penginapan',
        'jumlah_hari',
        'kategori_biaya',
        'biaya_harian_perjadin_id',
        'jumlah',
        'total',
        'terbilang',
        'status_perjadin',
    ];

    protected $with = ['biayaHarianPerjadin', 'pegawai'];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function biayaHarianPerjadin(): BelongsTo
    {
        return $this->belongsTo(BiayaHarianPerjadin::class);
    }

    protected function casts(): array
    {
        return [
            'start_dinas' => 'date',
            'end_dinas' => 'date',
            'tgl_surat_tugas' => 'date',
            'tgl_pergi' => 'date',
            'tgl_pulang' => 'date',
            'status_perjadin' => StatusPerjadin::class,
            'kategori_biaya' => KategoriBiaya::class,
        ];
    }
}
