@extends('layouts.seller')

@section('title', 'Riwayat Withdraw - LokaMarket')
@section('page-heading', 'Riwayat Withdraw')

@section('content')

<div class="mx-auto w-full max-w-[1600px] space-y-6 px-4 py-5 sm:px-6 sm:py-6 lg:px-8 xl:px-10">

    <x-alert-session />

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F9BA32] to-[#3DA652] p-6 text-white shadow-sm">

        <div class="pointer-events-none absolute -right-12 -top-16 h-56 w-56 rounded-full border-[30px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-xl backdrop-blur">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>

                <h1 class="text-xl font-extrabold sm:text-2xl">
                    Riwayat Withdraw
                </h1>

                <p class="mt-2 max-w-xl text-xs leading-6 text-white/90">
                    Pantau seluruh pengajuan pencairan saldo toko kamu, mulai dari menunggu persetujuan hingga dana berhasil ditransfer.
                </p>
            </div>

            <a href="{{ route('seller.balance') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-4 py-3 text-xs font-bold text-white transition hover:bg-white/20">
                <i class="fa-solid fa-wallet"></i>
                Kembali ke Saldo
            </a>

        </div>
    </section>


    {{-- STATISTIK --}}
    <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">

        {{-- MENUNGGU --}}
        <div class="rounded-2xl border border-[#F9BA32]/30 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-center gap-2 text-[#C27D44]">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F9BA32]/15">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <span class="text-[10px] font-bold uppercase tracking-wider">
                    Menunggu
                </span>
            </div>

            <p class="mt-3 text-2xl font-black text-[#C27D44]">
                {{ number_format($totalMenunggu) }}
            </p>

            <p class="mt-1 text-[10px] text-[#8A7264]">
                Menunggu persetujuan admin
            </p>

        </div>


        {{-- DISETUJUI --}}
        <div class="rounded-2xl border border-[#008779]/20 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-center gap-2 text-[#008779]">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#008779]/10">
                    <i class="fa-solid fa-spinner"></i>
                </div>

                <span class="text-[10px] font-bold uppercase tracking-wider">
                    Disetujui
                </span>
            </div>

            <p class="mt-3 text-2xl font-black text-[#008779]">
                {{ number_format($totalDisetujui) }}
            </p>

            <p class="mt-1 text-[10px] text-[#8A7264]">
                Menunggu proses transfer
            </p>

        </div>


        {{-- BERHASIL --}}
        <div class="rounded-2xl border border-[#3DA652]/20 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-center gap-2 text-[#3DA652]">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3DA652]/10">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <span class="text-[10px] font-bold uppercase tracking-wider">
                    Berhasil
                </span>
            </div>

            <p class="mt-3 text-2xl font-black text-[#3DA652]">
                {{ number_format($totalBerhasil) }}
            </p>

            <p class="mt-1 text-[10px] text-[#8A7264]">
                Dana berhasil dicairkan
            </p>

        </div>


        {{-- DITOLAK --}}
        <div class="rounded-2xl border border-red-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-center gap-2 text-red-600">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>

                <span class="text-[10px] font-bold uppercase tracking-wider">
                    Ditolak
                </span>
            </div>

            <p class="mt-3 text-2xl font-black text-red-700">
                {{ number_format($totalDitolak) }}
            </p>

            <p class="mt-1 text-[10px] text-[#8A7264]">
                Pengajuan tidak disetujui
            </p>

        </div>

    </section>


    {{-- TABEL RIWAYAT --}}
    <section class="overflow-hidden rounded-2xl border border-[#E8E5D9] bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-[#E8E5D9] p-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-sm font-extrabold text-[#102A24]">
                    Daftar Pengajuan Saya
                </h2>

                <p class="mt-1 text-[10px] text-[#8A7264]">
                    Riwayat semua permintaan pencairan saldo toko
                </p>
            </div>

            <span class="inline-flex items-center gap-2 self-start rounded-xl bg-[#FFFBF2] px-3 py-2 text-[10px] font-semibold text-[#72594B] sm:self-auto">
                <i class="fa-solid fa-receipt text-[#008779]"></i>
                {{ $withdraw->total() }} Pengajuan
            </span>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-left">

                <thead class="bg-[#FFFBF2]">

                    <tr class="border-b border-[#E8E5D9]">

                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-[#8A7264]">
                            Nomor Pengajuan
                        </th>

                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-[#8A7264]">
                            Nominal
                        </th>

                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-[#8A7264]">
                            Tanggal
                        </th>

                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-[#8A7264]">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right text-[10px] font-extrabold uppercase tracking-wider text-[#8A7264]">
                            Detail
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-[#E8E5D9]">

                    @forelse ($withdraw as $item)

                        @php
                            $statusStyle = match ($item->status) {
                                'menunggu' => 'bg-[#F9BA32]/15 text-[#A66A00] ring-[#F9BA32]/40',
                                'disetujui' => 'bg-[#008779]/10 text-[#008779] ring-[#008779]/30',
                                'berhasil' => 'bg-[#3DA652]/10 text-[#27833A] ring-[#3DA652]/30',
                                'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
                                default => 'bg-gray-50 text-gray-600 ring-gray-200',
                            };

                            $statusIcon = match ($item->status) {
                                'menunggu' => 'fa-clock',
                                'disetujui' => 'fa-spinner',
                                'berhasil' => 'fa-circle-check',
                                'ditolak' => 'fa-circle-xmark',
                                default => 'fa-circle-info',
                            };

                            $statusLabel = match ($item->status) {
                                'menunggu' => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'berhasil' => 'Berhasil',
                                'ditolak' => 'Ditolak',
                                default => ucfirst($item->status),
                            };
                        @endphp


                        <tr class="transition hover:bg-[#FFFBF2]">

                            <td class="px-5 py-4">

                                <p class="text-xs font-extrabold text-[#102A24]">
                                    {{ $item->nomor_penarikan }}
                                </p>

                                <p class="mt-1 text-[10px] text-[#8A7264]">
                                    ID #{{ $item->id }}
                                </p>

                            </td>


                            <td class="px-5 py-4">

                                <p class="text-xs font-extrabold text-[#008779]">
                                    Rp{{ number_format($item->jumlah, 0, ',', '.') }}
                                </p>

                            </td>


                            <td class="px-5 py-4">

                                <p class="text-xs font-semibold text-[#102A24]">
                                    {{ $item->created_at?->format('d M Y') ?? '-' }}
                                </p>

                                <p class="mt-1 text-[10px] text-[#8A7264]">
                                    {{ $item->created_at?->format('H:i') ?? '-' }} WIB
                                </p>

                            </td>


                            <td class="px-5 py-4">

                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-bold ring-1 {{ $statusStyle }}">
                                    <i class="fa-solid {{ $statusIcon }}"></i>
                                    {{ $statusLabel }}
                                </span>

                            </td>


                            <td class="px-5 py-4 text-right">

                                <button
                                    type="button"
                                    data-withdraw-open="{{ $item->id }}"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#008779]/10 px-3 py-2 text-[10px] font-extrabold text-[#008779] transition hover:bg-[#008779]/20 active:scale-95"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                    Lihat Detail
                                </button>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="5" class="px-5 py-14 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#F9BA32]/15 text-2xl text-[#C27D44]">
                                    <i class="fa-solid fa-money-bill-transfer"></i>
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-[#102A24]">
                                    Belum Ada Pengajuan Withdraw
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-xs leading-5 text-[#8A7264]">
                                    Riwayat pengajuan pencairan saldo toko kamu akan ditampilkan di halaman ini.
                                </p>

                                <a href="{{ route('seller.balance') }}"
                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#008779] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#006D63]">
                                    <i class="fa-solid fa-wallet"></i>
                                    Lihat Saldo Saya
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if ($withdraw->hasPages())

            <div class="border-t border-[#E8E5D9] p-4">
                {{ $withdraw->links() }}
            </div>

        @endif

    </section>



    {{-- =================================================
        MODAL DETAIL WITHDRAW
    ================================================== --}}

    @foreach ($withdraw as $item)

        @php
            $rekening = $item->rekening;

            $statusModal = match ($item->status) {
                'menunggu' => [
                    'label' => 'Menunggu Persetujuan',
                    'description' => 'Pengajuan withdraw kamu sedang menunggu pemeriksaan dan persetujuan dari admin LokaMarket.',
                    'icon' => 'fa-clock',
                    'container' => 'border-[#F9BA32]/40 bg-[#F9BA32]/10',
                    'iconBox' => 'bg-[#F9BA32]/20 text-[#A66A00]',
                    'title' => 'text-[#A66A00]',
                    'descriptionColor' => 'text-[#A66A00]',
                ],

                'disetujui' => [
                    'label' => 'Disetujui Admin',
                    'description' => 'Pengajuan withdraw telah disetujui. Dana sedang menunggu proses transfer manual oleh admin.',
                    'icon' => 'fa-spinner',
                    'container' => 'border-[#008779]/30 bg-[#008779]/10',
                    'iconBox' => 'bg-[#008779]/15 text-[#008779]',
                    'title' => 'text-[#006D63]',
                    'descriptionColor' => 'text-[#008779]',
                ],

                'berhasil' => [
                    'label' => 'Berhasil Dicairkan',
                    'description' => 'Dana withdraw kamu telah berhasil ditransfer oleh admin ke rekening tujuan.',
                    'icon' => 'fa-circle-check',
                    'container' => 'border-[#3DA652]/30 bg-[#3DA652]/10',
                    'iconBox' => 'bg-[#3DA652]/15 text-[#27833A]',
                    'title' => 'text-[#27833A]',
                    'descriptionColor' => 'text-[#27833A]',
                ],

                'ditolak' => [
                    'label' => 'Pengajuan Ditolak',
                    'description' => 'Pengajuan withdraw kamu tidak dilanjutkan. Silakan periksa catatan admin untuk mengetahui alasannya.',
                    'icon' => 'fa-circle-xmark',
                    'container' => 'border-red-200 bg-red-50',
                    'iconBox' => 'bg-red-100 text-red-600',
                    'title' => 'text-red-800',
                    'descriptionColor' => 'text-red-700',
                ],

                default => [
                    'label' => ucfirst($item->status),
                    'description' => 'Informasi status pengajuan withdraw kamu.',
                    'icon' => 'fa-circle-info',
                    'container' => 'border-gray-200 bg-gray-50',
                    'iconBox' => 'bg-gray-100 text-gray-600',
                    'title' => 'text-gray-800',
                    'descriptionColor' => 'text-gray-600',
                ],
            };
        @endphp


        <div
            id="withdrawModal-{{ $item->id }}"
            data-withdraw-modal
            aria-hidden="true"
            class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#102A24]/60 p-3 opacity-0 backdrop-blur-sm transition-opacity duration-300 sm:p-5"
        >

            <div
                data-withdraw-panel
                role="dialog"
                aria-modal="true"
                aria-labelledby="withdrawTitle-{{ $item->id }}"
                class="flex max-h-[92vh] w-full max-w-lg translate-y-5 scale-95 flex-col overflow-hidden rounded-3xl bg-white opacity-0 shadow-2xl transition-all duration-300"
            >

                {{-- MODAL HEADER --}}
                <div class="relative shrink-0 overflow-hidden bg-gradient-to-br from-[#F9BA32] to-[#3DA652] px-5 py-5 text-white sm:px-6">

                    <div class="pointer-events-none absolute -right-10 -top-16 h-44 w-44 rounded-full border-[25px] border-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <div class="flex items-center gap-2 text-white/90">

                                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/15">
                                    <i class="fa-solid fa-receipt text-sm"></i>
                                </div>

                                <span class="text-[10px] font-bold uppercase tracking-[0.16em]">
                                    Detail Pengajuan Withdraw
                                </span>

                            </div>

                            <h3
                                id="withdrawTitle-{{ $item->id }}"
                                class="mt-4 break-all text-lg font-extrabold tracking-tight sm:text-xl"
                            >
                                {{ $item->nomor_penarikan }}
                            </h3>

                            <p class="mt-1 text-[10px] text-white/90">
                                <i class="fa-regular fa-calendar mr-1"></i>
                                Diajukan {{ $item->created_at?->format('d M Y, H:i') ?? '-' }} WIB
                            </p>

                        </div>


                        <button
                            type="button"
                            data-withdraw-close
                            aria-label="Tutup modal"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white transition hover:bg-white/20"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>

                </div>


                {{-- MODAL BODY --}}
                <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5 sm:p-6 hide-scrollbar">


                    {{-- STATUS --}}
                    <div class="rounded-2xl border p-4 {{ $statusModal['container'] }}">

                        <div class="flex items-start gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $statusModal['iconBox'] }}">
                                <i class="fa-solid {{ $statusModal['icon'] }} text-lg"></i>
                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="text-xs font-extrabold {{ $statusModal['title'] }}">
                                    {{ $statusModal['label'] }}
                                </p>

                                <p class="mt-1 text-[10px] leading-5 {{ $statusModal['descriptionColor'] }}">
                                    {{ $statusModal['description'] }}
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- NOMINAL --}}
                    <div class="relative overflow-hidden rounded-2xl border border-[#F9BA32]/40 bg-gradient-to-br from-[#FFFBF2] to-[#F9BA32]/15 p-5">

                        <div class="pointer-events-none absolute -right-5 -top-8 h-28 w-28 rounded-full bg-[#F9BA32]/20"></div>

                        <div class="relative">

                            <div class="flex items-center gap-2 text-[#008779]">
                                <i class="fa-solid fa-wallet text-sm"></i>

                                <p class="text-[10px] font-extrabold uppercase tracking-wider">
                                    Total Pencairan
                                </p>
                            </div>

                            <p class="mt-3 text-2xl font-black tracking-tight text-[#008779] sm:text-3xl">
                                Rp{{ number_format($item->jumlah, 0, ',', '.') }}
                            </p>

                            <p class="mt-2 text-[10px] text-[#72594B]">
                                Nominal pengajuan pencairan saldo.
                            </p>

                        </div>

                    </div>


                    {{-- REKENING TUJUAN --}}
                    <section>

                        <div class="mb-3 flex items-center gap-2">

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#008779]/10 text-[#008779]">
                                <i class="fa-solid fa-building-columns text-sm"></i>
                            </div>

                            <h4 class="text-xs font-extrabold text-[#102A24]">
                                Rekening Tujuan
                            </h4>

                        </div>


                        @if ($rekening)

                            <div class="overflow-hidden rounded-2xl border border-[#E8E5D9]">

                                <div class="flex items-center justify-between gap-3 border-b border-[#E8E5D9] bg-[#FFFBF2] px-4 py-3">

                                    <div>

                                        <p class="text-[10px] text-[#8A7264]">
                                            Metode Pencairan
                                        </p>

                                        <p class="mt-1 text-xs font-extrabold text-[#102A24]">
                                            {{ $rekening->metode === 'bank' ? 'Transfer Bank' : 'E-Wallet' }}
                                        </p>

                                    </div>

                                    <span class="rounded-lg bg-[#F9BA32]/20 px-3 py-1.5 text-[10px] font-bold text-[#A66A00]">
                                        {{ $rekening->metode === 'bank' ? 'BANK' : 'E-WALLET' }}
                                    </span>

                                </div>


                                <div class="space-y-4 p-4">

                                    <div>
                                        <p class="text-[10px] text-[#8A7264]">
                                            Nama Bank / Penyedia
                                        </p>

                                        <p class="mt-1 text-sm font-extrabold text-[#102A24]">
                                            {{ $rekening->nama_bank }}
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-[10px] text-[#8A7264]">
                                            Nama Pemilik Rekening
                                        </p>

                                        <p class="mt-1 text-xs font-bold text-[#102A24]">
                                            {{ $rekening->nama_pemilik }}
                                        </p>
                                    </div>


                                    <div class="rounded-xl border border-[#008779]/20 bg-[#008779]/5 p-3">

                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#008779]">
                                            Nomor Rekening / HP
                                        </p>

                                        <p class="mt-2 break-all text-base font-extrabold tracking-wide text-[#008779]">
                                            {{ $rekening->nomor_rekening }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                        @else

                            <div class="rounded-xl border border-red-100 bg-red-50 p-4">

                                <p class="text-xs font-semibold text-red-700">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>
                                    Data rekening tidak ditemukan.
                                </p>

                            </div>

                        @endif

                    </section>


                    {{-- INFORMASI PEMROSESAN --}}
                    <section>

                        <div class="mb-3 flex items-center gap-2">

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#008779]/10 text-[#008779]">
                                <i class="fa-solid fa-clipboard-list text-sm"></i>
                            </div>

                            <h4 class="text-xs font-extrabold text-[#102A24]">
                                Informasi Pemrosesan
                            </h4>

                        </div>


                        <div class="space-y-4 rounded-2xl border border-[#E8E5D9] p-4">

                            <div class="flex items-start justify-between gap-4">

                                <span class="text-[10px] text-[#8A7264]">
                                    Diproses oleh
                                </span>

                                <span class="text-right text-[11px] font-bold text-[#102A24]">
                                    {{ $item->admin?->username ?? $item->admin?->name ?? 'Belum diproses' }}
                                </span>

                            </div>


                            <div class="flex items-start justify-between gap-4">

                                <span class="text-[10px] text-[#8A7264]">
                                    Waktu pemrosesan
                                </span>

                                <span class="text-right text-[11px] font-bold text-[#102A24]">
                                    {{ $item->diproses_pada?->format('d M Y, H:i') ?? '-' }}
                                </span>

                            </div>


                            <div class="border-t border-[#E8E5D9] pt-3">

                                <p class="text-[10px] text-[#8A7264]">
                                    Referensi Transfer
                                </p>

                                <p class="mt-1 break-all text-xs font-bold text-[#102A24]">
                                    {{ $item->referensi_transfer ?: 'Belum tersedia' }}
                                </p>

                            </div>


                            <div class="border-t border-[#E8E5D9] pt-3">

                                <p class="text-[10px] text-[#8A7264]">
                                    Catatan Admin
                                </p>

                                <div class="mt-2 rounded-xl bg-[#FFFBF2] p-3">

                                    <p class="whitespace-pre-line text-[11px] leading-5 text-[#72594B]">
                                        {{ $item->catatan_admin ?: 'Belum ada catatan dari admin.' }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    </section>

                </div>


                {{-- MODAL FOOTER --}}
                <div class="shrink-0 border-t border-[#E8E5D9] bg-[#FFFBF2] p-4 sm:px-6">

                    <button
                        type="button"
                        data-withdraw-close
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#102A24] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#008779] active:scale-[0.99]"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        Tutup Detail
                    </button>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection