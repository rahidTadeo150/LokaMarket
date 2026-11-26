<?php

namespace App\Console\Commands;

use App\Models\pesanan;
use App\Models\pesanan_toko;
use App\Services\SaldoPenjualService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SelesaikanPesananOtomatis extends Command
{
    protected $signature = 'pesanan:selesaikan-otomatis';

    protected $description = 'Menyelesaikan pesanan 30 hari setelah paket diterima';

    public function handle(SaldoPenjualService $saldoService): int
    {
        $batasWaktu = now()->subDays(30);

        pesanan::where('status', 'diantar')
            ->whereNotNull('dikirim_at')
            ->where('dikirim_at', '<=', $batasWaktu)
            ->select('id')
            ->chunkById(100, function ($daftarPesanan) use ($saldoService) {
                foreach ($daftarPesanan as $item) {
                    try {
                        DB::transaction(function () use ($item, $saldoService) {
                            $pesanan = pesanan::whereKey($item->id)
                                ->lockForUpdate()
                                ->first();

                            if (! $pesanan) {
                                return;
                            }

                            if (
                                $pesanan->status !== 'diantar' ||
                                ! $pesanan->dikirim_at ||
                                $pesanan->dikirim_at->gt(now()->subMinutes(30))
                            ) {
                                return;
                            }

                            $pesanan->status = 'selesai';
                            $pesanan->save();

                            pesanan_toko::where('pesanan_id', $pesanan->id)
                                ->whereIn('status', ['diantar', 'dikirim'])
                                ->update([
                                    'status' => 'selesai',
                                    'updated_at' => now(),
                                ]);

                            $saldoService->lepaskanSaldoPesanan($pesanan);
                        }, 3);
                    } catch (\Throwable $e) {
                        Log::error('Gagal menyelesaikan pesanan otomatis.', [
                            'pesanan_id' => $item->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            });

        return self::SUCCESS;
    }
}
