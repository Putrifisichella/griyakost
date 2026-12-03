@extends('website.layout')

@section('title', 'Masuk - GriyaKost')
@section('meta_description', 'Masuk ke akun penghuni atau admin GriyaKost menggunakan nomor WhatsApp.')

@section('content')

    <section class="mx-auto flex max-w-md flex-col px-4 py-14 sm:px-6 sm:py-20">
        <div class="rounded-3xl border border-[#E3DFD6] bg-white p-6 shadow-[0_12px_36px_rgba(27,35,56,0.06)] sm:p-8">
            <div class="text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                    Akses Akun
                </p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#1B2338]">
                    Masuk ke GriyaKost
                </h1>
                <p class="mt-2 text-sm text-[#5F6677]">
                    Gunakan nomor WhatsApp dan kata sandi akun Anda.
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="whatsapp_number" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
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
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                    @error('whatsapp_number')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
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
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#5F6677]">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded border-[#E3DFD6] text-[#8B2620] focus:ring-[#8B2620]"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-xl bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-[#F0EDE6] pt-5 text-center">
                <p class="text-xs leading-relaxed text-[#5F6677]">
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
