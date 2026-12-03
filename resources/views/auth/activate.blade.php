@extends('website.layout')

@section('title', 'Aktivasi Akun Penghuni - GriyaKost')

@section('content')

    @php
        $tenant = $application->tenant;
        $activeRental = $tenant?->rentals?->firstWhere('status', 'active');
    @endphp

    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="rounded-3xl border border-[#E3DFD6] bg-white p-6 shadow-[0_12px_36px_rgba(27,35,56,0.06)] sm:p-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                Tautan Privat Penghuni
            </p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#1B2338]">
                Aktivasi Akun GriyaKost
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#5F6677]">
                Pengajuan sewa Anda telah disetujui. Atur kata sandi di bawah ini untuk mengakses dashboard penghuni dan pembayaran tagihan bulanan.
            </p>

            {{-- Summary Box --}}
            <div class="mt-6 rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-4 text-sm">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#5F6677]">Nama Penghuni</p>
                        <p class="font-semibold text-[#1B2338]">{{ $application->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#5F6677]">Nomor WhatsApp (Login)</p>
                        <p class="font-semibold text-[#1B2338]">{{ $application->whatsapp_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#5F6677]">Properti</p>
                        <p class="font-semibold text-[#1B2338]">{{ $application->property->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#5F6677]">Kamar</p>
                        <p class="font-semibold text-[#1B2338]">
                            {{ $application->roomType->name }}
                            @if ($activeRental?->room)
                                — Kamar {{ $activeRental->room->room_number }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('auth.activate.store', $token) }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Kata Sandi Baru
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white py-2.5 pl-4 pr-11 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                        <button
                            type="button"
                            data-password-toggle="password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3.5 text-[#5F6677] hover:text-[#1B2338]"
                        >
                            <svg data-eye-open class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <svg data-eye-closed class="hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.58 10.58A2 2 0 0 0 13.42 13.42M9.88 5.09A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a17.7 17.7 0 0 1-4.12 4.86M6.61 6.61A17.7 17.7 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 5.39-1.61"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white py-2.5 pl-4 pr-11 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                        <button
                            type="button"
                            data-password-toggle="password_confirmation"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3.5 text-[#5F6677] hover:text-[#1B2338]"
                        >
                            <svg data-eye-open class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <svg data-eye-closed class="hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.58 10.58A2 2 0 0 0 13.42 13.42M9.88 5.09A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a17.7 17.7 0 0 1-4.12 4.86M6.61 6.61A17.7 17.7 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 5.39-1.61"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Email <span class="font-normal text-[#5F6677]">(Opsional)</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Alamat Asal <span class="font-normal text-[#5F6677]">(Opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $tenant?->address) }}"
                        placeholder="Alamat tempat tinggal asal"
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="date_of_birth" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Tanggal Lahir <span class="font-normal text-[#5F6677]">(Opsional)</span>
                    </label>
                    <input
                        type="date"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth', $tenant?->date_of_birth?->toDateString()) }}"
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <button
                    type="submit"
                    class="mt-2 w-full cursor-pointer rounded-xl bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
                >
                    Aktifkan Akun &amp; Masuk
                </button>
            </form>
        </div>
    </section>

@endsection
