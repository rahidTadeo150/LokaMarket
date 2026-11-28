
<?php

use App\Models\chats;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{chatsId}', function (
    User $user,
    int $chatsId
) {
    $chats = chats::with('toko')
        ->find($chatsId);

    if (! $chats) {
        return false;
    }

    // Customer hanya boleh masuk ke chatnya sendiri.
    if ($user->role === 'customer' && $chats->customer_id === $user->id) {

        return true;

    }

    // Pemilik toko hanya boleh masuk ke chats tokonya sendiri.
    if ($user->role === 'pemilik_toko' && $chats->toko && $chats->toko->user_id === $user->id) {

        return true;

    }

    return false;

});
