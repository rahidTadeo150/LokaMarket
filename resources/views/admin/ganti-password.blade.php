
@extends('layouts.admin')

@section('title', 'Ganti Password - LokaMarket')
@section('page-heading', 'Ganti Password')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F97316] via-[#EA580C] to-[#C2410C] p-6 text-white shadow-sm sm:p-8">
        <div class="relative z-10 max-w-2xl">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15">
                <i class="fa-solid fa-lock text-xl"></i>
            </div>

            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-100">
                LokaMarket Administration
            </p>

            <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                Ganti Password
            </h1>

            <p class="mt-2 max-w-xl text-xs leading-6 text-orange-50 sm:text-sm">
                Perbarui keamanan akun administrator dengan verifikasi kode OTP
                yang dikirimkan ke email terdaftar.
            </p>
        </div>

        <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

        <div class="pointer-events-none absolute bottom-5 right-6 hidden text-7xl text-white/10 sm:block">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
    </section>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i class="fa-solid fa-circle-check mt-0.5"></i>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- ERROR VALIDATION UMUM --}}
    @if($errors->any() && !$errors->has('current_password') && !$errors->has('password') && !$errors->has('password_confirmation') && !$errors->has('kode_otp'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM PASSWORD --}}
    <div class="rounded-3xl border border-orange-100 bg-white p-5 shadow-sm sm:p-7">

        <div class="mb-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                <i class="fa-solid fa-key text-lg"></i>
            </div>

            <h2 class="mt-4 text-lg font-extrabold text-[#3B2115]">
                Informasi Password
            </h2>

            <p class="mt-1 text-xs text-[#A58E81]">
                Masukkan password lama dan password baru Anda.
            </p>
        </div>

        <form
            action="{{ route('admin.password.sendOtp') }}"
            method="POST"
            class="space-y-5"
            data-password-form
            novalidate>

            @csrf

            {{-- PASSWORD LAMA --}}
            <div>
                <label for="current_password" class="mb-2 block text-sm font-semibold text-[#3B2115]">
                    Password Saat Ini
                </label>

                <div class="relative">
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        data-password-field="current"
                        value=""
                        class="w-full rounded-xl border border-orange-100 px-4 py-3 pr-12 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        placeholder="Masukkan password saat ini">

                    <button
                        type="button"
                        data-password-toggle
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#A58E81] transition hover:text-orange-500">

                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <p data-error-for="current_password" class="mt-2 hidden text-xs text-red-500"></p>

                @error('current_password')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- PASSWORD BARU --}}
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-[#3B2115]">
                    Password Baru
                </label>

                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        data-password-field="new"
                        value=""
                        class="w-full rounded-xl border border-orange-100 px-4 py-3 pr-12 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        placeholder="Minimal 8 karakter">

                    <button
                        type="button"
                        data-password-toggle
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#A58E81] transition hover:text-orange-500">

                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <p data-error-for="password" class="mt-2 hidden text-xs text-red-500"></p>

                @error('password')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-[11px] text-[#A58E81]">
                    Gunakan minimal 8 karakter untuk password baru.
                </p>
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#3B2115]">
                    Konfirmasi Password Baru
                </label>

                <div class="relative">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        data-password-field="confirmation"
                        value=""
                        class="w-full rounded-xl border border-orange-100 px-4 py-3 pr-12 text-sm text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        placeholder="Ulangi password baru">

                    <button
                        type="button"
                        data-password-toggle
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#A58E81] transition hover:text-orange-500">

                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <p data-error-for="password_confirmation" class="mt-2 hidden text-xs text-red-500"></p>

                @error('password_confirmation')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON KIRIM OTP --}}
            <button
                type="submit"
                data-password-submit
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:from-orange-600 hover:to-orange-700 disabled:cursor-not-allowed disabled:opacity-70">

                <i class="fa-solid fa-envelope"></i>
                Kirim Kode Verifikasi
            </button>

        </form>
    </div>

    {{-- INFORMASI OTP TERKIRIM --}}
    @if(session('otp_sent'))
        <div class="rounded-2xl border border-orange-100 bg-orange-50 p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-bold text-[#3B2115]">
                        Kode verifikasi sudah dikirim
                    </p>

                    <p class="mt-1 text-xs text-[#8D776A]">
                        Periksa email Anda untuk melanjutkan.
                    </p>
                </div>

                <button
                    type="button"
                    data-otp-open
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-orange-600">

                    <i class="fa-solid fa-key"></i>
                    Masukkan Kode OTP
                </button>
            </div>
        </div>
    @endif

</div>

{{-- MODAL OTP --}}
@if(session('otp_sent'))
    <div
        id="otpModal"
        data-otp-modal
        class="fixed inset-0 z-[100] flex items-center justify-center bg-[#3B2115]/50 px-4 py-6 backdrop-blur-sm">

        <div class="relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-3xl border border-orange-100 bg-white p-6 shadow-2xl sm:p-8">

            {{-- TOMBOL TUTUP --}}
            <button
                type="button"
                data-otp-close
                aria-label="Tutup modal"
                class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50 text-[#8D776A] transition hover:bg-orange-100 hover:text-orange-600">

                <i class="fa-solid fa-xmark"></i>
            </button>

            {{-- ICON --}}
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                <i class="fa-solid fa-envelope-open-text text-2xl"></i>
            </div>

            {{-- JUDUL --}}
            <div class="mt-5 text-center">
                <h2 class="text-xl font-extrabold text-[#3B2115]">
                    Verifikasi Email
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#8D776A]">
                    Kami telah mengirimkan kode verifikasi ke email administrator Anda.
                </p>

                @if(session('email_otp'))
                    <p class="mt-3 break-all rounded-xl bg-[#FFF9F2] px-3 py-2 text-xs font-bold text-orange-600">
                        <i class="fa-solid fa-envelope mr-1"></i>
                        {{ session('email_otp') }}
                    </p>
                @endif
            </div>

            {{-- FORM OTP --}}
            <form
                action="{{ route('admin.password.verifyOtp') }}"
                method="POST"
                class="mt-7 space-y-5"
                data-otp-form
                novalidate>

                @csrf

                <div>
                    <label for="kode_otp" class="mb-2 block text-sm font-semibold text-[#3B2115]">
                        Masukkan Kode OTP
                    </label>

                    <input
                        id="kode_otp"
                        type="text"
                        name="kode_otp"
                        required
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        autocomplete="one-time-code"
                        data-otp-input
                        value=""
                        class="w-full rounded-xl border border-orange-100 bg-[#FFFDFC] px-4 py-4 text-center text-2xl font-extrabold tracking-[0.5em] text-[#3B2115] outline-none transition focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                        placeholder="000000">

                    <p data-error-for="kode_otp" class="mt-2 hidden text-center text-xs text-red-500"></p>

                    @error('kode_otp')
                        <p class="mt-2 text-center text-xs text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button
                    type="submit"
                    data-otp-submit
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:from-orange-600 hover:to-orange-700 disabled:cursor-not-allowed disabled:opacity-70">

                    <i class="fa-solid fa-shield-halved"></i>
                    Verifikasi dan Ganti Password
                </button>

            </form>

            {{-- INFORMASI --}}
            <div class="mt-5 flex items-start gap-2 rounded-xl bg-orange-50 p-3">
                <i class="fa-solid fa-clock mt-0.5 text-xs text-orange-500"></i>

                <p class="text-[11px] leading-5 text-[#8D776A]">
                    Kode verifikasi berlaku selama 10 menit.
                    Jangan berikan kode OTP kepada siapa pun.
                </p>
            </div>

        </div>
    </div>
@endif

@endsection
