<?php

namespace App\Http\Controllers;

use App\Models\Penarikan_saldo;
use App\Models\Rekening_penjual;
use App\Models\saldo_penjual;
use App\Models\transaksi_saldo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaldoController extends Controller
{
    public function saldoSayaPage(Request $request)
    {

        $toko = Auth::user()->toko;

        abort_if(! $toko, 403, 'Akun ini belum memiliki toko.');

        $saldo = saldo_penjual::firstOrCreate(['toko_id' => $toko->id], [
            'saldo_pending' => 0,
            'saldo_tersedia' => 0,
            'saldo_ditahan' => 0,
        ]
        );

        $rekening = Rekening_penjual::where('toko_id', $toko->id)->orderByDesc('is_default')->latest()->get();

        $transaksi = transaksi_saldo::where('saldo_penjual_id', $saldo->id)->latest()->paginate(10);

        return view('seller.saldo-saya', compact(
            'saldo',
            'rekening',
            'transaksi'
        ));

    }

    public function withdrawSayaPage()
    {
        $toko = Auth::user()->toko;

        if (! $toko) {
            abort(403, 'Kamu belum memiliki toko.');
        }

        $saldo = saldo_penjual::firstOrCreate(
            ['toko_id' => $toko->id]
        );

        $withdraw = Penarikan_saldo::with([
            'rekening',
            'admin',
        ])
            ->where('saldo_penjual_id', $saldo->id)
            ->latest()
            ->paginate(10);

        $totalMenunggu = Penarikan_saldo::where('saldo_penjual_id', $saldo->id)
            ->where('status', 'menunggu')
            ->count();

        $totalDisetujui = Penarikan_saldo::where('saldo_penjual_id', $saldo->id)
            ->where('status', 'disetujui')
            ->count();

        $totalBerhasil = Penarikan_saldo::where('saldo_penjual_id', $saldo->id)
            ->where('status', 'berhasil')
            ->count();

        $totalDitolak = Penarikan_saldo::where('saldo_penjual_id', $saldo->id)
            ->where('status', 'ditolak')
            ->count();

        return view('seller.withdraw-saya', compact(
            'withdraw',
            'totalMenunggu',
            'totalDisetujui',
            'totalBerhasil',
            'totalDitolak'
        ));
    }

    public function ajukanWithdraw(Request $request)
    {

        $request->validate([
            'rekening_penjual_id' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:10000'],
        ]);

        $toko = Auth::user()->toko;

        abort_if(! $toko, 403, 'Akun ini belum memiliki toko.');

        try {

            DB::transaction(function () use ($request, $toko) {

                $saldo = saldo_penjual::where('toko_id', $toko->id)->lockForUpdate()->firstOrFail();

                $rekening = Rekening_penjual::where('id', $request->rekening_penjual_id)->where('toko_id', $toko->id)->firstOrFail();

                $jumlah = (int) $request->jumlah;

                if ($jumlah < 10000) {

                    throw new \Exception('Minimum pencairan adalah Rp10.000.');
                }

                if ($jumlah > (int) $saldo->saldo_tersedia) {

                    throw new \Exception('Saldo tersedia tidak mencukupi.');
                }

                $saldo->decrement('saldo_tersedia', $jumlah);
                $saldo->increment('saldo_ditahan', $jumlah);

                do {

                    $nomorPenarikan = 'LOKA-WD-'.now()->format('YmdHis').strtoupper(Str::random(5));

                } while (

                    Penarikan_saldo::where('nomor_penarikan', $nomorPenarikan)->exists()

                );

                $penarikan = Penarikan_saldo::create([
                    'saldo_penjual_id' => $saldo->id,
                    'rekening_penjual_id' => $rekening->id,
                    'nomor_penarikan' => $nomorPenarikan,
                    'jumlah' => $jumlah,
                    'status' => 'menunggu',
                ]);

                transaksi_saldo::create([
                    'saldo_penjual_id' => $saldo->id,
                    'penarikan_saldo_id' => $penarikan->id,
                    'referensi' => $nomorPenarikan,
                    'jenis' => 'withdraw',
                    'status' => 'menunggu',
                    'jumlah' => $jumlah,
                    'komisi' => 0,
                    'keterangan' => 'Pengajuan pencairan saldo menunggu persetujuan admin.',
                ]);
            });

            return back()->with(
                'success',
                'Pengajuan pencairan saldo berhasil dikirim. Silakan tunggu persetujuan admin.'
            );

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
