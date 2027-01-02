@extends('layouts.seller')

@section('title', 'Dashboard Toko - LokaMarket')

@section('content')

<main class="min-h-screen bg-[#FFFBF2] px-4 py-6 text-[#102A24] sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl space-y-7">

        <section class="px-10 py-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-[#3DA652]"></span>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#C27D44]">
                        Seller Center
                    </p>
                </div>

                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                    Dashboard Toko
                </h1>

                <p class="mt-1 text-sm text-[#C27D44]">
                    Pantau performa dan aktivitas tokomu hari ini.
                </p>

            </div>

            <div class="flex items-center gap-3">

                <div class="hidden items-center gap-2 rounded-xl border border-[#F9BA32]/30 bg-white px-4 py-3 text-xs font-semibold text-[#C27D44] sm:flex">
                    <i class="fa-regular fa-calendar text-[#008779]"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>

            </div>

        </section>

        <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#F9BA32] to-[#3DA652] p-5 shadow-sm sm:p-8">

            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-[#F9BA32]/20 blur-3xl"></div>

            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-52 w-52 rounded-full bg-[#3DA652]/30 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">

                <div class="flex min-w-0 items-start gap-4">

                    <div class="relative flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border-4 border-[#F9BA32] bg-white text-2xl text-[#008779] shadow-lg sm:h-20 sm:w-20">
                        @if (!empty($toko->foto_profil))
                            <img src="{{ asset('storage/' . $toko->foto_profil) }}"
                                alt="{{ $toko->nama_toko }}"
                                class="absolute h-full w-full object-cover"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                            <i class="fa-solid fa-store hidden"></i>
                        @else
                            <i class="fa-solid fa-store"></i>
                        @endif
                    </div>

                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-semibold text-white">
                                Selamat datang kembali,
                            </p>
                        </div>

                        <h2 class="mt-1 wrap-break-words text-2xl font-black tracking-tight text-white sm:text-3xl">
                            {{ $toko->nama_toko ?? 'Toko Saya' }}
                        </h2>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-[#FFFBF2]">
                            Kelola pesanan, pantau penjualan, dan kembangkan bisnismu bersama LokaMarket.
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-semibold text-[#FFFBF2]">

                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-white"></i>
                                {{ Str::title($toko->kecamatan->nama ?? '-') }},
                                {{ Str::title($toko->kota->nama ?? '-') }}
                            </span>

                        </div>

                    </div>

                </div>

                <div class="flex shrink-0 flex-wrap gap-3">

                    <a href="{{ route('seller.produk') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/80 bg-white/90 px-4 py-3 text-sm font-bold text-[#102A24] shadow-sm transition hover:bg-white">
                        <i class="fa-solid fa-store"></i>
                        Lihat katalog
                    </a>

                    <a href="{{ route('seller.editToko') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F9BA32] px-4 py-3 text-sm font-bold text-[#102A24] shadow-md shadow-black/10 transition hover:-translate-y-0.5 hover:bg-[#E8A91E]">
                        <i class="fa-solid fa-gear"></i>
                        Kelola Toko
                    </a>

                </div>

            </div>

            <div class="relative mt-7 grid grid-cols-2 gap-3 border-t border-white/20 pt-5 sm:grid-cols-4">

                <div class="group relative overflow-hidden rounded-2xl border border-white/30 bg-white/15 p-4 transition duration-200 hover:-translate-y-1 hover:bg-white/25">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white">
                            Total Penjualan
                        </span>

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>

                    <p class="mt-4 text-xl font-black tracking-tight text-white sm:text-2xl">
                        Rp{{ number_format($statistik['total_penjualan'] ?? 0, 0, ',', '.') }}
                    </p>

                    <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-white/20">
                        <div class="h-full w-full rounded-full bg-white"></div>
                    </div>

                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-white/30 bg-white/15 p-4 transition duration-200 hover:-translate-y-1 hover:bg-white/25">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white">
                            Total Pesanan
                        </span>

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                    </div>

                    <p class="mt-4 text-xl font-black tracking-tight text-white sm:text-2xl">
                        {{ number_format($statistik['total_pesanan'] ?? 0) }}
                    </p>

                    <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-white/20">
                        <div class="h-full w-full rounded-full bg-white"></div>
                    </div>

                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-white/30 bg-white/15 p-4 transition duration-200 hover:-translate-y-1 hover:bg-white/25">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white">
                            Total Produk
                        </span>

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>

                    <p class="mt-4 text-xl font-black tracking-tight text-white sm:text-2xl">
                        {{ number_format($statistik['total_produk'] ?? 0) }}
                    </p>

                    <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-white/20">
                        <div class="h-full w-full rounded-full bg-white"></div>
                    </div>

                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-white/30 bg-white/15 p-4 transition duration-200 hover:-translate-y-1 hover:bg-white/25">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white">
                            Produk Aktif
                        </span>

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>

                    <p class="mt-4 text-xl font-black tracking-tight text-white sm:text-2xl">
                        {{ number_format($statistik['produk_aktif'] ?? 0) }}
                    </p>

                    <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-white/20">
                        <div class="h-full w-full rounded-full bg-white"></div>
                    </div>

                </div>

            </div>

        </section>

        <section class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

            <div>
                <h2 class="text-xl font-black tracking-tight sm:text-2xl">
                    Ringkasan Performa
                </h2>
                <p class="mt-1 text-sm text-[#C27D44]">
                    Gambaran aktivitas dan perkembangan toko.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#F9BA32]/30 bg-white px-3.5 py-2.5 text-xs font-semibold text-[#C27D44] shadow-sm">
                <i class="fa-regular fa-calendar text-[#008779]"></i>
                Periode bulan ini
            </span>

        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @php
                $kpi = [
                    [
                        'label' => 'Total Penjualan',
                        'nilai' => 'Rp' . number_format($statistik['total_penjualan'], 0, ',', '.'),
                        'icon' => 'fa-wallet',
                        'warna' => 'orange',
                        'keterangan' => 'Penjualan bulan ini',
                    ],
                    [
                        'label' => 'Total Pesanan',
                        'nilai' => number_format($statistik['total_pesanan']),
                        'icon' => 'fa-receipt',
                        'warna' => 'blue',
                        'keterangan' => 'Pesanan bulan ini',
                    ],
                    [
                        'label' => 'Produk Aktif',
                        'nilai' => number_format($statistik['produk_aktif']),
                        'icon' => 'fa-box',
                        'warna' => 'green',
                        'keterangan' => 'Produk yang ditampilkan',
                    ],
                    [
                        'label' => 'Pesanan Selesai',
                        'nilai' => number_format($statistik['pesanan_selesai']),
                        'icon' => 'fa-circle-check',
                        'warna' => 'amber',
                        'keterangan' => 'Total pesanan selesai bulan ini',
                    ],
                ];
            @endphp

            @foreach ($kpi as $item)
                <div class="group rounded-2xl border border-[#F9BA32]/30 bg-white p-5 shadow-[0_4px_24px_rgba(16,42,36,0.04)] transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl
                            @if ($item['warna'] === 'orange') bg-[#008779]/10 text-[#008779]
                            @elseif ($item['warna'] === 'blue') bg-[#008779]/10 text-[#008779]
                            @elseif ($item['warna'] === 'green') bg-[#3DA652]/10 text-[#3DA652]
                            @else bg-[#F9BA32]/15 text-[#C27D44] @endif">
                            <i class="fa-solid {{ $item['icon'] }} text-lg"></i>
                        </div>
                    </div>

                    <p class="mt-5 text-sm font-medium text-[#C27D44]">
                        {{ $item['label'] }}
                    </p>

                    <p class="mt-1 text-2xl font-black tracking-tight text-[#102A24]">
                        {{ $item['nilai'] }}
                    </p>

                    <p class="mt-2 text-xs text-[#C27D44]">
                        {{ $item['keterangan'] }}
                    </p>

                </div>
            @endforeach

        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-5">

            <div class="rounded-3xl border border-[#F9BA32]/30 bg-white p-5 shadow-sm sm:p-6 xl:col-span-3">

                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">

                    <div>

                        <div class="flex items-center gap-2">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#008779]/10 text-[#008779]">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>

                            <div>
                                <h3 class="text-base font-extrabold sm:text-lg">Grafik Penjualan</h3>
                                <p class="mt-0.5 text-xs text-[#C27D44]">Performa penjualan tokomu</p>
                            </div>

                        </div>

                    </div>

                    <select id="periodeGrafik"
                            class="rounded-xl border border-[#F9BA32] bg-[#FFFBF2] px-3 py-2.5 text-xs font-semibold text-[#102A24] outline-none transition focus:border-[#008779] focus:ring-4 focus:ring-[#008779]/10">
                        <option value="7">7 hari terakhir</option>
                    </select>

                </div>

                <div class="mt-6 rounded-2xl bg-[#FFFBF2] p-3 sm:p-4">

                    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">

                        <div>

                            <p class="text-xs font-medium text-[#C27D44]">Total penjualan</p>

                            <p class="mt-1 text-2xl font-black tracking-tight text-[#102A24]">
                                Rp{{ number_format($totalPenjualanGrafik, 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                    <div class="relative h-52 sm:h-60">

                        <div class="absolute inset-0 flex flex-col justify-between">

                            @foreach (['Rp1 jt', 'Rp750 rb', 'Rp500 rb', 'Rp250 rb', 'Rp0'] as $label)
                                <div class="flex h-0 items-center">

                                    <span class="w-12 shrink-0 text-[9px] text-[#C27D44]">
                                        {{ $label }}
                                    </span>

                                    <div class="flex-1 border-t border-dashed border-[#F9BA32]"></div>

                                </div>
                            @endforeach

                        </div>

                        <div class="absolute inset-y-0 left-12 right-1">

                            <svg viewBox="0 0 600 200"
                                class="h-full w-full overflow-visible"
                                preserveAspectRatio="none"
                                role="img"
                                aria-label="Grafik penjualan dummy selama tujuh hari">

                                <defs>
                                    <linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#008779" stop-opacity="0.24"/>
                                        <stop offset="100%" stop-color="#008779" stop-opacity="0.01"/>
                                    </linearGradient>
                                </defs>

                                <path d="{{ $grafikAreaPath }}"
                                    fill="url(#salesFill)"/>

                                <path d="{{ $grafikLinePath }}"
                                    fill="none"
                                    stroke="#008779"
                                    stroke-width="4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    vector-effect="non-scaling-stroke"/>

                                @foreach ($grafik as $point)
                                    <circle
                                        cx="{{ $point['x'] }}"
                                        cy="{{ $point['y'] }}"
                                        r="5"
                                        fill="#FFFFFF"
                                        stroke="#008779"
                                        stroke-width="3"
                                        vector-effect="non-scaling-stroke">
                                        <title>{{ $point['nilai'] }}</title>
                                    </circle>
                                @endforeach

                            </svg>

                        </div>

                    </div>

                    <div class="ml-12 mt-3 flex justify-between text-[10px] font-semibold text-[#C27D44]">
                        @foreach ($hari as $namaHari)
                            <span>{{ $namaHari }}</span>
                        @endforeach
                    </div>

                </div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">

                    <div class="flex items-center gap-2 text-xs text-[#C27D44]">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#008779]"></span>
                        Nilai penjualan
                    </div>

                    <a href="{{ route('seller.laporan') }}"
                        class="text-xs font-bold text-[#008779] transition hover:text-[#006F63]">
                        Lihat laporan lengkap
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>

                </div>

            </div>

            <div class="flex flex-col rounded-3xl border border-[#F9BA32]/30 bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">

                <div class="flex items-center justify-between gap-3">

                    <div>

                        <div class="flex items-center gap-2">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#008779]/10 text-[#008779]">
                                <i class="fa-solid fa-receipt"></i>
                            </div>

                            <div>
                                <h3 class="text-base font-extrabold sm:text-lg">Pesanan Terbaru</h3>
                                <p class="mt-0.5 text-xs text-[#C27D44]">Aktivitas transaksi terbaru</p>
                            </div>

                        </div>

                    </div>

                    <a href="{{ route('seller.pesanan') }}" class="shrink-0 text-xs font-bold text-[#008779] hover:underline">
                        Lihat semua
                    </a>

                </div>

                <div class="mt-5 flex-1 divide-y divide-[#F9BA32]">

                    @forelse ($pesanan as $item)
                        <div class="flex items-center gap-3 py-4 first:pt-0 last:pb-0">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl
                                @if ($item->status === 'menunggu_pembayaran')
                                    bg-[#008779]/10 text-[#008779]
                                @elseif (in_array($item->status, ['dibayar', 'diproses']))
                                    bg-[#008779]/10 text-[#008779]
                                @elseif ($item->status === 'selesai')
                                    bg-[#3DA652]/10 text-[#3DA652]
                                @else
                                    bg-[#C27D44]/10 text-[#C27D44]
                                @endif">

                                <i class="fa-solid fa-receipt"></i>

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">

                                    <p class="text-xs font-extrabold text-[#102A24]">
                                        Pesanan #{{ $item->pesanan_id }}
                                    </p>

                                    <span class="rounded-full px-2 py-0.5 text-[9px] font-bold
                                        @if ($item->status === 'menunggu_pembayaran')
                                            bg-[#008779]/10 text-[#008779]
                                        @elseif (in_array($item->status, ['dibayar', 'diproses']))
                                            bg-[#008779]/10 text-[#008779]
                                        @elseif ($item->status === 'selesai')
                                            bg-[#3DA652]/10 text-[#3DA652]
                                        @else
                                            bg-[#C27D44]/10 text-[#C27D44]
                                        @endif">

                                        {{ ucwords(str_replace('_', ' ', $item->status)) }}
                                    </span>

                                </div>

                                <p class="mt-1 text-xs font-semibold text-[#102A24]">
                                    Total transaksi
                                </p>

                                <p class="mt-1 text-[10px] text-[#C27D44]">
                                    {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                </p>

                            </div>

                            <p class="shrink-0 text-xs font-extrabold text-[#102A24]">
                                Rp{{ number_format($item->total_penjual, 0, ',', '.') }}
                            </p>

                        </div>
                    @empty
                        <div class="py-10 text-center">

                            <i class="fa-solid fa-receipt text-3xl text-[#C27D44]"></i>

                            <p class="mt-3 text-sm font-bold text-[#102A24]">
                                Belum ada pesanan
                            </p>

                            <p class="mt-1 text-xs text-[#C27D44]">
                                Pesanan terbaru akan muncul di sini.
                            </p>

                        </div>
                    @endforelse

                </div>

                <a href="{{ route('seller.pesanan') }}"
                    class="mt-auto flex w-full items-center justify-center gap-2 rounded-xl border border-[#F9BA32] bg-[#FFFBF2] px-4 py-3 text-xs font-bold text-[#008779] transition hover:border-[#008779] hover:bg-[#008779]/10">
                    Kelola Pesanan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </section>

        <section>

            <div class="mb-4">
                <h3 class="text-lg font-extrabold sm:text-xl">Status Pesanan</h3>
                <p class="mt-1 text-xs text-[#C27D44]">
                    Ringkasan pesanan berdasarkan status.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                @foreach ($ringkasanPesanan as $item)
                    <div class="group rounded-2xl border border-[#F9BA32]/30 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

                        <div class="flex items-start justify-between gap-4">

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl
                                @if ($item['warna'] === 'blue') bg-[#008779]/10 text-[#008779]
                                @elseif ($item['warna'] === 'orange') bg-[#008779]/10 text-[#008779]
                                @else bg-[#3DA652]/10 text-[#3DA652] @endif">
                                <i class="fa-solid {{ $item['icon'] }} text-lg"></i>
                            </div>

                            <span class="rounded-full bg-[#FFFBF2] px-3 py-1 text-[10px] font-bold text-[#C27D44]">
                                Ringkasan
                            </span>

                        </div>

                        <p class="mt-5 text-sm font-bold text-[#102A24]">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-1 text-3xl font-black tracking-tight text-[#102A24]">
                            {{ $item['jumlah'] }}
                        </p>

                        <p class="mt-2 text-xs text-[#C27D44]">
                            {{ $item['deskripsi'] }}
                        </p>

                        <a href="{{ route('seller.pesanan') }}"
                            class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-[#008779] transition group-hover:gap-3">
                            Lihat pesanan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>
                @endforeach

            </div>

        </section>

        <section class="rounded-3xl border border-[#F9BA32]/30 bg-white p-5 shadow-sm sm:p-6">

            <div>

                <h3 class="text-lg font-extrabold">Akses Cepat</h3>

                <p class="mt-1 text-xs text-[#C27D44]">
                    Pintasan untuk aktivitas toko sehari-hari.
                </p>

            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">

                <a href="{{ route('seller.produk.FormTambahProduk') }}"
                    class="group rounded-2xl border border-[#F9BA32] bg-[#FFFBF2] p-4 transition hover:border-[#008779] hover:bg-[#008779]/10">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#008779]/10 text-[#008779] transition group-hover:bg-[#008779] group-hover:text-white">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <p class="mt-3 text-sm font-bold">Tambah Produk</p>
                    <p class="mt-1 text-[11px] text-[#C27D44]">Masukkan produk baru</p>
                </a>

                <a href="{{ route('seller.produk') }}"
                    class="group rounded-2xl border border-[#F9BA32] bg-[#FFFBF2] p-4 transition hover:border-[#008779] hover:bg-[#008779]/10">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#008779]/10 text-[#008779] transition group-hover:bg-[#008779] group-hover:text-white">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <p class="mt-3 text-sm font-bold">Kelola Produk</p>
                    <p class="mt-1 text-[11px] text-[#C27D44]">Atur katalog dan stok</p>
                </a>

                <a href="{{ route('seller.pesanan') }}"
                    class="group rounded-2xl border border-[#F9BA32] bg-[#FFFBF2] p-4 transition hover:border-[#3DA652] hover:bg-[#3DA652]/10">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#3DA652]/10 text-[#3DA652] transition group-hover:bg-[#3DA652] group-hover:text-white">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <p class="mt-3 text-sm font-bold">Kelola Pesanan</p>
                    <p class="mt-1 text-[11px] text-[#C27D44]">Periksa transaksi masuk</p>
                </a>

                <a href="{{ route('seller.laporan') }}"
                    class="group rounded-2xl border border-[#F9BA32] bg-[#FFFBF2] p-4 transition hover:border-[#C27D44] hover:bg-[#C27D44]/10">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#C27D44]/10 text-[#C27D44] transition group-hover:bg-[#C27D44] group-hover:text-white">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                    <p class="mt-3 text-sm font-bold">Laporan Penjualan</p>
                    <p class="mt-1 text-[11px] text-[#C27D44]">Tinjau performa toko</p>
                </a>

            </div>

        </section>

    </div>

</main>
@endsection