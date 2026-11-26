@extends('layouts.admin')

@section('title', 'Withdraw - LokaMarket')

@section('page-heading', 'Withdraw')

@section('content')

<div class="space-y-6">

    <x-alert-session />

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm sm:p-8">

        <div class="relative z-10 max-w-2xl">

            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                <i class="fa-solid fa-money-bill-transfer text-xl"></i>
            </div>

            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-100">
                LokaMarket Administration
            </p>

            <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                Withdraw Penjual
            </h1>

            <p class="mt-2 max-w-xl text-xs leading-6 text-orange-50 sm:text-sm">
                Kelola permintaan penarikan dana dari penjual LokaMarket.
                Periksa pengajuan, berikan persetujuan, dan pantau proses
                transfer dana hingga pencairan berhasil.
            </p>

        </div>

        {{-- Dekorasi Background --}}
        <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full border-[35px] border-white/10"></div>

        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

        <div class="pointer-events-none absolute bottom-5 right-6 hidden text-7xl text-white/10 sm:block">
            <i class="fa-solid fa-money-bill-transfer"></i>
        </div>

    </section>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#A58E81]">Total Dana Dicairkan</p>
                    <h2 class="mt-2 text-xl font-extrabold text-[#3B2115]">
                        Rp{{ number_format($totalPenarikan, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs font-semibold text-green-600">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        Total withdraw berhasil
                    </p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#A58E81]">Menunggu</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ number_format($totalMenunggu) }}
                    </h2>
                    <p class="mt-2 text-xs font-semibold text-amber-600">
                        <i class="fa-solid fa-clock mr-1"></i>
                        Perlu persetujuan
                    </p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#A58E81]">Menunggu Transfer</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ number_format($totalDisetujui) }}
                    </h2>
                    <p class="mt-2 text-xs font-semibold text-blue-600">
                        <i class="fa-solid fa-spinner mr-1"></i>
                        Sudah disetujui admin
                    </p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-rotate"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#A58E81]">Berhasil</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#3B2115]">
                        {{ number_format($totalBerhasil) }}
                    </h2>
                    <p class="mt-2 text-xs font-semibold text-green-600">
                        <i class="fa-solid fa-check mr-1"></i>
                        Penarikan selesai
                    </p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">

        <form action="{{ route('admin.withdraw') }}" method="GET"
            class="flex flex-col gap-4">

            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                <div class="relative w-full lg:max-w-sm">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-xs text-[#A58E81]"></i>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari toko, pemilik, rekening, atau ID withdraw..."
                        class="w-full rounded-xl border border-orange-100 bg-[#FFF9F4] py-3 pl-10 pr-4 text-xs text-[#3B2115] outline-none transition focus:border-orange-300 focus:ring-2 focus:ring-orange-100">
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit"
                        class="rounded-lg bg-orange-500 px-4 py-2.5 text-[10px] font-bold text-white transition hover:bg-orange-600">
                        <i class="fa-solid fa-magnifying-glass mr-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.withdraw') }}"
                        class="rounded-lg border border-orange-100 px-4 py-2.5 text-[10px] font-semibold text-[#72594B] transition hover:bg-orange-50">
                        Reset
                    </a>
                </div>

            </div>

            <div class="flex flex-wrap gap-2">

                @php
                    $filterStatus = [
                        '' => 'Semua',
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Menunggu Transfer',
                        'berhasil' => 'Berhasil',
                        'ditolak' => 'Ditolak',
                    ];
                @endphp

                @foreach ($filterStatus as $value => $label)
                    <button
                        type="submit"
                        name="status"
                        value="{{ $value }}"
                        class="rounded-lg px-4 py-2 text-[10px] font-bold transition
                        {{ request('status', '') === $value
                            ? 'bg-orange-500 text-white'
                            : 'border border-orange-100 text-[#72594B] hover:bg-orange-50' }}">
                        {{ $label }}
                    </button>
                @endforeach

            </div>

        </form>

    </div>

    {{-- TABEL WITHDRAW --}}
    <div class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-orange-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#3B2115]">
                    Daftar Withdraw
                </h2>
                <p class="mt-1 text-[10px] text-[#A58E81]">
                    Permintaan penarikan dana dari penjual.
                </p>
            </div>

            <span class="w-fit rounded-full bg-orange-50 px-3 py-1.5 text-[9px] font-bold text-orange-600">
                {{ $withdraw->total() }} Pengajuan
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px]">

                <thead class="bg-[#FFF9F4]">
                    <tr class="text-left">
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            ID Withdraw
                        </th>
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Penjual
                        </th>
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Nominal
                        </th>
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Rekening
                        </th>
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Tanggal
                        </th>
                        <th class="px-5 py-3 text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Status
                        </th>
                        <th class="px-5 py-3 text-center text-[9px] font-bold uppercase tracking-wide text-[#A58E81]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-orange-50">

                    @forelse ($withdraw as $item)

                        @php
                            $toko = $item->saldoPenjual?->toko;
                            $pemilik = $toko?->user;

                            $warnaStatus = match ($item->status) {
                                'menunggu' => 'bg-amber-100 text-amber-700',
                                'disetujui' => 'bg-blue-100 text-blue-700',
                                'berhasil' => 'bg-green-100 text-green-700',
                                'ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp

                        <tr class="transition hover:bg-[#FFF9F4]">

                            <td class="px-5 py-4">
                                <p class="text-xs font-bold text-[#3B2115]">
                                    {{ $item->nomor_penarikan }}
                                </p>
                                <p class="mt-1 text-[9px] text-[#A58E81]">
                                    #{{ $item->id }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                                        <i class="fa-solid fa-store text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-[#3B2115]">
                                            {{ $toko?->nama_toko ?? 'Toko tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-[9px] text-[#A58E81]">
                                            {{ $pemilik?->username ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="text-xs font-extrabold text-[#3B2115]">
                                    Rp{{ number_format($item->jumlah, 0, ',', '.') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if ($item->rekening)
                                    <p class="text-xs font-semibold text-[#3B2115]">
                                        {{ $item->rekening->nama_bank }}
                                    </p>
                                    <p class="mt-1 text-[9px] text-[#A58E81]">
                                        {{ $item->rekening->nama_pemilik }}
                                    </p>
                                    <p class="mt-1 text-[9px] text-[#72594B]">
                                        {{ $item->rekening->nomor_rekening }}
                                    </p>
                                @else
                                    <span class="text-[10px] text-red-500">
                                        Rekening tidak ditemukan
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
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-bold {{ $warnaStatus }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.withdraw.detail', $item->id) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-orange-50 px-3 py-2 text-[9px] font-bold text-orange-600 transition hover:bg-orange-100">
                                    <i class="fa-solid fa-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-orange-400">
                                    <i class="fa-solid fa-money-bill-transfer text-xl"></i>
                                </div>
                                <p class="mt-4 text-sm font-bold text-[#3B2115]">
                                    Tidak ada pengajuan withdraw
                                </p>
                                <p class="mt-1 text-xs text-[#A58E81]">
                                    Data pengajuan akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($withdraw->hasPages())
            <div class="border-t border-orange-100 px-5 py-4">
                {{ $withdraw->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
