
@extends('layouts.admin')

@section('title', 'Statistik - LokaMarket')
@section('page-heading', 'Statistik & Monitoring')

@section('content')

<div class="space-y-7">

    <x-alert-session />

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm sm:p-8">
        <div class="relative z-10 max-w-2xl">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                <i class="fa-solid fa-chart-pie text-xl"></i>
            </div>

            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-100">
                LokaMarket Administration
            </p>

            <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                Statistik & Monitoring
            </h1>

            <p class="mt-2 max-w-xl text-xs leading-6 text-orange-50 sm:text-sm">
                Pantau performa keuangan marketplace, aktivitas penjual,
                pencairan dana, dan perkembangan pesanan secara terpusat.
            </p>
        </div>

        <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

        <div class="absolute bottom-5 right-6 hidden text-7xl text-white/10 sm:block">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </section>

    <section class="space-y-4">

        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-orange-500"></span>
                    <h2 class="text-base font-extrabold text-[#3B2115]">
                        Ringkasan Keuangan
                    </h2>
                </div>

                <p class="mt-1 text-xs text-[#A58E81]">
                    Gambaran keseluruhan saldo dan pendapatan marketplace.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#A58E81]">
                <i class="fa-solid fa-circle-info mr-1"></i>
                Data seluruh penjual
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="group rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#8D776A]">Saldo Tersedia</p>
                        <h3 class="mt-3 text-xl font-extrabold tracking-tight text-emerald-600 sm:text-2xl">
                            Rp{{ number_format((float) $saldoTersedia, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:scale-110">
                        <i class="fa-solid fa-wallet text-lg"></i>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-3">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-arrow-up text-[10px]"></i>
                    </span>
                    <p class="text-[10px] text-[#A58E81]">Dana siap ditarik penjual</p>
                </div>
            </div>

            <div class="group rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#8D776A]">Saldo Pending</p>
                        <h3 class="mt-3 text-xl font-extrabold tracking-tight text-amber-600 sm:text-2xl">
                            Rp{{ number_format((float) $saldoPending, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition group-hover:scale-110">
                        <i class="fa-solid fa-clock text-lg"></i>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-3">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-hourglass-half text-[10px]"></i>
                    </span>
                    <p class="text-[10px] text-[#A58E81]">Dana dalam proses</p>
                </div>
            </div>

            <div class="group rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#8D776A]">Saldo Ditahan</p>
                        <h3 class="mt-3 text-xl font-extrabold tracking-tight text-blue-600 sm:text-2xl">
                            Rp{{ number_format((float) $saldoDitahan, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:scale-110">
                        <i class="fa-solid fa-lock text-lg"></i>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-3">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-shield-halved text-[10px]"></i>
                    </span>
                    <p class="text-[10px] text-[#A58E81]">Dana belum dilepaskan</p>
                </div>
            </div>

            <div class="group rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#8D776A]">Total Komisi</p>
                        <h3 class="mt-3 text-xl font-extrabold tracking-tight text-orange-600 sm:text-2xl">
                            Rp{{ number_format((float) $totalKomisi, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 transition group-hover:scale-110">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-3">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                        <i class="fa-solid fa-coins text-[10px]"></i>
                    </span>
                    <p class="text-[10px] text-[#A58E81]">Akumulasi komisi tercatat</p>
                </div>
            </div>

        </div>

        <div class="relative overflow-hidden rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">
            <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#8D776A]">
                        Total Saldo Penjual LokaMarket
                    </p>

                    <h3 class="mt-2 text-2xl font-extrabold tracking-tight text-[#3B2115] sm:text-3xl">
                        Rp{{ number_format((float) $totalSaldoPenjual, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 max-w-xl text-[10px] leading-5 text-[#A58E81]">
                        Gabungan saldo tersedia, pending, dan ditahan.
                        Angka ini bukan saldo rekening bank marketplace.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-building-columns text-2xl"></i>
                </div>
            </div>

            <div class="absolute -right-8 -top-10 h-36 w-36 rounded-full bg-orange-50/80"></div>
        </div>

    </section>

    <section class="space-y-4">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-orange-500"></span>
                    <h2 class="text-base font-extrabold text-[#3B2115]">
                        Monitoring Withdraw
                    </h2>
                </div>

                <p class="mt-1 text-xs text-[#A58E81]">
                    Ringkasan permintaan pencairan saldo penjual.
                </p>
            </div>

            <a href="{{ route('admin.withdraw') }}"
                class="inline-flex w-fit items-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-orange-600">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                Kelola Withdraw
            </a>
        </div>

        <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">

            <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold text-[#8D776A] sm:text-xs">Total Pengajuan</span>
                    <i class="fa-solid fa-file-invoice text-orange-400"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-[#3B2115]">
                    {{ number_format($totalWithdraw) }}
                </h3>
                <p class="mt-1 text-[10px] text-[#A58E81]">Seluruh pengajuan</p>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold text-[#8D776A] sm:text-xs">Menunggu Persetujuan</span>
                    <i class="fa-solid fa-clock text-amber-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-amber-600">
                    {{ number_format($totalMenunggu) }}
                </h3>
                <p class="mt-1 text-[10px] text-[#A58E81]">Perlu ditinjau admin</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold text-[#8D776A] sm:text-xs">Menunggu Transfer</span>
                    <i class="fa-solid fa-building-columns text-blue-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-blue-600">
                    {{ number_format($totalDisetujui) }}
                </h3>
                <p class="mt-1 text-[10px] text-[#A58E81]">Perlu diproses transfer</p>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold text-[#8D776A] sm:text-xs">Transfer Berhasil</span>
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-emerald-600">
                    {{ number_format($totalBerhasil) }}
                </h3>
                <p class="mt-1 text-[10px] text-[#A58E81]">Berhasil dicairkan</p>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            <div class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                <div>
                    <p class="text-xs font-medium text-[#8D776A]">Nominal Withdraw Berhasil</p>
                    <h3 class="mt-2 text-xl font-extrabold text-emerald-600">
                        Rp{{ number_format((float) $nominalWithdrawBerhasil, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-money-bill-transfer text-lg"></i>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div>
                    <p class="text-xs font-medium text-[#8D776A]">Nominal Menunggu Transfer</p>
                    <h3 class="mt-2 text-xl font-extrabold text-blue-600">
                        Rp{{ number_format((float) $nominalMenungguTransfer, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-hourglass-half text-lg"></i>
                </div>
            </div>

        </div>

        <div class="flex items-center justify-between rounded-2xl border border-red-100 bg-red-50/50 p-5">
            <div>
                <p class="text-xs font-semibold text-red-700">Pengajuan Ditolak / Gagal</p>
                <h3 class="mt-2 text-2xl font-extrabold text-red-600">
                    {{ number_format($totalDitolak) }}
                </h3>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-600">
                <i class="fa-solid fa-circle-xmark text-xl"></i>
            </div>
        </div>

    </section>

    <section id="monitoring-pesanan" class="scroll-mt-6 space-y-4">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-orange-500"></span>
                    <h2 class="text-base font-extrabold text-[#3B2115]">
                        Monitoring Pesanan
                    </h2>
                </div>

                <p class="mt-1 text-xs text-[#A58E81]">
                    Pantau perkembangan pesanan pelanggan berdasarkan status.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-orange-50 px-3 py-2 text-[10px] font-bold text-orange-600">
                <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                {{ number_format($totalMonitoringPesanan) }} Pesanan Toko
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

            <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#8D776A]">Pesanan Utama</p>
                    <i class="fa-solid fa-cart-shopping text-orange-400"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-[#3B2115]">
                    {{ number_format($totalPesanan) }}
                </h3>
            </div>

            <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#8D776A]">Pesanan Toko</p>
                    <i class="fa-solid fa-store text-orange-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-orange-600">
                    {{ number_format($totalMonitoringPesanan) }}
                </h3>
            </div>

            <div class="rounded-2xl border border-indigo-100 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#8D776A]">Sedang Dikirim</p>
                    <i class="fa-solid fa-truck-fast text-indigo-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-indigo-600">
                    {{ number_format($jumlahPesananPerStatus['dikirim'] ?? 0) }}
                </h3>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#8D776A]">Pesanan Selesai</p>
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                </div>
                <h3 class="mt-3 text-2xl font-extrabold text-emerald-600">
                    {{ number_format($jumlahPesananPerStatus['selesai'] ?? 0) }}
                </h3>
            </div>

        </div>

        <div class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

            <div class="border-b border-orange-100 bg-[#FFFCF9] px-4 pt-4">
                <div class="flex gap-2 overflow-x-auto pb-4 hide-scrollbar">

                    @foreach ($tabsPesanan as $key => $tab)

                        <a href="{{ route('admin.statistik', ['tab' => $key]) }}#monitoring-pesanan"
                            data-tab-pesanan
                            class="inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-3 text-[10px] font-bold transition duration-200
                            {{ $tabPesanan === $key
                                ? 'bg-orange-500 text-white shadow-md shadow-orange-200'
                                : 'border border-orange-100 bg-white text-[#72594B] hover:border-orange-300 hover:bg-orange-50' }}">

                            <i class="fa-solid {{ $tab['icon'] }}"></i>

                            {{ $tab['label'] }}

                            <span class="rounded-md px-2 py-1 text-[9px]
                                {{ $tabPesanan === $key
                                    ? 'bg-white/20 text-white'
                                    : 'bg-orange-50 text-orange-600' }}">
                                {{ number_format(
                                    $key === 'semua'
                                        ? $totalMonitoringPesanan
                                        : ($jumlahPesananPerStatus[$key] ?? 0)
                                ) }}
                            </span>

                        </a>

                    @endforeach

                </div>
            </div>

            <div class="flex flex-col gap-3 border-b border-orange-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-[#3B2115]">
                        {{ $tabsPesanan[$tabPesanan]['label'] ?? 'Semua Pesanan' }}
                    </h3>

                    <p class="mt-1 text-[10px] text-[#A58E81]">
                        Daftar pesanan berdasarkan status yang dipilih.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-list-ul text-xs"></i>
                    </span>

                    <div>
                        <p class="text-sm font-extrabold text-[#3B2115]">
                            {{ number_format($monitoringPesanan->total()) }}
                        </p>
                        <p class="text-[9px] text-[#A58E81]">Total data</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px]">

                    <thead class="bg-[#FFF9F4]">
                        <tr class="text-left">
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Pesanan</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Pelanggan</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Toko</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Total Penjual</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Nomor Resi</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Tanggal</th>
                            <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-orange-50">

                        @forelse ($monitoringPesanan as $item)

                            <tr class="transition-colors duration-150 hover:bg-[#FFFCF9]">

                                <td class="px-5 py-4">
                                    <p class="text-xs font-extrabold text-[#3B2115]">
                                        {{ $item->nomor_pesanan }}
                                    </p>
                                    <p class="mt-1 text-[9px] text-[#A58E81]">
                                        ID Toko #{{ $item->id }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[10px] font-bold text-orange-600">
                                            {{ strtoupper(substr($item->username ?? 'P', 0, 1)) }}
                                        </div>

                                        <span class="text-xs font-semibold text-[#3B2115]">
                                            {{ $item->username ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                                            <i class="fa-solid fa-store text-xs"></i>
                                        </div>

                                        <span class="text-xs font-semibold text-[#3B2115]">
                                            {{ $item->nama_toko ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="text-xs font-extrabold text-[#3B2115]">
                                        Rp{{ number_format((float) $item->total_penjual, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($item->nomor_resi)
                                        <p class="text-xs font-semibold text-[#3B2115]">
                                            {{ $item->nomor_resi }}
                                        </p>

                                        @if ($item->dikirim_at)
                                            <p class="mt-1 text-[9px] text-[#A58E81]">
                                                Dikirim:
                                                {{ \Carbon\Carbon::parse($item->dikirim_at)->format('d M Y H:i') }}
                                            </p>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-[10px] text-[#A58E81]">
                                            <i class="fa-solid fa-minus"></i>
                                            Belum tersedia
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-[10px] font-semibold text-[#72594B]">
                                        {{ $item->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-[9px] text-[#A58E81]">
                                        {{ $item->created_at?->format('H:i') ?? '-' }} WIB
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-lg px-2.5 py-1.5 text-[9px] font-bold ring-1 ring-inset
                                        {{ $warnaStatusPesanan[$item->status] ?? 'bg-gray-50 text-gray-600 ring-gray-200' }}">
                                        {{ $labelStatusPesanan[$item->status] ?? ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-400">
                                        <i class="fa-solid fa-box-open text-2xl"></i>
                                    </div>

                                    <h3 class="mt-4 text-sm font-extrabold text-[#3B2115]">
                                        Belum Ada Pesanan
                                    </h3>

                                    <p class="mt-1 text-xs text-[#A58E81]">
                                        Tidak ditemukan pesanan dengan status ini.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            @if ($monitoringPesanan->hasPages())

                <div class="flex flex-col gap-3 border-t border-orange-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-[10px] text-[#A58E81]">
                        Menampilkan {{ $monitoringPesanan->firstItem() ?? 0 }}
                        - {{ $monitoringPesanan->lastItem() ?? 0 }}
                        dari {{ $monitoringPesanan->total() }} pesanan
                    </p>

                    <div>
                        {{ $monitoringPesanan
                            ->withQueryString()
                            ->fragment('monitoring-pesanan')
                            ->links()
                        }}
                    </div>

                </div>

            @endif

        </div>

    </section>

    <section class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-orange-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-money-bill-transfer text-xs"></i>
                    </span>

                    <h2 class="text-sm font-extrabold text-[#3B2115]">
                        Tracking Transfer Penjual
                    </h2>
                </div>

                <p class="mt-2 text-[10px] text-[#A58E81]">
                    Sepuluh pengajuan withdraw terbaru.
                </p>
            </div>

            <a href="{{ route('admin.withdraw') }}"
                class="inline-flex w-fit items-center gap-2 text-xs font-bold text-orange-600 transition hover:text-orange-700">
                Lihat semua
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px]">

                <thead class="bg-[#FFF9F4]">
                    <tr class="text-left">
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Nomor Withdraw</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Toko</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Nominal</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Rekening Tujuan</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Referensi Transfer</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-orange-50">

                    @forelse ($riwayatWithdraw as $item)

                        <tr class="transition-colors hover:bg-[#FFFCF9]">

                            <td class="px-5 py-4">
                                <p class="text-xs font-extrabold text-[#3B2115]">
                                    {{ $item->nomor_penarikan }}
                                </p>
                                <p class="mt-1 text-[9px] text-[#A58E81]">
                                    {{ $item->created_at?->format('d M Y H:i') ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                                        <i class="fa-solid fa-store text-xs"></i>
                                    </div>

                                    <span class="text-xs font-semibold text-[#3B2115]">
                                        {{ $item->saldoPenjual?->toko?->nama_toko ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-xs font-extrabold text-[#3B2115]">
                                    Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-xs font-semibold text-[#3B2115]">
                                    {{ $item->rekening?->nama_bank ?? '-' }}
                                </p>
                                <p class="mt-1 text-[10px] text-[#A58E81]">
                                    {{ $item->rekening?->nomor_rekening ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs text-[#72594B]">
                                    {{ $item->referensi_transfer ?: 'Belum ada referensi' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex whitespace-nowrap rounded-lg px-2.5 py-1.5 text-[9px] font-bold ring-1 ring-inset
                                    {{ $warnaStatusWithdraw[$item->status] ?? 'bg-gray-50 text-gray-600 ring-gray-200' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <i class="fa-solid fa-money-bill-transfer text-2xl text-orange-300"></i>
                                <p class="mt-3 text-xs font-semibold text-[#8D776A]">
                                    Belum ada riwayat withdraw.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </section>

    <section class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

        <div class="border-b border-orange-100 px-5 py-5">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                </span>

                <h2 class="text-sm font-extrabold text-[#3B2115]">
                    Aktivitas Transaksi Saldo
                </h2>
            </div>

            <p class="mt-2 text-[10px] text-[#A58E81]">
                Sepuluh perubahan saldo penjual terbaru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">

                <thead class="bg-[#FFF9F4]">
                    <tr class="text-left">
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Referensi</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Toko</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Jenis</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Nominal</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Komisi</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Status</th>
                        <th class="px-5 py-4 text-[9px] font-bold uppercase tracking-wider text-[#9B8274]">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-orange-50">

                    @forelse ($riwayatTransaksi as $item)

                        <tr class="transition-colors hover:bg-[#FFFCF9]">

                            <td class="px-5 py-4">
                                <p class="text-xs font-extrabold text-[#3B2115]">
                                    {{ $item->referensi ?? '-' }}
                                </p>
                                <p class="mt-1 max-w-xs truncate text-[9px] text-[#A58E81]">
                                    {{ $item->keterangan ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold text-[#3B2115]">
                                    {{ $item->saldoPenjual?->toko?->nama_toko ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold text-[#72594B]">
                                    {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-xs font-extrabold text-[#3B2115]">
                                    Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-xs font-semibold text-[#72594B]">
                                    Rp{{ number_format((float) $item->komisi, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-lg bg-emerald-50 px-2.5 py-1.5 text-[9px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-[10px] font-medium text-[#72594B]">
                                    {{ $item->created_at?->format('d M Y H:i') ?? '-' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <i class="fa-solid fa-receipt text-2xl text-orange-300"></i>
                                <p class="mt-3 text-xs font-semibold text-[#8D776A]">
                                    Belum ada aktivitas transaksi saldo.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </section>

</div>

@endsection
