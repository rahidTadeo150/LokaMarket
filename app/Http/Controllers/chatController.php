<?php

namespace App\Http\Controllers;

use App\Events\PesanChatBaru;
use App\Models\chats;
use App\Models\pesan_chat;
use App\Models\toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class chatController extends Controller
{
    // =========================================
    // DAFTAR CHAT CUSTOMER
    // =========================================

    public function daftarCustomer()
    {
        $chats = chats::with([
            'toko',
            'pesanTerakhir.pengirim',
        ])
            ->where('customer_id', Auth::id())
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('user.chat-index', compact('chats'));
    }

    // =========================================
    // MULAI CHAT DENGAN TOKO
    // =========================================

    public function mulaiChat($tokoId)
    {
        $toko = toko::findOrFail($tokoId);

        if ($toko->user_id === Auth::id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghubungi toko milik sendiri.'
            );
        }

        $chats = chats::firstOrCreate(
            [
                'customer_id' => Auth::id(),
                'toko_id' => $toko->id,
            ]
        );

        return redirect()->route(
            'cust.chat.ruang',
            $chats->id
        );
    }

    // =========================================
    // RUANG CHAT CUSTOMER
    // =========================================

    public function ruangCustomer($chatsId)
    {
        $chats = chats::with([
            'toko.user',
            'pesan.pengirim',
        ])
            ->where('customer_id', Auth::id())
            ->findOrFail($chatsId);

        pesan_chat::where('chats_id', $chats->id)
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now(),
            ]);

        return view('chats.chat-space', compact('chats'));
    }

    // =========================================
    // DAFTAR CHAT SELLER
    // =========================================

    public function daftarSeller()
    {
        $toko = toko::where('user_id', Auth::id())
            ->firstOrFail();

        $chats = chats::with([
            'customer',
            'pesanTerakhir.pengirim',
        ])
            ->where('toko_id', $toko->id)
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('seller.chat-index', compact(
            'chats',
            'toko'
        ));
    }

    // =========================================
    // RUANG CHAT SELLER
    // =========================================

    public function ruangSeller($chatsId)
    {
        $toko = toko::where('user_id', Auth::id())
            ->firstOrFail();

        $chats = chats::with([
            'customer',
            'toko.user',
            'pesan.pengirim',
        ])
            ->where('toko_id', $toko->id)
            ->findOrFail($chatsId);

        pesan_chat::where('chats_id', $chats->id)
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now(),
            ]);

        return view('chats.chat-space', compact('chats'));
    }

    // =========================================
    // KIRIM PESAN
    // =========================================

    public function kirimPesan(Request $request, $chatsId)
    {
        $validated = $request->validate([
            'isi_pesan' => 'required|string|max:5000',
        ], [
            'isi_pesan.required' => 'Pesan tidak boleh kosong.',
            'isi_pesan.max' => 'Pesan maksimal 5000 karakter.',
        ]);

        $user = Auth::user();

        $chats = chats::with('toko')->findOrFail($chatsId);

        $aksesDiizinkan = false;

        if (
            $user->role === 'customer' &&
            $chats->customer_id == $user->id
        ) {
            $aksesDiizinkan = true;
        }

        if (
            $user->role === 'pemilik_toko' &&
            $chats->toko &&
            $chats->toko->user_id == $user->id
        ) {
            $aksesDiizinkan = true;
        }

        abort_unless($aksesDiizinkan, 403, 'Anda tidak memiliki akses ke percakapan ini.');

        $isiPesan = trim($validated['isi_pesan']);

        if ($isiPesan === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $pesan = DB::transaction(function () use ($chats, $user, $isiPesan) {
            $pesan = pesan_chat::create([
                'chats_id' => $chats->id,
                'sender_id' => $user->id,
                'isi_pesan' => $isiPesan,
            ]);

            $chats->update([
                'last_message_at' => now(),
            ]);

            return $pesan->load('pengirim');
        });

        broadcast(new PesanChatBaru($pesan))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim.',
            'pesan' => [
                'id' => $pesan->id,
                'sender_id' => $pesan->sender_id,
                'isi_pesan' => $pesan->isi_pesan,
                'created_at' => $pesan->created_at->format('H:i'),
                'pengirim' => $pesan->pengirim->username,
            ],
        ]);
    }
}
