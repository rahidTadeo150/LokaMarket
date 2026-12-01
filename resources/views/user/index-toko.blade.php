
@extends('layouts.customer')

@section('title', 'Jelajahi Toko - LokaMarket')

@section('content')
<main>

    {{-- HERO SECTION --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#FFF3E2] to-[#FBAD51]">

        <div class="flex flex-col-reverse items-center justify-between gap-8 px-5 py-10 sm:px-8 md:flex-row md:px-16 md:py-14">

            <div class="flex min-w-0 w-full flex-col items-center gap-y-3 text-center md:w-7/12 md:items-start md:text-left">

                <span class="mb-2 flex w-fit items-center gap-1.5 rounded-full border border-orange-200 bg-white px-3 py-1 text-xs font-medium uppercase text-orange-600 shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    Jelajahi Toko
                </span>

                <div>
                    <h1 class="max-w-xl text-3xl font-bold leading-tight text-[#3B2115] sm:text-4xl lg:text-5xl">
                        Temukan Toko Lokal,
                        <br>
                        <span class="text-[#C1440E]">Dukung UMKM Indonesia.</span>
                    </h1>

                    <p class="mt-4 max-w-lg text-sm leading-6 text-[#72594B] sm:text-base">
                        Temukan berbagai toko menarik dari pelaku UMKM lokal.
                        Jelajahi produk unggulan, kenali penjualnya, dan
                        berbelanja langsung dari toko favoritmu.
                    </p>
                </div>

                {{-- STATISTIK --}}
                <div class="mt-4 flex w-full flex-wrap justify-center gap-3 sm:gap-5 md:justify-start">

                    <div class="flex min-w-32 items-center gap-3 rounded-xl border border-orange-100 bg-white/80 px-4 py-3 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-[#C1440E]">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-[#3B2115]">
                                {{ number_format($tokos->total(), 0, ',', '.') }}
                            </p>
                            <p class="text-[10px] text-[#8B7162]">Toko terdaftar</p>
                        </div>
                    </div>

                    <div class="flex min-w-32 items-center gap-3 rounded-xl border border-orange-100 bg-white/80 px-4 py-3 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-[#C1440E]">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-[#3B2115]">
                                {{ number_format($tokos->sum('jumlah_produk'), 0, ',', '.') }}
                            </p>
                            <p class="text-[10px] text-[#8B7162]">Produk di halaman ini</p>
                        </div>
                    </div>

                </div>

                {{-- DAFTAR TOKO BERGERAK --}}
                <div class="mt-5 w-full min-w-0 overflow-hidden">

                    <div class="relative w-full overflow-hidden rounded-full border border-orange-100 bg-white/50 p-2 shadow-lg">

                        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white/70 to-transparent"></div>
                        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white/70 to-transparent"></div>

                        <div class="flex w-max animate-kategori-slide items-center gap-2">

                            @foreach ($tokos as $toko)
                                <a href="{{ route('cust.detailToko', $toko->slug) }}"
                                   class="shrink-0 rounded-full bg-orange-50 px-4 py-2 text-xs font-semibold text-[#C1440E] transition hover:bg-orange-100">
                                    <i class="fa-solid fa-store mr-1.5"></i>
                                    {{ $toko->nama_toko }}
                                </a>
                            @endforeach

                            @foreach ($tokos as $toko)
                                <a href="{{ route('cust.detailToko', $toko->slug) }}"
                                   class="shrink-0 rounded-full bg-orange-50 px-4 py-2 text-xs font-semibold text-[#C1440E] transition hover:bg-orange-100">
                                    <i class="fa-solid fa-store mr-1.5"></i>
                                    {{ $toko->nama_toko }}
                                </a>
                            @endforeach

                        </div>
                    </div>

                    <p class="mt-2 text-center text-[10px] text-[#A88978] md:text-left">
                        Temukan berbagai toko UMKM dan produk unggulannya!
                    </p>

                </div>

            </div>

            <div class="relative flex w-full items-center justify-center md:absolute md:right-0 md:top-0 md:bottom-0 md:w-5/12">
                <svg
                    viewBox="0 0 600 480"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-auto w-full max-w-[520px] md:h-full md:max-h-[440px]"
                    fill="none"
                >
                    <circle cx="300" cy="240" r="205" fill="#FFE6CB"/>
                    <circle cx="300" cy="240" r="165" fill="#FFF3E8"/>

                    <circle cx="115" cy="105" r="12" fill="#F9B66D"/>
                    <circle cx="480" cy="105" r="9" fill="#F9B66D"/>
                    <circle cx="500" cy="350" r="14" fill="#F9B66D"/>
                    <circle cx="100" cy="350" r="8" fill="#F9B66D"/>

                    <path d="M120 390H480" stroke="#D9A77D" stroke-width="5" stroke-linecap="round"/>

                    <!-- Toko -->
                    <rect x="165" y="165" width="270" height="220" rx="12" fill="#FFFFFF"/>
                    <path d="M150 165L180 95H420L450 165H150Z" fill="#E85D04"/>

                    <!-- Atap toko -->
                    <path d="M180 95H420L450 165H150L180 95Z" fill="#F97316"/>
                    <path d="M180 95L165 165H210L225 95H180Z" fill="#FFFFFF"/>
                    <path d="M270 95L255 165H300L315 95H270Z" fill="#FFFFFF"/>
                    <path d="M360 95L345 165H390L405 95H360Z" fill="#FFFFFF"/>

                    <rect x="165" y="165" width="270" height="220" fill="#FFF9F4"/>
                    <path d="M165 165H435V190H165Z" fill="#E85D04"/>

                    <!-- Papan nama -->
                    <rect x="225" y="205" width="150" height="43" rx="9" fill="#3B2115"/>
                    <text x="300" y="232" text-anchor="middle" fill="#FFFFFF" font-size="19" font-weight="bold" font-family="Arial">
                        LokaMarket
                    </text>

                    <!-- Jendela kiri -->
                    <rect x="185" y="270" width="95" height="90" rx="8" fill="#FFD7AD"/>
                    <rect x="194" y="280" width="77" height="70" rx="5" fill="#FFFFFF"/>
                    <path d="M232 280V350" stroke="#F1DCC8" stroke-width="4"/>

                    <!-- Produk etalase -->
                    <rect x="201" y="310" width="20" height="30" rx="4" fill="#F97316"/>
                    <rect x="241" y="300" width="20" height="40" rx="4" fill="#EAB36C"/>
                    <path d="M201 310L211 302L221 310" stroke="#C2410C" stroke-width="2"/>

                    <!-- Pintu -->
                    <rect x="305" y="265" width="105" height="120" rx="8" fill="#8A4B2A"/>
                    <rect x="314" y="274" width="87" height="102" rx="5" fill="#F8C99E"/>
                    <path d="M357 274V376" stroke="#8A4B2A" stroke-width="3"/>
                    <circle cx="345" cy="328" r="4" fill="#8A4B2A"/>
                    <circle cx="370" cy="328" r="4" fill="#8A4B2A"/>

                    <!-- Tas belanja -->
                    <path d="M95 315H160L151 395H104L95 315Z" fill="#F97316"/>
                    <path d="M112 315C112 282 143 282 143 315" stroke="#C2410C" stroke-width="7" stroke-linecap="round"/>
                    <path d="M113 345H143" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round"/>
                    <path d="M128 333V357" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round"/>

                    <!-- Paket -->
                    <rect x="420" y="325" width="75" height="65" rx="7" fill="#D99A5B"/>
                    <path d="M420 345H495" stroke="#FFF3E8" stroke-width="5"/>
                    <path d="M458 325V390" stroke="#FFF3E8" stroke-width="5"/>
                    <path d="M445 325C445 305 470 305 470 325" stroke="#A86A36" stroke-width="4"/>

                    <!-- Tanaman -->
                    <path d="M75 390H130L123 420H82L75 390Z" fill="#C76B35"/>
                    <path d="M102 390C70 365 78 345 102 355C100 330 127 325 128 355C150 335 165 360 130 380" fill="#5D9565"/>
                    <path d="M128 390C145 365 155 375 140 390" fill="#78A878"/>

                    <!-- Dekorasi -->
                    <path d="M470 155L480 135L490 155L510 165L490 175L480 195L470 175L450 165L470 155Z" fill="#F9B66D"/>
                    <path d="M115 210L122 196L129 210L143 217L129 224L122 238L115 224L101 217L115 210Z" fill="#F9B66D"/>

                    <!-- Bayangan -->
                    <ellipse cx="300" cy="410" rx="205" ry="12" fill="#E9B98F" opacity=".45"/>
                </svg>
            </div>

        </div>
    </section>

    {{-- DAFTAR TOKO --}}
    <section id="daftarToko" class="bg-[#FFF9F4] py-12 sm:py-16">

        <div class="px-5 sm:px-8 lg:px-10">

            {{-- JUDUL --}}
            <div class="text-center">
                <p class="text-xs font-extrabold tracking-wider text-[#C1440E]">
                    MARKETPLACE LOKAL
                </p>

                <h2 class="mt-1.5 text-2xl font-bold text-[#3A2317] sm:text-3xl">
                    Jelajahi Semua Toko
                </h2>

                <p class="mt-2 text-sm text-[#8B7162]">
                    Temukan produk unggulan dari para pelaku UMKM lokal.
                </p>
            </div>

            {{-- SEARCH DAN INFORMASI --}}
            <div class="mx-auto mt-8 flex max-w-7xl flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div class="w-full sm:max-w-md">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#A58D7E]"></i>

                        <input
                            type="text"
                            id="searchToko"
                            placeholder="Cari nama toko..."
                            autocomplete="off"
                            class="w-full rounded-full border border-[#F0E2D7] bg-white py-3.5 pl-11 pr-12 text-sm text-[#3B2115] shadow-sm outline-none transition placeholder:text-[#B6A69C] focus:border-[#E85D04] focus:ring-4 focus:ring-orange-100"
                        >

                        <button
                            type="button"
                            id="clearSearchToko"
                            class="absolute right-3 top-1/2 hidden h-8 w-8 items-center justify-center rounded-full text-[#A58D7E] transition hover:bg-orange-50 hover:text-[#E85D04]"
                            aria-label="Hapus pencarian"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <p class="text-center text-xs text-[#8B7162] sm:text-right">
                    Menampilkan
                    <span id="jumlahToko" class="font-bold text-[#C1440E]">{{ $tokos->count() }}</span>
                    toko pada halaman ini
                </p>

            </div>

            {{-- KARTU TOKO --}}
            <div id="daftarTokoGrid" class="mx-auto mt-8 grid max-w-7xl grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                @forelse ($tokos as $toko)

                    <article
                        class="kartu-toko group flex h-full flex-col overflow-hidden rounded-2xl border border-[#F3E5D9] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-300 hover:shadow-xl"
                        data-nama-toko="{{ strtolower($toko->nama_toko) }}"
                    >

                        {{-- HEADER TOKO --}}
                        <div class="relative p-5">

                            <div class="flex items-center gap-3">

                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl border border-orange-100 bg-orange-50">

                                    @if ($toko->foto_profil)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($toko->foto_profil) }}"
                                            alt="{{ $toko->nama_toko }}"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="flex h-full w-full items-center justify-center">
                                            <i class="fa-solid fa-store text-2xl text-[#C1440E]"></i>
                                        </div>
                                    @endif

                                </div>

                                <div class="min-w-0 flex-1">

                                    <h3 class="truncate text-base font-bold text-[#3B2115] transition group-hover:text-[#C1440E]">
                                        {{ $toko->nama_toko }}
                                    </h3>

                                    <div class="flex items-center gap-1.5 px-2">
                                        <i class="fa-solid fa-star text-[10px] text-amber-400"></i>

                                        <span class="text-[11px] font-bold text-[#3B2115]">
                                            {{ number_format($ratingRataRata ?? 0, 1) }}
                                        </span>

                                        <span class="text-[10px] text-[#8A7264]">
                                            ({{ number_format($jumlahRating ?? 0) }})
                                        </span>
                                    </div>

                                    <p class="mt-1 truncate text-[10px] font-semibold text-[#8A7264]">
                                        <i class="fa-solid fa-location-dot mr-1 text-[#C1440E]"></i>
                                        {{ $toko->alamat_lengkap ?? 'Alamat belum tersedia' }}
                                    </p>

                                </div>

                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[#C1440E]">
                                    <i class="fa-solid fa-store text-sm"></i>
                                </div>

                            </div>

                        </div>

                        <div class="mx-5 border-t border-dashed border-[#F0E5DC]"></div>

                        {{-- PRODUK TOKO --}}
                        <div class="flex-1 p-5">

                            <div class="mb-4 flex items-center justify-between">
                                <h4 class="text-xs font-bold text-[#3B2115]">
                                    Produk Terbaru
                                </h4>

                                <span class="text-[10px] text-[#A88978]">
                                    {{ $toko->produk->count() }} ditampilkan
                                </span>
                            </div>

                            @if ($toko->produk->isNotEmpty())

                                <div class="grid grid-cols-3 gap-2.5">

                                    @foreach ($toko->produk as $produk)

                                        <div class="min-w-0 overflow-hidden rounded-xl border border-[#F3E5D9] bg-[#FFFCF9] transition hover:border-orange-300">

                                            <div class="aspect-square overflow-hidden bg-orange-50">
                                                @if ($produk->thumbnail?->foto)
                                                    <img
                                                        src="{{ \Illuminate\Support\Facades\Storage::url($produk->thumbnail->foto) }}"
                                                        alt="{{ $produk->nama }}"
                                                        class="h-full w-full object-cover transition duration-500 hover:scale-110"
                                                        loading="lazy"
                                                    >
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center">
                                                        <i class="fa-solid fa-image text-xl text-orange-200"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="p-2">
                                                <p class="line-clamp-2 min-h-8 text-[10px] font-semibold leading-4 text-[#3B2115]">
                                                    {{ $produk->nama }}
                                                </p>

                                                <p class="mt-1.5 truncate text-[10px] font-bold text-[#C1440E]">
                                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                                </p>
                                            </div>

                                        </div>

                                    @endforeach

                                    @for ($i = $toko->produk->count(); $i < 3; $i++)
                                        <div class="flex aspect-square flex-col items-center justify-center rounded-xl border border-dashed border-[#F0E5DC] bg-[#FFFCF9]">
                                            <i class="fa-solid fa-box-open text-lg text-orange-200"></i>
                                            <span class="mt-1 text-[9px] text-[#A88978]">Kosong</span>
                                        </div>
                                    @endfor

                                </div>

                            @else

                                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[#F0E5DC] bg-[#FFFCF9] py-7">
                                    <i class="fa-solid fa-box-open text-2xl text-orange-200"></i>
                                    <p class="mt-2 text-[10px] font-medium text-[#8B7162]">
                                        Belum ada produk aktif
                                    </p>
                                </div>

                            @endif

                        </div>

                        {{-- TOMBOL --}}
                        <div class="grid grid-cols-2 gap-2.5 px-5 pb-5">

                            <a
                                href="{{ route('cust.detailToko', $toko->slug) }}"
                                class="flex items-center justify-center gap-2 rounded-lg border border-orange-200 bg-orange-50 px-3 py-3 text-[11px] font-bold text-[#C1440E] transition hover:bg-orange-100"
                            >
                                <i class="fa-solid fa-store"></i>
                                Kunjungi
                            </a>

                            <a
                                href="{{ route('cust.chat.mulai', $toko->id) }}"
                                class="flex items-center justify-center gap-2 rounded-lg bg-[#EA4F0C] px-3 py-3 text-[11px] font-bold text-white transition hover:bg-[#C1440E]"
                            >
                                <i class="fa-solid fa-comments"></i>
                                Chat Toko
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full rounded-xl border border-orange-100 bg-orange-50 p-10 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#C1440E]">
                            <i class="fa-solid fa-store text-2xl"></i>
                        </div>

                        <h3 class="mt-4 font-bold text-[#3B2115]">
                            Belum Ada Toko
                        </h3>

                        <p class="mt-2 text-xs text-[#8B7162]">
                            Saat ini belum ada toko yang tersedia di LokaMarket.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- HASIL PENCARIAN KOSONG --}}
            <div
                id="hasilTokoKosong"
                class="mx-auto mt-5 hidden max-w-7xl rounded-xl border border-orange-100 bg-white p-10 text-center"
            >
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-50 text-[#C1440E]">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </div>

                <h3 class="mt-4 font-bold text-[#3B2115]">
                    Toko Tidak Ditemukan
                </h3>

                <p class="mt-2 text-xs text-[#8B7162]">
                    Coba gunakan nama toko yang berbeda.
                </p>

                <button
                    type="button"
                    id="resetPencarianToko"
                    class="mt-5 rounded-full bg-[#EA4F0C] px-6 py-3 text-xs font-bold text-white transition hover:bg-[#C1440E]"
                >
                    Tampilkan Semua Toko
                </button>
            </div>

            {{-- PAGINATION --}}
            @if ($tokos->hasPages())

                <div class="mx-auto mt-10 flex max-w-7xl flex-col items-center justify-between gap-4 border-t border-[#F0E5DC] pt-6 sm:flex-row">

                    <p class="text-xs text-[#8B7162]">
                        Menampilkan
                        <span class="font-bold text-[#C1440E]">
                            {{ $tokos->firstItem() }}–{{ $tokos->lastItem() }}
                        </span>
                        dari
                        <span class="font-bold text-[#3B2115]">
                            {{ $tokos->total() }}
                        </span>
                        toko
                    </p>

                    <div class="w-full sm:w-auto">
                        {{ $tokos->onEachSide(1)->links() }}
                    </div>

                </div>

            @endif

        </div>

    </section>

    {{-- CTA --}}
    <section class="relative overflow-hidden bg-[#EA4F0C]">

        <div class="absolute -left-16 -top-20 h-52 w-52 rounded-full bg-orange-400/30 blur-2xl"></div>
        <div class="absolute -bottom-24 -right-16 h-64 w-64 rounded-full bg-orange-300/20 blur-2xl"></div>

        <div class="relative px-6 py-14 text-center sm:py-16">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-white">
                <i class="fa-solid fa-store text-2xl"></i>
            </div>

            <h2 class="mt-5 text-2xl font-bold text-white sm:text-3xl">
                Punya Toko UMKM?
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-orange-100">
                Bergabunglah bersama LokaMarket dan perkenalkan produk lokalmu
                kepada lebih banyak pelanggan.
            </p>

            <a
                href="{{ route('seller.dashboard') }}"
                class="mt-6 inline-flex items-center justify-center gap-2 rounded-full bg-white px-8 py-3.5 text-xs font-bold text-[#EA4F0C] shadow-sm transition hover:-translate-y-0.5 hover:bg-orange-50"
            >
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                Mulai Bersama LokaMarket
            </a>

        </div>

    </section>

</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchToko');
    const clearButton = document.getElementById('clearSearchToko');
    const resetButton = document.getElementById('resetPencarianToko');
    const daftarToko = document.getElementById('daftarTokoGrid');
    const hasilKosong = document.getElementById('hasilTokoKosong');
    const jumlahToko = document.getElementById('jumlahToko');

    if (!searchInput || !daftarToko || !hasilKosong || !jumlahToko) {
        return;
    }

    const kartuToko = Array.from(daftarToko.querySelectorAll('.kartu-toko'));

    function cariToko() {
        const keyword = searchInput.value.trim().toLowerCase();
        let jumlahDitemukan = 0;

        kartuToko.forEach(function (kartu) {
            const namaToko = kartu.dataset.namaToko || '';
            const cocok = namaToko.includes(keyword);

            kartu.classList.toggle('hidden', !cocok);

            if (cocok) {
                jumlahDitemukan++;
            }
        });

        jumlahToko.textContent = jumlahDitemukan;

        clearButton.classList.toggle('hidden', keyword.length === 0);
        clearButton.classList.toggle('flex', keyword.length > 0);

        hasilKosong.classList.toggle('hidden', jumlahDitemukan > 0 || kartuToko.length === 0);
    }

    function resetPencarian() {
        searchInput.value = '';
        cariToko();
        searchInput.focus();
    }

    searchInput.addEventListener('input', cariToko);

    clearButton?.addEventListener('click', resetPencarian);
    resetButton?.addEventListener('click', resetPencarian);

});
</script>
@endpush
