@extends('website.layout')

@section('title', 'Tautan Aktivasi Tidak Berlaku - GriyaKost')

@section('content')

    <section class="mx-auto max-w-md px-4 py-16 sm:px-6">
        <div class="rounded-3xl border border-[#E3DFD6] bg-white p-8 text-center shadow-[0_12px_36px_rgba(27,35,56,0.06)]">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FDF2F1] text-[#8B2620]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/>
                </svg>
            </div>

            <h1 class="mt-4 text-xl font-extrabold text-[#1B2338]">
                Tautan Aktivasi Tidak Berlaku
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-[#5F6677]">
                {{ $reason }}
            </p>

            <div class="mt-6 flex flex-col gap-2.5">
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-xl bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                >
                    Masuk ke Akun
                </a>

                <a
                    href="https://wa.me/6281908716960"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full rounded-xl border border-[#E3DFD6] px-4 py-2.5 text-sm font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Hubungi Admin WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection
