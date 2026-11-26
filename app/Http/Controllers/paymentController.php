<?php

namespace App\Http\Controllers;

use App\Models\alamat_pengguna;
use App\Models\cache_tarif_ongkir;
use App\Models\detail_pesanan;
use App\Models\keranjang;
use App\Models\payments;
use App\Models\pesanan;
use App\Models\pesanan_toko;
use App\Models\produk;
use App\Models\User;
use App\Notifications\notificationLokaMarket;
use App\Services\SaldoPenjualService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class paymentController extends Controller
{
    public function checkoutPayment(Request $request)
    {
        $validated = $request->validate([
            'alamat_id' => ['required', 'integer', 'min:1'],

            'catatan' => ['nullable', 'string', 'max:1000'],

            'payment_method' => [
                'required',
                'in:other_qris,ovo_va,bank_transfer',
            ],

            'bank_code' => [
                'required_if:payment_method,bank_transfer',
                'nullable',
                'in:bca_va,bni_va,bri_va,permata_va,seabank_va',
            ],

            'pengiriman' => [
                'required',
                'array',
                'min:1',
            ],

            'pengiriman.*' => [
                'required',
                'array',
            ],

            'pengiriman.*.tarif_id' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $alamat = alamat_pengguna::with([
            'provinsi',
            'kota',
            'kecamatan',
            'rajaongkirLokasi',
        ])
            ->where('id', $validated['alamat_id'])
            ->where('user_id', $user->id)
            ->first();

        if (! $alamat) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat pengiriman tidak ditemukan.',
            ], 422);
        }

        if (
            ! $alamat->rajaongkir_lokasi_id ||
            ! $alamat->rajaongkirLokasi
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi alamat pengiriman belum terhubung dengan data RajaOngkir.',
            ], 422);
        }

        $checkoutLangsung = session('checkout_langsung');

        $isCheckoutLangsung =
            ! empty($checkoutLangsung['produk_id']) &&
            isset($checkoutLangsung['quantity']) &&
            (int) $checkoutLangsung['quantity'] > 0;

        $keranjang = null;
        $detailsCheckout = collect();

        if ($isCheckoutLangsung) {
            $produkCheckoutInstan = produk::with([
                'kategori',
                'toko.lokasiRajaOngkir',
                'thumbnail',
            ])
                ->where('is_active', true)
                ->find($checkoutLangsung['produk_id']);

            if (! $produkCheckoutInstan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk checkout langsung tidak ditemukan atau sudah tidak aktif.',
                ], 422);
            }

            $quantityLangsung = (int) $checkoutLangsung['quantity'];

            if ($quantityLangsung > (int) $produkCheckoutInstan->stok) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok produk {$produkCheckoutInstan->nama} tidak mencukupi.",
                ], 422);
            }

            $detailsCheckout->push((object) [
                'produk' => $produkCheckoutInstan,
                'quantity' => $quantityLangsung,
            ]);
        } else {
            $keranjang = keranjang::with([
                'detail.produk.kategori',
                'detail.produk.toko.lokasiRajaOngkir',
                'detail.produk.thumbnail',
            ])
                ->where('user_id', $user->id)
                ->first();

            if (! $keranjang || $keranjang->detail->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang kamu masih kosong.',
                ], 422);
            }

            $detailsCheckout = $keranjang->detail;
        }

        $paymentMethod = $validated['payment_method'];
        $bankCode = $validated['bank_code'] ?? null;

        if ($paymentMethod === 'other_qris') {
            $enabledPayments = ['other_qris'];
        } elseif ($paymentMethod === 'ovo_va') {
            $enabledPayments = ['ovo'];
        } else {
            $enabledPayments = [$bankCode];
        }

        $subtotal = 0;
        $midtransItems = [];
        $itemsPesanan = [];

        foreach ($detailsCheckout as $detail) {
            $produkCheckout = $detail->produk;

            if (! $produkCheckout) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ada produk yang sudah tidak tersedia.',
                ], 422);
            }

            if (! $produkCheckout->toko_id || ! $produkCheckout->toko) {
                return response()->json([
                    'success' => false,
                    'message' => "Toko untuk produk {$produkCheckout->nama} tidak ditemukan.",
                ], 422);
            }

            $quantity = (int) $detail->quantity;
            $harga = (int) $produkCheckout->harga;

            if ($quantity < 1 || $harga < 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data produk atau jumlah produk tidak valid.',
                ], 422);
            }

            if ((int) $produkCheckout->stok < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok produk {$produkCheckout->nama} tidak mencukupi.",
                ], 422);
            }

            if ((int) $produkCheckout->berat < 1) {
                return response()->json([
                    'success' => false,
                    'message' => "Berat produk {$produkCheckout->nama} belum diatur.",
                ], 422);
            }

            if (! $produkCheckout->toko->rajaongkir_lokasi_id) {
                return response()->json([
                    'success' => false,
                    'message' => "Lokasi asal pengiriman toko {$produkCheckout->toko->nama_toko} belum dikonfigurasi.",
                ], 422);
            }

            $itemSubtotal = $harga * $quantity;

            $subtotal += $itemSubtotal;

            $midtransItems[] = [
                'id' => (string) $produkCheckout->id,
                'price' => $harga,
                'quantity' => $quantity,
                'name' => Str::limit($produkCheckout->nama, 50, ''),
            ];

            $itemsPesanan[] = [
                'toko_id' => (int) $produkCheckout->toko_id,
                'produk_id' => (int) $produkCheckout->id,
                'nama_produk' => $produkCheckout->nama,
                'nama_toko' => $produkCheckout->toko->nama_toko ?? '-',
                'foto_produk' => $produkCheckout->thumbnail?->foto,
                'quantity' => $quantity,
                'harga' => $harga,
                'subtotal' => $itemSubtotal,
                'berat_gram' => (int) $produkCheckout->berat,
                'lokasi_asal_id' => (int) $produkCheckout->toko->rajaongkir_lokasi_id,
            ];
        }

        if (empty($itemsPesanan)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada produk yang dapat diproses.',
            ], 422);
        }

        $kelompokToko = collect($itemsPesanan)->groupBy('toko_id');

        $pilihanPengiriman = $validated['pengiriman'];

        $idTokoCheckout = $kelompokToko->keys()
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        $idTokoPengiriman = collect(array_keys($pilihanPengiriman))
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        if ($idTokoCheckout !== $idTokoPengiriman) {
            return response()->json([
                'success' => false,
                'message' => 'Pilihan pengiriman tidak sesuai dengan produk checkout. Silakan hitung ulang ongkir.',
            ], 422);
        }

        $ringkasanOngkirToko = [];
        $ongkir = 0;

        foreach ($kelompokToko as $tokoId => $items) {
            $itemPertama = $items->first();

            $subtotalToko = $items->sum('subtotal');

            $beratTotal = $items->sum(function ($item) {
                return (int) $item['berat_gram'] *
                    (int) $item['quantity'];
            });

            $lokasiAsalId = (int) $itemPertama['lokasi_asal_id'];
            $lokasiTujuanId = (int) $alamat->rajaongkir_lokasi_id;

            $tarifId = (int) (
                $pilihanPengiriman[$tokoId]['tarif_id'] ?? 0
            );

            if ($tarifId < 1) {
                return response()->json([
                    'success' => false,
                    'message' => "Pilihan ongkir toko {$itemPertama['nama_toko']} tidak valid. Silakan pilih ulang layanan pengiriman.",
                ], 422);
            }

            $tarif = cache_tarif_ongkir::where('id', $tarifId)
                ->where('lokasi_asal_id', $lokasiAsalId)
                ->where('lokasi_tujuan_id', $lokasiTujuanId)
                ->where('berat_gram', $beratTotal)
                ->where('sumber', 'rajaongkir')
                ->where('kedaluwarsa_pada', '>', now())
                ->first();

            if (! $tarif) {
                Log::warning('Tarif ongkir checkout tidak ditemukan atau tidak valid.', [
                    'user_id' => $user->id,
                    'toko_id' => $tokoId,
                    'tarif_id' => $tarifId,
                    'lokasi_asal_id' => $lokasiAsalId,
                    'lokasi_tujuan_id' => $lokasiTujuanId,
                    'berat_gram' => $beratTotal,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => "Tarif pengiriman toko {$itemPertama['nama_toko']} sudah tidak valid atau kedaluwarsa. Silakan hitung ulang ongkir.",
                ], 422);
            }

            if ((int) $tarif->biaya < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Biaya pengiriman tidak valid.',
                ], 422);
            }

            $ongkirToko = (int) $tarif->biaya;

            $ringkasanOngkirToko[$tokoId] = [
                'toko_id' => (int) $tokoId,
                'nama_toko' => $itemPertama['nama_toko'],
                'subtotal' => $subtotalToko,
                'berat_gram' => $beratTotal,
                'ongkir' => $ongkirToko,
                'tarif_id' => (int) $tarif->id,
                'kurir' => $tarif->kurir,
                'service' => $tarif->service,
                'deskripsi' => $tarif->deskripsi,
                'estimasi' => $tarif->estimasi,
            ];

            $ongkir += $ongkirToko;
        }

        $totalPembayaran = $subtotal + $ongkir;

        if ($totalPembayaran < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Total pembayaran tidak valid.',
            ], 422);
        }

        foreach ($ringkasanOngkirToko as $ringkasan) {
            $namaPengiriman = trim(
                $ringkasan['kurir'].' '.$ringkasan['service']
            );

            $midtransItems[] = [
                'id' => 'ONGKIR-'.$ringkasan['toko_id'],
                'price' => (int) $ringkasan['ongkir'],
                'quantity' => 1,
                'name' => Str::limit(
                    'Ongkir '.$namaPengiriman.' - '.
                    $ringkasan['nama_toko'],
                    50,
                    ''
                ),
            ];
        }

        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        if (empty($serverKey) || empty($clientKey)) {
            Log::error('Konfigurasi Midtrans belum lengkap.');

            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi pembayaran belum lengkap.',
            ], 500);
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config(
            'services.midtrans.is_production',
            false
        );
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $pesanan = null;

        try {

            $pesanan = DB::transaction(function () use (
                $user,
                $alamat,
                $validated,
                $subtotal,
                $ongkir,
                $totalPembayaran,
                $itemsPesanan,
                $paymentMethod,
                $bankCode,
                $ringkasanOngkirToko
            ) {
                $pesanan = pesanan::create([
                    'user_id' => $user->id,
                    'nomor_pesanan' => 'LOKA-'.strtoupper(Str::random(12)),

                    'nama_penerima' => $alamat->nama_penerima,
                    'no_telepon' => $alamat->no_telepon,
                    'alamat_lengkap' => $alamat->alamat_lengkap,

                    'provinsi_id' => $alamat->provinsi_id,
                    'kota_id' => $alamat->kota_id,
                    'kecamatan_id' => $alamat->kecamatan_id,
                    'kode_pos' => $alamat->kode_pos,

                    'catatan' => $validated['catatan'] ?? null,

                    'subtotal' => $subtotal,
                    'ongkir' => $ongkir,
                    'total_pembayaran' => $totalPembayaran,

                    'payment_method' => $paymentMethod,
                    'status' => 'menunggu_pembayaran',
                ]);

                $kelompokToko = collect($itemsPesanan)->groupBy('toko_id');

                foreach ($kelompokToko as $tokoId => $items) {
                    $subtotalToko = $items->sum('subtotal');

                    $ringkasan = $ringkasanOngkirToko[$tokoId] ?? null;

                    if (! $ringkasan) {
                        throw new \RuntimeException(
                            "Ringkasan ongkir toko {$tokoId} tidak ditemukan."
                        );
                    }

                    $ongkirToko = (int) $ringkasan['ongkir'];

                    $komisiToko = round($subtotalToko * 0.03, 2);

                    $pesananToko = pesanan_toko::create([
                        'pesanan_id' => $pesanan->id,
                        'toko_id' => $tokoId,
                        'subtotal' => $subtotalToko,
                        'ongkir' => $ongkirToko,
                        'komisi' => $komisiToko,
                        'total_penjual' => $subtotalToko - $komisiToko,
                        'status' => 'menunggu_pembayaran',
                    ]);

                    foreach ($items as $item) {
                        detail_pesanan::create([
                            'pesanan_id' => $pesanan->id,
                            'pesanan_toko_id' => $pesananToko->id,
                            'produk_id' => $item['produk_id'],
                            'nama_produk' => $item['nama_produk'],
                            'nama_toko' => $item['nama_toko'],
                            'foto_produk' => $item['foto_produk'],
                            'quantity' => $item['quantity'],
                            'harga' => $item['harga'],
                            'subtotal' => $item['subtotal'],
                        ]);
                    }
                }

                payments::create([
                    'pesanan_id' => $pesanan->id,
                    'metode' => $bankCode ?? $paymentMethod,
                    'status' => 'pending',
                    'transaction_id' => null,
                    'jumlah' => $totalPembayaran,
                ]);

                return $pesanan;
            });

            $namaPenerima = $alamat->nama_penerima ?: $user->username;

            $transaction = [
                'transaction_details' => [
                    'order_id' => $pesanan->nomor_pesanan,
                    'gross_amount' => (int) $totalPembayaran,
                ],

                'callbacks' => [
                    'finish' => route('cust.checkout.status', [
                        'nomor_pesanan' => $pesanan->nomor_pesanan,
                    ]),
                ],

                'item_details' => $midtransItems,

                'customer_details' => [
                    'first_name' => Str::limit($namaPenerima, 50, ''),
                    'email' => $user->email,
                    'phone' => $alamat->no_telepon,

                    'shipping_address' => [
                        'first_name' => Str::limit($namaPenerima, 50, ''),
                        'phone' => $alamat->no_telepon,
                        'address' => $alamat->alamat_lengkap,
                        'city' => $alamat->kota?->nama ?? '-',
                        'postal_code' => $alamat->kode_pos,
                        'country_code' => 'IDN',
                    ],
                ],

                'enabled_payments' => $enabledPayments,

                'expiry' => [
                    'unit' => 'hour',
                    'duration' => 24,
                ],
            ];

            $snapToken = Snap::getSnapToken($transaction);

            $pesanan->snap_token = $snapToken;
            $pesanan->save();

            if ($isCheckoutLangsung) {
                session()->forget('checkout_langsung');
            } elseif ($keranjang) {
                DB::transaction(function () use ($user, $keranjang) {
                    $keranjangTerkunci = keranjang::whereKey($keranjang->id)
                        ->where('user_id', $user->id)
                        ->lockForUpdate()
                        ->first();

                    if ($keranjangTerkunci) {
                        $keranjangTerkunci->detail()->delete();
                    }
                });
            }

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat.',
                'snap_token' => $snapToken,
                'order_id' => $pesanan->nomor_pesanan,
                'status_url' => route('cust.checkout.status', [
                    'nomor_pesanan' => $pesanan->nomor_pesanan,
                ]),
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout Midtrans gagal.', [
                'user_id' => $user->id,
                'order_id' => $pesanan?->nomor_pesanan,
                'error' => $e->getMessage(),
            ]);

            if ($pesanan && empty($pesanan->snap_token)) {
                try {
                    DB::transaction(function () use ($pesanan) {
                        $pesananTerkunci = pesanan::whereKey($pesanan->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            $pesananTerkunci &&
                            $pesananTerkunci->status === 'menunggu_pembayaran' &&
                            empty($pesananTerkunci->snap_token)
                        ) {
                            detail_pesanan::where(
                                'pesanan_id',
                                $pesananTerkunci->id
                            )->delete();

                            pesanan_toko::where(
                                'pesanan_id',
                                $pesananTerkunci->id
                            )->delete();

                            payments::where(
                                'pesanan_id',
                                $pesananTerkunci->id
                            )->delete();

                            $pesananTerkunci->delete();
                        }
                    });
                } catch (\Throwable $cleanupError) {
                    Log::error('Gagal membersihkan pesanan checkout.', [
                        'order_id' => $pesanan->nomor_pesanan,
                        'error' => $cleanupError->getMessage(),
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran belum dapat diproses. Silakan coba kembali.',
            ], 500);
        }
    }

    public function handleNotification(
        Request $request,
        SaldoPenjualService $saldoService
    ) {
        $data = $request->all();

        if (
            empty($data['order_id']) ||
            empty($data['status_code']) ||
            ! isset($data['gross_amount']) ||
            empty($data['signature_key']) ||
            empty($data['transaction_status'])
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            Log::error('Midtrans Server Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi pembayaran tidak tersedia.',
            ], 500);
        }

        $signatureExpected = hash(
            'sha512',
            $data['order_id'].
            $data['status_code'].
            $data['gross_amount'].
            $serverKey
        );

        if (! hash_equals(
            $signatureExpected,
            (string) $data['signature_key']
        )) {
            Log::warning('Signature notifikasi Midtrans tidak valid.', [
                'order_id' => $data['order_id'],
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        try {
            DB::transaction(function () use ($data, $saldoService) {
                $pesanan = pesanan::where(
                    'nomor_pesanan',
                    $data['order_id']
                )
                    ->lockForUpdate()
                    ->first();

                if (! $pesanan) {
                    throw new \RuntimeException(
                        'Pesanan tidak ditemukan: '.$data['order_id']
                    );
                }

                $nominalMidtrans = (int) round(
                    (float) $data['gross_amount'] * 100
                );

                $nominalPesanan = (int) round(
                    (float) $pesanan->total_pembayaran * 100
                );

                if ($nominalMidtrans !== $nominalPesanan) {
                    throw new \RuntimeException(
                        'Nominal transaksi tidak sesuai dengan pesanan.'
                    );
                }

                $pembayaran = payments::where(
                    'pesanan_id',
                    $pesanan->id
                )
                    ->lockForUpdate()
                    ->first();

                if (! $pembayaran) {
                    throw new \RuntimeException(
                        'Data pembayaran tidak ditemukan untuk pesanan '.
                        $pesanan->id
                    );
                }

                $statusTransaksi = $data['transaction_status'];
                $fraudStatus = $data['fraud_status'] ?? null;

                $pembayaranBerhasil =
                    $statusTransaksi === 'settlement' ||
                    (
                        $statusTransaksi === 'capture' &&
                        $fraudStatus === 'accept'
                    );

                if ($pembayaranBerhasil) {
                    if (in_array(
                        $pesanan->status,
                        ['dibatalkan', 'selesai'],
                        true
                    )) {
                        Log::warning(
                            'Pembayaran berhasil untuk pesanan dengan status khusus.',
                            [
                                'order_id' => $data['order_id'],
                                'status_pesanan' => $pesanan->status,
                            ]
                        );

                        return;
                    }

                    $pembayaranBaruBerhasil =
                        $pembayaran->status !== 'success';

                    if ($pembayaranBaruBerhasil) {
                        $pesanan->load('detail');

                        foreach ($pesanan->detail as $detail) {
                            $produkCheckout = produk::whereKey(
                                $detail->produk_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            $jumlah = (int) $detail->quantity;

                            if ($jumlah < 1) {
                                throw new \RuntimeException(
                                    "Jumlah produk tidak valid pada pesanan {$pesanan->nomor_pesanan}."
                                );
                            }

                            if ((int) $produkCheckout->stok < $jumlah) {
                                throw new \RuntimeException(
                                    "Stok produk {$produkCheckout->nama} tidak mencukupi."
                                );
                            }

                            $produkCheckout->decrement('stok', $jumlah);
                        }

                        $pembayaran->status = 'success';

                        if (! empty($data['transaction_id'])) {
                            $pembayaran->transaction_id =
                                $data['transaction_id'];
                        }

                        $pembayaran->save();

                        $pesanan->status = 'dibayar';
                        $pesanan->dibayar_at = now();
                        $pesanan->save();

                        $jumlahPesananToko = $pesanan->pesananToko()
                            ->where('status', 'menunggu_pembayaran')
                            ->update([
                                'status' => 'dibayar',
                                'updated_at' => now(),
                            ]);

                        Log::info(
                            'Status pesanan toko diperbarui setelah pembayaran.',
                            [
                                'nomor_pesanan' => $pesanan->nomor_pesanan,
                                'pesanan_id' => $pesanan->id,
                                'jumlah_pesanan_toko_diperbarui' => $jumlahPesananToko,
                            ]
                        );

                        $saldoService->catatPembayaran($pesanan);

                        $pesanan->load('detail.produk.toko');

                        $customer = User::find($pesanan->user_id);

                        if ($customer) {
                            $customer->notify(
                                new notificationLokaMarket(
                                    'Pembayaran Berhasil',
                                    'Pembayaran untuk pesanan '.
                                    $pesanan->nomor_pesanan.
                                    ' berhasil dikonfirmasi. Pesanan kamu sedang menunggu diproses oleh penjual.',
                                    route('cust.checkout.status', [
                                        'nomor_pesanan' => $pesanan->nomor_pesanan,
                                    ]),
                                    'fa-circle-check'
                                )
                            );
                        }

                        $sellerUserIds = $pesanan->detail
                            ->pluck('produk.toko.user_id')
                            ->filter()
                            ->unique()
                            ->values();

                        $sellers = User::whereIn(
                            'id',
                            $sellerUserIds
                        )->get();

                        foreach ($sellers as $seller) {
                            $seller->notify(
                                new notificationLokaMarket(
                                    'Pesanan Masuk',
                                    'Kamu menerima pesanan baru '.
                                    $pesanan->nomor_pesanan.
                                    '. Pembayaran customer telah berhasil dikonfirmasi. Segera proses pesanan tersebut.',
                                    route('seller.pesanan'),
                                    'fa-box-open'
                                )
                            );
                        }

                        Log::info(
                            'Notifikasi pembayaran berhasil dikirim.',
                            [
                                'nomor_pesanan' => $pesanan->nomor_pesanan,
                                'customer_id' => $customer?->id,
                                'seller_ids' => $sellerUserIds->all(),
                            ]
                        );
                    } else {

                        if ($pesanan->status === 'menunggu_pembayaran') {
                            $pesanan->status = 'dibayar';
                            $pesanan->dibayar_at =
                                $pesanan->dibayar_at ?? now();
                            $pesanan->save();
                        }

                        $jumlahPesananToko = $pesanan->pesananToko()
                            ->where('status', 'menunggu_pembayaran')
                            ->update([
                                'status' => 'dibayar',
                                'updated_at' => now(),
                            ]);

                        Log::info('Sinkronisasi status pesanan toko.', [
                            'nomor_pesanan' => $pesanan->nomor_pesanan,
                            'jumlah_pesanan_toko_diperbarui' => $jumlahPesananToko,
                        ]);

                        if (
                            ! empty($data['transaction_id']) &&
                            empty($pembayaran->transaction_id)
                        ) {
                            $pembayaran->transaction_id =
                                $data['transaction_id'];
                            $pembayaran->save();
                        }
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Pembayaran ditolak, kedaluwarsa, atau dibatalkan
                |--------------------------------------------------------------------------
                */

                elseif (in_array(
                    $statusTransaksi,
                    ['deny', 'expire', 'cancel'],
                    true
                )) {
                    if (
                        $pesanan->status === 'menunggu_pembayaran' &&
                        $pembayaran->status === 'pending'
                    ) {
                        $pesanan->status = 'dibatalkan';
                        $pesanan->save();

                        $pesanan->pesananToko()->update([
                            'status' => 'dibatalkan',
                            'updated_at' => now(),
                        ]);

                        $pembayaran->status = $statusTransaksi;

                        if (! empty($data['transaction_id'])) {
                            $pembayaran->transaction_id =
                                $data['transaction_id'];
                        }

                        $pembayaran->save();

                        Log::info(
                            'Status pesanan dan pesanan toko dibatalkan melalui webhook.',
                            [
                                'nomor_pesanan' => $pesanan->nomor_pesanan,
                                'status_midtrans' => $statusTransaksi,
                            ]
                        );
                    }
                }
            });

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.',
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Gagal memproses notifikasi Midtrans.', [
                'order_id' => $data['order_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Notifikasi gagal diproses.',
            ], 500);
        }
    }
}
