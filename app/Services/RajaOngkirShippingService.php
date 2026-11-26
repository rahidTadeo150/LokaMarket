<?php

namespace App\Services;

use App\Models\cache_tarif_ongkir;
use App\Models\rajaongkir_lokasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class RajaOngkirShippingService
{
    private array $couriers = [
        'jne',
        'sicepat',
        'jnt',
        'tiki',
        'pos',
        'anteraja',
        'ninja',
        'ide',
    ];

    public function calculateAll(
        rajaongkir_lokasi $origin,
        rajaongkir_lokasi $destination,
        int $weightGram,
        string $priceOption = 'lowest'
    ): array {

        if ($weightGram <= 0) {
            throw new RuntimeException('Berat paket tidak valid.');
        }

        if (! in_array($priceOption, ['lowest', 'highest'], true)) {
            throw new RuntimeException('Pilihan harga tidak valid.');
        }

        if (
            ! $origin->provider_destination_id ||
            ! $destination->provider_destination_id
        ) {
            throw new RuntimeException(
                'Mapping lokasi RajaOngkir belum tersedia.'
            );
        }

        $query = cache_tarif_ongkir::query()
            ->where('lokasi_asal_id', $origin->id)
            ->where('lokasi_tujuan_id', $destination->id)
            ->where('berat_gram', $weightGram)
            ->where('sumber', 'rajaongkir');

        $cached = (clone $query)
            ->where('kedaluwarsa_pada', '>', now())
            ->orderBy(
                'biaya',
                $priceOption === 'highest' ? 'desc' : 'asc'
            )
            ->get();

        if ($cached->isNotEmpty()) {
            return [
                'success' => true,
                'source' => 'database',
                'stale' => false,
                'rates' => $this->formatRates($cached),
            ];
        }

        try {

            $rates = $this->requestAllCouriers(
                $origin,
                $destination,
                $weightGram,
                $priceOption
            );

            if (empty($rates)) {
                throw new RuntimeException(
                    'Tidak ada layanan ekspedisi untuk rute ini.'
                );
            }

            $this->saveRates(
                $rates,
                $origin,
                $destination,
                $weightGram
            );

            $fresh = (clone $query)
                ->where('kedaluwarsa_pada', '>', now())
                ->orderBy(
                    'biaya',
                    $priceOption === 'highest' ? 'desc' : 'asc'
                )
                ->get();

            if ($fresh->isEmpty()) {
                throw new RuntimeException(
                    'Tarif berhasil diminta tetapi gagal disimpan.'
                );
            }

            return [
                'success' => true,
                'source' => 'rajaongkir',
                'stale' => false,
                'rates' => $this->formatRates($fresh),
            ];

        } catch (Throwable $e) {

            Log::warning('Perhitungan ongkir RajaOngkir gagal', [
                'origin' => $origin->provider_destination_id,
                'destination' => $destination->provider_destination_id,
                'origin_location_id' => $origin->id,
                'destination_location_id' => $destination->id,
                'weight' => $weightGram,
                'error' => $e->getMessage(),
            ]);

            $stale = (clone $query)
                ->orderBy(
                    'biaya',
                    $priceOption === 'highest' ? 'desc' : 'asc'
                )
                ->get();

            if ($stale->isNotEmpty()) {
                return [
                    'success' => true,
                    'source' => 'database',
                    'stale' => true,
                    'rates' => $this->formatRates($stale),
                ];
            }

            throw new RuntimeException(
                'Tarif ongkir belum tersedia. Silakan coba kembali.',
                0,
                $e
            );
        }
    }

    private function requestAllCouriers(
        rajaongkir_lokasi $origin,
        rajaongkir_lokasi $destination,
        int $weightGram,
        string $priceOption
    ): array {

        $apiKey = config('services.rajaongkir.key');

        $baseUrl = rtrim(
            config('services.rajaongkir.base_url', ''),
            '/'
        );

        if (! $apiKey) {
            throw new RuntimeException(
                'API Key RajaOngkir belum dikonfigurasi.'
            );
        }

        if (! $baseUrl) {
            throw new RuntimeException(
                'Base URL RajaOngkir belum dikonfigurasi.'
            );
        }

        $response = Http::asForm()
            ->acceptJson()
            ->withHeaders([
                'key' => $apiKey,
            ])
            ->timeout(20)
            ->retry(1, 300)
            ->post($baseUrl.'/calculate/domestic-cost', [
                'origin' => $origin->provider_destination_id,
                'destination' => $destination->provider_destination_id,
                'weight' => $weightGram,
                'courier' => implode(':', $this->couriers),
                'price' => $priceOption,
            ]);

        if (! $response->successful()) {
            Log::warning('Respons API RajaOngkir tidak berhasil', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException(
                'Gagal menghubungi RajaOngkir.'
            );
        }

        $result = $response->json();

        if (
            ! is_array($result) ||
            ! is_array($result['data'] ?? null)
        ) {
            throw new RuntimeException(
                data_get(
                    $result,
                    'meta.message',
                    'Data tarif tidak ditemukan.'
                )
            );
        }

        return $result['data'];
    }

    private function saveRates(
        array $rates,
        rajaongkir_lokasi $origin,
        rajaongkir_lokasi $destination,
        int $weightGram
    ): void {

        $expiresAt = now()->addHours(
            max(
                1,
                (int) config('services.rajaongkir.cache_hours', 12)
            )
        );

        DB::transaction(function () use (
            $rates,
            $origin,
            $destination,
            $weightGram,
            $expiresAt
        ) {

            foreach ($rates as $rate) {

                if (
                    ! is_array($rate) ||
                    empty($rate['code']) ||
                    empty($rate['service']) ||
                    ! isset($rate['cost'])
                ) {
                    continue;
                }

                $cost = $rate['cost'];

                if (is_array($cost)) {
                    $cost = $cost[0]['value'] ?? null;
                }

                if (! is_numeric($cost) || (int) $cost < 0) {
                    continue;
                }

                cache_tarif_ongkir::updateOrCreate(
                    [
                        'lokasi_asal_id' => $origin->id,
                        'lokasi_tujuan_id' => $destination->id,
                        'kurir' => strtolower($rate['code']),
                        'service' => $rate['service'],
                        'berat_gram' => $weightGram,
                    ],
                    [
                        'deskripsi' => $rate['description'] ?? null,
                        'biaya' => (int) $cost,
                        'estimasi' => $rate['etd'] ?? null,
                        'sumber' => 'rajaongkir',
                        'dihitung_pada' => now(),
                        'kedaluwarsa_pada' => $expiresAt,
                    ]
                );
            }
        });
    }

    private function formatRates($rates): array
    {
        return $rates->map(function ($rate) {

            $kurir = strtolower($rate->kurir);
            $service = strtoupper($rate->service);

            $serviceText = strtoupper(
                $service.' '.($rate->deskripsi ?? '')
            );

            if (
                preg_match(
                    '/KARGO|CARGO|JTR|TRUCKING/',
                    $serviceText
                )
            ) {
                $kategori = 'kargo';
                $label = 'Kargo';

            } elseif (
                preg_match(
                    '/HEMAT|ECO|OKE|ECONOMY/',
                    $serviceText
                )
            ) {
                $kategori = 'hemat';
                $label = 'Hemat';

            } else {
                $kategori = 'reguler';
                $label = 'Reguler';
            }

            return [
                'id' => $rate->id,

                'courier' => $kurir,

                'courier_name' => strtoupper($kurir),

                'service' => $rate->service,

                'description' => $rate->deskripsi,

                'category' => $kategori,

                'label' => $label,

                'cost' => (int) $rate->biaya,

                'etd' => $rate->estimasi,

                'expires_at' => $rate->kedaluwarsa_pada
                    ? $rate->kedaluwarsa_pada->toISOString()
                    : null,
            ];

        })
            ->sortBy('cost')
            ->values()
            ->all();
    }
}
