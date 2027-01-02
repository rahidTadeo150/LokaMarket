@extends('layouts.seller')

@section('title', 'Edit Produk - LokaMarket')

@section('content')

<main class="min-h-screen bg-[#FFFBF2] px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#F9BA32] to-[#3DA652] p-6 sm:p-8">

            <div class="pointer-events-none absolute -right-10 -top-16 h-52 w-52 rounded-full bg-white/30 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-20 right-40 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>

            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <span class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/70 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#008779]">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Manajemen Produk
                    </span>

                    <p class="text-2xl font-extrabold tracking-tight text-[#102A24] sm:text-3xl">
                        Edit Produk
                    </p>

                    <p class="mt-2 max-w-xl text-xs leading-6 text-[#102A24] sm:text-sm">
                        Perbarui informasi produk yang kamu jual agar tetap akurat dan menarik bagi pelanggan.
                    </p>
                </div>

                <a href="{{ route('seller.produk') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/60 bg-white px-4 py-3 text-xs font-bold text-[#102A24] shadow-sm transition hover:border-white hover:text-[#008779]">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

            </div>
        </section>

        <x-alert-session/>

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4">

                <p class="font-bold text-red-700">
                    Validasi gagal. Periksa data berikut:
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form id="editProdukForm"
            action="{{ route('seller.editProduk.update', ['slug' => $produk->slug]) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">

                <div class="space-y-6">

                    <section class="rounded-2xl border border-[#E8E5D9] bg-white p-5 shadow-sm sm:p-7">

                        <div class="mb-6 flex items-center gap-3 border-b border-[#E8E5D9] pb-5">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F9BA32]/20 text-[#008779]">
                                <i class="fa-solid fa-box-open text-lg"></i>
                            </div>

                            <div>
                                <p class="text-base font-bold text-[#102A24]">
                                    Informasi Produk
                                </p>

                                <p class="mt-1 text-xs text-[#8A7467]">
                                    Informasi dasar produk yang dijual.
                                </p>
                            </div>

                        </div>

                        <div class="space-y-5">

                            <div>

                                <label for="namaProduk" class="mb-2 block text-xs font-semibold text-[#102A24]">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                    id="namaProduk"
                                    name="nama"
                                    value="{{ old('nama', $produk->nama) }}"
                                    required
                                    placeholder="Masukkan nama produk"
                                    class="w-full rounded-xl border border-[#E8E5D9] bg-white px-4 py-3 text-sm text-[#102A24] outline-none transition placeholder:text-[#B8A79B] focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">

                                <p class="mt-2 text-[11px] text-[#8A7467]">
                                    Gunakan nama yang jelas dan mudah dipahami pelanggan.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <div>

                                    <label for="kategori" class="mb-2 block text-xs font-semibold text-[#102A24]">
                                        Kategori <span class="text-red-500">*</span>
                                    </label>

                                    <select id="kategori"
                                        name="kategori_id"
                                        required
                                        class="w-full rounded-xl border border-[#E8E5D9] bg-white px-4 py-3 text-sm text-[#102A24] outline-none transition focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">

                                        @foreach ($kategori as $item)
                                            <option
                                                value="{{ $item->id }}"
                                                @selected(old('kategori_id', $produk->kategori_id) == $item->id)>
                                                {{ $item->nama }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                                <div>

                                    <label for="harga" class="mb-2 block text-xs font-semibold text-[#102A24]">
                                        Harga Produk <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">

                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-[#8A7467]">
                                            Rp
                                        </span>

                                        <input type="number"
                                            id="harga"
                                            name="harga"
                                            value="{{ old('harga', $produk->harga) }}"
                                            min="0"
                                            required
                                            class="w-full rounded-xl border border-[#E8E5D9] bg-white py-3 pl-11 pr-4 text-sm text-[#102A24] outline-none transition focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">

                                    </div>

                                    <p id="hargaPreview" class="mt-2 text-[11px] font-medium text-[#008779]">
                                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                    </p>

                                </div>

                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <div>

                                    <label for="stok" class="mb-2 block text-xs font-semibold text-[#102A24]">
                                        Stok Produk <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">

                                        <input type="number"
                                            id="stok"
                                            name="stok"
                                            value="{{ old('stok', $produk->stok) }}"
                                            min="0"
                                            required
                                            class="w-full rounded-xl border border-[#E8E5D9] bg-white px-4 py-3 pr-16 text-sm text-[#102A24] outline-none transition focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">

                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#8A7467]">
                                            Pcs
                                        </span>

                                    </div>

                                    <p class="mt-2 text-[11px] text-[#8A7467]">
                                        Masukkan jumlah stok yang tersedia.
                                    </p>

                                </div>
                                
                                <div>
                                    
                                    <label for="berat_input" class="mb-2 block text-sm font-bold text-[#102A24]">
                                        Berat produk <span class="text-[#008779]">*</span>
                                    </label>

                                    <div
                                        class="flex overflow-hidden rounded-2xl border border-[#E8E5D9] bg-[#FFFBF2] transition focus-within:border-[#008779] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#008779]/10">

                                        <input type="number"
                                            id="berat_input"
                                            name="berat_input"
                                            value="{{ old('berat_input', $produk->berat) }}"
                                            required
                                            min="1"
                                            step="any"
                                            inputmode="decimal"
                                            placeholder="500"
                                            class="min-w-0 w-full bg-transparent px-4 py-3.5 text-sm text-[#102A24] outline-none placeholder:text-[#B8A79B]">

                                        <select
                                            id="berat_satuan"
                                            name="berat_satuan"
                                            class="border-l border-[#E8E5D9] bg-[#F9BA32]/15 px-3 text-sm font-bold text-[#72594B] outline-none">

                                            <option value="gram"
                                                {{ old('berat_satuan', 'gram') === 'gram' ? 'selected' : '' }}>
                                                Gram
                                            </option>

                                            <option value="kg"
                                                {{ old('berat_satuan') === 'kg' ? 'selected' : '' }}>
                                                Kg
                                            </option>
                                        </select>

                                    </div>

                                    <input type="hidden"
                                        id="berat"
                                        name="berat"
                                        value="{{ old('berat', $produk->berat) }}">

                                    <p id="berat-error" class="mt-2 hidden text-sm font-medium text-red-600"></p>

                                    <p id="berat-hint" class="mt-2 text-xs text-[#8A7467]">
                                        Berat satu produk, termasuk kemasan jika diperlukan.
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-[#008779]">
                                        Berat untuk ongkir:
                                        <span id="berat-konversi">
                                            {{ number_format($produk->berat, 0, ',', '.') }} gram
                                        </span>
                                    </p>

                                </div>

                            </div>

                            <div>

                                <label class="mb-2 block text-xs font-semibold text-[#102A24]">
                                    ID Produk
                                </label>

                                <div class="flex items-center justify-between rounded-xl border border-[#E8E5D9] bg-[#FFFBF2] px-4 py-3 text-sm text-[#8A7467]">

                                    <span>PRD-{{ str_pad($produk->id, 6, '0', STR_PAD_LEFT) }}</span>

                                    <i class="fa-solid fa-lock text-[11px]"></i>

                                </div>

                            </div>

                            <div>

                                <div class="mb-2 flex items-center justify-between gap-3">

                                    <label for="deskripsi" class="text-xs font-semibold text-[#102A24]">
                                        Deskripsi Produk <span class="text-red-500">*</span>
                                    </label>

                                    <span id="jumlahKarakter" class="text-[10px] text-[#8A7467]">
                                        {{ mb_strlen(old('deskripsi', $produk->deskripsi ?? '')) }}/500
                                    </span>

                                </div>

                                <textarea id="deskripsi"
                                    name="deskripsi"
                                    rows="5"
                                    maxlength="500"
                                    required
                                    placeholder="Jelaskan detail produk..."
                                    class="w-full resize-y rounded-xl border border-[#E8E5D9] bg-white px-4 py-3 text-sm leading-6 text-[#102A24] outline-none transition placeholder:text-[#B8A79B] focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                                <p class="mt-2 text-[11px] text-[#8A7467]">
                                    Jelaskan bahan, keunggulan, ukuran, atau informasi penting lainnya.
                                </p>

                            </div>

                        </div>

                    </section>

                    <section class="rounded-2xl border border-[#E8E5D9] bg-white p-5 shadow-sm sm:p-7">

                        <div class="mb-6 flex items-center gap-3 border-b border-[#E8E5D9] pb-5">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F9BA32]/20 text-[#008779]">
                                <i class="fa-solid fa-images text-lg"></i>
                            </div>

                            <div>
                                <p class="text-base font-bold text-[#102A24]">
                                    Foto Produk
                                </p>

                                <p class="mt-1 text-xs text-[#8A7467]">
                                    Atur thumbnail utama dan foto preview produk.
                                </p>
                            </div>

                        </div>

                        <div class="space-y-6">

                            <div>

                                <div class="mb-3 flex items-center justify-between gap-3">

                                    <div>
                                        <p class="text-sm font-bold text-[#102A24]">
                                            Thumbnail Utama
                                        </p>

                                        <p class="mt-1 text-xs text-[#8A7467]">
                                            Foto utama yang mewakili produk.
                                        </p>
                                    </div>

                                    <span class="rounded-full bg-[#F9BA32]/20 px-3 py-1 text-[10px] font-bold text-[#008779]">
                                        Utama
                                    </span>

                                </div>

                                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                                    <div class="relative h-48 w-full overflow-hidden rounded-2xl border border-[#E8E5D9] bg-[#FFFBF2] sm:h-44 sm:w-52 sm:shrink-0">

                                        <img
                                            id="previewThumbnail"
                                            src="{{ $produk->thumbnail?->foto ? asset('storage/' . $produk->thumbnail->foto) : 'https://placehold.co/400x400/FFF3E2/E85D04?text=Thumbnail' }}"
                                            alt="{{ $produk->nama }}"
                                            class="h-48 w-full rounded-xl object-cover">

                                        <span class="absolute left-3 top-3 rounded-lg bg-white/90 px-2.5 py-1.5 text-[10px] font-bold text-[#72594B] shadow-sm">
                                            <i class="fa-solid fa-star mr-1 text-[#F9BA32]"></i>
                                            Thumbnail
                                        </span>

                                        <button
                                            type="button"
                                            id="hapusThumbnail"
                                            class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 text-red-500 shadow-sm transition hover:bg-red-50"
                                            title="Hapus thumbnail baru">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>

                                    </div>

                                    <div class="flex-1">

                                        <p class="text-sm font-bold text-[#102A24]">
                                            Ganti thumbnail produk
                                        </p>

                                        <p class="mt-2 text-xs leading-6 text-[#8A7467]">
                                            Pilih gambar yang paling menarik karena gambar ini menjadi representasi utama produk.
                                        </p>

                                        <input type="file"
                                            id="inputThumbnail"
                                            name="thumbnail"
                                            accept="image/jpeg,image/png,image/webp"
                                            class="hidden">

                                        <button type="button"
                                            id="btnThumbnail"
                                            class="mt-4 inline-flex items-center gap-2 rounded-xl border border-[#F9BA32]/50 bg-white px-4 py-2.5 text-xs font-bold text-[#008779] transition hover:bg-[#F9BA32]/10">
                                            <i class="fa-solid fa-upload"></i>
                                            Pilih Thumbnail
                                        </button>

                                        <p class="mt-3 text-[10px] leading-5 text-[#8A7467]">
                                            JPG, PNG, atau WEBP. Maksimal 2 MB.
                                        </p>

                                        <p id="namaThumbnail" class="mt-1 break-all text-[11px] font-medium text-[#3DA652]"></p>

                                    </div>

                                </div>

                            </div>

                            <div class="border-t border-dashed border-[#E8E5D9]"></div>

                            <div>

                                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                    <div>
                                        <p class="text-sm font-bold text-[#102A24]">
                                            Foto Preview Produk
                                        </p>

                                        <p class="mt-1 text-xs text-[#8A7467]">
                                            Hapus foto lama atau tambahkan foto pengganti.
                                        </p>
                                    </div>

                                    <span id="jumlahFotoPreview"
                                        class="w-fit rounded-full bg-[#F9BA32]/20 px-3 py-1.5 text-[10px] font-bold text-[#008779]">
                                        {{ $produk->preview->count() }}/4 foto
                                    </span>

                                </div>

                                <div id="gridFotoPreview" class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                                    @foreach ($produk->preview as $foto)

                                        <div class="preview-item group relative aspect-square overflow-hidden rounded-xl border border-[#E8E5D9] bg-[#FFFBF2]"
                                            data-foto-id="{{ $foto->id }}">

                                            <img src="{{ asset('storage/' . $foto->foto) }}"
                                                alt="Foto preview {{ $produk->nama }}"
                                                class="preview-foto h-full w-full object-cover">

                                            <button type="button"
                                                class="hapus-foto absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 text-red-500 shadow-sm hover:bg-red-50"
                                                title="Hapus foto preview"
                                                aria-label="Hapus foto preview">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>

                                            <span class="nomor-foto absolute bottom-2 left-2 rounded-md bg-black/60 px-2 py-1 text-[9px] font-bold text-white"></span>

                                        </div>

                                    @endforeach

                                    <button type="button"
                                        id="btnTambahFoto"
                                        class="flex aspect-square flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#F9BA32]/60 bg-[#F9BA32]/10 text-[#008779] transition hover:border-[#008779] hover:bg-[#008779]/5">

                                        <i class="fa-solid fa-plus text-xl"></i>

                                        <span class="mt-2 text-xs font-bold">
                                            Tambah Foto
                                        </span>

                                    </button>

                                </div>

                                <div id="fotoDihapusContainer"></div>

                                <input type="file"
                                    id="inputFotoPreview"
                                    name="foto_preview[]"
                                    accept="image/jpeg,image/png,image/webp"
                                    multiple
                                    class="hidden">

                                <p class="mt-4 text-[10px] leading-5 text-[#8A7467]">
                                    Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto.
                                    Maksimal 4 foto preview setelah perubahan disimpan.
                                </p>

                                <p id="pesanFotoPreview" class="mt-2 hidden text-xs font-medium text-red-500"></p>

                                @error('foto_preview')
                                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                @enderror

                                @error('foto_preview.*')
                                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                @enderror

                            </div>

                        </div>

                    </section>

                </div>

                <div class="space-y-6">

                    <section class="rounded-2xl border border-[#E8E5D9] bg-white p-5 shadow-sm">

                        <div class="mb-5 flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#3DA652]/10 text-[#3DA652]">
                                <i class="fa-solid fa-toggle-on text-lg"></i>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-[#102A24]">
                                    Status Produk
                                </p>

                                <p class="mt-1 text-[11px] text-[#8A7467]">
                                    Atur visibilitas produk.
                                </p>
                            </div>

                        </div>

                        <div id="statusContainer"
                            class="flex items-center justify-between rounded-xl border border-[#3DA652]/20 bg-[#3DA652]/5 p-4">

                            <div class="pr-3">

                                <p id="statusLabel" class="text-xs font-bold text-[#3DA652]">
                                    Produk Aktif
                                </p>

                                <p id="statusKeterangan" class="mt-1 text-[10px] leading-5 text-[#72594B]">
                                    Produk dapat dilihat pelanggan.
                                </p>

                            </div>

                            <label class="relative inline-flex shrink-0 cursor-pointer items-center">

                                <input type="hidden" name="is_active" value="0">

                                <input id="statusAktif"
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    class="peer sr-only"
                                    @checked((bool) old('is_active', $produk->is_active))>

                                <span class="relative h-6 w-11 rounded-full bg-gray-200 transition peer-checked:bg-[#3DA652]">

                                    <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></span>

                                </span>

                            </label>

                        </div>

                    </section>

                    <section class="rounded-2xl border border-[#E8E5D9] bg-white p-5 shadow-sm">

                        <p class="mb-5 text-sm font-bold text-[#102A24]">
                            Ringkasan Produk
                        </p>

                        <div class="space-y-4">

                            <div class="flex items-start justify-between gap-3">

                                <span class="text-xs text-[#8A7467]">
                                    Nama Toko
                                </span>

                                <span class="text-right text-xs font-semibold text-[#102A24]">
                                    {{ $produk->toko?->nama_toko ?? '-' }}
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-3">

                                <span class="text-xs text-[#8A7467]">
                                    Kategori
                                </span>

                                <span id="ringkasanKategori" class="text-right text-xs font-semibold text-[#102A24]">
                                    {{ $produk->kategori?->nama ?? '-' }}
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-3">

                                <span class="text-xs text-[#8A7467]">
                                    Harga
                                </span>

                                <span id="ringkasanHarga" class="text-right text-xs font-bold text-[#008779]">
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-3">

                                <span class="text-xs text-[#8A7467]">
                                    Stok
                                </span>

                                <span id="ringkasanStok" class="text-right text-xs font-semibold text-[#102A24]">
                                    {{ number_format($produk->stok, 0, ',', '.') }} Pcs
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-3">

                                <span class="text-xs text-[#8A7467]">
                                    Berat
                                </span>

                                <span id="ringkasanBerat" class="text-right text-xs font-semibold text-[#102A24]">
                                    {{ number_format($produk->berat, 0, ',', '.') }} Gram
                                </span>

                            </div>

                            <div class="border-t border-dashed border-[#E8E5D9] pt-4">

                                <p class="text-[10px] leading-5 text-[#8A7467]">
                                    Ringkasan akan diperbarui saat kamu mengubah informasi di formulir.
                                </p>

                            </div>

                        </div>

                    </section>

                    <section class="rounded-2xl border border-[#F9BA32]/30 bg-gradient-to-br from-[#F9BA32]/15 to-[#3DA652]/10 p-5">

                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#008779] shadow-sm">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>

                        <h3 class="text-sm font-bold text-[#102A24]">
                            Tips Produk
                        </h3>

                        <ul class="mt-3 space-y-3 text-xs leading-5 text-[#72594B]">

                            <li class="flex gap-2">
                                <i class="fa-solid fa-circle-check mt-1 text-[#3DA652]"></i>
                                Gunakan nama produk yang mudah dicari.
                            </li>

                            <li class="flex gap-2">
                                <i class="fa-solid fa-circle-check mt-1 text-[#3DA652]"></i>
                                Pastikan harga dan stok selalu sesuai.
                            </li>

                            <li class="flex gap-2">
                                <i class="fa-solid fa-circle-check mt-1 text-[#3DA652]"></i>
                                Tambahkan deskripsi yang informatif.
                            </li>

                            <li class="flex gap-2">
                                <i class="fa-solid fa-circle-check mt-1 text-[#3DA652]"></i>
                                Masukkan berat produk dengan benar untuk perhitungan ongkir.
                            </li>

                        </ul>

                    </section>

                </div>

            </div>

            <div class="sticky bottom-0 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-[#E8E5D9] bg-white/95 p-4 shadow-lg backdrop-blur sm:flex-row sm:items-center sm:justify-between sm:px-6">

                <p class="hidden text-xs text-[#8A7467] sm:block">
                    <i class="fa-solid fa-shield-halved mr-1 text-[#3DA652]"></i>
                    Periksa kembali informasi sebelum menyimpan.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row">

                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E8E5D9] bg-white px-5 py-3 text-xs font-bold text-[#72594B] transition hover:bg-[#FFFBF2]">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#008779] px-6 py-3 text-xs font-bold text-white shadow-lg shadow-[#008779]/20 transition hover:bg-[#006D63] active:scale-[.98]">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </form>

    </div>
</main>


@endsection
