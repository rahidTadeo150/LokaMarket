@extends('layouts.seller')

@section('title', 'Saldo Penjual - LokaMarket')

@section('content')

    <div class="min-h-screen bg-[#FFF9F4] px-4 py-6 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl space-y-6">

            <x-alert-session/>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-500">
                        Keuangan Toko
                    </p>
                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#3B2115] sm:text-3xl">
                        Saldo Penjual
                    </h1>
                    <p class="mt-2 text-sm text-[#8A7264]">
                        Pantau pendapatan dan kelola pencairan dana toko kamu.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">

                    <a href="{{ route('seller.withdraw') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-orange-200 bg-white px-5 py-3 text-sm font-bold text-orange-600 shadow-sm transition hover:border-orange-400 hover:bg-orange-50">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Riwayat Withdraw
                    </a>

                    <button type="button" onclick="openRekeningModal()"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F97316] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-orange-200/60 transition hover:bg-[#D9490B]">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Rekening
                    </button>

                </div>

            </div>

            <section class="relative overflow-hidden rounded-3xl bg-linear-to-br from-[#F97316] via-[#F56713] to-[#C1440E] p-6 text-white shadow-xl shadow-orange-200/50 sm:p-8">

                <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full border-35 border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-32 h-48 w-48 rounded-full bg-white/5"></div>

                <div class="relative grid gap-8 lg:grid-cols-[1.3fr_1fr] lg:items-end">

                    <div>

                        <div class="flex items-center gap-2 text-sm text-orange-50">
                            <i class="fa-solid fa-wallet"></i>
                            Total saldo tersedia
                        </div>

                        <p class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                            Rp {{ number_format($saldo->saldo_tersedia, 0, ',', '.') }}
                        </p>

                        <p class="mt-3 max-w-md text-xs leading-5 text-orange-50">
                            Dana yang dapat digunakan untuk mengajukan pencairan ke rekening terdaftar.
                        </p>

                        <button type="button"
                            onclick="openWithdrawModal()"
                            @disabled($rekening->isEmpty() || (int) $saldo->saldo_tersedia < 10000)
                            class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-[#D9490B] shadow-sm transition hover:bg-orange-50 disabled:cursor-not-allowed disabled:opacity-60">

                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Tarik Saldo
                        </button>

                        @if ($rekening->isEmpty())
                            <p class="mt-2 text-xs text-orange-50">
                                Tambahkan rekening terlebih dahulu untuk melakukan pencairan.
                            </p>
                        @elseif ((int) $saldo->saldo_tersedia < 10000)
                            <p class="mt-2 text-xs text-orange-50">
                                Saldo belum mencukupi minimum pencairan Rp10.000.
                            </p>
                        @endif

                        @if ($rekening->isEmpty())
                            <p class="mt-2 text-xs text-orange-50">
                                Tambahkan rekening terlebih dahulu untuk melakukan pencairan.
                            </p>
                        @endif

                    </div>

                    <div class="grid grid-cols-2 gap-3">

                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">

                            <div class="flex items-center gap-2 text-xs text-orange-50">
                                <i class="fa-regular fa-clock"></i>
                                Saldo pending
                            </div>

                            <p class="mt-3 text-xl font-extrabold">
                                Rp {{ number_format($saldo->saldo_pending, 0, ',', '.') }}
                            </p>

                            <p class="mt-2 text-[10px] leading-4 text-orange-100">
                                Menunggu pesanan selesai
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                            
                            <div class="flex items-center gap-2 text-xs text-orange-50">
                                <i class="fa-solid fa-lock"></i>
                                Saldo ditahan
                            </div>

                            <p class="mt-3 text-xl font-extrabold">
                                Rp {{ number_format($saldo->saldo_ditahan, 0, ',', '.') }}
                            </p>

                            <p class="mt-2 text-[10px] leading-4 text-orange-100">
                                Dalam proses pencairan
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <div class="grid gap-4 md:grid-cols-3">
                
                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    
                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                            <i class="fa-solid fa-percent"></i>
                        </div>

                        <div>
                            <p class="text-xs text-[#8A7264]">Komisi marketplace</p>
                            <p class="mt-1 text-lg font-extrabold text-[#3B2115]">3%</p>
                        </div>

                    </div>

                </div>

                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    
                    <div class="flex items-center gap-3">
                        
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                        <div>
                            <p class="text-xs text-[#8A7264]">Minimum withdraw</p>
                            <p class="mt-1 text-lg font-extrabold text-[#3B2115]">Rp10.000</p>
                        </div>

                    </div>

                </div>

                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    
                    <div class="flex items-center gap-3">
                        
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div>
                            <p class="text-xs text-[#8A7264]">Keamanan saldo</p>
                            <p class="mt-1 text-sm font-extrabold text-[#3B2115]">Transaksi tercatat</p>
                        </div>

                    </div>

                </div>

            </div>

            <section class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                
                <div class="flex flex-col gap-3 border-b border-orange-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                    
                    <div>
                        <p class="text-lg font-extrabold text-[#3B2115]">
                            Rekening Pencairan
                        </p>
                        <p class="mt-1 text-xs text-[#8A7264]">
                            Rekening yang terdaftar untuk menerima pencairan saldo.
                        </p>
                    </div>

                    <button type="button" onclick="openRekeningModal()"
                        class="inline-flex items-center gap-2 self-start rounded-lg border border-orange-200 px-3 py-2 text-xs font-bold text-orange-600 transition hover:bg-orange-50 sm:self-auto">
                        <i class="fa-solid fa-plus"></i>
                        Tambah rekening
                    </button>

                </div>

                <div class="space-y-3 p-5">
                    
                @forelse ($rekening as $item)
                    <div class="flex items-start gap-3 rounded-2xl border border-orange-100 p-4 transition hover:border-orange-300 hover:bg-orange-50/40">

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <i class="{{ $item->metode === 'bank' ? 'fa-solid fa-building-columns' : 'fa-solid fa-mobile-screen-button' }}"></i>
                        </span>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">

                                <p class="text-sm font-extrabold text-[#3B2115]">
                                    {{ $item->nama_bank }}
                                </p>

                                @if ($item->is_default)
                                    <span class="rounded-full bg-green-50 px-2 py-1 text-[9px] font-bold text-green-600">
                                        <i class="fa-solid fa-check mr-1"></i>
                                        Utama
                                    </span>
                                @endif

                            </div>

                            <p class="mt-1 text-xs text-[#72594B]">
                                {{ $item->nama_pemilik }}
                            </p>

                            <p class="mt-1 break-all text-sm font-semibold tracking-wide text-[#3B2115]">
                                {{ $item->nomor_rekening }}
                            </p>

                            <p class="mt-1 text-[10px] uppercase text-[#A58E81]">
                                {{ $item->metode === 'bank' ? 'Transfer bank' : 'E-wallet' }}
                            </p>
                                
                            <div class="mt-3 flex flex-wrap items-center gap-2">

                                @unless ($item->is_default)
                                    <form action="{{ route('seller.balance.setUtama', $item->id) }}"
                                        method="POST">

                                        @csrf

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-orange-200 px-3 py-2 text-[10px] font-bold text-orange-600 transition hover:bg-orange-50 hover:border-orange-400">

                                            <i class="fa-solid fa-star"></i>
                                            Jadikan Utama

                                        </button>

                                    </form>
                                @endunless

                                <form action="{{ route('seller.balance.deleteRekening', $item->id) }}"
                                    id="deleteRekening"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            data-confirm
                                            data-form="deleteRekening"
                                            data-theme="red"
                                            data-title="Hapus Rekening Ini?"
                                            data-message="Apakah kamu yakin ingin menghapus rekening ini?"
                                            data-confirm-text="Ya, hapus"
                                            data-icon="fa-solid fa-trash-can"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-[10px] font-bold text-red-600 transition hover:border-red-300 hover:bg-red-50">

                                        <i class="fa-solid fa-trash-can"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-orange-200 bg-[#FFFCF9] px-5 py-10 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                            <i class="fa-solid fa-building-columns text-xl"></i>
                        </div>

                        <p class="mt-4 text-sm font-extrabold text-[#3B2115]">
                            Belum ada rekening
                        </p>

                        <p class="mx-auto mt-2 max-w-sm text-xs leading-5 text-[#8A7264]">
                            Tambahkan rekening bank atau e-wallet untuk menerima pencairan saldo.
                        </p>

                        <button type="button" onclick="openRekeningModal()"
                            class="mt-5 rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-orange-600">
                            Tambah rekening pertama
                        </button>

                    </div>
                @endforelse


                </div>

            </section>

            <section class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                
                <div class="border-b border-orange-50 p-5">
                    <p class="text-lg font-extrabold text-[#3B2115]">
                        Riwayat Saldo
                    </p>
                    <p class="mt-1 text-xs text-[#8A7264]">
                        Catatan pendapatan, pelepasan saldo, dan pencairan.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-190 text-left">
                        
                        <thead class="bg-[#FFFCF9] text-[11px] uppercase tracking-wide text-[#8A7264]">
                            <tr>
                                <th class="px-5 py-4 font-bold">Transaksi</th>
                                <th class="px-5 py-4 font-bold">Referensi</th>
                                <th class="px-5 py-4 font-bold">Tanggal</th>
                                <th class="px-5 py-4 font-bold">Status</th>
                                <th class="px-5 py-4 text-right font-bold">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-orange-50">

                            @forelse ($transaksi as $item)
                                @php
                                    $warnaStatus = match (strtolower($item->status)) {
                                        'success', 'berhasil', 'selesai' => 'bg-green-50 text-green-600',
                                        'pending', 'menunggu' => 'bg-amber-50 text-amber-600',
                                        'ditolak', 'gagal', 'failed' => 'bg-red-50 text-red-600',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp

                                <tr class="transition hover:bg-orange-50/30">
                                    
                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-[#3B2115]">
                                            {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                                        </p>
                                        <p class="mt-1 max-w-55 truncate text-[10px] text-[#A58E81]">
                                            {{ $item->keterangan ?: 'Tidak ada keterangan' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-xs text-[#72594B]">
                                        {{ $item->referensi }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-[#72594B]">
                                        {{ $item->created_at?->format('d M Y, H:i') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $warnaStatus }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right text-xs font-extrabold text-[#3B2115]">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>
                                    
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <i class="fa-solid fa-receipt text-2xl text-orange-200"></i>
                                        <p class="mt-3 text-sm font-bold text-[#3B2115]">
                                            Belum ada transaksi saldo
                                        </p>
                                        <p class="mt-1 text-xs text-[#A58E81]">
                                            Riwayat akan muncul setelah ada transaksi.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if ($transaksi->hasPages())
                    <div class="border-t border-orange-50 p-5">
                        {{ $transaksi->links() }}
                    </div>
                @endif
                
            </section>

        </div>

    </div>
    
    <div id="rekeningModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-[#24150F]/60 p-4 backdrop-blur-sm">

        <div class="my-auto w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-orange-100 p-5">

                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <i class="fa-solid fa-wallet"></i>
                        </span>

                        <h2 class="text-lg font-extrabold text-[#3B2115]">
                            Tambah Rekening
                        </h2>
                    </div>

                    <p class="mt-2 text-xs text-[#8A7264]">
                        Tambahkan rekening untuk menerima pencairan saldo.
                    </p>
                </div>

                <button type="button"
                    onclick="closeRekeningModal()"
                    class="flex h-9 w-9 items-center justify-center rounded-xl text-[#8A7264] transition hover:bg-orange-50 hover:text-orange-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <form id="rekeningForm"
                action="{{ route('seller.balance.addRekening') }}"
                method="POST"
                class="space-y-5 p-5">

                @csrf

                <div>

                    <label class="mb-3 block text-xs font-extrabold text-[#3B2115]">
                        Pilih jenis rekening
                    </label>

                    <div class="grid grid-cols-2 gap-3">

                        <label class="cursor-pointer">

                            <input type="radio"
                                name="metode"
                                value="bank"
                                class="peer sr-only"
                                @checked(old('metode', 'bank') === 'bank')>

                            <div class="rounded-2xl border-2 border-orange-100 bg-white p-4 transition
                                peer-checked:border-orange-500 peer-checked:bg-orange-50
                                hover:border-orange-300">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                                        <i class="fa-solid fa-building-columns text-lg"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-extrabold text-[#3B2115]">
                                            Bank
                                        </p>
                                        <p class="mt-1 text-[10px] text-[#8A7264]">
                                            Transfer bank
                                        </p>
                                    </div>

                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-[10px] font-semibold text-orange-600">
                                        Rekening bank
                                    </span>

                                    <i class="fa-solid fa-circle-check text-orange-500 opacity-0 transition peer-checked:opacity-100"></i>
                                </div>

                            </div>

                        </label>

                        <label class="cursor-pointer">

                            <input type="radio"
                                name="metode"
                                value="ewallet"
                                class="peer sr-only"
                                @checked(old('metode') === 'ewallet')>

                            <div class="rounded-2xl border-2 border-orange-100 bg-white p-4 transition
                                peer-checked:border-blue-500 peer-checked:bg-blue-50
                                hover:border-blue-300">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                        <i class="fa-solid fa-wallet text-lg"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-extrabold text-[#3B2115]">
                                            E-Wallet
                                        </p>
                                        <p class="mt-1 text-[10px] text-[#8A7264]">
                                            Dompet digital
                                        </p>
                                    </div>

                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-[10px] font-semibold text-blue-600">
                                        Akun digital
                                    </span>

                                    <i class="fa-solid fa-circle-check text-blue-500 opacity-0 transition peer-checked:opacity-100"></i>
                                </div>

                            </div>

                        </label>

                    </div>

                    @error('metode')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <div id="bankFields" class="space-y-4">

                    <div class="rounded-2xl border border-orange-100 bg-orange-50/50 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>

                            <div>
                                <p class="text-sm font-extrabold text-[#3B2115]">
                                    Informasi rekening bank
                                </p>

                                <p class="mt-1 text-[10px] text-[#8A7264]">
                                    Masukkan rekening bank yang aktif.
                                </p>
                            </div>

                        </div>

                    </div>

                    <div>

                        <label for="bankProvider" class="mb-2 block text-xs font-bold text-[#3B2115]">
                            Pilih bank
                        </label>

                        <select id="bankProvider"
                            name="nama_bank"
                            data-provider
                            data-required="true"
                            class="w-full rounded-xl border border-orange-100 bg-white px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                            <option value="">Pilih bank tujuan</option>

                            <option value="BCA" @selected(old('nama_bank') === 'BCA')>Bank BCA</option>
                            <option value="BRI" @selected(old('nama_bank') === 'BRI')>Bank BRI</option>
                            <option value="BNI" @selected(old('nama_bank') === 'BNI')>Bank BNI</option>
                            <option value="Mandiri" @selected(old('nama_bank') === 'Mandiri')>Bank Mandiri</option>
                            <option value="BSI" @selected(old('nama_bank') === 'BSI')>Bank Syariah Indonesia</option>
                            <option value="CIMB Niaga" @selected(old('nama_bank') === 'CIMB Niaga')>CIMB Niaga</option>
                            <option value="Permata" @selected(old('nama_bank') === 'Permata')>Bank Permata</option>
                            <option value="BTN" @selected(old('nama_bank') === 'BTN')>Bank BTN</option>
                            <option value="Danamon" @selected(old('nama_bank') === 'Danamon')>Bank Danamon</option>
                            <option value="SeaBank" @selected(old('nama_bank') === 'SeaBank')>SeaBank</option>
                            <option value="BTPN" @selected(old('nama_bank') === 'BTPN')>Bank BTPN</option>

                        </select>

                        @error('nama_bank')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <div id="ewalletFields" class="hidden space-y-4">

                    <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-wallet"></i>
                            </div>

                            <div>
                                <p class="text-sm font-extrabold text-[#3B2115]">
                                    Informasi E-Wallet
                                </p>

                                <p class="mt-1 text-[10px] text-[#8A7264]">
                                    Gunakan nomor HP yang terdaftar.
                                </p>
                            </div>

                        </div>

                    </div>

                    <div>

                        <label for="ewalletProvider" class="mb-2 block text-xs font-bold text-[#3B2115]">
                            Pilih penyedia E-Wallet
                        </label>

                        <select id="ewalletProvider"
                            name="nama_bank"
                            data-provider
                            data-required="true"
                            disabled
                            class="w-full rounded-xl border border-blue-100 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">

                            <option value="">Pilih E-Wallet</option>

                            <option value="DANA" @selected(old('nama_bank') === 'DANA')>DANA</option>
                            <option value="OVO" @selected(old('nama_bank') === 'OVO')>OVO</option>
                            <option value="GoPay" @selected(old('nama_bank') === 'GoPay')>GoPay</option>
                            <option value="ShopeePay" @selected(old('nama_bank') === 'ShopeePay')>ShopeePay</option>
                            <option value="LinkAja" @selected(old('nama_bank') === 'LinkAja')>LinkAja</option>

                        </select>

                        @error('nama_bank')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <div>

                    <label for="nama_pemilik" class="mb-2 block text-xs font-bold text-[#3B2115]">
                        <span id="ownerLabel">Nama pemilik rekening</span>
                    </label>

                    <input id="nama_pemilik"
                        name="nama_pemilik"
                        type="text"
                        maxlength="100"
                        value="{{ old('nama_pemilik') }}"
                        required
                        placeholder="Masukkan nama sesuai rekening"
                        class="w-full rounded-xl border border-orange-100 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                    @error('nama_pemilik')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <div>

                    <label for="nomor_rekening" class="mb-2 block text-xs font-bold text-[#3B2115]">
                        <span id="numberLabel">Nomor rekening</span>
                    </label>

                    <div class="relative">
                        <!-- Ikon bank -->
                        <div
                            id="numberIconWrapper"
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-orange-500"
                        >
                            <i id="numberIcon" class="fa-solid fa-building-columns"></i>
                        </div>

                        <!-- Prefix +62 E-Wallet -->
                        <div
                            id="numberPrefix"
                            class="pointer-events-none absolute inset-y-0 left-0 hidden items-center pl-4 text-sm font-bold text-blue-600"
                        >
                            +62
                        </div>

                        <!-- Input nomor -->
                        <input
                            id="nomor_rekening"
                            name="nomor_rekening"
                            type="text"
                            maxlength="50"
                            value="{{ old('nomor_rekening') }}"
                            required
                            placeholder="Masukkan nomor rekening"
                            class="w-full rounded-xl border border-orange-100 py-3 pl-11 pr-4 text-sm outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                        >
                    </div>

                    <p id="numberHelp" class="mt-2 text-[10px] leading-4 text-[#A58E81]">
                        Pastikan nomor rekening benar dan masih aktif.
                    </p>

                    @error('nomor_rekening')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Utama -->
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-orange-100 bg-orange-50/50 p-4 transition hover:bg-orange-50">

                    <input name="is_default"
                        value="1"
                        type="checkbox"
                        @checked(old('is_default'))
                        class="mt-0.5 h-4 w-4 accent-orange-600">

                    <span>
                        <span class="block text-xs font-extrabold text-[#3B2115]">
                            Jadikan rekening utama
                        </span>

                        <span class="mt-1 block text-[10px] leading-4 text-[#8A7264]">
                            Rekening ini akan otomatis dipilih saat mengajukan withdraw.
                        </span>
                    </span>

                </label>

                <!-- Tombol -->
                <div class="flex gap-3 border-t border-orange-50 pt-4">

                    <button type="button"
                        onclick="closeRekeningModal()"
                        class="flex-1 rounded-xl border border-orange-100 px-4 py-3 text-xs font-bold text-[#72594B] transition hover:bg-orange-50">
                        Batal
                    </button>

                    <button type="submit"
                        class="flex-1 rounded-xl bg-linear-to-r from-orange-500 to-[#D9490B] px-4 py-3 text-xs font-extrabold text-white shadow-lg shadow-orange-200/50 transition hover:-translate-y-0.5">
                        <i class="fa-solid fa-floppy-disk mr-1"></i>
                        Simpan Rekening
                    </button>

                </div>

            </form>

        </div>

    </div>

    <div id="withdrawModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-[#24150F]/60 p-4 backdrop-blur-sm">

        <div class="my-auto w-full max-w-lg overflow-hidden rounded-3xl border border-orange-100 bg-white shadow-2xl">

            <!-- Header -->
            <div class="relative overflow-hidden bg-linear-to-br from-[#F97316] to-[#D9490B] px-6 py-6 text-white">

                <div class="pointer-events-none absolute -right-8 -top-12 h-40 w-40 rounded-full border-20px border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-16 right-24 h-32 w-32 rounded-full bg-white/10"></div>

                <div class="relative flex items-start justify-between gap-4">

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-xl">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </span>

                            <div>
                                <h2 class="text-xl font-extrabold">
                                    Tarik Saldo
                                </h2>
                                <p class="mt-1 text-xs text-orange-100">
                                    Pencairan dana toko LokaMarket
                                </p>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                        onclick="closeWithdrawModal()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white transition hover:bg-white/20">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>

            </div>

            <form id="withdrawForm"
                action="{{ route('seller.balance.withdraw') }}"
                method="POST"
                class="space-y-5 p-5 sm:p-6">

                @csrf

                <div class="rounded-2xl border border-orange-100 bg-linear-to-br from-[#FFF7ED] to-[#FFFDFB] p-5">

                    <div class="flex items-center justify-between gap-3">

                        <div>
                            <p class="text-xs font-semibold text-[#8A7264]">
                                Saldo tersedia
                            </p>

                            <p class="mt-2 text-2xl font-extrabold tracking-tight text-[#D9490B] sm:text-3xl">
                                Rp {{ number_format($saldo->saldo_tersedia, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-xl text-orange-600">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                    </div>

                    <div class="mt-4 flex items-center gap-2 border-t border-orange-100 pt-3 text-[11px] text-[#8A7264]">
                        <i class="fa-solid fa-circle-info text-orange-500"></i>
                        Minimum pencairan Rp10.000
                    </div>

                </div>

                <!-- Rekening tujuan -->
                <div>

                    <div class="mb-2 flex items-center justify-between">
                        <label for="rekening_withdraw"
                            class="text-xs font-extrabold text-[#3B2115]">
                            Rekening tujuan
                        </label>

                        <span class="text-[10px] font-semibold text-orange-600">
                            <i class="fa-solid fa-shield-halved mr-1"></i>
                            Terdaftar
                        </span>
                    </div>

                    <div class="relative">

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-orange-500">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>

                        <select id="rekening_withdraw"
                            name="rekening_penjual_id"
                            required
                            class="w-full appearance-none rounded-xl border border-orange-100 bg-white py-3.5 pl-11 pr-10 text-sm font-semibold text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100">

                            <option value="">Pilih rekening tujuan</option>

                            @foreach ($rekening as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('rekening_penjual_id') == $item->id || (!old('rekening_penjual_id') && $item->is_default))>

                                    {{ $item->nama_bank }} — {{ $item->nama_pemilik }}
                                    ({{ $item->nomor_rekening }})

                                    {{ $item->is_default ? ' - Utama' : '' }}

                                </option>
                            @endforeach

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-[#A58E81]">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>

                    </div>

                    @error('rekening_penjual_id')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Nominal -->
                <div>

                    <div class="mb-2 flex items-center justify-between">

                        <label for="jumlah_withdraw"
                            class="text-xs font-extrabold text-[#3B2115]">
                            Nominal pencairan
                        </label>

                        <span class="text-[10px] text-[#A58E81]">
                            Dalam Rupiah
                        </span>

                    </div>

                    <div class="flex overflow-hidden rounded-xl border border-orange-100 bg-white transition focus-within:border-orange-400 focus-within:ring-4 focus-within:ring-orange-100">

                        <span class="flex items-center border-r border-orange-100 bg-orange-50 px-4 text-sm font-extrabold text-orange-700">
                            Rp
                        </span>

                        <input id="jumlah_withdraw"
                            name="jumlah"
                            type="number"
                            min="10000"
                            max="{{ (int) $saldo->saldo_tersedia }}"
                            step="1"
                            value="{{ old('jumlah') }}"
                            required
                            inputmode="numeric"
                            placeholder="Masukkan nominal"
                            class="w-full min-w-0 bg-transparent px-4 py-4 text-lg font-extrabold text-[#3B2115] outline-none placeholder:text-sm placeholder:font-normal placeholder:text-[#B9A69B]">

                    </div>

                    <div class="mt-2 flex justify-between gap-3 text-[10px] text-[#A58E81]">
                        <span>Minimum Rp10.000</span>
                        <span>Maksimal Rp{{ number_format($saldo->saldo_tersedia, 0, ',', '.') }}</span>
                    </div>

                    @error('jumlah')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    <!-- Nominal cepat -->
                    <div class="mt-4">

                        <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-[#A58E81]">
                            Pilih nominal cepat
                        </p>

                        <div class="grid grid-cols-4 gap-2">

                            <button type="button"
                                data-withdraw-amount="10000"
                                class="withdraw-quick-amount rounded-lg border border-orange-100 px-2 py-2.5 text-[10px] font-bold text-orange-600 transition hover:border-orange-400 hover:bg-orange-50">
                                10 Ribu
                            </button>

                            <button type="button"
                                data-withdraw-amount="50000"
                                class="withdraw-quick-amount rounded-lg border border-orange-100 px-2 py-2.5 text-[10px] font-bold text-orange-600 transition hover:border-orange-400 hover:bg-orange-50">
                                50 Ribu
                            </button>

                            <button type="button"
                                data-withdraw-amount="100000"
                                class="withdraw-quick-amount rounded-lg border border-orange-100 px-2 py-2.5 text-[10px] font-bold text-orange-600 transition hover:border-orange-400 hover:bg-orange-50">
                                100 Ribu
                            </button>

                            <button type="button"
                                id="withdrawMaxButton"
                                class="rounded-lg border border-orange-200 bg-orange-50 px-2 py-2.5 text-[10px] font-extrabold text-orange-700 transition hover:bg-orange-100">
                                Maksimal
                            </button>

                        </div>

                    </div>

                    <p id="withdrawAmountError"
                        class="mt-2 hidden text-xs font-semibold text-red-500">
                    </p>

                </div>

                <div class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4">

                    <div class="flex items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>

                        <div>
                            <p class="text-xs font-extrabold text-[#3B2115]">
                                Proses pencairan dana
                            </p>

                            <p class="mt-1 text-[11px] leading-5 text-[#72594B]">
                                Pengajuan akan diperiksa dan disetujui oleh admin LokaMarket terlebih dahulu. Setelah disetujui, pencairan diteruskan melalui Midtrans Iris dan mengikuti proses persetujuan pencairan yang berlaku.
                            </p>
                        </div>

                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">

                        <div class="text-center">
                            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-[10px] font-extrabold text-blue-600">1</span>
                            <p class="mt-1 text-[9px] font-semibold text-[#72594B]">Pengajuan</p>
                        </div>

                        <div class="text-center">
                            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-[10px] font-extrabold text-blue-600">2</span>
                            <p class="mt-1 text-[9px] font-semibold text-[#72594B]">Persetujuan admin</p>
                        </div>

                        <div class="text-center">
                            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-[10px] font-extrabold text-blue-600">3</span>
                            <p class="mt-1 text-[9px] font-semibold text-[#72594B]">Pencairan</p>
                        </div>

                    </div>

                </div>

                <div class="flex gap-3 border-t border-orange-50 pt-4">

                    <button type="button"
                        onclick="closeWithdrawModal()"
                        class="flex-1 rounded-xl border border-orange-100 px-4 py-3.5 text-xs font-bold text-[#72594B] transition hover:bg-orange-50">
                        Batal
                    </button>

                    <button id="submitWithdrawButton"
                        type="submit"
                        class="flex-1 rounded-xl bg-linear-to-r from-orange-500 to-[#D9490B] px-4 py-3.5 text-xs font-extrabold text-white shadow-lg shadow-orange-200/50 transition hover:-translate-y-0.5 hover:shadow-orange-300/60 disabled:cursor-not-allowed disabled:opacity-50">

                        <i class="fa-solid fa-paper-plane mr-1"></i>
                        Ajukan Pencairan

                    </button>

                </div>

            </form>

        </div>

    </div>

    <div id="saldo-modal-validation"
        data-rekening-error="{{ $errors->hasAny([
            'metode',
            'nama_bank',
            'nama_pemilik',
            'nomor_rekening',
            'is_default'
        ]) ? 'true' : 'false' }}"
        data-withdraw-error="{{ $errors->hasAny([
            'rekening_penjual_id',
            'jumlah'
        ]) ? 'true' : 'false' }}"
        hidden></div>

    <x-custom-alert-confirmation/>  

@endsection
