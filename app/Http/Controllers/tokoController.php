<?php

namespace App\Http\Controllers;

use App\Mail\VerifikasiPengajuanTokoMail;
use App\Models\pending_pengajuan_toko;
use App\Models\pengajuan_Toko;
use App\Models\provinsi;
use App\Models\rajaongkir_lokasi;
use App\Models\toko;
use App\Models\User;
use App\Notifications\notificationLokaMarket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class tokoController extends Controller
{
    public function indexToko(Request $request)
    {

        $tokos = toko::query()
            ->with([
                'produk' => function ($query) {
                    $query->where('is_active', true)
                        ->with('thumbnail')
                        ->latest()
                        ->limit(3);
                },
            ])
            ->withCount([
                'produk as jumlah_produk' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('user.index-toko', compact('tokos'));

    }

    public function registerToko(Request $request)
    {

        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string|min:10|max:500',
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'provinsi' => 'required|exists:provinsi,id',
            'kota' => 'required|exists:kota,id',
            'kecamatan' => 'required|exists:kecamatan,id',
            'rajaongkir_lokasi_id' => 'required|integer|exists:rajaongkir_lokasi,id',
            'alamat_lengkap' => 'required|string|min:10|max:500',
            'no_telepon' => 'required|string|min:10|max:15',
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'persetujuan' => 'required',
        ]);

        $lokasi = rajaongkir_lokasi::where('id', $validated['rajaongkir_lokasi_id'])->where('kecamatan_id', $validated['kecamatan'])->first();

        if (! $lokasi) {

            return back()->withInput()
                ->withErrors([
                    'rajaongkir_lokasi_id' => 'Kelurahan yang dipilih tidak sesuai dengan kecamatan.',
                ]);

        }

        if (empty($lokasi->postal_code)) {

            return back()->withInput()
                ->withErrors([
                    'rajaongkir_lokasi_id' => 'Kode pos kelurahan belum tersedia.',
                ]);

        }

        $pending = pending_pengajuan_toko::where('user_id', Auth::id())->first();

        if ($pending) {

            if ($pending->token_expired_at && $pending->token_expired_at->isFuture()) {

                return back()->withInput()
                    ->with(
                        'error',
                        'Anda sudah memiliki pengajuan yang menunggu verifikasi email. Silakan cek email Anda untuk melakukan verifikasi.'
                    );

            }

            if (! $pending->token_expired_at || $pending->token_expired_at->isPast()) {

                if ($pending->foto_profil && Storage::disk('public')->exists($pending->foto_profil)) {

                    Storage::disk('public')->delete(
                        $pending->foto_profil
                    );

                }

                if ($pending->foto_ktp && Storage::disk('public')->exists($pending->foto_ktp)) {

                    Storage::disk('public')->delete(
                        $pending->foto_ktp
                    );
                }

                $pending->delete();

            }
        }

        $pengajuanAktif = pengajuan_Toko::where('user_id', Auth::id())->where('status', 'pending')->exists();

        if ($pengajuanAktif) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Anda masih memiliki pengajuan toko yang sedang diproses.'
                );

        }

        $noTelp = preg_replace('/\D/', '', $validated['no_telepon']);

        if (str_starts_with($noTelp, '0')) {
            $noTelp = '+62'.substr($noTelp, 1);
        } elseif (str_starts_with($noTelp, '62')) {
            $noTelp = '+'.$noTelp;
        } else {
            $noTelp = '+62'.$noTelp;
        }

        $slug = Str::slug($validated['nama_toko']);

        $slugAwal = $slug;
        $counter = 1;

        while (
            pengajuan_Toko::where('slug', $slug)->exists() ||
            pending_pengajuan_toko::where('slug', $slug)->exists()
        ) {
            $slug = $slugAwal.'-'.$counter;
            $counter++;
        }

        $fotoProfil = $request->file('foto_profil')->store('pengajuan-toko/profil', 'public');
        $fotoKtp = $request->file('foto_ktp')->store('pengajuan-toko/ktp', 'public');

        try {

            $token = Str::random(64);

            $pending = pending_pengajuan_toko::create([
                'user_id' => Auth::id(),
                'nama_toko' => $validated['nama_toko'],
                'slug' => $slug,
                'deskripsi' => $validated['deskripsi'],
                'foto_profil' => $fotoProfil,
                'provinsi_id' => $validated['provinsi'],
                'kota_id' => $validated['kota'],
                'kecamatan_id' => $validated['kecamatan'],
                'rajaongkir_lokasi_id' => $lokasi->id,
                'kode_pos' => $lokasi->postal_code,
                'alamat_lengkap' => Str::title(
                    $validated['alamat_lengkap']
                ),
                'no_telepon' => $noTelp,
                'foto_ktp' => $fotoKtp,
                'token_verifikasi' => $token,
                'token_expired_at' => now()->addMinutes(30),
            ]);

            Mail::to(Auth::user()->email)->send(
                new VerifikasiPengajuanTokoMail($pending)
            );

        } catch (\Throwable $e) {

            if ($fotoProfil) {
                Storage::disk('public')->delete($fotoProfil);
            }

            if ($fotoKtp) {
                Storage::disk('public')->delete($fotoKtp);
            }

            if (isset($pending) && $pending->exists) {
                $pending->delete();
            }

            report($e);

            return back()->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan pengajuan toko. Silakan coba kembali.'
                );
        }

        return redirect()
            ->route('cust.formDaftarToko.notice', [
                'email' => Auth::user()->email,
            ])
            ->with(
                'success',
                'Data Anda berhasil disimpan sementara. Silakan verifikasi email untuk melanjutkan pengajuan toko.'
            );

    }

    public function VerificationNotice(string $email)
    {
        return view('user.verify-daftar-toko', [
            'email' => $email,
        ]);
    }

    public function verifikasiEmail(string $token)
    {

        $pending = pending_pengajuan_toko::where('token_verifikasi', $token)->first();

        if (! $pending) {

            return redirect()->route('cust.login')
                ->with(
                    'error',
                    'Link verifikasi tidak valid atau sudah digunakan.'
                );

        }

        if ($pending->token_expired_at && $pending->token_expired_at->isPast()) {

            $pending->update([
                'token_verifikasi' => null,
            ]);

            return redirect()->route('cust.formDaftarToko.notice')
                ->with(
                    'error',
                    'Link verifikasi sudah kedaluwarsa. Silakan kirim ulang email verifikasi.'
                );

        }

        $pengajuan = pengajuan_Toko::create([
            'user_id' => $pending->user_id,
            'nama_toko' => $pending->nama_toko,
            'slug' => $pending->slug,
            'deskripsi' => $pending->deskripsi,
            'foto_profil' => $pending->foto_profil,
            'provinsi_id' => $pending->provinsi_id,
            'kota_id' => $pending->kota_id,
            'kecamatan_id' => $pending->kecamatan_id,
            'rajaongkir_lokasi_id' => $pending->rajaongkir_lokasi_id,
            'kode_pos' => $pending->kode_pos,
            'alamat_lengkap' => $pending->alamat_lengkap,
            'no_telepon' => $pending->no_telepon,
            'foto_ktp' => $pending->foto_ktp,
            'token_verifikasi' => null,
            'token_expired_at' => null,
            'email_verified_at' => now(),
            'status' => 'pending',
        ]);

        $pending->delete();

        $customer = User::find($pengajuan->user_id);

        if ($customer) {

            $customer->notify(

                new notificationLokaMarket(
                    'Email Berhasil Diverifikasi',
                    'Email kamu berhasil diverifikasi. Pengajuan toko "'.
                    $pengajuan->nama_toko.
                    '" telah dikirim dan sedang menunggu pemeriksaan admin.',
                    route('cust.formDaftarToko'),
                    'fa-circle-check'
                )

            );

        }

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {

            $admin->notify(

                new notificationLokaMarket(
                    'Pengajuan Toko Baru',
                    'Terdapat pengajuan toko baru dari '.
                    $pengajuan->nama_toko.
                    '. Silakan periksa dan lakukan pemeriksaan pengajuan toko tersebut.',
                    route('admin.pengajuanToko'),
                    'fa-store'
                )

            );

        }

        return redirect()->route('cust.formDaftarToko')
            ->with(
                'success',
                'Email berhasil diverifikasi. Pengajuan toko Anda sedang menunggu pemeriksaan admin.'
            );

    }

    public function resendVerifikasi(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with(
                'error',
                'Email tidak ditemukan.'
            );
        }

        $pending = pending_pengajuan_toko::where('user_id', $user->id)->latest()->first();

        if (! $pending) {
            return back()->with(
                'error',
                'Data pengajuan toko tidak ditemukan.'
            );
        }

        $token = Str::random(64);

        $pending->update([
            'token' => $token,
            'expires_at' => now()->addMinutes(30),
        ]);

        Mail::to($user->email)->send(
            new VerifikasiPengajuanTokoMail($pending)
        );

        return back()->with(
            'success',
            'Email verifikasi berhasil dikirim ulang. Link verifikasi berlaku selama 30 menit.'
        );

    }

    public function pengajuanUlang()
    {

        $user = auth()->user();

        $pengajuanTerakhir = pengajuan_Toko::where('user_id', $user->id)->latest()->first();

        if (! $pengajuanTerakhir) {
            return redirect()->route('cust.formDaftarToko')
                ->with(
                    'error',
                    'Anda belum memiliki pengajuan toko.'
                );
        }

        if ($pengajuanTerakhir->status === 'pending') {
            return redirect()
                ->route('cust.statusPengajuan')
                ->with(
                    'error',
                    'Pengajuan toko Anda masih sedang diperiksa oleh admin.'
                );
        }

        if ($pengajuanTerakhir->status === 'approved') {
            return redirect()
                ->route('seller.dashboard')
                ->with(
                    'error',
                    'Pengajuan toko Anda sudah disetujui.'
                );
        }

        if ($pengajuanTerakhir->status === 'rejected') {

            if (! $pengajuanTerakhir->rejected_at) {
                return redirect()
                    ->route('cust.statusPengajuan')
                    ->with(
                        'error',
                        'Data waktu penolakan pengajuan tidak ditemukan.'
                    );
            }

            $cooldownSelesai = $pengajuanTerakhir->rejected_at
                ->copy()
                ->addHours(3);

            if (now()->lessThan($cooldownSelesai)) {

                $tersisa = now()->diffInMinutes($cooldownSelesai);

                return redirect()
                    ->route('cust.statusPengajuan')
                    ->with(
                        'error',
                        "Anda belum dapat mengajukan kembali. Silakan tunggu sekitar {$tersisa} menit."
                    );
            }

            $pengajuanTerakhir->delete();

            return redirect()
                ->route('cust.formDaftarToko')
                ->with(
                    'success',
                    'Silahkan isi Lagi Pengajuan Toko Dengan Teliti'
                );
        }

        return redirect()
            ->route('cust.statusPengajuan')
            ->with(
                'error',
                'Status pengajuan toko tidak valid.'
            );
    }

    public function editTokoPage()
    {
        $toko = toko::where('user_id', Auth::id())->first();

        if (! $toko) {
            return redirect()
                ->route('seller.kelolaToko')
                ->with('error', 'Data toko belum tersedia.');
        }

        $provinsi = provinsi::orderBy('nama')->get();

        return view('seller.edit-profil-toko', compact(
            'toko',
            'provinsi'
        ));
    }

    public function updateToko(Request $request)
    {

        $validated = $request->validate([
            'nama_toko' => 'required|string|min:3|max:100',
            'deskripsi' => 'required|string|min:10|max:500',
            'no_telepon' => 'required|string|max:15|min:10',
            'provinsi' => 'required|exists:provinsi,id',
            'kota' => 'required|exists:kota,id',
            'kecamatan' => 'required|exists:kecamatan,id',
            'rajaongkir_lokasi_id' => 'required|integer|exists:rajaongkir_lokasi,id',
            'alamat' => 'required|string|min:10|max:500',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $toko = toko::where('user_id', Auth::id())->firstOrFail();

        $fotoLama = $toko->foto_profil;
        $fotoBaru = null;

        try {

            $lokasi = rajaongkir_lokasi::where('id', $validated['rajaongkir_lokasi_id'])->where('kecamatan_id', $validated['kecamatan'])->first();

            if (! $lokasi) {

                throw ValidationException::withMessages([
                    'rajaongkir_lokasi_id' => 'Kelurahan yang dipilih tidak sesuai dengan kecamatan.',
                ]);

            }

            if (empty($lokasi->postal_code)) {

                throw ValidationException::withMessages([
                    'rajaongkir_lokasi_id' => 'Kode pos untuk kelurahan ini belum tersedia.',
                ]);

            }

            if ($request->hasFile('foto_profil')) {

                $fotoBaru = $request->file('foto_profil')->store('toko', 'public');

            }

            $noTelepon = preg_replace('/\D/', '', $validated['no_telepon']);

            if (! str_starts_with($noTelepon, '62')) {
                $noTelepon = ltrim($noTelepon, '0');

                $noTelepon = '62'.$noTelepon;
            }

            $noTelepon = '+'.$noTelepon;

            $toko->update([
                'nama_toko' => $validated['nama_toko'],
                'deskripsi' => $validated['deskripsi'],
                'no_telepon' => $noTelepon,
                'provinsi_id' => $validated['provinsi'],
                'kota_id' => $validated['kota'],
                'kecamatan_id' => $validated['kecamatan'],
                'rajaongkir_lokasi_id' => $lokasi->id,
                'kode_pos' => $lokasi->postal_code,
                'alamat_lengkap' => $validated['alamat'],
                'foto_profil' => $fotoBaru ?? $fotoLama,
            ]);

            if ($fotoBaru && $fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }

            return redirect()->back()
                ->with('success', 'Profil toko berhasil diperbarui.');

        } catch (ValidationException $e) {

            if ($fotoBaru) {

                Storage::disk('public')->delete($fotoBaru);

            }

            throw $e;
        } catch (\Throwable $e) {

            if ($fotoBaru) {

                Storage::disk('public')->delete($fotoBaru);

            }

            report($e);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui profil toko. Silakan coba kembali.');

        }
    }

    public function createPin()
    {

        $user = auth()->user();

        $toko = $user->toko;

        return view('seller.buat-pin-toko', compact('toko'));

    }

    public function storePin(Request $request)
    {

        $request->validate([
            'pin' => 'required|string|digits:6|confirmed',
        ], [
            'pin.required' => 'PIN toko wajib diisi.',
            'pin.string' => 'PIN toko harus berupa teks.',
            'pin.digits' => 'PIN toko harus terdiri dari 6 angka.',
            'pin.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        $user = Auth::user();

        $toko = $user;

        $toko->update([
            'pin' => Hash::make($request->pin),
        ]);

        return redirect()->route('seller.dashboard')
            ->with(
                'success',
                'PIN toko berhasil dibuat. Selamat datang di dashboard toko.'
            );
    }

    public function verifyPinPage()
    {
        if (! auth()->user()->pin) {
            return redirect()->route('seller.createPin');
        }

        return view('user.verify-pin');
    }

    public function verifyPin(Request $request)
    {

        $request->validate([
            'pin' => ['required', 'digits:6'],
        ], [
            'pin.required' => 'Masukkan PIN toko.',
            'pin.digits' => 'PIN harus terdiri dari 6 angka.',
        ]);

        $user = $request->user();

        if (! $user->pin || ! Hash::check($request->pin, $user->pin)) {
            throw ValidationException::withMessages([
                'pin' => 'PIN toko salah.',
            ]);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'toko_pin_user_id' => $user->id,
            'toko_pin_verified_at' => now()->timestamp,
        ]);

        return redirect()->intended(route('seller.dashboard'));

    }

    public function lockToko(Request $request)
    {

        $request->session()->forget([
            'toko_pin_verified_at',
            'toko_pin_user_id',
        ]);

        return redirect()->route('seller.verifyPin')
            ->with('success', 'Akses toko berhasil dikunci.');

    }

    public function detailTokoPage(Request $request, $slug)
    {
        $toko = toko::with([
            'user',
            'provinsi',
            'kota',
            'kecamatan',
        ])
            ->where('slug', $slug)
            ->firstOrFail();

        $produkAktif = $toko->produk()
            ->where('is_active', true);

        $jumlahProduk = (clone $produkAktif)->count();

        $totalStok = (clone $produkAktif)->sum('stok');

        $produk = (clone $produkAktif)
            ->with('kategori')
            ->latest()
            ->paginate(12);

        return view('user.detail-toko', compact(
            'toko',
            'produk',
            'jumlahProduk',
            'totalStok'
        ));
    }
}
