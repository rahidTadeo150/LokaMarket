@extends('layouts.admin')

@section('title', 'Dashboard Admin - LokaMarket')

@section('page-heading', 'Dashboard')

@section('content')

    
    <section class="relative mb-7 overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-lg shadow-orange-900/10 sm:p-8">

        <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full border-[35px] border-white/[0.08]"></div>
        <div class="pointer-events-none absolute -bottom-24 right-40 h-56 w-56 rounded-full bg-orange-300/20 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/3 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-7 lg:flex-row lg:items-center">

            <div class="max-w-2xl">

                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                    </span>

                    <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-orange-50">
                        LokaMarket Administration
                    </span>
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                    Dashboard Admin
                </h1>

                <p class="mt-3 max-w-lg text-xs leading-6 text-orange-50/90 sm:text-sm">
                    Selamat datang di pusat kendali LokaMarket.
                    Pantau aktivitas pengguna, kelola toko, dan awasi perkembangan marketplace
                    melalui satu dashboard.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">

                    <a href="{{ route('admin.pengajuanToko') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-orange-600 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-orange-50">
                        <i class="fa-solid fa-clipboard-check"></i>
                        Periksa Pengajuan
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>

                    <span class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                        Administrator
                    </span>

                </div>
            </div>

            <div class="relative hidden shrink-0 items-center justify-center lg:flex">

                <div class="relative flex h-40 w-40 items-center justify-center rounded-[2rem] border border-white/20 bg-white/10 shadow-2xl backdrop-blur-md">

                    <div class="absolute inset-3 rounded-[1.5rem] border border-white/10"></div>

                    <div class="relative flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-orange-500 shadow-xl shadow-orange-950/20">
                        <i class="fa-solid fa-chart-pie text-4xl"></i>
                    </div>

                    <div class="absolute -right-5 top-5 flex h-11 w-11 items-center justify-center rounded-2xl border border-white/20 bg-white text-emerald-500 shadow-lg">
                        <i class="fa-solid fa-arrow-trend-up text-lg"></i>
                    </div>

                    <div class="absolute -bottom-4 -left-5 flex h-11 w-11 items-center justify-center rounded-2xl border border-white/20 bg-white text-orange-500 shadow-lg">
                        <i class="fa-solid fa-store text-lg"></i>
                    </div>

                </div>

                <div class="absolute -bottom-5 -right-16 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 shadow-lg backdrop-blur-md">
                    <p class="text-[9px] font-medium text-orange-100">
                        Marketplace Management
                    </p>
                    <p class="mt-0.5 text-xs font-extrabold text-white">
                        LokaMarket
                    </p>
                </div>

            </div>

        </div>
    </section>


    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-medium text-[#A58E81]">
                        Total Pengguna
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ $totalPengguna }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-users"></i>
                </div>

            </div>

        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-medium text-[#A58E81]">
                        Total Toko
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ $totalToko }}
                    </p>
                    <p class="mt-2 text-xs font-semibold text-green-600">
                        <i class="fa-solid fa-arrow-trend-up mr-1"></i>
                        +8 toko baru
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-store"></i>
                </div>

            </div>

        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-medium text-[#A58E81]">
                        Total Produk
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ $totalProduk }}
                    </p>
                    <p class="mt-2 text-xs font-semibold text-green-600">
                        <i class="fa-solid fa-arrow-trend-up mr-1"></i>
                        +124 produk
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-box-open"></i>
                </div>

            </div>

        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-medium text-[#A58E81]">
                        Pengajuan Toko
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ $totalPengajuan }}
                    </p>
                    @if ($totalPengajuan > 0)
                        <p class="mt-2 text-xs font-semibold text-orange-600">
                            <i class="fa-solid fa-clock mr-1"></i>
                            Perlu diperiksa
                        </p>
                    @else
                        <p class="mt-2 text-xs font-semibold text-green-600">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            Tidak ada yang perlu diperiksa
                        </p>
                    @endif
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm xl:col-span-2">

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-sm font-bold text-[#3B2115]">
                        Aktivitas LokaMarket
                    </h2>

                    <p class="mt-1 text-[11px] text-[#A58E81]">
                        Statistik aktivitas pengguna selama 6 bulan terakhir
                    </p>

                </div>

                <button type="button"
                        class="flex items-center gap-2 rounded-lg border border-orange-100 px-3 py-2 text-[10px] font-semibold text-[#72594B] hover:bg-orange-50">
                    2026
                    <i class="fa-solid fa-chevron-down text-[8px]"></i>
                </button>

            </div>

            <div class="mt-8 flex h-64 items-end gap-3 border-b border-orange-100 px-2">

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-200 transition hover:bg-orange-300"
                        style="height: 35%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Jan
                    </p>
                </div>

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-300 transition hover:bg-orange-400"
                        style="height: 48%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Feb
                    </p>
                </div>

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-400 transition hover:bg-orange-500"
                        style="height: 42%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Mar
                    </p>
                </div>

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-500 transition hover:bg-orange-600"
                        style="height: 60%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Apr
                    </p>
                </div>

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-500 transition hover:bg-orange-600"
                        style="height: 75%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Mei
                    </p>
                </div>

                <div class="flex h-full flex-1 flex-col justify-end">
                    <div class="rounded-t-lg bg-orange-600 transition hover:bg-orange-700"
                        style="height: 88%;">
                    </div>
                    <p class="mt-2 text-center text-[9px] text-[#A58E81]">
                        Jun
                    </p>
                </div>

            </div>

            <div class="mt-5 flex items-center justify-between">

                <div>
                    <p class="text-[10px] text-[#A58E81]">
                        Pengguna aktif
                    </p>
                    <p class="mt-1 text-sm font-bold text-[#3B2115]">
                        1.084 pengguna
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-[10px] text-[#A58E81]">
                        Pertumbuhan
                    </p>
                    <p class="mt-1 text-sm font-bold text-green-600">
                        +18,4%
                    </p>
                </div>

            </div>

        </div>

        <div class="flex h-full flex-col rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-bold text-[#3B2115]">
                        Pengajuan Toko
                    </p>
                    <p class="mt-1 text-[11px] text-[#A58E81]">
                        Menunggu pemeriksaan
                    </p>
                </div>

                <a href="{{ route('admin.pengajuanToko') }}"
                class="text-[10px] font-bold text-orange-500 transition hover:text-orange-600">
                    Lihat semua
                </a>

            </div>


            <div class="mt-5 flex-1 space-y-3">

                @forelse ($pengajuanToko as $pengajuan)

                <div class="flex items-center gap-3 rounded-xl border border-orange-100 p-3 transition hover:border-orange-200 hover:bg-orange-50/40">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-store text-sm"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-[#3B2115]">
                            {{ $pengajuan->nama_toko }}
                        </p>
                        <p class="mt-1 truncate text-[10px] text-[#A58E81]">
                            {{ $pengajuan->user->username ?? 'Pengguna' }}
                        </p>
                    </div>

                    <span class="shrink-0 rounded-full bg-yellow-100 px-2 py-1 text-[8px] font-bold text-yellow-700">
                        Pending
                    </span>

                </div>

                @empty

                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-orange-100 bg-orange-50/30 px-4 py-8 text-center">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-orange-300 shadow-sm">
                        <i class="fa-solid fa-store-slash"></i>
                    </div>

                    <p class="mt-3 text-xs font-bold text-[#3B2115]">
                        Tidak Ada Pengajuan
                    </p>

                    <p class="mt-1 text-[10px] leading-5 text-[#A58E81]">
                        Belum ada pengajuan toko yang menunggu pemeriksaan.
                    </p>

                </div>

                @endforelse

            </div>

            @if ($pengajuanToko->count() > 0)

                <a href="{{ route('admin.pengajuanToko') }}"
                class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-orange-50 py-3 text-[10px] font-bold text-orange-600 transition hover:bg-orange-100">
                    Periksa Pengajuan
                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                </a>

            @endif

        </div>

    </div>

    <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-2">

        <div class="rounded-2xl border border-orange-100 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-orange-100 px-5 py-4">

                <div>
                    <h2 class="text-sm font-bold text-[#3B2115]">
                        Pesanan Terbaru
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A58E81]">
                        Aktivitas pesanan terbaru
                    </p>
                </div>

                <a href="#"
                class="text-[10px] font-bold text-orange-500 hover:text-orange-600">
                    Lihat semua
                </a>

            </div>

            <div class="divide-y divide-orange-50">

                <div class="flex items-center gap-3 px-5 py-4">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-bag-shopping text-xs"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#3B2115]">
                            #LM-10245
                        </p>
                        <p class="mt-1 text-[9px] text-[#A58E81]">
                            Rina • Geprek WW
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs font-bold text-[#3B2115]">
                            Rp85.000
                        </p>
                        <span class="text-[9px] font-semibold text-green-600">
                            Selesai
                        </span>
                    </div>

                </div>

            </div>

        </div>

        <div class="rounded-2xl border border-orange-100 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-orange-100 px-5 py-4">

                <div>
                    <h2 class="text-sm font-bold text-[#3B2115]">
                        Toko Terbaru
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A58E81]">
                        Toko yang baru bergabung
                    </p>
                </div>

                <a href="#"
                class="text-[10px] font-bold text-orange-500 hover:text-orange-600">
                    Lihat semua
                </a>

            </div>

            <div class="divide-y divide-orange-50">

                <div class="flex items-center gap-3 px-5 py-4">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-store text-xs"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#3B2115]">
                            Geprek WW
                        </p>
                        <p class="mt-1 text-[9px] text-[#A58E81]">
                            Budi Santoso • 24 Produk
                        </p>
                    </div>

                    <span class="rounded-full bg-green-100 px-2 py-1 text-[8px] font-bold text-green-700">
                        Aktif
                    </span>

                </div>

            </div>

        </div>

    </div>

@endsection