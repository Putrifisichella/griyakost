@extends('website.layout')

@section('title', 'Daftar Kost - GriyaKost')

@section('meta_description', 'Lihat seluruh pilihan properti GriyaKost beserta tipe kamar, harga sewa, dan ketersediaannya.')

@section('content')

    {{-- Page Header --}}
    <section class="border-b border-[#E6E4DF] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">
                        Katalog Properti
                    </p>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl lg:text-4xl">
                        Daftar Kost GriyaKost
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#646A7A] sm:text-base">
                        Temukan properti kost yang paling sesuai dengan kebutuhan lokasi, tipe kamar, dan anggaran Anda.
                    </p>
                </div>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#8B2620] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    <span>Ajukan Sewa</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Property Grid --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($properties->isEmpty())
            <div class="rounded-2xl border border-[#E6E4DF] bg-white p-12 text-center">
                <h2 class="text-lg font-bold text-[#1E263D]">Properti Belum Tersedia</h2>
                <p class="mt-2 text-sm text-[#646A7A]">Informasi properti akan segera diperbarui.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($properties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>
        @endif
    </section>

@endsection
