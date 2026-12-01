@extends('layouts.customer')

@section('title', 'Profil Saya - LokaMarket')

@section('content')
<main class="bg-[#FFF9F2] px-8 md:px-10 lg:px-20 py-8">

    <div class="mx-auto">

        <div class="mb-10">
            <p class="text-2xl font-bold text-[rgb(61,36,24)]">
                Profil Saya
            </p>
            <p class="text-sm font-light text-gray-500">
                Kelola informasi profile lokamarket Saya
            </p>
            <div class="mt-6 h-0.5 w-full rounded-full bg-orange-500"></div>
        </div>

        <x-alert-session/>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

            <div class="rounded-xl md:rounded-4xl border border-orange-100 bg-white p-10 shadow-sm">
                <div class="flex flex-col items-center text-center">

                    <div class="relative">

                        <div class="absolute -inset-1 rounded-full bg-linear-to-br from-orange-400 to-amber-300"></div>

                        <div class="relative h-28 w-28 overflow-hidden rounded-full border-4 border-white bg-orange-50 shadow-lg">
                            @if ($user->foto_profil)
                            <img id="profilePreview"
                                src="{{ asset('storage/' . $user->foto_profil) }}"
                                alt="Foto profil"
                                class="h-full w-full object-cover">
                            @else
                            <div id="profilePlaceholder"
                                class="flex h-full w-full items-center justify-center bg-linear-to-br from-orange-500 to-amber-400 text-3xl font-black text-white">
                                {{ strtoupper(substr($user->username, 0, 2)) }}
                            </div>
                            @endif
                        </div>

                    </div>

                    <h2 class="mt-3 font-bold text-[#3D2418]">
                        {{ $user->username }}
                    </h2>
                    <p class="mt-1 text-xs font-light text-gray-400">
                        Member sejak {{ $user->created_at->translatedFormat('d F Y') }}
                    </p>

                </div>

                <div class="mt-6 space-y-1">

                    <a href="#"
                        class="flex items-center gap-3 rounded-lg bg-orange-50 px-3 py-2.5 text-sm font-semibold text-orange-600">
                        <i class="fa-solid fa-user"></i>
                        <span>
                            Profil Saya    
                        </span>
                    </a>

                    @if (auth()->user()->role === 'customer')
                    <a href="{{ route('cust.benefitUpgradeAccount') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                        <i class="fa-solid fa-wrench"></i>
                        <span>
                            Upgrade ke akun toko
                        </span>
                    </a>
                    @endif

                    <a href="{{ route('cust.statusPengajuan') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                        <i class="fa-regular fa-clock"></i>
                        <span>
                            Status Pengajuan Toko
                        </span>
                    </a>

                    <a href="{{ route('cust.wishlist') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                        <i class="fa-solid fa-heart"></i>
                        <span>
                            Wishlist
                        </span>
                    </a>

                    <form id="resetPasswordForm"
                        action="{{ route('password.email') }}"
                        method="POST">
                        @csrf

                        <input type="hidden"
                            name="email"
                            value="{{ auth()->user()->email }}">

                        <button type="button"
                                id="openResetPasswordModal"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                            <i class="fa-solid fa-lock"></i>
                            <span>Ganti Password</span>
                        </button>
                    </form>

                    <div id="resetPasswordModal"
                        class="fixed inset-0 z-9999 hidden items-center justify-center bg-black/30 px-5 backdrop-blur-sm">
                        <div id="resetPasswordModalContent"
                            class="w-full max-w-sm scale-95 rounded-2xl border border-orange-100 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200">

                            <div class="mb-5 flex justify-center">
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-orange-500">
                                    <i class="fa-solid fa-lock text-xl"></i>
                                </div>
                            </div>

                            <div class="text-center">
                                <h3 class="text-lg font-bold text-[#3D2418]">
                                    Ganti Password?
                                </h3>
                                <p class="mt-2 text-xs leading-6 text-gray-500">
                                    Kami akan mengirimkan link reset password
                                    ke email akun Anda.
                                </p>
                                <p class="mt-2 py-2 break-all text-sm bg-orange-50 rounded-lg font-semibold text-orange-500">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                            <div class="mt-6 flex gap-3">
                                
                                <button type="button"
                                        id="closeResetPasswordModal"
                                        class="flex-1 rounded-full border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="button"
                                        id="confirmResetPassword"
                                        class="flex-1 rounded-full bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                                    <i class="fa-solid fa-paper-plane mr-1"></i>
                                    Kirim
                                </button>

                            </div>

                        </div>
                    </div>

                    <div class="my-3 border-t border-gray-100"></div>

                    <form id="logoutForm"
                        class="px-1"
                        action="{{ route('auth.logout') }}"
                        method="POST">
                        @csrf

                        <button type="button"
                                class="openLogoutModal flex w-full items-center gap-3 px-3 py-2.5 rounded-xl text-left text-sm text-gray-600 transition hover:bg-red-50 hover:text-red-600">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>
                                Keluar
                            </span>
                        </button>

                    </form>

                </div>
            </div>
            

            <div class="space-y-5 col-span-2">
                <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <h2 class="text-xl font-bold text-[#3D2418]">
                                Informasi Akun
                            </h2>
                            <p class="mt-1 text-xs text-gray-400">
                                Informasi pribadi akun Anda
                            </p>
                        </div>
                        <a href="{{ route('cust.editProfile') }}"
                        class="rounded-md bg-orange-500 px-5 py-1.5 text-xs font-semibold text-white transition hover:bg-orange-600">
                            Edit Profil
                        </a>
                    </div>
                    <div class="grid grid-cols-1 gap-x-8 sm:grid-cols-2">
                        <div class="border-b border-gray-100 py-3">
                            <p class="text-[10px] text-gray-400">
                                Username
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#3D2418]">
                                {{ $user->username }}
                            </p>
                        </div>
                        <div class="border-b border-gray-100 py-3">
                            <p class="text-[10px] text-gray-400">
                                Nama lengkap
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#3D2418]">
                                {{ $user->nama }}
                            </p>
                        </div>
                        <div class="border-b border-gray-100 py-3">
                            <p class="text-[10px] text-gray-400">
                                Email
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#3D2418]">
                                {{ $user->email }}
                            </p>
                        </div>
                        <div class="border-b border-gray-100 py-3">
                            <p class="text-[10px] text-gray-400">
                                No. Telepon
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#3D2418]">
                                {{ $user->no_telp }}
                            </p>
                        </div>
                        <div class="border-b border-gray-100 py-3">
                            <p class="text-[10px] text-gray-400">
                                Jenis Kelamin
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#3D2418]">
                                {{ $user->jenis_kelamin ?? 'Tidak Ingin Memberi tahukan' }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-orange-100 bg-white p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-orange-500">
                                <i class="fa-solid fa-bag-shopping text-lg"></i>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-[#3D2418]">
                                    24
                                </p>
                                <p class="text-xs text-gray-400">
                                    Total Pesanan
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-orange-100 bg-white p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-orange-500">
                                <i class="fa-solid fa-check text-lg"></i>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-[#3D2418]">
                                    20
                                </p>
                                <p class="text-xs text-gray-400">
                                    Pesanan Selesai
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-orange-100 bg-white p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-orange-500">
                                <i class="fa-solid fa-heart text-lg"></i>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-[#3D2418]">
                                    12
                                </p>
                                <p class="text-xs text-gray-400">
                                    Produk Wishlist
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="relative overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

                    <div class="absolute -right-12 -top-16 h-40 w-40 rounded-full bg-orange-50/80"></div>
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full border border-orange-100/70"></div>

                    <div class="relative p-5 sm:p-6">

                        <div class="flex items-center justify-between gap-3">

                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                                    <i class="fa-solid fa-location-dot text-lg"></i>
                                </div>

                                <div>
                                    <h2 class="text-lg font-bold text-[#3D2418]">
                                        Alamat Utama
                                    </h2>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Alamat pengiriman pilihan Anda
                                    </p>
                                </div>
                            </div>

                            @if ($alamatUtama)
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-orange-200 bg-orange-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-orange-600">
                                    <i class="fa-solid fa-star text-[9px]"></i>
                                    Alamat Utama
                                </span>
                            @endif

                        </div>

                        @if ($alamatUtama)

                            <div class="mt-6 rounded-xl border border-orange-100 bg-[#FFFCF9] p-4 sm:p-5">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-sm">

                                        @if (strtolower($alamatUtama->label) === 'rumah')
                                            <i class="fa-solid fa-house text-lg"></i>
                                        @elseif (strtolower($alamatUtama->label) === 'kantor')
                                            <i class="fa-solid fa-building text-lg"></i>
                                        @elseif (strtolower($alamatUtama->label) === 'kos')
                                            <i class="fa-solid fa-door-open text-lg"></i>
                                        @else
                                            <i class="fa-solid fa-location-dot text-lg"></i>
                                        @endif

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-base font-bold text-[#3D2418]">
                                                {{ $alamatUtama->label }}
                                            </h3>

                                            <span class="rounded-md bg-orange-100 px-2 py-0.5 text-[9px] font-bold uppercase text-orange-600">
                                                Default
                                            </span>
                                        </div>

                                        <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">

                                            <p class="text-sm font-semibold text-[#3B2115]">
                                                {{ $alamatUtama->nama_penerima }}
                                            </p>

                                            <span class="hidden text-gray-300 sm:inline">|</span>

                                            <p class="text-xs text-[#8A7264]">
                                                <i class="fa-solid fa-phone mr-1 text-[10px]"></i>
                                                {{ $alamatUtama->no_telepon ?? '-' }}
                                            </p>

                                        </div>

                                    </div>

                                </div>

                                <div class="my-4 border-t border-dashed border-orange-200"></div>

                                <div class="flex items-start gap-3">

                                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
                                        <i class="fa-solid fa-map-location-dot text-sm"></i>
                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#A18B7D]">
                                            Detail Alamat
                                        </p>

                                        <p class="mt-1.5 text-sm leading-6 text-[#72594B]">
                                            {{ $alamatUtama->alamat_lengkap }}
                                        </p>

                                        <p class="mt-2 text-xs leading-relaxed text-[#8A7264]">
                                            {{ $alamatUtama->kecamatan->nama ?? '-' }},
                                            {{ $alamatUtama->kota->nama ?? '-' }},
                                            {{ $alamatUtama->provinsi->nama ?? '-' }}
                                        </p>

                                        <div class="mt-3 inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2">
                                            <i class="fa-solid fa-envelopes-bulk text-xs text-orange-500"></i>
                                            <span class="text-[11px] font-medium text-[#72594B]">
                                                Kode Pos:
                                            </span>
                                            <span class="text-xs font-bold text-[#3D2418]">
                                                {{ $alamatUtama->kode_pos ?? '-' }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="mt-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                <div class="flex items-center gap-2 text-[11px] text-gray-400">
                                    <i class="fa-solid fa-circle-check text-orange-500"></i>
                                    <span>Digunakan sebagai alamat pengiriman utama.</span>
                                </div>

                                <a href="{{ route('cust.pilihAlamat') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm shadow-orange-200 transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-orange-200">

                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Kelola Alamat
                                    <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>

                                </a>

                            </div>

                        @else

                            <div class="mt-6 rounded-xl border border-dashed border-orange-200 bg-orange-50/40 px-5 py-8 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-orange-400 shadow-sm">
                                    <i class="fa-solid fa-map-location-dot text-2xl"></i>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-[#3D2418]">
                                    Belum Ada Alamat Utama
                                </h3>

                                <p class="mx-auto mt-2 max-w-xs text-xs leading-6 text-gray-500">
                                    Tambahkan dan pilih alamat utama agar proses pemesanan di LokaMarket menjadi lebih mudah.
                                </p>

                                <a href="{{ route('cust.pilihAlamat') }}"
                                class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-orange-600">

                                    <i class="fa-solid fa-plus"></i>
                                    Tambahkan Alamat

                                </a>

                            </div>

                        @endif

                    </div>

                </div>
                
            </div>

        </div>

    </div>
    
</main>

@endsection