@extends('website.layout')

@section('title', 'Aktivasi Akun Penghuni - GriyaKost')

@section('content')

    @php
        $tenant = $application->tenant;
        $activeRental = $tenant?->rentals?->firstWhere('status', 'active');
    @endphp

    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_4px_20px_rgba(30,38,61,0.05)] sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">
                Tautan Privat Penghuni
            </p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#1E263D]">
                Aktivasi Akun GriyaKost
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#646A7A]">
                Pengajuan sewa Anda telah disetujui. Atur kata sandi di bawah ini untuk mengakses dashboard penghuni dan pembayaran tagihan bulanan.
            </p>

            {{-- Summary Box --}}
            <div class="mt-6 rounded-xl border border-[#E6E4DF] bg-[#F4F3EF] p-4 text-sm">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#646A7A]">Nama Penghuni</p>
                        <p class="font-semibold text-[#1E263D]">{{ $application->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#646A7A]">Nomor WhatsApp (Login)</p>
                        <p class="font-semibold text-[#1E263D]">{{ $application->whatsapp_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#646A7A]">Properti</p>
                        <p class="font-semibold text-[#1E263D]">{{ $application->property->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#646A7A]">Kamar</p>
                        <p class="font-semibold text-[#1E263D]">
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
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Kata Sandi Baru
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Email <span class="font-normal text-[#646A7A]">(Opsional)</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Alamat Asal <span class="font-normal text-[#646A7A]">(Opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $tenant?->address) }}"
                        placeholder="Alamat tempat tinggal asal"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <div>
                    <label for="date_of_birth" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Tanggal Lahir <span class="font-normal text-[#646A7A]">(Opsional)</span>
                    </label>
                    <input
                        type="date"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth', $tenant?->date_of_birth?->toDateString()) }}"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                </div>

                <button
                    type="submit"
                    class="mt-2 w-full cursor-pointer rounded-lg bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    Aktifkan Akun & Masuk
                </button>
            </form>
        </div>
    </section>

@endsection
