@extends('website.layout')

@section('title', 'Beranda - GriyaKost')

@section('meta_description', 'Temukan kost idamanmu di GriyaKost dengan fasilitas lengkap, lokasi strategis, dan pengajuan sewa yang mudah.')

@section('content')

    @php
        $heroProperty = $properties->firstWhere('slug', 'griya-kost-elfiffan') ?? $properties->first();
        $heroImage = $heroProperty?->primaryImage();
        $heroImageUrl = $heroImage
            ? \Illuminate\Support\Facades\Storage::url($heroImage->image_path)
            : asset('storage/properties/elfiffan.png');
    @endphp

    {{-- Hero Section --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl border border-[#E6E4DF] bg-[#1E263D] shadow-[0_6px_24px_rgba(30,38,61,0.08)] sm:rounded-3xl">
            <img
                src="{{ $heroImageUrl }}"
                alt="Hunian GriyaKost"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >

            <div class="absolute inset-0 bg-gradient-to-r from-[#141B2D]/90 via-[#1E263D]/75 to-[#1E263D]/30"></div>

            <div class="relative z-10 flex min-h-[340px] items-center px-6 py-12 sm:min-h-[400px] sm:px-10 sm:py-16 lg:min-h-[430px] lg:px-14">
                <div class="max-w-xl">
                    <h1 class="text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px]">
                        Temukan Kost Idamanmu di GriyaKost!
                    </h1>

                    <p class="mt-4 text-sm leading-relaxed text-white/90 sm:text-base sm:leading-7">
                        Pilihan kost nyaman dengan lokasi strategis, fasilitas lengkap,
                        harga transparan, serta proses pengajuan sewa yang mudah dan terpercaya.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('website.properties.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#8B2620] px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#731E19]"
                        >
                            <span>Cari Kost Sekarang</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Daftar Kost Pilihan --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl">
                    Daftar Kost Pilihan
                </h2>
                <p class="mt-1.5 text-sm text-[#646A7A] sm:text-base">
                    Pilihan properti unggulan GriyaKost yang siap menjadi hunian nyaman Anda.
                </p>
            </div>

            @if ($totalPropertiesCount > 3)
                <a
                    href="{{ route('website.properties.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#8B2620] transition-colors hover:text-[#731E19]"
                >
                    <span>Lihat Semua ({{ $totalPropertiesCount }} Kost)</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            @endif
        </div>

        @if ($properties->isEmpty())
            <div class="rounded-2xl border border-[#E6E4DF] bg-white p-10 text-center">
                <p class="text-sm text-[#646A7A]">
                    Informasi properti akan segera tersedia.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($properties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Section Keunggulan GriyaKost --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 sm:pb-20 lg:px-8">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white px-6 py-12 shadow-[0_2px_12px_rgba(30,38,61,0.03)] sm:px-10">
            <div class="mx-auto max-w-xl text-center">
                <h2 class="text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl">
                    Keunggulan GriyaKost
                </h2>
                <p class="mt-2 text-sm text-[#646A7A]">
                    Dikelola secara profesional untuk memberikan kenyamanan dan kemudahan bagi setiap penghuni.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-3">
                {{-- Terpercaya --}}
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 4 6.5v5.25c0 4.69 3.41 8.98 8 10.25 4.59-1.27 8-5.56 8-10.25V6.5L12 3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[#1E263D]">Terpercaya</h3>
                    <p class="mt-1.5 max-w-xs text-sm leading-relaxed text-[#646A7A]">
                        Dikelola langsung oleh pemilik dengan informasi kamar, harga, dan ketersediaan yang jelas.
                    </p>
                </div>

                {{-- Pembayaran Mudah --}}
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect width="18" height="14" x="3" y="5" rx="2.5" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h3"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[#1E263D]">Pembayaran Mudah</h3>
                    <p class="mt-1.5 max-w-xs text-sm leading-relaxed text-[#646A7A]">
                        Penghuni dapat melihat tagihan bulanan dan melakukan pembayaran sewa secara praktis melalui sistem.
                    </p>
                </div>

                {{-- Fasilitas Lengkap --}}
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10.5 9-7 9 7V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8.5Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 21V13h6v8"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[#1E263D]">Fasilitas Lengkap</h3>
                    <p class="mt-1.5 max-w-xs text-sm leading-relaxed text-[#646A7A]">
                        Tersedia pilihan kamar ber-AC maupun non-AC, kamar mandi dalam, Wi-Fi, dapur bersama, dan parkir dalam.
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection
