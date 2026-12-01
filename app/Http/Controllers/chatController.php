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
    public function daftarCustomer()
    {
        $chats = chats::with([
            'toko',
            'pesanTerakhir.pengirim',
        ])
            ->where('customer_id', Auth::id())
            ->whereNull('dihapus_customer_pada')
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('user.chat-index', compact('chats'));
    }

    public function mulaiChat($tokoId)
    {
        $user = Auth::user();

        $toko = toko::findOrFail($tokoId);

        abort_if($toko->user_id == $user->id, 403, 'Anda tidak dapat menghubungi toko sendiri.');

        $chat = chats::firstOrCreate(
            [
                'customer_id' => $user->id,
                'toko_id' => $toko->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        DB::transaction(function () use ($chat, $user) {
            $chat = chats::whereKey($chat->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $chat->dihapus_customer_pada !== null &&
                $chat->dihapus_seller_pada !== null
            ) {
                return;
            }

            $chat->update([
                'dihapus_customer_pada' => null,
            ]);

            $sudahAdaPesan = pesan_chat::where('chats_id', $chat->id)->exists();

            if (! $sudahAdaPesan) {
                pesan_chat::create([
                    'chats_id' => $chat->id,
                    'sender_id' => $user->id,
                    'isi_pesan' => ($user->nama ?? $user->username ?? 'Customer').' memulai obrolan.',
                    'jenis_pesan' => 'system',
                ]);

                $chat->update([
                    'last_message_at' => now(),
                ]);
            }
        });

        return redirect()->route('cust.chat.ruang', $chat->id);
    }

    public function ruangCustomer($chatsId)
    {
        $chats = chats::with([
            'toko.user',
            'pesan.pengirim',
        ])
            ->where('customer_id', Auth::id())
            ->whereNull('dihapus_customer_pada')
            ->findOrFail($chatsId);

        pesan_chat::where('chats_id', $chats->id)
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now(),
            ]);

        return view('chats.chat-space', compact('chats'));
    }

    public function daftarSeller()
    {
        $toko = toko::where('user_id', Auth::id())
            ->firstOrFail();

        $chats = chats::with([
            'customer',
            'pesanTerakhir.pengirim',
        ])
            ->where('toko_id', $toko->id)
            ->whereNull('dihapus_seller_pada')
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('seller.chat-index', compact(
            'chats',
            'toko'
        ));
    }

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
            ->whereNull('dihapus_seller_pada')
            ->findOrFail($chatsId);

        pesan_chat::where('chats_id', $chats->id)
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now(),
            ]);

        return view('chats.chat-space', compact('chats'));
    }

    public function kirimPesan(Request $request, $chatsId)
    {
        $validated = $request->validate([
            'isi_pesan' => 'required|string|max:5000',
        ], [
            'isi_pesan.required' => 'Pesan tidak boleh kosong.',
            'isi_pesan.max' => 'Pesan maksimal 5000 karakter.',
        ]);

        $user = Auth::user();

        $isiPesan = trim($validated['isi_pesan']);

        if ($isiPesan === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $chats = chats::with('toko')
            ->findOrFail($chatsId);

        $aksesDiizinkan = false;

        if (
            $user->role === 'customer' &&
            $chats->customer_id == $user->id &&
            $chats->dihapus_customer_pada === null
        ) {
            $aksesDiizinkan = true;
        }

        if (
            $user->role === 'pemilik_toko' &&
            $chats->toko &&
            $chats->toko->user_id == $user->id &&
            $chats->dihapus_seller_pada === null
        ) {
            $aksesDiizinkan = true;
        }

        abort_unless(
            $aksesDiizinkan,
            403,
            'Anda tidak memiliki akses ke percakapan ini.'
        );

        $pesan = DB::transaction(function () use (
            $chats,
            $user,
            $isiPesan
        ) {
            $pesan = pesan_chat::create([
                'chats_id' => $chats->id,
                'sender_id' => $user->id,
                'isi_pesan' => $isiPesan,
            ]);

            $chats->update([
                'last_message_at' => now(),
                'dihapus_customer_pada' => null,
                'dihapus_seller_pada' => null,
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

    public function hapusChat($chatsId)
    {
        $user = Auth::user();

        $chats = chats::with('toko')->findOrFail($chatsId);

        if ($user->role === 'customer') {
            abort_unless($chats->customer_id == $user->id, 403);

            $kolomHapus = 'dihapus_customer_pada';
            $namaPenghapus = $user->nama ?? $user->username ?? 'Customer';
        } elseif ($user->role === 'pemilik_toko') {
            abort_unless(
                $chats->toko && $chats->toko->user_id == $user->id,
                403
            );

            $kolomHapus = 'dihapus_seller_pada';
            $namaPenghapus = $chats->toko->nama_toko ?? 'Seller';
        } else {
            abort(403);
        }

        DB::transaction(function () use ($chatsId, $kolomHapus, $namaPenghapus) {
            $chat = chats::with('toko')
                ->whereKey($chatsId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($chat->{$kolomHapus} !== null) {
                return;
            }

            pesan_chat::create([
                'chats_id' => $chat->id,
                'sender_id' => Auth::id(),
                'isi_pesan' => $namaPenghapus.' telah menghapus chat ini.',
                'jenis_pesan' => 'system',
            ]);

            $chat->update([
                $kolomHapus => now(),
                'last_message_at' => now(),
            ]);

            $chat->refresh();

            if (
                $chat->dihapus_customer_pada !== null &&
                $chat->dihapus_seller_pada !== null
            ) {
                pesan_chat::where('chats_id', $chat->id)->delete();

                $chat->delete();
            }
        });

        if ($user->role === 'customer') {
            return redirect()
                ->route('cust.chat.index')
                ->with('success', 'Chat berhasil dihapus.');
        }

        return redirect()
            ->route('seller.chat.index')
            ->with('success', 'Chat berhasil dihapus.');
    }
}
