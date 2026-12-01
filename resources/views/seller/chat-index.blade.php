
@extends('layouts.seller')

@section('title', 'Pesan Masuk - LokaMarket')
@section('page-heading', 'Pesan Masuk')

@section('content')

<div class="min-h-screen bg-[#FFF9F2] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl space-y-6">

        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm">

            <div class="relative z-10">

                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20">
                    <i class="fa-solid fa-message text-2xl"></i>
                </div>

                <h1 class="text-2xl font-bold sm:text-3xl">
                    Pesan Masuk
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-relaxed text-orange-50">
                    Kelola percakapan dan layani pertanyaan pelanggan tokomu melalui Live Chat LokaMarket.
                </p>

                <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-2 text-sm font-medium">
                    <i class="fa-solid fa-store"></i>
                    {{ $toko->nama_toko }}
                </div>

            </div>

            <i class="fa-solid fa-comments absolute -bottom-7 -right-3 text-8xl text-white/10"></i>

        </section>

        <section class="overflow-hidden rounded-3xl border border-[#F1DCC8] bg-white shadow-sm">

            <div class="border-b border-[#F1DCC8] px-5 py-5 sm:px-6">

                <div class="flex items-center justify-between gap-3">

                    <div>
                        <h2 class="text-lg font-bold text-[#3B2115]">
                            Percakapan Pelanggan
                        </h2>

                        <p class="mt-1 text-sm text-[#72594B]">
                            Daftar pelanggan yang menghubungi tokomu.
                        </p>
                    </div>

                    <span class="rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-[#EA580C]">
                        {{ $chats->count() }} Chat
                    </span>

                </div>

            </div>

            @forelse ($chats as $chat)

                <div class="flex items-center gap-3 border-b border-[#F5EAE0] px-5 py-4 transition hover:bg-[#FFF9F2] sm:px-6">

                    <a href="{{ route('seller.chat.ruang', $chat->id) }}"
                       class="flex min-w-0 flex-1 items-center gap-4">

                        <div class="relative h-14 w-14 shrink-0">

                            <div class="absolute inset-0 overflow-hidden rounded-full border-2 border-orange-100 bg-[#FFF1E6] p-0.5 shadow-sm">

                                <div class="flex h-full w-full items-center justify-center rounded-full bg-gradient-to-br from-[#F97316] to-[#C2410C] text-xl font-bold uppercase text-white">
                                    {{ strtoupper(substr($chat->customer->nama ?? $chat->customer->username ?? 'U', 0, 1)) }}
                                </div>

                            </div>

                            <span class="absolute bottom-0 right-0 z-10 h-3.5 w-3.5 rounded-full border-2 border-white bg-green-500"></span>

                        </div>  
                        
                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-3">

                                <h3 class="truncate font-bold text-[#3B2115]">
                                    {{ $chat->customer?->nama ?? $chat->customer?->username ?? 'Customer tidak tersedia' }}
                                </h3>

                                <span class="shrink-0 text-xs text-[#A18A7A]">
                                    {{ $chat->pesanTerakhir?->created_at?->format('d M, H:i') ?? $chat->created_at->format('d M Y') }}
                                </span>

                            </div>

                            <p class="mt-1 truncate text-sm text-[#72594B]">

                                @if ($chat->pesanTerakhir)

                                    @if ($chat->pesanTerakhir->sender_id === auth()->id())
                                        <span class="font-medium">Kamu:</span>
                                    @endif

                                    {{ $chat->pesanTerakhir->isi_pesan }}

                                @else

                                    <span class="italic text-[#A18A7A]">
                                        Customer belum mengirim pesan.
                                    </span>

                                @endif

                            </p>

                        </div>

                    </a>

                    <form id="hapusChatForm{{ $chat->id }}"
                        action="{{ route('seller.chat.hapus', $chat->id) }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button
                            type="button"
                            data-confirm
                            data-form="hapusChatForm{{ $chat->id }}"
                            data-theme="red"
                            data-title="Hapus Percakapan?"
                            data-message="Apakah kamu yakin ingin menghapus percakapan dengan {{ $chat->customer?->nama ?? $chat->customer?->username ?? 'Customer' }}? Percakapan akan disembunyikan dari daftar pesan tokomu."
                            data-confirm-text="Ya, Hapus"
                            data-icon="fa-solid fa-trash-can"
                            class="group flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#A18A7A] transition hover:bg-red-50 hover:text-red-600"
                            title="Hapus percakapan"
                        >
                            <i class="fa-regular fa-trash-can"></i>
                        </button>

                    </form>

                </div>

            @empty

                <div class="px-6 py-16 text-center">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-orange-50">
                        <i class="fa-regular fa-comments text-3xl text-[#EA580C]"></i>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-[#3B2115]">
                        Belum Ada Pesan Masuk
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-[#72594B]">
                        Ketika pelanggan menghubungi tokomu, percakapan akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

        </section>

    </div>

</div>

<x-custom-alert-confirmation/>

@endsection
