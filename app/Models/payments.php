<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'pesanan_id',
        'metode',
        'status',
        'transaction_id',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function pesanan()
    {
        return $this->belongsTo(pesanan::class, 'pesanan_id');
    }
}
