<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pesan_chat extends Model
{
    protected $table = 'pesan_chat';

    protected $fillable = [
        'chats_id',
        'sender_id',
        'isi_pesan',
        'jenis_pesan',
        'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
        ];
    }

    public function chats()
    {

        return $this->belongsTo(chats::class, 'chats_id');

    }

    public function pengirim()
    {

        return $this->belongsTo(User::class, 'sender_id');

    }
}
