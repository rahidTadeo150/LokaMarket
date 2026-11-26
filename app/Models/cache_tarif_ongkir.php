<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cache_tarif_ongkir extends Model
{
    protected $table = 'cache_tarif_ongkir';

    protected $fillable = [
        'lokasi_asal_id',
        'lokasi_tujuan_id',
        'kurir',
        'service',
        'deskripsi',
        'berat_gram',
        'biaya',
        'estimasi',
        'sumber',
        'dihitung_pada',
        'kedaluwarsa_pada',
    ];

    protected $casts = [
        'berat_gram' => 'integer',
        'biaya' => 'integer',
        'dihitung_pada' => 'datetime',
        'kedaluwarsa_pada' => 'datetime',
    ];
}
