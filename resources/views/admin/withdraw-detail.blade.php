
@extends('layouts.admin')

@section('title', 'Detail Withdraw - LokaMarket')
@section('page-heading', 'Detail Withdraw')

@section('content')

@php
    $toko = $item->saldoPenjual?->toko;
    $pemilik = $toko?->user;
    $rekening = $item->rekening;

    $warnaStatus = match ($item->status) {
        'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'disetujui' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'berhasil' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
        default => 'bg-gray-50 text-gray-600 ring-gray-200',
    };

    $ikonStatus = match ($item->status) {
        'menunggu' => 'fa-clock',
        'disetujui' => 'fa-circle-check',
        'berhasil' => 'fa-check-double',
        'ditolak' => 'fa-circle-xmark',
        default => 'fa-circle-info',
    };

    $deskripsiStatus = match ($item->status) {
        'menunggu' => 'Pengajuan sedang menunggu pemeriksaan dan persetujuan admin.',
        'disetujui' => 'Pengajuan telah disetujui. Silakan lakukan transfer manual kepada penjual.',
        'berhasil' => 'Transfer telah berhasil dilakukan dan dicatat oleh admin.',
        'ditolak' => 'Pengajuan telah ditolak dan saldo dikembalikan kepada penjual.',
        default => 'Status pengajuan tidak diketahui.',
    };
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    <x-alert-session />

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-lg shadow-orange-200/40 sm:p-8">

        <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-64 w-64 rounded-full bg-white/5"></div>

        <div class="relative z-10">

            <a href="{{ route('admin.withdraw') }}"
                class="inline-flex items-center gap-2 text-xs font-semibold text-orange-100 transition hover:text-white">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke daftar withdraw
            </a>

            <div class="mt-6 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/20">
                        <i class="fa-solid fa-money-bill-transfer text-xl"></i>
                    </div>

                    <p class="text-xs font-semibold text-orange-100">
                        Manajemen Pencairan Dana
                    </p>

                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Detail Withdraw
                    </h1>

                    <p class="mt-2 text-sm text-orange-100">
                        Periksa informasi dan kelola proses pencairan dana penjual.
                    </p>
                </div>

                <div class="w-fit rounded-2xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-orange-100">
                        Nomor Pengajuan
                    </p>
                    <p class="mt-1 break-all text-sm font-extrabold">
                        {{ $item->nomor_penarikan }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- STATUS --}}
    <section class="rounded-2xl border border-[#F1DCC8] bg-white p-5 shadow-sm sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600">
                    <i class="fa-solid {{ $ikonStatus }} text-lg"></i>
                </div>

                <div>
                    <p class="text-sm font-extrabold text-[#3B2115]">
                        Status Pengajuan
                    </p>

                    <p class="mt-1 max-w-2xl text-xs leading-5 text-[#8D776A]">
                        {{ $deskripsiStatus }}
                    </p>

                    <p class="mt-2 text-[11px] text-[#A58E81]">
                        Diajukan pada
                        {{ $item->created_at?->format('d M Y, H:i') ?? '-' }} WIB
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full px-4 py-2 text-xs font-extrabold ring-1 {{ $warnaStatus }}">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                {{ ucfirst($item->status) }}
            </span>

        </div>
    </section>

    {{-- RINGKASAN NOMINAL --}}
    <section class="grid gap-4 lg:grid-cols-3">

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#F97316] to-[#D9490B] p-6 text-white shadow-lg shadow-orange-200/40 lg:col-span-2">

            <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[25px] border-white/10"></div>

            <div class="relative">
                <div class="flex items-center gap-2 text-xs font-semibold text-orange-100">
                    <i class="fa-solid fa-wallet"></i>
                    Nominal Pengajuan Withdraw
                </div>

                <h2 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Rp{{ number_format($item->jumlah, 0, ',', '.') }}
                </h2>

                <div class="mt-5 flex flex-wrap items-center gap-2 text-[11px] text-orange-50">
                    <i class="fa-solid fa-shield-halved"></i>
                    Pencairan dilakukan melalui transfer manual oleh admin.
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-[#F1DCC8] bg-white p-5 shadow-sm">

            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <p class="mt-4 text-xs font-medium text-[#A58E81]">
                Tanggal Pengajuan
            </p>

            <p class="mt-1 text-base font-extrabold text-[#3B2115]">
                {{ $item->created_at?->format('d M Y') ?? '-' }}
            </p>

            <p class="mt-1 text-xs text-[#8D776A]">
                {{ $item->created_at?->format('H:i') ?? '-' }} WIB
            </p>
        </div>

    </section>

    {{-- INFORMASI PENJUAL DAN REKENING --}}
    <div class="grid gap-5 lg:grid-cols-2">

        {{-- PENJUAL --}}
        <section class="overflow-hidden rounded-2xl border border-[#F1DCC8] bg-white shadow-sm">

            <div class="flex items-center gap-3 border-b border-[#F8EDE3] p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <i class="fa-solid fa-store"></i>
                </div>

                <div>
                    <h2 class="text-sm font-extrabold text-[#3B2115]">
                        Informasi Penjual
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A58E81]">
                        Identitas pemilik toko
                    </p>
                </div>
            </div>

            <div class="space-y-4 p-5">

                <div class="rounded-xl bg-[#FFF9F4] p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#A58E81]">
                        Nama Toko
                    </p>
                    <p class="mt-1 text-base font-extrabold text-[#3B2115]">
                        {{ $toko?->nama_toko ?? '-' }}
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">

                    <div>
                        <p class="text-[10px] font-semibold text-[#A58E81]">
                            Username Pemilik
                        </p>
                        <p class="mt-1 break-all text-sm font-bold text-[#3B2115]">
                            {{ $pemilik?->username ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[10px] font-semibold text-[#A58E81]">
                            ID Saldo Penjual
                        </p>
                        <p class="mt-1 text-sm font-bold text-[#3B2115]">
                            #{{ $item->saldo_penjual_id }}
                        </p>
                    </div>

                </div>

                <div>
                    <p class="text-[10px] font-semibold text-[#A58E81]">
                        Email Pemilik
                    </p>
                    <p class="mt-1 break-all text-sm font-semibold text-[#3B2115]">
                        {{ $pemilik?->email ?? '-' }}
                    </p>
                </div>

            </div>
        </section>

        <section class="relative overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

            {{-- HEADER --}}
            <div class="relative overflow-hidden border-b border-orange-100 bg-gradient-to-r from-[#FFF7ED] via-white to-orange-50 p-5">

                <div class="pointer-events-none absolute -right-8 -top-12 h-32 w-32 rounded-full bg-orange-200/30"></div>

                <div class="relative flex items-center gap-3">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-orange-700 text-white shadow-md shadow-orange-200">
                        <i class="fa-solid fa-building-columns text-lg"></i>
                    </div>

                    <div>
                        <h2 class="text-sm font-extrabold text-[#3B2115]">
                            Rekening Tujuan
                        </h2>
                        <p class="mt-1 text-[11px] text-[#A58E81]">
                            Informasi rekening penerima dana withdraw
                        </p>
                    </div>

                    @if ($rekening)
                        <span class="ml-auto inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[9px] font-bold text-emerald-700">
                            <i class="fa-solid fa-circle-check"></i>
                            Tersedia
                        </span>
                    @endif
                </div>
            </div>

            <div class="space-y-5 p-5">

                @if ($rekening)

                    {{-- INFORMASI BANK / E-WALLET --}}
                    <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-[#F4F8FF] to-[#EAF2FF] p-4">

                        <div class="pointer-events-none absolute -right-5 -top-8 h-24 w-24 rounded-full bg-blue-200/30"></div>

                        <div class="relative flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-500">
                                    {{ $rekening->metode === 'bank' ? 'Bank Tujuan' : 'Penyedia E-Wallet' }}
                                </p>

                                <p class="mt-2 text-lg font-extrabold text-[#263B59]">
                                    {{ $rekening->nama_bank }}
                                </p>

                                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-white/80 px-2.5 py-1 text-[9px] font-bold text-blue-600 ring-1 ring-blue-100">
                                    <i class="fa-solid {{ $rekening->metode === 'bank' ? 'fa-building-columns' : 'fa-wallet' }}"></i>
                                    {{ $rekening->metode === 'bank' ? 'Transfer Bank' : 'E-Wallet' }}
                                </span>
                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm ring-1 ring-blue-100">
                                <i class="fa-solid {{ $rekening->metode === 'bank' ? 'fa-building-columns' : 'fa-wallet' }} text-xl"></i>
                            </div>
                        </div>
                    </div>

                    {{-- NAMA PEMILIK --}}
                    <div class="flex items-center gap-3 rounded-xl border border-[#F1DCC8] bg-[#FFFCF9] p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#A58E81]">
                                Nama Pemilik Rekening
                            </p>
                            <p class="mt-1 break-words text-sm font-extrabold text-[#3B2115]">
                                {{ $rekening->nama_pemilik }}
                            </p>
                        </div>
                    </div>

                    {{-- NOMOR REKENING HIGHLIGHT --}}
                    <div class="relative overflow-hidden rounded-2xl border-2 border-orange-200 bg-gradient-to-br from-[#FFF7ED] via-[#FFF1DF] to-[#FFE4C4] p-5 shadow-sm shadow-orange-100">

                        <div class="pointer-events-none absolute -right-8 -top-10 h-36 w-36 rounded-full bg-orange-300/20"></div>
                        <div class="pointer-events-none absolute -bottom-12 -left-8 h-32 w-32 rounded-full bg-orange-200/30"></div>

                        <div class="relative">

                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-orange-600 shadow-sm ring-1 ring-orange-200">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </div>

                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-700">
                                            Nomor Tujuan Transfer
                                        </p>
                                        <p class="mt-0.5 text-[9px] font-medium text-orange-500">
                                            {{ $rekening->metode === 'bank' ? 'Nomor rekening bank' : 'Nomor telepon e-wallet' }}
                                        </p>
                                    </div>
                                </div>

                                <span class="rounded-full bg-white/80 px-2.5 py-1 text-[9px] font-bold text-orange-700 ring-1 ring-orange-200">
                                    <i class="fa-solid fa-shield-halved mr-1"></i>
                                    Tujuan Dana
                                </span>
                            </div>

                            <div class="mt-5 rounded-xl border border-orange-200/80 bg-white/80 px-4 py-4 shadow-sm">
                                <p id="nomorRekeningTujuan" class="break-all text-center text-lg font-extrabold tracking-wide text-[#C2410C] sm:text-xl">
                                    {{ $rekening->nomor_rekening }}
                                </p>
                            </div>

                            <button
                                type="button"
                                onclick="navigator.clipboard.writeText(document.getElementById('nomorRekeningTujuan').innerText.trim()).then(() => { this.innerHTML = '<i class=\'fa-solid fa-check\'></i> Berhasil Disalin'; setTimeout(() => { this.innerHTML = '<i class=\'fa-regular fa-copy\'></i> Salin Nomor Rekening'; }, 2000); }).catch(() => alert('Gagal menyalin nomor rekening.'))"
                                class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 px-4 py-3 text-xs font-extrabold text-white shadow-md shadow-orange-200 transition hover:from-orange-600 hover:to-orange-700 active:scale-[0.98]"
                            >
                                <i class="fa-regular fa-copy"></i>
                                Salin Nomor Rekening
                            </button>

                            <div class="mt-4 flex items-start gap-2 border-t border-orange-200/80 pt-3 text-[10px] leading-5 text-orange-800">
                                <i class="fa-solid fa-circle-info mt-0.5 shrink-0"></i>
                                <p>
                                    Pastikan nomor rekening dan nama pemilik sudah sesuai sebelum melakukan transfer dana.
                                </p>
                            </div>

                        </div>
                    </div>

                @else

                    {{-- REKENING TIDAK DITEMUKAN --}}
                    <div class="rounded-2xl border border-red-200 bg-gradient-to-br from-red-50 to-white p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                                <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                            </div>

                            <div>
                                <h3 class="text-sm font-extrabold text-red-700">
                                    Rekening Tidak Ditemukan
                                </h3>
                                <p class="mt-1 text-[11px] leading-5 text-red-600">
                                    Periksa data rekening pengajuan sebelum melakukan transfer.
                                </p>
                            </div>
                        </div>
                    </div>

                @endif

            </div>
        </section>


    </div>

    {{-- INFORMASI PEMROSESAN --}}
    <section class="overflow-hidden rounded-2xl border border-[#F1DCC8] bg-white shadow-sm">

        <div class="border-b border-[#F8EDE3] p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h2 class="text-sm font-extrabold text-[#3B2115]">
                        Informasi Pemrosesan
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A58E81]">
                        Catatan aktivitas admin terhadap pengajuan ini
                    </p>
                </div>
            </div>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2">

            <div>
                <p class="text-[10px] font-semibold text-[#A58E81]">
                    Admin yang Memproses
                </p>
                <p class="mt-1 text-sm font-bold text-[#3B2115]">
                    {{ $item->admin?->username ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-semibold text-[#A58E81]">
                    Waktu Pemrosesan Terakhir
                </p>
                <p class="mt-1 text-sm font-bold text-[#3B2115]">
                    {{ $item->diproses_pada?->format('d M Y, H:i') ?? '-' }}
                    @if($item->diproses_pada)
                        <span class="text-xs font-normal text-[#A58E81]">WIB</span>
                    @endif
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-[10px] font-semibold text-[#A58E81]">
                    Referensi Transfer
                </p>

                @if($item->referensi_transfer)
                    <div class="mt-2 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                        <div class="flex items-center gap-2 text-emerald-700">
                            <i class="fa-solid fa-circle-check"></i>
                            <span class="text-xs font-bold">Referensi transfer tersedia</span>
                        </div>
                        <p class="mt-2 break-all text-sm font-extrabold tracking-wide text-emerald-800">
                            {{ $item->referensi_transfer }}
                        </p>
                    </div>
                @else
                    <p class="mt-1 text-sm text-[#A58E81]">
                        Belum ada referensi transfer.
                    </p>
                @endif
            </div>

            <div class="sm:col-span-2">
                <p class="text-[10px] font-semibold text-[#A58E81]">
                    Catatan Admin
                </p>
                <div class="mt-2 rounded-xl bg-[#FFF9F4] p-4">
                    <p class="whitespace-pre-line text-sm leading-6 text-[#72594B]">
                        {{ $item->catatan_admin ?: 'Belum ada catatan admin.' }}
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- TINDAKAN ADMIN --}}
    @if (in_array($item->status, ['menunggu', 'disetujui'], true))

        <section class="overflow-hidden rounded-2xl border border-[#F1DCC8] bg-white shadow-sm">

            <div class="border-b border-[#F8EDE3] p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <i class="fa-solid fa-sliders"></i>
                    </div>

                    <div>
                        <h2 class="text-sm font-extrabold text-[#3B2115]">
                            Tindakan Admin
                        </h2>
                        <p class="mt-1 text-[10px] text-[#A58E81]">
                            Kelola persetujuan, pencairan, atau pembatalan withdraw.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-5">

                @if ($item->status === 'menunggu')

                    {{-- SETUJUI --}}
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-5">

                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                <i class="fa-solid fa-check"></i>
                            </div>

                            <div>
                                <h3 class="text-sm font-extrabold text-blue-800">
                                    Setujui Pengajuan
                                </h3>
                                <p class="mt-1 text-xs leading-5 text-[#72594B]">
                                    Pengajuan akan disetujui dan saldo tetap ditahan sampai admin menyelesaikan transfer manual.
                                    Seller juga akan menerima notifikasi.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('admin.withdraw.approve', $item->id) }}"
                            method="POST"
                            class="mt-5"
                            onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan withdraw ini?')">
                            @csrf

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700 sm:w-auto">
                                <i class="fa-solid fa-check"></i>
                                Setujui Pengajuan
                            </button>
                        </form>
                    </div>

                @elseif ($item->status === 'disetujui')

                    {{-- SELESAIKAN TRANSFER --}}
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-5">

                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>

                            <div>
                                <h3 class="text-sm font-extrabold text-emerald-800">
                                    Konfirmasi Transfer Berhasil
                                </h3>
                                <p class="mt-1 text-xs leading-5 text-[#72594B]">
                                    Pastikan transfer manual benar-benar berhasil sebelum menyelesaikan pengajuan.
                                    Kode referensi akan disimpan dan dikirim kepada seller melalui notifikasi.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('admin.withdraw.selesaikan', $item->id) }}"
                            method="POST"
                            class="mt-5 space-y-4"
                            onsubmit="return confirm('Pastikan dana sudah berhasil ditransfer ke rekening penjual. Selesaikan pengajuan ini?')">
                            @csrf

                            <div>
                                <label for="referensi_transfer"
                                    class="mb-2 block text-xs font-bold text-[#3B2115]">
                                    Nomor Referensi Transfer
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                    name="referensi_transfer"
                                    id="referensi_transfer"
                                    value="{{ old('referensi_transfer') }}"
                                    maxlength="255"
                                    required
                                    placeholder="Contoh: TRF-20261125-001"
                                    class="w-full rounded-xl border border-[#D8E9DD] bg-white px-4 py-3 text-sm text-[#3B2115] outline-none transition placeholder:text-[#B8A69A] focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100">

                                @error('referensi_transfer')
                                    <p class="mt-2 text-xs font-medium text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto">
                                <i class="fa-solid fa-check-double"></i>
                                Konfirmasi Transfer Berhasil
                            </button>
                        </form>
                    </div>

                @endif

                {{-- TOLAK / BATALKAN --}}
                <div class="rounded-2xl border border-red-100 bg-red-50/40 p-5">

                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                            <i class="fa-solid fa-ban"></i>
                        </div>

                        <div>
                            <h3 class="text-sm font-extrabold text-red-800">
                                {{ $item->status === 'menunggu' ? 'Tolak Pengajuan' : 'Batalkan Pengajuan' }}
                            </h3>

                            <p class="mt-1 text-xs leading-5 text-[#72594B]">
                                Saldo yang ditahan akan dikembalikan ke saldo tersedia penjual.
                                Pastikan transfer belum dilakukan sebelum membatalkan pengajuan.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.withdraw.decline', $item->id) }}"
                        method="POST"
                        class="mt-5 space-y-4"
                        onsubmit="return confirm('Yakin ingin menolak atau membatalkan pengajuan ini? Saldo akan dikembalikan ke penjual.')">
                        @csrf

                        <div>
                            <label for="catatan_admin"
                                class="mb-2 block text-xs font-bold text-[#3B2115]">
                                Alasan Penolakan / Pembatalan
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea name="catatan_admin"
                                id="catatan_admin"
                                rows="3"
                                maxlength="1000"
                                required
                                placeholder="Tuliskan alasan penolakan atau pembatalan..."
                                class="w-full resize-y rounded-xl border border-red-100 bg-white px-4 py-3 text-sm text-[#3B2115] outline-none transition placeholder:text-[#B8A69A] focus:border-red-400 focus:ring-4 focus:ring-red-100">{{ old('catatan_admin') }}</textarea>

                            @error('catatan_admin')
                                <p class="mt-2 text-xs font-medium text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-red-700 sm:w-auto">
                            <i class="fa-solid fa-xmark"></i>
                            {{ $item->status === 'menunggu' ? 'Tolak Pengajuan' : 'Batalkan Pengajuan' }}
                        </button>
                    </form>

                </div>

            </div>
        </section>

    @endif

    {{-- FOOTER --}}
    <div class="flex flex-col justify-between gap-3 border-t border-[#F1DCC8] pt-5 sm:flex-row sm:items-center">

        <p class="text-[11px] text-[#A58E81]">
            <i class="fa-solid fa-shield-halved mr-1"></i>
            Pastikan setiap proses pencairan telah diverifikasi.
        </p>

        <a href="{{ route('admin.withdraw') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#F1DCC8] bg-white px-5 py-3 text-xs font-bold text-[#72594B] transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Withdraw
        </a>

    </div>

</div>

@endsection
