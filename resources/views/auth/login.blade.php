@extends('website.layout')

@section('title', 'Masuk - GriyaKost')
@section('meta_description', 'Masuk ke akun penghuni atau admin GriyaKost menggunakan nomor WhatsApp.')

@section('content')

    <section class="mx-auto flex max-w-md flex-col px-4 py-14 sm:px-6 sm:py-20">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_4px_20px_rgba(30,38,61,0.05)] sm:p-8">
            <div class="text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">
                    Akses Akun
                </p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#1E263D]">
                    Masuk ke GriyaKost
                </h1>
                <p class="mt-2 text-sm text-[#646A7A]">
                    Gunakan nomor WhatsApp dan kata sandi akun Anda.
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="whatsapp_number" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Nomor WhatsApp
                    </label>
                    <input
                        type="tel"
                        id="whatsapp_number"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number') }}"
                        required
                        autofocus
                        autocomplete="tel"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                    @error('whatsapp_number')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#646A7A]">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded border-[#E6E4DF] text-[#8B2620] focus:ring-[#8B2620]"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-[#F0EEE9] pt-5 text-center">
                <p class="text-xs leading-relaxed text-[#646A7A]">
                    Belum punya akun penghuni? Akun diberikan melalui tautan privat setelah pengajuan sewa disetujui admin.
                </p>
                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="mt-2 inline-block text-xs font-semibold text-[#8B2620] hover:underline"
                >
                    Ajukan Sewa Sekarang →
                </a>
            </div>
        </div>
    </section>

@endsection
