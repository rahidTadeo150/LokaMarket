
@extends(auth()->user()->role === 'customer' ? 'layouts.customer' : 'layouts.seller')

@section('title', 'Live Chat - LokaMarket')
@section('page-heading', 'Live Chat')

@section('content')

@php
    $isCustomer = auth()->user()->role === 'customer';

    $lawanBicara = $isCustomer
        ? $chats->toko?->user
        : $chats->customer;

    $namaPenerima = $isCustomer
        ? ($chats->toko?->nama_toko ?? 'Toko')
        : ($lawanBicara?->nama ?? $lawanBicara?->username ?? 'Customer');

    $fotoPenerima = $isCustomer
        ? ($chats->toko?->foto_profil ?? $lawanBicara?->foto_profil)
        : $lawanBicara?->foto_profil;

    $inisialPenerima = mb_strtoupper(
        mb_substr(trim($namaPenerima), 0, 1)
    );

    $routeKirim = $isCustomer
        ? route('cust.chat.kirim', $chats->id)
        : route('seller.chat.kirim', $chats->id);

    $routeKembali = $isCustomer
        ? route('cust.chat.index')
        : route('seller.chat.index');
@endphp

<div class="min-h-[calc(100vh-100px)] bg-[#FFF9F2] px-3 py-4 sm:px-6 sm:py-6">

    <div class="mx-auto flex h-[calc(100vh-145px)] min-h-[500px] max-w-5xl flex-col overflow-hidden rounded-3xl border border-[#F1DCC8] bg-white shadow-sm">

        {{-- HEADER CHAT --}}
        <header class="flex shrink-0 items-center gap-3 border-b border-[#F1DCC8] bg-white px-4 py-4 sm:px-6">

            <a href="{{ $routeKembali }}"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#72594B] transition hover:bg-orange-50 hover:text-[#EA580C]"
                aria-label="Kembali">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            {{-- FOTO PROFIL LAWAN BICARA --}}
            <div class="relative flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-orange-100 bg-[#FFF1E6] p-0.5 shadow-sm">

                @if ($fotoPenerima)

                    <img
                        src="{{ asset('storage/' . $fotoPenerima) }}"
                        alt="{{ $namaPenerima }}"
                        class="h-full w-full rounded-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    >

                    <div class="hidden h-full w-full items-center justify-center rounded-full bg-gradient-to-br from-[#F97316] to-[#C2410C] text-lg font-bold uppercase text-white">
                        {{ $inisialPenerima }}
                    </div>

                @else

                    <div class="flex h-full w-full items-center justify-center rounded-full bg-gradient-to-br from-[#F97316] to-[#C2410C] text-lg font-bold uppercase text-white">
                        {{ $inisialPenerima }}
                    </div>

                @endif

            </div>

            <div class="min-w-0 flex-1">

                <h2 class="truncate font-bold text-[#3B2115]">
                    {{ $namaPenerima }}
                </h2>

                <p class="mt-0.5 text-xs text-[#8A7668]">
                    {{ $isCustomer ? 'Pemilik Toko' : 'Customer' }} LokaMarket
                </p>

            </div>

            <div class="hidden items-center gap-2 rounded-full bg-green-50 px-3 py-2 text-xs font-semibold text-green-700 sm:flex">
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                Live Chat
            </div>

        </header>

        {{-- AREA PESAN --}}
        <main
            id="chatMessages"
            data-chat-messages
            data-percakapan-id="{{ $chats->id }}"
            class="flex-1 space-y-4 overflow-y-auto bg-[#FFFCF9] px-4 py-5 sm:px-6"
        >

            <div class="mx-auto mb-5 max-w-md text-center">

                <span class="inline-flex items-center gap-2 rounded-full border border-[#F1DCC8] bg-white px-4 py-2 text-xs text-[#8A7668]">
                    <i class="fa-solid fa-lock text-[#EA580C]"></i>
                    Percakapan pribadi antara kamu dan {{ $namaPenerima }}
                </span>

            </div>

            @forelse ($chats->pesan as $pesan)

                @php
                    $pesanSaya = $pesan->sender_id == auth()->id();
                    $pesanSistem = ($pesan->jenis_pesan ?? 'text') === 'system';
                @endphp

                @if ($pesanSistem)

                    {{-- PESAN SISTEM HAPUS CHAT --}}
                    <div
                        class="my-5 flex w-full justify-center"
                        data-message-id="{{ $pesan->id }}"
                    >

                        <div class="max-w-[90%] rounded-full border border-orange-100 bg-[#FFF4E8] px-4 py-2 text-center shadow-sm">

                            <div class="flex items-center justify-center gap-2">

                                <i class="fa-solid fa-circle-info text-xs text-[#EA580C]"></i>

                                <p class="text-xs font-medium leading-relaxed text-[#A66A3F]">
                                    {{ $pesan->isi_pesan }}
                                </p>

                            </div>

                            <span class="mt-1 block text-[10px] text-[#A18A7A]">
                                {{ $pesan->created_at->format('H:i') }}
                            </span>

                        </div>

                    </div>

                @else

                    {{-- PESAN BIASA --}}
                    <div
                        class="flex w-full {{ $pesanSaya ? 'justify-end' : 'justify-start' }}"
                        data-message-id="{{ $pesan->id }}"
                    >

                        <div class="max-w-[85%] sm:max-w-[70%]">

                            <div class="{{ $pesanSaya ? 'rounded-2xl rounded-br-md bg-[#F97316] text-white' : 'rounded-2xl rounded-bl-md border border-[#F1DCC8] bg-white text-[#3B2115]' }} px-4 py-3 shadow-sm">

                                <p class="whitespace-pre-wrap break-words text-sm leading-relaxed">{{ $pesan->isi_pesan }}</p>

                            </div>

                            <div class="mt-1 flex items-center gap-1.5 px-1 text-[10px] text-[#A18A7A] {{ $pesanSaya ? 'justify-end' : 'justify-start' }}">

                                <span>
                                    {{ $pesan->created_at->format('H:i') }}
                                </span>

                                @if ($pesanSaya)

                                    @if ($pesan->dibaca_pada)
                                        <i class="fa-solid fa-check-double text-[#EA580C]" title="Dibaca"></i>
                                    @else
                                        <i class="fa-solid fa-check" title="Terkirim"></i>
                                    @endif

                                @endif

                            </div>

                        </div>

                    </div>

                @endif

            @empty

                <div id="chatEmptyState" class="flex h-full flex-col items-center justify-center py-10 text-center">

                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-orange-50">
                        <i class="fa-regular fa-comment-dots text-2xl text-[#EA580C]"></i>
                    </div>

                    <h3 class="mt-4 font-bold text-[#3B2115]">
                        Mulai Percakapan
                    </h3>

                    <p class="mt-1 max-w-xs text-sm text-[#8A7668]">
                        Kirim pesan pertama untuk memulai percakapan dengan {{ $namaPenerima }}.
                    </p>

                </div>

            @endforelse

        </main>

        {{-- FORM KIRIM PESAN --}}
        <footer class="shrink-0 border-t border-[#F1DCC8] bg-white p-3 sm:p-4">

            <form
                id="chatForm"
                data-chat-form
                action="{{ $routeKirim }}"
                method="POST"
                class="flex items-end gap-2 sm:gap-3"
            >

                @csrf

                <div class="min-w-0 flex-1">

                    <textarea
                        id="chatInput"
                        name="isi_pesan"
                        data-chat-input
                        rows="1"
                        maxlength="5000"
                        placeholder="Tulis pesan..."
                        class="block max-h-32 min-h-12 w-full resize-none rounded-2xl border border-[#EAD8C8] bg-[#FFFCF9] px-4 py-3 text-sm text-[#3B2115] outline-none transition placeholder:text-[#B29B89] focus:border-[#F97316] focus:ring-2 focus:ring-orange-100"
                        required
                    ></textarea>

                    <p class="mt-1 px-2 text-[10px] text-[#A18A7A]">
                        Tekan Enter untuk mengirim, Shift + Enter untuk baris baru.
                    </p>

                </div>

                <button
                    type="submit"
                    data-chat-send
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#F97316] to-[#C2410C] text-white shadow-sm transition hover:brightness-105 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50"
                    aria-label="Kirim pesan"
                >
                    <i class="fa-solid fa-paper-plane"></i>
                </button>

            </form>

            <p
                id="chatError"
                data-chat-error
                class="mt-2 hidden text-xs text-red-600"
            ></p>

        </footer>

    </div>

</div>

@endsection
