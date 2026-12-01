<?php

namespace App\View\composers;

use App\Models\Keranjang;
use App\Models\pesan_chat;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerLayoutComposer
{
    public function compose(View $view): void
    {
        $cartCount = 0;
        $notifikasiCustomer = collect();
        $jumlahNotifikasiBelumDibaca = 0;
        $jumlahPesanBelumDibaca = 0;

        $user = Auth::user();

        if ($user) {

            $keranjang = Keranjang::where('user_id', $user->id)
                ->first();

            if ($keranjang) {
                $cartCount = $keranjang->detail()
                    ->sum('quantity');
            }

            $notifikasiCustomer = $user->notifications()
                ->latest()
                ->take(8)
                ->get();

            $jumlahNotifikasiBelumDibaca = $user->unreadNotifications()
                ->count();

            if ($user->role === 'customer') {
                $jumlahPesanBelumDibaca = pesan_chat::whereNull('dibaca_pada')
                    ->where('sender_id', '!=', $user->id)
                    ->whereHas('chats', function ($query) use ($user) {
                        $query->where('customer_id', $user->id);
                    })
                    ->count();
            }
        }

        $view->with([
            'cartCount' => $cartCount,
            'notifikasiCustomer' => $notifikasiCustomer,
            'jumlahNotifikasiBelumDibaca' => $jumlahNotifikasiBelumDibaca,
            'jumlahPesanBelumDibaca' => $jumlahPesanBelumDibaca,
        ]);
    }
}
