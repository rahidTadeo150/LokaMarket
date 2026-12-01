<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class chats extends Model
{
    protected $table = 'chats';

    protected $fillable = [
        'customer_id',
        'toko_id',
        'last_message_at',
        'dihapus_customer_pada',
        'dihapus_seller_pada',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function customer()
    {

        return $this->belongsTo(User::class, 'customer_id');

    }

    public function toko()
    {

        return $this->belongsTo(toko::class, 'toko_id');

    }

    public function pesan()
    {

        return $this->hasMany(pesan_chat::class, 'chats_id');

    }

    public function pesanTerakhir()
    {

        return $this->hasOne(pesan_chat::class, 'chats_id')->latestOfMany();

    }
}
