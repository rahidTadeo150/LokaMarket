<?php

namespace App\View\Composers;

use App\Models\Penarikan_saldo;
use App\Models\Pengajuan_toko;
use App\Models\return_produk;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $notifikasiAdmin = collect();
        $jumlahNotifikasiBelumDibaca = 0;

        $jumlahWithdraw = 0;
        $jumlahPengajuanToko = 0;
        $jumlahPengajuanReturn = 0;

        $user = Auth::user();

        if ($user) {

            $notifikasiAdmin = $user->notifications()->latest()->take(8)->get();

            $jumlahNotifikasiBelumDibaca = $user->unreadNotifications()->count();

            $jumlahWithdraw = Penarikan_saldo::where('status', 'pending')->count();

            $jumlahPengajuanToko = Pengajuan_toko::where('status', 'pending')->count();

            $jumlahPengajuanReturn = return_produk::where('status', 'pending')->count();
        }

        $view->with([
            'notifikasiAdmin' => $notifikasiAdmin,
            'jumlahNotifikasiBelumDibaca' => $jumlahNotifikasiBelumDibaca,

            'jumlahWithdraw' => $jumlahWithdraw,
            'jumlahPengajuanToko' => $jumlahPengajuanToko,
            'jumlahPengajuanReturn' => $jumlahPengajuanReturn,
        ]);
    }
}
