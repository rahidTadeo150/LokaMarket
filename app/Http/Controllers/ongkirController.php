<?php

namespace App\Http\Controllers;

use App\Models\alamat_pengguna;
use App\Models\Kecamatan;
use App\Models\keranjang;
use App\Models\produk;
use App\Services\RajaOngkirPostalCodeService;
use App\Services\RajaOngkirShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ongkirController extends Controller
{
    public function pilihanKodePos(Request $request, RajaOngkirPostalCodeService $service)
    {
        try {
            $validated = $request->validate([
                'kecamatan_id' => [
                    'required',
                    'integer',
                    'exists:kecamatan,id',
                ],
                'province_name' => [
                    'required',
                    'string',
                    'max:100',
                ],
                'city_name' => [
                    'required',
                    'string',
                    'max:100',
                ],
                'district_name' => [
                    'required',
                    'string',
                    'max:100',
                ],
            ]);

            $kecamatan = Kecamatan::findOrFail(
                $validated['kecamatan_id']
            );

            $result = $service->getLocations(
                $kecamatan->id,
                $validated['province_name'],
                $validated['city_name'],
                $validated['district_name']
            );

            return response()->json([
                'success' => true,
                'source' => $result['source'],
                'data' => $result['data'],
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pencarian kode pos tidak valid.',
                'errors' => $e->errors(),
            ], 422);

        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (Throwable $e) {
            Log::error('Pencarian kode pos gagal', [
                'request' => $request->all(),
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mencari kode pos.',
            ], 500);
        }
    }

    public function hitungOngkir(
        Request $request,
        RajaOngkirShippingService $shippingService
    ) {
        try {

            $validated = $request->validate([
                'alamat_id' => [
                    'required',
                    'integer',
                    'exists:alamat_pengguna,id',
                ],
            ]);

            $alamat = alamat_pengguna::with('rajaongkirLokasi')
                ->where('id', $validated['alamat_id'])
                ->where('user_id', Auth::id())
                ->first();

            if (! $alamat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alamat pengiriman tidak ditemukan.',
                ], 404);
            }

            $destination = $alamat->rajaongkirLokasi;

            if (
                ! $destination ||
                ! $destination->provider_destination_id
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi tujuan belum terhubung dengan RajaOngkir.',
                ], 422);
            }

            $checkoutLangsung = session('checkout_langsung');

            $items = collect();

            if (
                is_array($checkoutLangsung) &&
                ! empty($checkoutLangsung['produk_id'])
            ) {

                $quantity = (int) ($checkoutLangsung['quantity'] ?? 0);

                if ($quantity < 1) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Jumlah produk tidak valid.',
                    ], 422);
                }

                $produk = produk::with([
                    'toko.lokasiRajaOngkir',
                ])
                    ->where('is_active', true)
                    ->find($checkoutLangsung['produk_id']);

                if (! $produk) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk checkout tidak ditemukan atau sudah tidak aktif.',
                    ], 404);
                }

                if ($produk->stok < $quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok produk tidak mencukupi.',
                    ], 422);
                }

                $items->push((object) [
                    'produk' => $produk,
                    'quantity' => $quantity,
                ]);

            } else {

                $keranjang = keranjang::with([
                    'detail.produk.toko.lokasiRajaOngkir',
                ])
                    ->where('user_id', Auth::id())
                    ->first();

                if (! $keranjang || $keranjang->detail->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data checkout tidak ditemukan. Silakan pilih produk kembali.',
                    ], 404);
                }

                $items = $keranjang->detail
                    ->filter(function ($detail) {
                        return $detail->produk !== null;
                    })
                    ->values();

                if ($items->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk dalam keranjang tidak ditemukan.',
                    ], 404);
                }
            }

            $stores = [];

            foreach ($items as $item) {
                $produk = $item->produk;
                $quantity = (int) $item->quantity;

                if (! $produk || $quantity < 1) {
                    continue;
                }

                if (! $produk->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk '.$produk->nama.' sudah tidak aktif.',
                    ], 422);
                }

                if ($produk->stok < $quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok produk '.$produk->nama.' tidak mencukupi.',
                    ], 422);
                }

                $toko = $produk->toko;

                if (! $toko) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Toko produk '.$produk->nama.' tidak ditemukan.',
                    ], 422);
                }

                $origin = $toko->lokasiRajaOngkir;

                if (
                    ! $origin ||
                    ! $origin->provider_destination_id
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Lokasi pengiriman toko '.$toko->nama_toko.' belum dikonfigurasi.',
                    ], 422);
                }

                $tokoId = $toko->id;

                if (! isset($stores[$tokoId])) {
                    $stores[$tokoId] = [
                        'toko_id' => $tokoId,
                        'nama_toko' => $toko->nama_toko,
                        'origin' => $origin,
                        'berat_gram' => 0,
                        'rates' => [],
                    ];
                }

                $beratSatuan = (int) $produk->berat;

                if ($beratSatuan <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Berat produk '.$produk->nama.' belum diatur dengan benar.',
                    ], 422);
                }

                $stores[$tokoId]['berat_gram'] +=
                    $beratSatuan * $quantity;
            }

            if (empty($stores)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada produk yang dapat dihitung ongkirnya.',
                ], 422);
            }

            $hasil = [];

            foreach ($stores as $store) {
                $calculation = $shippingService->calculateAll(
                    $store['origin'],
                    $destination,
                    (int) $store['berat_gram'],
                    'lowest'
                );

                $hasil[] = [
                    'toko_id' => $store['toko_id'],
                    'nama_toko' => $store['nama_toko'],
                    'berat_gram' => $store['berat_gram'],
                    'source' => $calculation['source'],
                    'stale' => $calculation['stale'],
                    'rates' => $calculation['rates'],
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Ongkos kirim berhasil dihitung.',
                'stores' => $hasil,
            ]);

        } catch (ValidationException $e) {

            throw $e;
        } catch (Throwable $e) {

            Log::error('Gagal menghitung ongkos kirim LokaMarket', [
                'user_id' => Auth::id(),
                'alamat_id' => $request->input('alamat_id'),
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung ongkos kirim. Silakan coba kembali.',
            ], 500);

        }

    }
}
