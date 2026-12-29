<?php

namespace App\Http\Controllers;

use App\Models\rajaongkir_lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class alamatController extends Controller
{
    private function formatNomorTelepon($nomor)
    {
        $nomor = preg_replace('/\D/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            $nomor = substr($nomor, 1);
        }

        if (str_starts_with($nomor, '62')) {
            $nomor = substr($nomor, 2);
        }

        return '+62' . $nomor;
    }

    private function validasiLokasi(Request $request)
    {

        $lokasi = rajaongkir_lokasi::where('id', $request->rajaongkir_lokasi_id)
            ->where('kecamatan_id', $request->kecamatan)
            ->first();

        if (! $lokasi) {
            throw ValidationException::withMessages([
                'rajaongkir_lokasi_id' => 'Kelurahan tidak sesuai dengan kecamatan yang dipilih.',
            ]);
        }

        if ((string) $lokasi->postal_code !== (string) $request->kode_pos) {
            throw ValidationException::withMessages([
                'kode_pos' => 'Kode pos tidak sesuai dengan kelurahan yang dipilih.',
            ]);
        }

        return $lokasi;

    }

    private function validasiAlamat(Request $request)
    {

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'nama_penerima' => 'required|string|max:100',
            'no_telepon' => 'required|string|regex:/^8[0-9]{8,11}$/',

            'provinsi' => 'required|exists:provinsi,id',
            'kota' => 'required|exists:kota,id',
            'kecamatan' => 'required|exists:kecamatan,id',

            'rajaongkir_lokasi_id' => 'required|integer|exists:rajaongkir_lokasi,id',
            'kode_pos' => 'required|digits:5',

            'alamat_lengkap' => 'required|string|min:10|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        $lokasi = $this->validasiLokasi($request);

        return [
            'label' => $validated['label'],
            'nama_penerima' => $validated['nama_penerima'],
            'no_telepon' => $this->formatNomorTelepon($validated['no_telepon']),

            'provinsi_id' => $validated['provinsi'],
            'kota_id' => $validated['kota'],
            'kecamatan_id' => $validated['kecamatan'],

            'rajaongkir_lokasi_id' => $lokasi->id,
            'kode_pos' => $lokasi->postal_code,

            'alamat_lengkap' => Str::title($validated['alamat_lengkap']),
            'is_default' => $request->boolean('is_default'),
        ];

    }

    public function storeAlamat(Request $request)
    {   

        $user = Auth::user();

        $data = $this->validasiAlamat($request);

        DB::transaction(function () use ($user, &$data) {

            $belumPunyaAlamat = ! $user->alamat()->exists();

            if ($belumPunyaAlamat) {
                $data['is_default'] = true;
            }

            if ($data['is_default']) {
                $user->alamat()
                    ->where('is_default', true)
                    ->update([
                        'is_default' => false,
                    ]);
            }

            $user->alamat()->create($data);
        });

        return redirect()
            ->route('cust.pilihAlamat')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function hapusAlamat($id)
    {

        $user = Auth::user();

        DB::transaction(function () use ($user, $id) {

            $alamat = $user->alamat()->findOrFail($id);

            $isDefault = $alamat->is_default;

            $alamat->delete();

            if ($isDefault) {

                $alamatBaru = $user->alamat()
                    ->orderBy('id', 'asc')
                    ->first();

                if ($alamatBaru) {
                    $alamatBaru->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return redirect()->route('cust.pilihAlamat')
            ->with('success', 'Alamat berhasil dihapus.');

    }

    public function updateAlamat(Request $request, $id)
    {

        $user = Auth::user();

        $data = $this->validasiAlamat($request);

        DB::transaction(function () use ($user, $id, &$data) {

            $alamat = $user->alamat()->findOrFail($id);

            if ($data['is_default']) {

                $user->alamat()
                    ->where('id', '!=', $alamat->id)
                    ->update([
                        'is_default' => false,
                    ]);
            }

            $alamat->update($data);
        });

        return redirect()->route('cust.pilihAlamat')
            ->with('success', 'Alamat berhasil diperbarui!');

    }

    public function setDefault(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->alamat()->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat utama tidak dapat diubah karena Anda hanya memiliki satu alamat.',
            ], 422);
        }

        DB::transaction(function () use ($user, $id, &$alamat) {

            $alamat = $user->alamat()->findOrFail($id);

            $user->alamat()
                ->where('is_default', true)
                ->update([
                    'is_default' => false,
                ]);

            $alamat->update([
                'is_default' => true,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Alamat utama berhasil diperbarui.',
            'alamat' => $alamat->id,
        ]);
    }
}
