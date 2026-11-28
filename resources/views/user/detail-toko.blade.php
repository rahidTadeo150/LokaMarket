
@extends('layouts.customer')

@section('title', $toko->nama_toko . ' - LokaMarket')

@section('content')

<main class="min-h-screen bg-[#FFF9F2] pb-16">

    <div class="mx-auto max-w-7xl space-y-7 px-4 py-6 sm:px-6 lg:px-8">

        {{-- NAVIGASI --}}
        <div class="flex items-center justify-between gap-3">

            <a href="{{ route('cust.pilihanProduk') }}"
               class="group inline-flex items-center gap-2.5 text-sm font-semibold text-[#72594B] transition hover:text-orange-600">

                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#F1DCC8] bg-white shadow-sm transition group-hover:border-orange-300 group-hover:bg-orange-50">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </span>

                Kembali ke produk
            </a>

            <span class="hidden items-center gap-2 rounded-full border border-green-200 bg-green-50 px-3.5 py-2 text-[11px] font-bold text-green-800 sm:inline-flex">
                <i class="fa-solid fa-shield-halved"></i>
                Belanja aman di LokaMarket
            </span>

        </div>

        {{-- HEADER TOKO --}}
        <section class="relative isolate overflow-hidden rounded-[30px] border border-orange-100 bg-white shadow-sm">

            {{-- BANNER --}}
            <div class="relative h-44 overflow-hidden bg-gradient-to-br from-[#9F310B] via-[#E85D16] to-[#FFAA45] sm:h-56">

                {{-- DEKORASI --}}
                <div class="absolute -right-16 -top-28 h-80 w-80 rounded-full border-[35px] border-white/10"></div>
                <div class="absolute -right-4 -top-16 h-56 w-56 rounded-full bg-orange-300/20 blur-2xl"></div>
                <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-yellow-300/20 blur-2xl"></div>
                <div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full border-[25px] border-white/10"></div>

                {{-- ORNAMEN --}}
                <div class="absolute right-8 top-8 rotate-12 text-white/15 sm:right-20">
                    <i class="fa-solid fa-bag-shopping text-6xl sm:text-8xl"></i>
                </div>

                <div class="absolute bottom-5 left-7 text-white/15 sm:bottom-8 sm:left-12">
                    <i class="fa-solid fa-store text-6xl sm:text-8xl"></i>
                </div>

                {{-- LABEL BANNER --}}
                <div class="absolute left-5 top-5 sm:left-8 sm:top-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/20 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur-md">
                        <i class="fa-solid fa-store"></i>
                        LokaMarket Store
                    </span>
                </div>

                <div class="absolute bottom-5 right-5 hidden sm:block">
                    <span class="rounded-full border border-white/25 bg-black/15 px-4 py-2 text-[10px] font-bold tracking-wide text-white backdrop-blur-md">
                        Dukung Produk UMKM Indonesia
                    </span>
                </div>

            </div>

            {{-- INFORMASI TOKO --}}
            <div class="relative px-5 pb-6 sm:px-8 sm:pb-8">

                <div class="-mt-12 flex flex-col gap-5 sm:-mt-14 sm:flex-row sm:items-end sm:justify-between">

                    {{-- LOGO DAN IDENTITAS --}}
                    <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-end">

                        {{-- FOTO TOKO --}}
                        <div class="relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-[26px] border-[5px] border-white bg-orange-50 shadow-lg sm:h-28 sm:w-28">

                            @if ($toko->foto_profil)
                                <img
                                    src="{{ asset('storage/' . $toko->foto_profil) }}"
                                    alt="{{ $toko->nama_toko }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <i class="fa-solid fa-store text-4xl text-orange-500"></i>
                            @endif

                            <span class="absolute bottom-1 right-1 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-green-600 text-white shadow-sm">
                                <i class="fa-solid fa-check text-[9px]"></i>
                            </span>

                        </div>

                        {{-- NAMA DAN STATUS --}}
                        <div class="min-w-0 pb-1">

                            {{-- NAMA TOKO --}}
                            <h1 class="mt-18 break-words text-xl font-extrabold leading-tight tracking-tight text-[#2B160D] sm:text-2xl lg:text-3xl">
                                {{ $toko->nama_toko }}
                            </h1>

                            {{-- INFORMASI TOKO --}}
                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-[13px] font-medium text-[#72594B]">

                                <span class="inline-flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-orange-600"></i>
                                    Bergabung {{ $toko->created_at?->translatedFormat('F Y') ?? '-' }}
                                </span>

                                @if ($toko->kecamatan || $toko->kota)
                                    <span class="inline-flex items-center gap-2">
                                        <i class="fa-solid fa-location-dot text-orange-600"></i>
                                        {{ $toko->kecamatan->nama ?? $toko->kota->nama ?? '-' }}
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>

                    {{-- TOMBOL CHAT DESKTOP --}}
                    <div class="hidden shrink-0 sm:block">

                        <a href="{{ route('cust.chat.mulai', $toko->id) }}"
                           class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 hover:shadow-orange-500/30">

                            <i class="fa-solid fa-comments"></i>
                            Chat Toko
                            <i class="fa-solid fa-arrow-right text-xs"></i>

                        </a>

                    </div>

                </div>

                {{-- TOMBOL CHAT MOBILE --}}
                <div class="mt-5 sm:hidden">

                    <a href="{{ route('cust.chat.mulai', $toko->id) }}"
                       class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-orange-500/20 transition active:scale-[0.98]">

                        <i class="fa-solid fa-comments"></i>
                        Chat Toko
                        <i class="fa-solid fa-arrow-right text-xs"></i>

                    </a>

                </div>

                {{-- DESKRIPSI TOKO --}}
                @if ($toko->deskripsi)

                    <div class="mt-6 border-t border-dashed border-[#F1DCC8] pt-5">

                        <div class="flex items-center gap-2">

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                                <i class="fa-solid fa-circle-info text-sm"></i>
                            </span>

                            <h2 class="text-sm font-extrabold text-[#321609]">
                                Tentang Toko
                            </h2>

                        </div>

                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-[#72594B]">
                            {{ $toko->deskripsi }}
                        </p>

                    </div>

                @endif

            </div>

        </section>

        {{-- STATISTIK TOKO --}}
        <section class="space-y-4">

            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-orange-700">
                    Ringkasan toko
                </span>

                <h2 class="mt-1 text-xl font-black tracking-tight text-[#321609] sm:text-2xl">
                    Statistik Toko
                </h2>
            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-3">

                {{-- PRODUK TERSEDIA --}}
                <div class="rounded-2xl border border-[#F1DCC8] bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                        <i class="fa-solid fa-box-open text-lg"></i>
                    </div>

                    <p class="mt-4 text-2xl font-black text-[#321609]">
                        {{ number_format($jumlahProduk, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#72594B]">
                        Produk tersedia
                    </p>

                </div>

                {{-- TOTAL STOK --}}
                <div class="rounded-2xl border border-[#F1DCC8] bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <i class="fa-solid fa-cubes-stacked text-lg"></i>
                    </div>

                    <p class="mt-4 text-2xl font-black text-[#321609]">
                        {{ number_format($totalStok, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#72594B]">
                        Total stok tersedia
                    </p>

                </div>

                {{-- LAMA BERGABUNG --}}
                <div class="col-span-2 rounded-2xl border border-[#F1DCC8] bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5 lg:col-span-1">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <i class="fa-solid fa-calendar-check text-lg"></i>
                    </div>

                    <p class="mt-4 text-lg font-black text-[#321609]">
                        {{ $toko->created_at?->translatedFormat('F Y') ?? '-' }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#72594B]">
                        Bergabung di LokaMarket
                    </p>

                </div>

            </div>

        </section>

        {{-- INFORMASI LOKASI --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- LOKASI --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#F1DCC8] bg-white p-5 shadow-sm">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div class="min-w-0">

                    <h3 class="text-sm font-extrabold text-[#321609]">
                        Lokasi Toko
                    </h3>

                    <p class="mt-2 break-words text-xs leading-6 text-[#72594B]">

                        {{ $toko->alamat_lengkap ?? 'Alamat toko belum tersedia.' }}

                        @if ($toko->kecamatan || $toko->kota || $toko->provinsi)

                            <br>

                            {{ $toko->kecamatan->nama ?? '' }}
                            {{ $toko->kota->nama ?? '' }}
                            {{ $toko->provinsi->nama ?? '' }}

                        @endif

                    </p>

                </div>

            </div>

            {{-- KONTAK --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#F1DCC8] bg-white p-5 shadow-sm">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div class="min-w-0">

                    <h3 class="text-sm font-extrabold text-[#321609]">
                        Kontak Penjual
                    </h3>

                    <p class="mt-2 break-all text-xs leading-6 text-[#72594B]">
                        {{ $toko->no_telepon ?? 'Kontak toko belum tersedia.' }}
                    </p>

                </div>

            </div>

        </section>

        {{-- DAFTAR PRODUK --}}
        <section class="space-y-5">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                <div>

                    <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-orange-700">
                        Koleksi toko
                    </span>

                    <h2 class="mt-1 text-xl font-black tracking-tight text-[#321609] sm:text-2xl">
                        Semua Produk
                    </h2>

                    <p class="mt-1 text-sm font-medium text-[#72594B]">
                        Temukan produk menarik dari {{ $toko->nama_toko }}.
                    </p>

                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-orange-200 bg-orange-100 px-4 py-2 text-xs font-extrabold text-[#B9380B]">
                    <i class="fa-solid fa-box-open"></i>
                    {{ number_format($jumlahProduk, 0, ',', '.') }} Produk
                </span>

            </div>

            @if ($produk->count() > 0)

                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">

                    @foreach ($produk as $item)

                        <x-card-produk :produk="$item" />

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                @if ($produk->hasPages())

                    <div class="rounded-2xl border border-[#F1DCC8] bg-white px-4 py-5">
                        {{ $produk->links() }}
                    </div>

                @endif

            @else

                {{-- PRODUK KOSONG --}}
                <div class="rounded-[28px] border border-dashed border-orange-200 bg-white px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-400">
                        <i class="fa-solid fa-box-open text-2xl"></i>
                    </div>

                    <h3 class="mt-4 text-base font-extrabold text-[#321609]">
                        Belum Ada Produk
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-xs leading-6 text-[#72594B]">
                        Toko ini belum memiliki produk yang tersedia saat ini.
                    </p>

                    <a href="{{ route('cust.pilihanProduk') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:brightness-105">

                        Jelajahi Produk Lain
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            @endif

        </section>

        {{-- BANNER DUKUNG UMKM --}}
        <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#9F310B] via-[#E85D16] to-[#FF922E] px-6 py-9 shadow-sm sm:px-8 lg:px-10">

            {{-- DEKORASI --}}
            <div class="pointer-events-none absolute -right-12 -top-20 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-20 left-1/3 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>

            <div class="relative flex flex-col items-center justify-between gap-6 md:flex-row">

                <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/25 bg-white/15 text-white">
                        <i class="fa-solid fa-heart text-3xl"></i>
                    </div>

                    <div>

                        <h2 class="text-xl font-extrabold text-white sm:text-2xl">
                            Dukung UMKM Lokal
                        </h2>

                        <p class="mt-2 max-w-lg text-sm leading-6 text-orange-50">
                            Belanja produk lokal dan bantu kembangkan usaha UMKM Indonesia.
                        </p>

                    </div>

                </div>

                <a href="{{ route('cust.pilihanProduk') }}"
                   class="shrink-0 rounded-full bg-white px-6 py-3 text-sm font-extrabold text-[#B9380B] shadow-sm transition hover:-translate-y-0.5 hover:bg-orange-50">

                    Jelajahi Produk
                    <i class="fa-solid fa-arrow-right ml-1"></i>

                </a>

            </div>

        </section>

    </div>

</main>

@endsection
