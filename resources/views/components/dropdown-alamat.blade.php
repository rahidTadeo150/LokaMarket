
@props([
    'provinsi' => [],
    'selectedProvinsi' => null,
    'selectedKota' => null,
    'selectedKecamatan' => null,
    'selectedRajaongkirLokasi' => null,
    'selectedKodePos' => null,
])

@php
    $currentProvinsi = old('provinsi', $selectedProvinsi);
    $currentKota = old('kota', $selectedKota);
    $currentKecamatan = old('kecamatan', $selectedKecamatan);
    $currentRajaongkirLokasi = old('rajaongkir_lokasi_id', $selectedRajaongkirLokasi);
    $currentKodePos = old('kode_pos', $selectedKodePos);
@endphp

<div class="dropdown-alamat"
    data-selected-provinsi="{{ $currentProvinsi ?? '' }}"
    data-selected-kota="{{ $currentKota ?? '' }}"
    data-selected-kecamatan="{{ $currentKecamatan ?? '' }}"
    data-selected-rajaongkir-lokasi="{{ $currentRajaongkirLokasi ?? '' }}">

    <label class="mb-2 block text-sm font-bold text-[#3B2115]">
        Lokasi
        <span class="text-red-500">*</span>
    </label>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div>
            <label for="provinsi"
                class="mb-2 block text-xs font-semibold text-[#72594B]">
                Provinsi
            </label>

            <div class="relative">
                <i class="fa-solid fa-map absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#B49D8E]"></i>

                <select id="provinsi"
                    name="provinsi"
                    class="w-full appearance-none rounded-xl border border-[#EEDDD0] bg-[#FFFCF9] py-3.5 pl-11 pr-10 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                    <option value="">Pilih Provinsi</option>

                    @foreach ($provinsi as $item)
                        <option value="{{ $item->id }}"
                            @selected((string) $currentProvinsi === (string) $item->id)>
                            {{ $item->nama }}
                        </option>
                    @endforeach

                </select>

                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#B49D8E]"></i>
            </div>

            <p id="provinsi-error"
                class="mt-2 hidden text-xs font-medium text-red-500"></p>
        </div>

        <div>
            <label for="kota"
                class="mb-2 block text-xs font-semibold text-[#72594B]">
                Kota / Kabupaten
            </label>

            <div class="relative">
                <i class="fa-solid fa-city absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#B49D8E]"></i>

                <select id="kota"
                    name="kota"
                    class="w-full appearance-none rounded-xl border border-[#EEDDD0] bg-[#F8F3EF] py-3.5 pl-11 pr-10 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100 disabled:cursor-not-allowed disabled:text-[#A89588]"
                    disabled>

                    <option value="">Pilih Kota / Kabupaten</option>
                </select>

                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#B49D8E]"></i>
            </div>

            <p id="kota-error"
                class="mt-2 hidden text-xs font-medium text-red-500"></p>
        </div>

        <div>
            <label for="kecamatan"
                class="mb-2 block text-xs font-semibold text-[#72594B]">
                Kecamatan
            </label>

            <div class="relative">
                <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#B49D8E]"></i>

                <select id="kecamatan"
                    name="kecamatan"
                    class="w-full appearance-none rounded-xl border border-[#EEDDD0] bg-[#F8F3EF] py-3.5 pl-11 pr-10 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100 disabled:cursor-not-allowed disabled:text-[#A89588]"
                    disabled>

                    <option value="">Pilih Kecamatan</option>
                </select>

                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#B49D8E]"></i>
            </div>

            <p id="kecamatan-error"
                class="mt-2 hidden text-xs font-medium text-red-500"></p>
        </div>

        <div>
            <label for="rajaongkir_lokasi_id"
                class="mb-2 block text-xs font-semibold text-[#72594B]">
                Kelurahan / Desa
            </label>

            <div class="relative">
                <i class="fa-solid fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#B49D8E]"></i>

                <select id="rajaongkir_lokasi_id"
                    name="rajaongkir_lokasi_id"
                    class="w-full appearance-none rounded-xl border border-[#EEDDD0] bg-[#F8F3EF] py-3.5 pl-11 pr-10 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100 disabled:cursor-not-allowed disabled:text-[#A89588]"
                    disabled>

                    <option value="">Pilih Kelurahan / Desa</option>
                </select>

                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#B49D8E]"></i>
            </div>

            <p id="rajaongkir-lokasi-error"
                class="mt-2 hidden text-xs font-medium text-red-500"></p>
        </div>

        <div>
            <label for="kode_pos"
                class="mb-2 block text-xs font-semibold text-[#72594B]">
                Kode Pos
            </label>

            <div class="relative">
                <i class="fa-solid fa-envelopes-bulk absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#B49D8E]"></i>

                <input type="text"
                    id="kode_pos"
                    name="kode_pos"
                    value="{{ $currentKodePos }}"
                    placeholder="Kode pos otomatis"
                    readonly
                    class="w-full rounded-xl border border-[#EEDDD0] bg-[#F8F3EF] py-3.5 pl-11 pr-4 text-sm text-[#3B2115] outline-none cursor-not-allowed">
            </div>

            <p class="mt-2 text-xs text-[#A89588]">
                Kode pos terisi otomatis setelah kelurahan dipilih.
            </p>
        </div>

    </div>
</div>
