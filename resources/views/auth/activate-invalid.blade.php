@extends('website.layout')

@section('title', 'Tautan Aktivasi Tidak Berlaku - GriyaKost')

@section('content')

    <section class="mx-auto max-w-md px-4 py-16 sm:px-6">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-8 text-center shadow-[0_4px_20px_rgba(30,38,61,0.05)]">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FDF2F1] text-[#8B2620]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/>
                </svg>
            </div>

            <h1 class="mt-4 text-xl font-bold text-[#1E263D]">
                Tautan Aktivasi Tidak Berlaku
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-[#646A7A]">
                {{ $reason }}
            </p>

            <div class="mt-6 flex flex-col gap-2.5">
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-lg bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    Masuk ke Akun
                </a>

                <a
                    href="https://wa.me/6281908716960"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full rounded-lg border border-[#1E263D]/25 px-4 py-2.5 text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Hubungi Admin WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection
