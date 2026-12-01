
@extends('layouts.customer')

@section('title', 'Chat Saya - LokaMarket')
@section('page-heading', 'Chat Saya')

@section('content')

<div class="min-h-screen bg-[#FFF9F2] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl space-y-6">

        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm">
            <div class="relative z-10">
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20">
                    <i class="fa-solid fa-comments text-2xl"></i>
                </div>

                <h1 class="text-2xl font-bold sm:text-3xl">
                    Chat Saya
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-relaxed text-orange-50">
                    Hubungi pemilik toko untuk bertanya mengenai produk, pesanan, dan informasi lainnya.
                </p>
            </div>

            <i class="fa-solid fa-comment-dots absolute -bottom-7 -right-3 text-8xl text-white/10"></i>
        </section>

        <section class="overflow-hidden rounded-3xl border border-[#F1DCC8] bg-white shadow-sm">

            <div class="border-b border-[#F1DCC8] px-5 py-5 sm:px-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#3B2115]">
                            Semua Percakapan
                        </h2>
                        <p class="mt-1 text-sm text-[#72594B]">
                            Riwayat komunikasi dengan toko.
                        </p>
                    </div>

                    <span class="rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-[#EA580C]">
                        {{ $chats->count() }} Percakapan
                    </span>
                </div>
            </div>

            @forelse ($chats as $chat)

                <div class="flex items-center gap-3 border-b border-[#F5EAE0] px-4 py-4 transition hover:bg-[#FFF9F2] sm:gap-4 sm:px-6">

                    <a href="{{ route('cust.chat.ruang', $chat->id) }}"
                       class="flex min-w-0 flex-1 items-center gap-4">

                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-orange-100">

                            @if ($chat->toko?->foto_profil)
                                <img
                                    src="{{ asset('storage/' . $chat->toko->foto_profil) }}"
                                    alt="{{ $chat->toko->nama_toko }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <i class="fa-solid fa-store text-xl text-[#EA580C]"></i>
                            @endif

                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-3">
                                <h3 class="truncate font-bold text-[#3B2115]">
                                    {{ $chat->toko?->nama_toko ?? 'Toko tidak tersedia' }}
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
                                        Belum ada pesan. Mulai percakapan sekarang.
                                    </span>
                                @endif
                            </p>

                        </div>

                        <i class="fa-solid fa-chevron-right shrink-0 text-xs text-[#C5A995]"></i>

                    </a>

                    {{-- Tombol Hapus --}}
                    <form
                        id="hapusChatForm{{ $chat->id }}"
                        action="{{ route('cust.chat.hapus', $chat->id) }}"
                        method="POST"
                        class="shrink-0"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="button"
                            data-confirm
                            data-form="hapusChatForm{{ $chat->id }}"
                            data-theme="red"
                            data-title="Hapus Percakapan?"
                            data-message="Apakah kamu yakin ingin menghapus percakapan dengan {{ $chat->toko?->nama_toko ?? 'Toko ini' }}? Percakapan akan disembunyikan dari daftar pesanmu."
                            data-confirm-text="Ya, Hapus"
                            data-icon="fa-solid fa-trash-can"
                            title="Hapus percakapan"
                            aria-label="Hapus percakapan"
                            class="flex h-10 w-10 items-center justify-center rounded-xl text-[#A18A7A] transition hover:bg-red-50 hover:text-red-600"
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
                        Belum Ada Percakapan
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-[#72594B]">
                        Kamu belum memiliki percakapan dengan toko mana pun. Kunjungi produk dan mulai chat dengan pemilik toko.
                    </p>

                    <a href="{{ route('cust.landingPage') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#F97316] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#EA580C]">
                        <i class="fa-solid fa-bag-shopping"></i>
                        Jelajahi Produk
                    </a>

                </div>

            @endforelse

        </section>

    </div>

</div>

@endsection
