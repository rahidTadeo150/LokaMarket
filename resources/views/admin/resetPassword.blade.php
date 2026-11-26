
@extends('layouts.admin')

@section('title', 'Reset Password - LokaMarket')
@section('page-heading', 'Reset Password')

@section('content')

<div class="w-full bg-[#FFF9F2] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto w-full max-w-5xl space-y-6">

        <x-alert-session />

        {{-- HEADER --}}
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm sm:p-8">

            <div class="relative z-10 max-w-2xl">

                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                    <i class="fa-solid fa-key text-xl"></i>
                </div>

                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-100">
                    LokaMarket Administration
                </p>

                <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Reset Password Admin
                </h1>

                <p class="mt-2 max-w-xl text-xs leading-6 text-orange-50 sm:text-sm">
                    Pulihkan akses akun administrator dengan membuat password baru.
                    Verifikasi keamanan dilakukan melalui kode OTP yang dikirim ke email administrator.
                </p>

            </div>

            <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full border-[35px] border-white/10"></div>

            <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

            <div class="pointer-events-none absolute bottom-5 right-6 hidden text-7xl text-white/10 sm:block">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

        </section>


        {{-- INFORMASI KEAMANAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-user-shield text-lg"></i>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Akun</p>

                        <p class="mt-1 text-sm font-bold text-gray-900">
                            Administrator
                        </p>
                    </div>

                </div>

            </div>


            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500">
                        <i class="fa-solid fa-shield-check text-lg"></i>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Perlindungan</p>

                        <p class="mt-1 text-sm font-bold text-gray-900">
                            Verifikasi OTP Email
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- FORM PASSWORD BARU --}}
        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-5 py-5 sm:px-7">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Buat Password Baru
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Masukkan password baru sebelum melakukan verifikasi OTP.
                        </p>
                    </div>

                </div>

            </div>


            <form
                id="resetPasswordForm"
                action="{{ route('admin.password.reset.sendOtp') }}"
                method="POST"
                class="space-y-6 p-5 sm:p-7"
            >

                @csrf

                {{-- EMAIL ADMIN --}}
                <div>

                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                        Email Administrator
                    </label>

                    <div class="relative">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </span>

                        <input
                            type="email"
                            id="email"
                            value="{{ auth()->user()->email }}"
                            readonly
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-600 outline-none"
                        >

                    </div>

                    <p class="mt-2 text-xs text-gray-400">
                        OTP akan dikirim ke alamat email administrator ini.
                    </p>

                </div>


                {{-- PASSWORD BARU --}}
                <div>

                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                        Password Baru
                    </label>

                    <div class="relative">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            required
                            placeholder="Masukkan password baru"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-200 py-3 pl-11 pr-12 text-sm outline-none transition placeholder:text-gray-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 @error('password') border-red-400 @enderror"
                        >

                        <button
                            type="button"
                            data-toggle-password="password"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 transition hover:text-orange-500"
                            aria-label="Tampilkan password"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>

                    </div>

                    @error('password')
                        <p class="mt-2 text-xs font-medium text-red-500">
                            {{ $message }}
                        </p>
                    @enderror


                    {{-- KEKUATAN PASSWORD --}}
                    <div class="mt-3">

                        <div class="mb-2 flex items-center justify-between">

                            <span class="text-[11px] font-medium text-gray-500">
                                Kekuatan password
                            </span>

                            <span id="passwordStrengthText" class="text-[11px] font-semibold text-gray-400">
                                Belum diisi
                            </span>

                        </div>

                        <div class="h-1.5 overflow-hidden rounded-full bg-gray-100">

                            <div
                                id="passwordStrengthBar"
                                class="h-full w-0 rounded-full transition-all duration-300"
                            ></div>

                        </div>

                    </div>

                    <p class="mt-3 text-xs leading-5 text-gray-400">
                        Gunakan minimal 8 karakter dengan kombinasi huruf besar,
                        huruf kecil, angka, dan simbol.
                    </p>

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div>

                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">
                        Konfirmasi Password Baru
                    </label>

                    <div class="relative">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            required
                            placeholder="Masukkan ulang password baru"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-200 py-3 pl-11 pr-12 text-sm outline-none transition placeholder:text-gray-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        >

                        <button
                            type="button"
                            data-toggle-password="password_confirmation"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 transition hover:text-orange-500"
                            aria-label="Tampilkan konfirmasi password"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>

                    </div>

                    <p id="passwordMatchMessage" class="mt-2 hidden text-xs font-medium"></p>

                </div>


                {{-- INFORMASI --}}
                <div class="rounded-xl border border-orange-100 bg-orange-50/70 p-4">

                    <div class="flex items-start gap-3">

                        <div class="mt-0.5 text-orange-500">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>

                        <div>

                            <p class="text-xs font-bold text-[#9A3412]">
                                Informasi Keamanan
                            </p>

                            <p class="mt-1 text-xs leading-5 text-[#9A6A4C]">
                                Setelah menekan tombol kirim OTP, sistem akan mengirim
                                kode verifikasi 6 digit ke email administrator.
                                Password baru hanya akan disimpan setelah OTP berhasil diverifikasi.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        id="btnResetPassword"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:from-orange-600 hover:to-[#C2410C] active:scale-[0.98]"
                    >
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Kode OTP
                    </button>

                </div>

            </form>

        </section>


        {{-- INFORMASI OTP --}}
        @if (session('otp_reset_terkirim') || $errors->has('kode_otp'))

            <section class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                            <i class="fa-solid fa-envelope-circle-check text-lg"></i>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-gray-900">
                                Verifikasi Email Administrator
                            </h3>

                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Kode OTP telah dikirim. Masukkan kode untuk menyelesaikan reset password.
                            </p>
                        </div>

                    </div>

                    <button
                        type="button"
                        data-open-reset-otp
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:from-orange-600 hover:to-[#C2410C]"
                    >
                        <i class="fa-solid fa-key"></i>
                        Masukkan Kode OTP
                    </button>

                </div>

            </section>

        @endif

    </div>

</div>


{{-- =====================================================
    MODAL OTP - DI LUAR PEMBUNGKUS KONTEN
===================================================== --}}

<div
    id="resetOtpModal"
    data-reset-otp-modal
    data-auto-open="{{ session('otp_reset_terkirim') || $errors->has('kode_otp') ? 'true' : 'false' }}"
    class="fixed left-0 top-0 z-[99999] hidden h-screen min-h-screen w-screen items-center justify-center overflow-y-auto bg-gray-950/60 px-4 py-6 backdrop-blur-sm"
    style="height: 100vh; height: 100dvh;"
    role="dialog"
    aria-modal="true"
    aria-labelledby="resetOtpModalTitle"
    aria-hidden="true"
>

    <div
        data-reset-otp-panel
        class="relative my-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl"
    >

        {{-- HEADER MODAL --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] px-6 py-6 text-white">

            <div class="relative z-10 flex items-start justify-between gap-4">

                <div>

                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>

                    <h2 id="resetOtpModalTitle" class="text-lg font-extrabold">
                        Verifikasi Kode OTP
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-orange-50">
                        Masukkan kode keamanan yang dikirim ke email administrator.
                    </p>

                </div>

                <button
                    type="button"
                    data-close-reset-otp
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25"
                    aria-label="Tutup modal"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="pointer-events-none absolute -right-8 -top-12 h-40 w-40 rounded-full border-[25px] border-white/10"></div>

        </div>


        {{-- BODY MODAL --}}
        <div class="space-y-5 p-6">

            {{-- INFORMASI EMAIL --}}
            <div class="flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4">

                <i class="fa-solid fa-envelope-circle-check mt-0.5 text-emerald-600"></i>

                <div>

                    <p class="text-xs font-bold text-emerald-800">
                        Periksa Email Administrator
                    </p>

                    <p class="mt-1 text-xs leading-5 text-emerald-700">
                        Kode OTP telah dikirim ke email akun administrator.
                        Periksa juga folder spam jika email belum ditemukan.
                    </p>

                </div>

            </div>


            {{-- FORM VERIFIKASI OTP --}}
            <form
                id="verifyResetOtpForm"
                action="{{ route('admin.password.reset.verifyOtp') }}"
                method="POST"
                class="space-y-5"
            >

                @csrf

                <div>

                    <label for="kode_otp" class="mb-2 block text-sm font-semibold text-gray-700">
                        Masukkan Kode OTP
                    </label>

                    <div class="relative">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fa-solid fa-key"></i>
                        </span>

                        <input
                            type="text"
                            id="kode_otp"
                            name="kode_otp"
                            inputmode="numeric"
                            maxlength="6"
                            minlength="6"
                            pattern="[0-9]{6}"
                            autocomplete="one-time-code"
                            placeholder="000000"
                            value="{{ old('kode_otp') }}"
                            required
                            class="w-full rounded-xl border border-gray-200 py-4 pl-11 pr-4 text-center text-xl font-extrabold tracking-[0.6em] text-gray-800 outline-none transition placeholder:text-gray-300 placeholder:tracking-[0.6em] focus:border-orange-400 focus:ring-2 focus:ring-orange-100 @error('kode_otp') border-red-400 @enderror"
                        >

                    </div>

                    @error('kode_otp')
                        <p class="mt-2 text-xs font-medium text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-xs text-gray-400">
                        Kode OTP terdiri dari 6 digit angka dan berlaku selama 10 menit.
                    </p>

                </div>


                <button
                    type="submit"
                    id="btnVerifyResetOtp"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-[#D9490B] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:from-orange-600 hover:to-[#C2410C] active:scale-[0.98]"
                >
                    <i class="fa-solid fa-circle-check"></i>
                    Verifikasi dan Reset Password
                </button>

            </form>


            {{-- TUTUP MODAL --}}
            <button
                type="button"
                data-close-reset-otp
                class="w-full rounded-xl border border-gray-200 px-5 py-3 text-xs font-semibold text-gray-500 transition hover:bg-gray-50"
            >
                Nanti Saja
            </button>

        </div>

    </div>

</div>


@endsection
