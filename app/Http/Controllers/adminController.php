<?php

namespace App\Http\Controllers;

use App\Mail\AdminPasswordVerificationMail;
use App\Models\Penarikan_saldo;
use App\Models\pengajuan_toko;
use App\Models\pesanan;
use App\Models\pesanan_toko;
use App\Models\produk;
use App\Models\saldo_penjual;
use App\Models\toko;
use App\Models\transaksi_saldo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class adminController extends Controller
{
    public function profilAdminPage()
    {
        return view('admin.profile-admin');
    }

    public function dashboardAdmin()
    {

        $tanggalSekarang = now();

        $totalPengguna = User::count();
        $totalToko = toko::count();
        $totalProduk = produk::count();

        $totalPengajuan = pengajuan_toko::where('status', 'pending')->count();
        $pengajuanToko = pengajuan_toko::with('user')->where('status', 'pending')->latest()->take(5)->get();
        $tokoTerbaru = toko::with('user')->latest()->take(5)->get();
        $pesananTerbaru = pesanan::with('user')->latest()->take(5)->get();
        $awalGrafik = $tanggalSekarang->copy()->subMonths(5)->startOfMonth();

        $dataGrafik = User::selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') as periode,
                COUNT(*) as total
            ")->whereBetween('created_at', [
            $awalGrafik,
            $tanggalSekarang,
        ])->groupBy('periode')->pluck('total', 'periode');

        $grafikPengguna = collect();

        for ($i = 5; $i >= 0; $i--) {
            $tanggal = $tanggalSekarang->copy()->subMonths($i);
            $periode = $tanggal->format('Y-m');

            $grafikPengguna->push([
                'bulan' => $tanggal->translatedFormat('M'),
                'total' => (int) ($dataGrafik[$periode] ?? 0),
            ]);
        }

        $totalPenggunaPeriode = $grafikPengguna->sum('total');

        $penggunaBulanIni = User::whereBetween('created_at', [
            $tanggalSekarang->copy()->startOfMonth(),
            $tanggalSekarang->copy()->endOfMonth(),
        ])->count();

        $penggunaBulanLalu = User::whereBetween('created_at', [
            $tanggalSekarang->copy()->subMonth()->startOfMonth(),
            $tanggalSekarang->copy()->subMonth()->endOfMonth(),
        ])->count();

        if ($penggunaBulanLalu > 0) {
            $pertumbuhanPengguna = round(
                (($penggunaBulanIni - $penggunaBulanLalu) / $penggunaBulanLalu) * 100,
                1
            );
        } elseif ($penggunaBulanIni > 0) {
            $pertumbuhanPengguna = 100;
        } else {
            $pertumbuhanPengguna = 0;
        }

        return view('admin.dashboard-admin', compact(
            'totalPengguna',
            'totalToko',
            'totalProduk',
            'totalPengajuan',
            'pengajuanToko',
            'tokoTerbaru',
            'pesananTerbaru',
            'grafikPengguna',
            'totalPenggunaPeriode',
            'penggunaBulanIni',
            'pertumbuhanPengguna'
        ));

    }

    public function penggunaPage()
    {

        $users = User::where('role', '!=', 'admin')->latest()->paginate(20);

        return view('admin.admin-pengguna', compact(
            'users'
        ));

    }

    public function statistikAdminPage()
    {
        $tabsPesanan = [
            'semua' => [
                'label' => 'Semua Pesanan',
                'icon' => 'fa-boxes-stacked',
            ],
            'menunggu_pembayaran' => [
                'label' => 'Menunggu Pembayaran',
                'icon' => 'fa-clock',
            ],
            'dibayar' => [
                'label' => 'Pesanan Baru',
                'icon' => 'fa-money-bill-wave',
            ],
            'diproses' => [
                'label' => 'Diproses',
                'icon' => 'fa-gears',
            ],
            'dikirim' => [
                'label' => 'Dikirim',
                'icon' => 'fa-truck-fast',
            ],
            'selesai' => [
                'label' => 'Selesai',
                'icon' => 'fa-circle-check',
            ],
            'dibatalkan' => [
                'label' => 'Dibatalkan',
                'icon' => 'fa-circle-xmark',
            ],
        ];

        $labelStatusPesanan = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'dibayar' => 'Pesanan Baru',
            'diproses' => 'Sedang Diproses',
            'dikirim' => 'Sedang Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $warnaStatusPesanan = [
            'menunggu_pembayaran' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'dibayar' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'diproses' => 'bg-purple-50 text-purple-700 ring-purple-200',
            'dikirim' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'dibatalkan' => 'bg-red-50 text-red-700 ring-red-200',
        ];

        $warnaStatusWithdraw = [
            'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'disetujui' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'diproses' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'berhasil' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
            'gagal' => 'bg-red-50 text-red-700 ring-red-200',
        ];

        $saldoTersedia = saldo_penjual::sum('saldo_tersedia');
        $saldoPending = saldo_penjual::sum('saldo_pending');
        $saldoDitahan = saldo_penjual::sum('saldo_ditahan');

        $totalSaldoPenjual = $saldoTersedia
            + $saldoPending
            + $saldoDitahan;

        $totalKomisi = transaksi_saldo::sum('komisi');

        $totalWithdraw = Penarikan_saldo::count();

        $totalMenunggu = Penarikan_saldo::where(
            'status',
            'menunggu'
        )->count();

        $totalDisetujui = Penarikan_saldo::whereIn(
            'status',
            ['disetujui', 'diproses']
        )->count();

        $totalBerhasil = Penarikan_saldo::where(
            'status',
            'berhasil'
        )->count();

        $totalDitolak = Penarikan_saldo::whereIn(
            'status',
            ['ditolak', 'gagal']
        )->count();

        $nominalWithdrawBerhasil = Penarikan_saldo::where(
            'status',
            'berhasil'
        )->sum('jumlah');

        $nominalMenungguTransfer = Penarikan_saldo::whereIn(
            'status',
            ['disetujui', 'diproses']
        )->sum('jumlah');

        $riwayatWithdraw = Penarikan_saldo::with(['saldoPenjual.toko.user', 'rekening', 'admin'])->latest()->take(10)->get();

        $riwayatTransaksi = transaksi_saldo::with(['saldoPenjual.toko', 'penarikanSaldo'])->latest()->take(10)->get();

        $jumlahPesananPerStatus = pesanan_toko::select(
            'status',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalMonitoringPesanan = $jumlahPesananPerStatus->sum();

        $tabPesanan = request()->query('tab', 'semua');

        $statusValid = [
            'semua',
            'menunggu_pembayaran',
            'dibayar',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        if (! in_array($tabPesanan, $statusValid, true)) {
            $tabPesanan = 'semua';
        }

        $monitoringPesanan = pesanan_toko::query()
            ->join(
                'pesanan',
                'pesanan_toko.pesanan_id',
                '=',
                'pesanan.id'
            )
            ->join(
                'toko',
                'pesanan_toko.toko_id',
                '=',
                'toko.id'
            )
            ->join(
                'users',
                'pesanan.user_id',
                '=',
                'users.id'
            )
            ->select([
                'pesanan_toko.id',
                'pesanan_toko.pesanan_id',
                'pesanan_toko.toko_id',
                'pesanan_toko.total_penjual',
                'pesanan_toko.status',
                'pesanan_toko.nomor_resi',
                'pesanan_toko.dikirim_at',
                'pesanan_toko.created_at',
                'pesanan.nomor_pesanan',
                'toko.nama_toko',
                'users.username',
            ])
            ->when(
                $tabPesanan !== 'semua',
                function ($query) use ($tabPesanan) {
                    $query->where(
                        'pesanan_toko.status',
                        $tabPesanan
                    );
                }
            )
            ->orderByDesc('pesanan_toko.created_at')
            ->paginate(10, ['*'], 'pesanan_page')
            ->withQueryString();

        $totalPesanan = pesanan::count();

        return view('admin.statistik', compact(
            'saldoTersedia',
            'saldoPending',
            'saldoDitahan',
            'totalSaldoPenjual',
            'totalKomisi',
            'totalWithdraw',
            'totalMenunggu',
            'totalDisetujui',
            'totalBerhasil',
            'totalDitolak',
            'nominalWithdrawBerhasil',
            'nominalMenungguTransfer',
            'totalPesanan',
            'totalMonitoringPesanan',
            'jumlahPesananPerStatus',
            'tabPesanan',
            'monitoringPesanan',
            'riwayatWithdraw',
            'riwayatTransaksi',
            'tabsPesanan',
            'labelStatusPesanan',
            'warnaStatusPesanan',
            'warnaStatusWithdraw'
        ));

    }

    public function withdrawPage(Request $request)
    {
        $query = Penarikan_saldo::with([
            'saldoPenjual.toko.user',
            'rekening',
            'admin',
        ]);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_penarikan', 'like', "%{$keyword}%")
                    ->orWhereHas('saldoPenjual.toko', function ($toko) use ($keyword) {
                        $toko->where('nama_toko', 'like', "%{$keyword}%")
                            ->orWhereHas('user', function ($user) use ($keyword) {
                                $user->where('username', 'like', "%{$keyword}%");
                            });
                    })
                    ->orWhereHas('rekening', function ($rekening) use ($keyword) {
                        $rekening->where('nama_bank', 'like', "%{$keyword}%")
                            ->orWhere('nama_pemilik', 'like', "%{$keyword}%")
                            ->orWhere('nomor_rekening', 'like', "%{$keyword}%");
                    });
            });
        }

        $statusValid = ['menunggu', 'disetujui', 'berhasil', 'ditolak'];

        if (in_array($request->status, $statusValid, true)) {
            $query->where('status', $request->status);
        }

        $withdraw = $query->latest()->paginate(10)->withQueryString();

        $totalPenarikan = Penarikan_saldo::where('status', 'berhasil')->sum('jumlah');
        $totalMenunggu = Penarikan_saldo::where('status', 'menunggu')->count();
        $totalDisetujui = Penarikan_saldo::where('status', 'disetujui')->count();
        $totalBerhasil = Penarikan_saldo::where('status', 'berhasil')->count();
        $totalDitolak = Penarikan_saldo::where('status', 'ditolak')->count();

        return view('admin.withdraw', compact(
            'withdraw',
            'totalPenarikan',
            'totalMenunggu',
            'totalDisetujui',
            'totalBerhasil',
            'totalDitolak'
        ));

    }

    public function detailWithdraw($id)
    {
        $item = Penarikan_saldo::with([
            'saldoPenjual.toko.user',
            'rekening',
            'admin',
        ])->findOrFail($id);

        return view('admin.withdraw-detail', compact('item'));
    }

    public function approveWithdraw($id)
    {
        try {
            DB::transaction(function () use ($id) {

                $penarikan = Penarikan_saldo::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($penarikan->status !== 'menunggu') {
                    throw new \Exception(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                $penarikan->update([
                    'status' => 'disetujui',
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                    'catatan_admin' => 'Pengajuan disetujui. Menunggu transfer manual oleh admin.',
                ]);

                transaksi_saldo::where('penarikan_saldo_id', $penarikan->id)
                    ->update([
                        'status' => 'disetujui',
                        'keterangan' => 'Pengajuan pencairan disetujui admin. Menunggu transfer manual.',
                    ]);
            });

            $penarikan = Penarikan_saldo::with([
                'saldoPenjual.toko.user',
            ])->findOrFail($id);

            $seller = $penarikan->saldoPenjual?->toko?->user;

            if ($seller) {

                $seller->notify(

                    new notificationLokaMarket(
                        'Pengajuan Withdraw Disetujui',
                        'Pengajuan withdraw kamu telah disetujui admin dan sedang menunggu proses transfer manual. Nomor pengajuan: '
                            .$penarikan->nomor_penarikan,
                        route('seller.dashboard'),
                        'fa-circle-check'
                    )

                );

            }

            return back()->with(
                'success',
                'Pengajuan withdraw berhasil disetujui. Seller telah menerima notifikasi.'
            );

        } catch (\Throwable $e) {

            report($e);

            return back()->with('error', $e->getMessage());
        }
    }

    public function declineWithdraw(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                $penarikan = Penarikan_saldo::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! in_array($penarikan->status, ['menunggu', 'disetujui'], true)) {
                    throw new \Exception(
                        'Pengajuan ini tidak dapat ditolak lagi.'
                    );
                }

                $saldo = saldo_penjual::whereKey($penarikan->saldo_penjual_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $penarikan->jumlah;

                if ((int) $saldo->saldo_ditahan < $jumlah) {
                    throw new \Exception(
                        'Saldo ditahan tidak mencukupi untuk pengembalian.'
                    );
                }

                $saldo->decrement('saldo_ditahan', $jumlah);
                $saldo->increment('saldo_tersedia', $jumlah);

                $penarikan->update([
                    'status' => 'ditolak',
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                    'catatan_admin' => $request->catatan_admin,
                ]);

                transaksi_saldo::where('penarikan_saldo_id', $penarikan->id)
                    ->update([
                        'status' => 'ditolak',
                        'keterangan' => 'Pengajuan ditolak admin: '.$request->catatan_admin,
                    ]);
            });

            $penarikan = Penarikan_saldo::with([
                'saldoPenjual.toko.user',
            ])->findOrFail($id);

            $seller = $penarikan->saldoPenjual?->toko?->user;

            if ($seller) {

                $seller->notify(

                    new notificationLokaMarket(
                        'Pengajuan Withdraw Ditolak',
                        'Pengajuan withdraw kamu ditolak oleh admin. Alasan: '
                            .$request->catatan_admin
                            .'. Nomor pengajuan: '
                            .$penarikan->nomor_penarikan,
                        route('seller.dashboard'),
                        'fa-circle-xmark'
                    )

                );

            }

            return back()->with(
                'success',
                'Pengajuan withdraw ditolak dan saldo berhasil dikembalikan. Seller telah menerima notifikasi.'
            );

        } catch (\Throwable $e) {

            report($e);

            return back()->with('error', $e->getMessage());
        }
    }

    public function selesaikanWithdraw(Request $request, $id)
    {
        $request->validate([
            'referensi_transfer' => ['required', 'string', 'max:255'],
        ], [
            'referensi_transfer.required' => 'Nomor referensi transfer wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                $penarikan = Penarikan_saldo::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($penarikan->status !== 'disetujui') {
                    throw new \Exception(
                        'Hanya pengajuan yang sudah disetujui yang dapat diselesaikan.'
                    );
                }

                $saldo = saldo_penjual::whereKey($penarikan->saldo_penjual_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $penarikan->jumlah;

                if ((int) $saldo->saldo_ditahan < $jumlah) {
                    throw new \Exception(
                        'Saldo ditahan tidak mencukupi.'
                    );
                }

                $saldo->decrement('saldo_ditahan', $jumlah);

                $penarikan->update([
                    'status' => 'berhasil',
                    'referensi_transfer' => $request->referensi_transfer,
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                    'catatan_admin' => 'Transfer manual berhasil dilakukan.',
                ]);

                transaksi_saldo::where('penarikan_saldo_id', $penarikan->id)
                    ->update([
                        'status' => 'berhasil',
                        'keterangan' => 'Transfer manual berhasil. Referensi: '
                            .$request->referensi_transfer,
                    ]);
            });

            $penarikan = Penarikan_saldo::with([
                'saldoPenjual.toko.user',
            ])->findOrFail($id);

            $seller = $penarikan->saldoPenjual?->toko?->user;

            if ($seller) {

                $seller->notify(

                    new notificationLokaMarket(
                        'Withdraw Berhasil Dicairkan',
                        'Dana withdraw kamu berhasil ditransfer oleh admin. Kode referensi transfer: '
                            .$request->referensi_transfer
                            .'. Nomor pengajuan: '
                            .$penarikan->nomor_penarikan
                            .'. Silakan simpan kode referensi sebagai bukti transaksi.',
                        route('seller.dashboard'),
                        'fa-money-bill-transfer'
                    )

                );

            }

            return back()->with(
                'success',
                'Withdraw berhasil diselesaikan. Seller telah menerima notifikasi beserta kode referensi transfer.'
            );

        } catch (\Throwable $e) {

            report($e);

            return back()->with('error', $e->getMessage());
        }
    }

    public function detailPengajuanPage($id)
    {
        $toko = pengajuan_toko::with('user')->findOrFail($id);

        return view('admin.detail-pengajuan-toko', compact(
            'toko'
        ));

    }

    public function gantiPassword()
    {
        return view('admin.ganti-password');
    }

    public function kirimKodeVerifikasi(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $admin = Auth::user();

        if (! $admin || $admin->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin.');
        }

        if (! Hash::check($request->current_password, $admin->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $rateLimitKey = 'admin-password-otp:'.$admin->id;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()
                ->withInput($request->except([
                    'current_password',
                    'password',
                    'password_confirmation',
                ]))
                ->with('error', "Silakan tunggu {$seconds} detik sebelum meminta kode baru.");
        }

        $kode = (string) random_int(100000, 999999);

        $cacheKey = 'admin-password-change:'.$admin->id;

        Cache::put($cacheKey, [
            'kode' => Hash::make($kode),
            'password_baru' => Hash::make($request->password),
            'percobaan' => 0,
        ], now()->addMinutes(10));

        try {
            Mail::to($admin->email)->send(
                new AdminPasswordVerificationMail($kode)
            );

            RateLimiter::hit($rateLimitKey, 60);

        } catch (\Throwable $e) {
            Cache::forget($cacheKey);

            report($e);

            return back()
                ->with('error', 'Kode verifikasi gagal dikirim. Silakan periksa konfigurasi email.');
        }

        return back()->with([
            'success' => 'Kode verifikasi berhasil dikirim ke email admin.',
            'email_otp' => $admin->email,
            'otp_sent' => true,
        ]);
    }

    public function verifikasiKode(Request $request)
    {
        $request->validate([
            'kode_otp' => [
                'required',
                'digits:6',
            ],
        ], [
            'kode_otp.required' => 'Kode verifikasi wajib diisi.',
            'kode_otp.digits' => 'Kode verifikasi harus terdiri dari 6 angka.',
        ]);

        $admin = Auth::user();

        if (! $admin || $admin->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin.');
        }

        $cacheKey = 'admin-password-change:'.$admin->id;

        $data = Cache::get($cacheKey);

        if (! $data) {
            return back()->with(
                'error',
                'Kode verifikasi sudah kedaluwarsa. Silakan minta kode baru.'
            );
        }

        if ($data['percobaan'] >= 5) {
            Cache::forget($cacheKey);

            return back()->with(
                'error',
                'Batas percobaan kode verifikasi telah habis. Silakan minta kode baru.'
            );
        }

        if (! Hash::check($request->kode_otp, $data['kode'])) {
            $data['percobaan']++;

            Cache::put($cacheKey, $data, now()->addMinutes(10));

            if ($data['percobaan'] >= 5) {
                Cache::forget($cacheKey);

                return back()->with(
                    'error',
                    'Kode salah 5 kali. Silakan minta kode verifikasi baru.'
                );
            }

            return back()->with(
                'error',
                'Kode verifikasi salah. Sisa percobaan: '.(5 - $data['percobaan'])
            );
        }

        $admin->forceFill([
            'password' => $data['password_baru'],
        ])->save();

        Cache::forget($cacheKey);

        RateLimiter::clear('admin-password-otp:'.$admin->id);

        $admin->notify(

            new notificationLokaMarket(
                'Password Berhasil Diubah',
                'Password akun admin kamu berhasil diperbarui. Jika perubahan ini bukan dilakukan oleh kamu, segera hubungi pengelola LokaMarket.',
                route('admin.password.edit'),
                'fa-shield-halved'
            )

        );

        return redirect()
            ->route('admin.password.edit')
            ->with(
                'success',
                'Password admin berhasil diperbarui. Notifikasi keamanan telah dikirim.'
            );
    }

    public function resetPasswordPage()
    {
        $admin = Auth::user();

        if (! $admin || $admin->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('admin.resetPassword');
    }

    public function kirimOtpResetPassword(Request $request)
    {
        $admin = Auth::user();

        if (! $admin || $admin->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $rateLimitKey = 'admin-reset-password-otp:'.$admin->id;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'otp' => "Silakan tunggu {$seconds} detik sebelum meminta OTP kembali.",
                ]);
        }

        $kode = (string) random_int(100000, 999999);

        Cache::put('admin-password-reset:'.$admin->id, [
            'kode' => Hash::make($kode),
            'password_baru' => Hash::make($data['password']),
            'percobaan' => 0,
        ], now()->addMinutes(10));

        try {
            Mail::to($admin->email)->send(
                new AdminPasswordVerificationMail($kode)
            );

            RateLimiter::hit($rateLimitKey, 60);

            return back()->with([
                'success' => 'Kode OTP berhasil dikirim ke email admin.',
                'otp_reset_terkirim' => true,
            ]);
        } catch (\Throwable $e) {
            Cache::forget('admin-password-reset:'.$admin->id);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'otp' => 'Gagal mengirim OTP. Silakan coba kembali.',
                ]);
        }
    }

    public function verifikasiOtpResetPassword(Request $request)
    {
        $admin = Auth::user();

        if (! $admin || $admin->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $data = $request->validate([
            'kode_otp' => ['required', 'digits:6'],
        ], [
            'kode_otp.required' => 'Kode OTP wajib diisi.',
            'kode_otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $cacheKey = 'admin-password-reset:'.$admin->id;

        $otpData = Cache::get($cacheKey);

        if (! $otpData) {
            return back()->withErrors([
                'kode_otp' => 'Kode OTP sudah kedaluwarsa atau belum diminta.',
            ]);
        }

        if ($otpData['percobaan'] >= 5) {
            Cache::forget($cacheKey);

            return back()->withErrors([
                'kode_otp' => 'Batas percobaan OTP telah habis. Silakan minta OTP baru.',
            ]);
        }

        if (! Hash::check($data['kode_otp'], $otpData['kode'])) {
            $otpData['percobaan']++;

            if ($otpData['percobaan'] >= 5) {
                Cache::forget($cacheKey);

                return back()->withErrors([
                    'kode_otp' => 'Batas percobaan OTP telah habis. Silakan minta OTP baru.',
                ]);
            }

            Cache::put($cacheKey, $otpData, now()->addMinutes(10));

            $sisaPercobaan = 5 - $otpData['percobaan'];

            return back()->withErrors([
                'kode_otp' => "Kode OTP salah. Sisa percobaan: {$sisaPercobaan} kali.",
            ]);
        }

        $admin->forceFill([
            'password' => $otpData['password_baru'],
        ])->save();

        Cache::forget($cacheKey);

        RateLimiter::clear('admin-reset-password-otp:'.$admin->id);

        return redirect()
            ->route('admin.password.reset')
            ->with('success', 'Password admin berhasil direset.');
    }
}
