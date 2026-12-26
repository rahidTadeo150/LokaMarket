
@extends('layouts.admin')

@section('title', 'Pengajuan Return - LokaMarket')
@section('page-heading', 'Pengajuan Return')

@section('content')

<div class="w-full bg-[#FFF9F2] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto w-full max-w-7xl space-y-6">

        <x-alert-session />

        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm sm:p-8">

            <div class="relative z-10 max-w-2xl">

                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>

                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-100">
                    LokaMarket Administration
                </p>

                <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Pengajuan Return
                </h1>

                <p class="mt-2 max-w-xl text-xs leading-6 text-orange-50 sm:text-sm">
                    Kelola dan tinjau permintaan pengembalian barang dari customer.
                    Periksa alasan pengembalian, keterangan, serta detail pesanan
                    sebelum menentukan persetujuan atau penolakan return.
                </p>

            </div>

            <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full border-[35px] border-white/10"></div>

            <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

            <div class="pointer-events-none absolute bottom-5 right-6 hidden text-7xl text-white/10 sm:block">
                <i class="fa-solid fa-arrow-rotate-left"></i>
            </div>

        </section>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Total Pengajuan
                    </p>

                    <span class="rounded-xl bg-orange-50 p-2.5 text-orange-600">
                        <i class="fa-solid fa-box-open"></i>
                    </span>

                </div>

                <p class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $statistik['total'] ?? 0 }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Semua pengajuan return
                </p>

            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Menunggu Review
                    </p>

                    <span class="rounded-xl bg-amber-50 p-2.5 text-amber-600">
                        <i class="fa-regular fa-clock"></i>
                    </span>

                </div>

                <p class="mt-3 text-3xl font-bold text-amber-600">
                    {{ $statistik['menunggu'] ?? 0 }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Perlu ditinjau
                </p>

            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Disetujui
                    </p>

                    <span class="rounded-xl bg-emerald-50 p-2.5 text-emerald-600">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>

                </div>

                <p class="mt-3 text-3xl font-bold text-emerald-600">
                    {{ $statistik['diproses'] ?? 0 }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Return disetujui
                </p>

            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Ditolak
                    </p>

                    <span class="rounded-xl bg-red-50 p-2.5 text-red-600">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </span>

                </div>

                <p class="mt-3 text-3xl font-bold text-red-600">
                    {{ $statistik['ditolak'] ?? 0 }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Return ditolak
                </p>

            </div>

        </div>

        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5 sm:p-6">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <h2 class="text-lg font-bold text-gray-900">
                            Daftar Pengajuan Customer
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Kelola seluruh pengajuan pengembalian barang customer.
                        </p>

                    </div>

                    <form
                        id="formSearchReturn"
                        method="GET"
                        action="{{ route('admin.pengajuanReturn') }}"
                        class="flex w-full flex-col gap-2 sm:flex-row lg:max-w-xl"
                    >

                        @if ($statusAktif !== 'semua')
                            <input type="hidden" name="status" value="{{ $statusAktif }}">
                        @endif

                        <div class="relative w-full">

                            <div class="pointer-events-none absolute left-3 top-1/2 flex h-4 w-4 -translate-y-1/2 items-center justify-center text-gray-400">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>

                            <input
                                id="searchReturn"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nomor pesanan, customer, atau alasan..."
                                autocomplete="off"
                                class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                            >

                        </div>

                        <button
                            id="btnSearchReturn"
                            type="submit"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600 active:scale-[0.98]"
                        >
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Cari
                        </button>

                        @if (request()->filled('search'))

                            <a
                                id="resetSearchReturn"
                                href="{{ route('admin.pengajuanReturn', $statusAktif === 'semua' ? [] : ['status' => $statusAktif]) }}"
                                class="inline-flex shrink-0 items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                            >
                                <i class="fa-solid fa-rotate-left mr-1"></i>
                                Reset
                            </a>

                        @endif

                    </form>

                </div>

            </div>

            <div class="border-b border-gray-100 px-5 sm:px-6">

                <div class="-mb-px flex gap-6 overflow-x-auto">

                    @foreach ($tabs as $key => $tab)

                        <a
                            href="{{ route('admin.pengajuanReturn', array_filter([
                                'status' => $key === 'semua' ? null : $key,
                                'search' => request('search'),
                            ], fn ($value) => $value !== null && $value !== '')) }}"
                            @class([
                                'inline-flex items-center gap-1 whitespace-nowrap border-b-2 px-1 py-4 text-sm transition',
                                'border-orange-500 font-semibold text-orange-600' => $statusAktif === $key,
                                'border-transparent font-medium text-gray-500 hover:text-orange-600' => $statusAktif !== $key,
                            ])
                        >

                            {{ $tab['label'] }}

                            <span
                                @class([
                                    'ml-1 rounded-full px-2 py-0.5 text-xs font-semibold',
                                    'bg-orange-100 text-orange-700' => $statusAktif === $key,
                                    'bg-gray-100 text-gray-600' => $statusAktif !== $key,
                                ])
                            >
                                {{ $tab['count'] }}
                            </span>

                        </a>

                    @endforeach

                </div>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] table-fixed text-left text-sm">

                    <colgroup>
                        <col class="w-[18%]">
                        <col class="w-[17%]">
                        <col class="w-[25%]">
                        <col class="w-[13%]">
                        <col class="w-[13%]">
                        <col class="w-[14%]">
                    </colgroup>

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">

                        <tr>

                            <th class="px-6 py-4 font-semibold">
                                Pengajuan
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Customer
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Keterangan
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right font-semibold">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($pengajuan as $item)

                            @php

                                $statusItem = strtolower($item->status ?? '');

                                $labelItem = $statusLabel[$statusItem]
                                    ?? ucfirst(str_replace('_', ' ', $statusItem ?: 'Tidak diketahui'));

                                $classItem = $statusClass[$statusItem]
                                    ?? 'bg-gray-100 text-gray-600';

                            @endphp

                            <tr class="transition hover:bg-orange-50/50">

                                <td class="px-6 py-4 align-top">

                                    <p class="max-w-full whitespace-normal break-words [overflow-wrap:anywhere] font-semibold leading-5 text-gray-800">
                                        {{ $item->pesanan?->nomor_pesanan ?? '-' }}
                                    </p>

                                    <p class="mt-1 max-w-full whitespace-normal break-words [overflow-wrap:anywhere] text-xs leading-5 text-gray-500">
                                        {{ $item->alasan ?? '-' }}
                                    </p>

                                </td>

                                <td class="px-6 py-4 align-top">

                                    <p class="max-w-full whitespace-normal break-words [overflow-wrap:anywhere] font-medium leading-5 text-gray-800">
                                        {{ $item->user?->nama ?? 'Customer tidak ditemukan' }}
                                    </p>

                                    <p class="mt-1 max-w-full whitespace-normal break-words [overflow-wrap:anywhere] text-xs leading-5 text-gray-500">
                                        {{ $item->user?->email ?? '-' }}
                                    </p>

                                </td>

                                <td class="px-6 py-4 align-top">

                                    <p class="max-w-full whitespace-normal break-words [overflow-wrap:anywhere] leading-6 text-gray-600">
                                        {{ $item->keterangan ?: '-' }}
                                    </p>

                                </td>

                                <td class="whitespace-nowrap px-6 py-4 align-top text-gray-600">

                                    @if ($item->created_at)

                                        {{ $item->created_at->format('d M Y') }}

                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $item->created_at->format('H:i') }} WIB
                                        </p>

                                    @else

                                        -

                                    @endif

                                </td>

                                <td class="px-6 py-4 align-top">

                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $classItem }}">
                                        {{ $labelItem }}
                                    </span>

                                </td>

                                <td class="px-6 py-4 text-right align-top">

                                    <a
                                        href="{{ route('admin.pengajuanReturn.detail', ['id' => $item->id]) }}"
                                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-[#FFF1E5] px-3 py-2 text-sm font-semibold text-[#D9490B] transition hover:bg-[#FFE4CC] active:scale-[0.98]"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-14 text-center">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-50 text-orange-500">
                                        <i class="fa-solid fa-box-open text-xl"></i>
                                    </div>

                                    <p class="mt-4 font-semibold text-gray-800">
                                        Tidak ada pengajuan return
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">

                                        @if (request()->filled('search'))

                                            Tidak ditemukan data yang sesuai dengan pencarian.

                                        @else

                                            Belum ada pengajuan pada status ini.

                                        @endif

                                    </p>

                                    @if (request()->filled('search') || $statusAktif !== 'semua')

                                        <a
                                            href="{{ route('admin.pengajuanReturn') }}"
                                            class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-orange-600 transition hover:text-orange-700"
                                        >
                                            <i class="fa-solid fa-rotate-left"></i>
                                            Tampilkan semua pengajuan
                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="flex flex-col gap-3 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                <p class="text-sm text-gray-500">

                    Menampilkan

                    <span class="font-semibold text-gray-800">
                        {{ $pengajuan->firstItem() ?? 0 }}–{{ $pengajuan->lastItem() ?? 0 }}
                    </span>

                    dari

                    <span class="font-semibold text-gray-800">
                        {{ $pengajuan->total() }}
                    </span>

                    pengajuan

                </p>

                <div>
                    {{ $pengajuan->withQueryString()->links() }}
                </div>

            </div>

        </section>

    </div>

</div>

@endsection
