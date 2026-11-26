<?php

namespace App\Services;

use App\Models\rajaongkir_lokasi;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class RajaOngkirPostalCodeService
{
    private function normalize(string $value): string
    {
        $value = mb_strtoupper(trim($value));

        $value = preg_replace('/\s+/', ' ', $value);

        return trim($value);
    }

    private function normalizeCity(string $value): string
    {
        $value = $this->normalize($value);

        $value = preg_replace(
            '/^(KABUPATEN ADMINISTRASI|KABUPATEN|KAB\.|KOTA ADMINISTRASI|KOTA)\s+/u',
            '',
            $value
        );

        return trim($value);
    }

    private function findSaved(
        int $kecamatanId,
        string $province,
        string $city,
        string $district
    ) {
        return rajaongkir_lokasi::where('kecamatan_id', $kecamatanId)
            ->get()
            ->filter(function ($item) use ($province, $city, $district) {

                return $this->normalize($item->province_name)
                        === $this->normalize($province)

                    && $this->normalizeCity($item->city_name)
                        === $this->normalizeCity($city)

                    && $this->normalize($item->district_name)
                        === $this->normalize($district);
            })
            ->sortBy('subdistrict_name')
            ->values();
    }

    public function getLocations(
        int $kecamatanId,
        string $province,
        string $city,
        string $district
    ): array {

        $province = trim($province);
        $city = trim($city);
        $district = trim($district);

        if (! $province || ! $city || ! $district) {
            throw new RuntimeException(
                'Data provinsi, kota, dan kecamatan harus lengkap.'
            );
        }

        $saved = $this->findSaved(
            $kecamatanId,
            $province,
            $city,
            $district
        );

        if ($saved->isNotEmpty()) {
            return [
                'source' => 'database',
                'data' => $saved,
            ];
        }

        $lockKey = 'rajaongkir_postal_lock_'.hash(
            'sha256',
            $this->normalize($province).'|'.
            $this->normalizeCity($city).'|'.
            $this->normalize($district)
        );

        $lock = Cache::lock($lockKey, 60);

        if (! $lock->get()) {

            for ($i = 0; $i < 10; $i++) {

                usleep(300000);

                $saved = $this->findSaved(
                    $kecamatanId,
                    $province,
                    $city,
                    $district
                );

                if ($saved->isNotEmpty()) {
                    return [
                        'source' => 'database',
                        'data' => $saved,
                    ];
                }
            }

            throw new RuntimeException(
                'Pencarian lokasi sedang diproses. Silakan coba kembali.'
            );
        }

        try {

            $saved = $this->findSaved(
                $kecamatanId,
                $province,
                $city,
                $district
            );

            if ($saved->isNotEmpty()) {
                return [
                    'source' => 'database',
                    'data' => $saved,
                ];
            }

            $destinations = $this->requestRajaOngkir($district);

            $filtered = [];

            foreach ($destinations as $item) {

                if (
                    ! isset(
                        $item['id'],
                        $item['province_name'],
                        $item['city_name'],
                        $item['district_name'],
                        $item['zip_code']
                    )
                ) {
                    continue;
                }

                $provinceMatch =
                    $this->normalize($item['province_name'])
                    === $this->normalize($province);

                $cityMatch =
                    $this->normalizeCity($item['city_name'])
                    === $this->normalizeCity($city);

                $districtMatch =
                    $this->normalize($item['district_name'])
                    === $this->normalize($district);

                $postalValid = preg_match(
                    '/^\d{5}$/',
                    (string) $item['zip_code']
                );

                if (
                    $provinceMatch &&
                    $cityMatch &&
                    $districtMatch &&
                    $postalValid
                ) {
                    $filtered[] = $item;
                }
            }

            Log::info('Hasil pencarian kelurahan RajaOngkir', [
                'kecamatan_id' => $kecamatanId,
                'province' => $province,
                'city' => $city,
                'district' => $district,
                'jumlah_hasil_api' => count($destinations),
                'jumlah_hasil_cocok' => count($filtered),
                'contoh_data_api' => array_slice($destinations, 0, 5),
            ]);

            if (empty($filtered)) {

                return [
                    'source' => 'rajaongkir',
                    'data' => [],
                ];
            }

            DB::transaction(function () use ($filtered, $kecamatanId) {

                foreach ($filtered as $item) {

                    rajaongkir_lokasi::updateOrCreate(
                        [
                            'provider_destination_id' => $item['id'],
                        ],
                        [
                            'kecamatan_id' => $kecamatanId,
                            'province_name' => $item['province_name'],
                            'city_name' => $item['city_name'],
                            'district_name' => $item['district_name'],
                            'subdistrict_name' => $item['subdistrict_name'] ?? null,
                            'postal_code' => $item['zip_code'],
                        ]
                    );
                }
            });

            $saved = $this->findSaved(
                $kecamatanId,
                $province,
                $city,
                $district
            );

            return [
                'source' => 'rajaongkir',
                'data' => $saved,
            ];

        } finally {

            $lock->release();

        }
    }

    private function requestRajaOngkir(string $district): array
    {
        $apiKey = config('services.rajaongkir.key');

        $baseUrl = config('services.rajaongkir.base_url');

        if (! $apiKey || ! $baseUrl) {
            throw new RuntimeException(
                'Konfigurasi API RajaOngkir belum tersedia.'
            );
        }

        $response = Http::acceptJson()
            ->withHeaders([
                'key' => $apiKey,
            ])
            ->timeout(20)
            ->get(
                rtrim($baseUrl, '/').'/destination/domestic-destination',
                [
                    'search' => $district,
                    'limit' => 100,
                    'offset' => 0,
                ]
            );

        if ($response->status() === 429) {
            throw new RuntimeException(
                'Limit API RajaOngkir telah tercapai.'
            );
        }

        if ($response->status() === 401) {
            throw new RuntimeException(
                'API Key RajaOngkir tidak valid.'
            );
        }

        if ($response->failed()) {

            Log::error('RajaOngkir postal API error', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            throw new RuntimeException(
                'Gagal mengambil data kode pos dari RajaOngkir.'
            );
        }

        $data = $response->json('data');

        return is_array($data) ? $data : [];
    }
}
