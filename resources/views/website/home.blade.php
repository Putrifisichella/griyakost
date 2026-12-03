@extends('website.layout')

@section('title', 'Beranda - GriyaKost')

@section('meta_description', 'Temukan kost idamanmu di GriyaKost dengan fasilitas lengkap, lokasi strategis, dan pengajuan sewa yang mudah.')

@section('content')

    @php
        $heroPrimary = $properties->firstWhere('slug', 'griya-kost-rizan') ?? $properties->first();
        $heroSecondary = $properties->firstWhere('slug', 'griya-kost-alya') ?? $properties->skip(1)->first();
        $heroPrimaryUrl = $heroPrimary?->primaryImage()?->publicUrl() ?? asset('storage/properties/rizan.png');
        $heroSecondaryUrl = $heroSecondary?->primaryImage()?->publicUrl() ?? asset('storage/properties/alya.png');
    @endphp

    {{-- Asymmetric Architectural Hero --}}
    <section class="relative overflow-hidden border-b border-[#E3DFD6] bg-gradient-to-b from-[#FAF8F4] to-[#F6F4EF]">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-20">
            {{-- Left Editorial Copy --}}
            <div class="lg:col-span-6">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#E3DFD6] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#8B2620] shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#8B2620]"></span>
                    <span>Hunian Kost Terkelola · Wilayah Strategis</span>
                </div>

                <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight text-[#1B2338] sm:text-4xl lg:text-[46px]">
                    Temukan Kost Idamanmu di <span class="font-serif font-semibold italic text-[#8B2620]">GriyaKost!</span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-[#5F6677] sm:text-[17px]">
                    Pilihan kost nyaman dengan lokasi strategis, fasilitas lengkap, harga transparan, serta proses pengajuan sewa yang mudah dan terpercaya.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a
                        href="{{ route('website.properties.index') }}"
                        class="inline-flex items-center gap-2.5 rounded-xl bg-[#8B2620] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#711D18] hover:shadow-md"
                    >
                        <span>Cari Kost Sekarang</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>

                    <a
                        href="{{ route('website.rental-applications.create') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#E3DFD6] bg-white px-5 py-3.5 text-sm font-semibold text-[#1B2338] shadow-2xs transition-all hover:border-[#1B2338]/35"
                    >
                        <span>Ajukan Sewa Online</span>
                    </a>
                </div>

                {{-- Grounded Trust Metrics --}}
                <div class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-[#E3DFD6] pt-6">
                    <div>
                        <p class="tabular-nums text-xl font-bold text-[#1B2338] sm:text-2xl">{{ $totalPropertiesCount }} Unit</p>
                        <p class="mt-0.5 text-xs text-[#5F6677]">Properti Pilihan</p>
                    </div>
                    <div>
                        <p class="tabular-nums text-xl font-bold text-[#1B2338] sm:text-2xl">Rp750rb</p>
                        <p class="mt-0.5 text-xs text-[#5F6677]">Mulai per Bulan</p>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-[#1B2338] sm:text-2xl">100%</p>
                        <p class="mt-0.5 text-xs text-[#5F6677]">Kelola Langsung</p>
                    </div>
                </div>
            </div>

            {{-- Right Curated Architectural Collage --}}
            <div class="relative lg:col-span-6">
                <div class="relative mx-auto max-w-lg lg:max-w-none">
                    {{-- Main Framed Photo --}}
                    <div class="overflow-hidden rounded-3xl border border-[#E3DFD6] bg-white p-2.5 shadow-[0_18px_45px_rgba(27,35,56,0.09)]">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-[#ECE8DF]">
                            <img
                                src="{{ $heroPrimaryUrl }}"
                                alt="{{ $heroPrimary?->name ?? 'Hunian GriyaKost' }}"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#1B2338]/80 via-[#1B2338]/30 to-transparent p-5 text-white">
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D6B084]">
                                    Hunian Terawat
                                </p>
                                <p class="mt-0.5 text-base font-bold">
                                    {{ $heroPrimary?->name ?? 'GriyaKost' }}
                                </p>
                                @if ($heroPrimary)
                                    <p class="text-xs text-white/80">{{ $heroPrimary->address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Floating Secondary Property Card --}}
                    @if ($heroSecondary)
                        <a
                            href="{{ route('website.properties.show', $heroSecondary->slug) }}"
                            class="mt-4 flex items-center gap-3.5 rounded-2xl border border-[#E3DFD6] bg-white p-3 shadow-[0_12px_30px_rgba(27,35,56,0.10)] transition-transform hover:-translate-y-0.5 sm:absolute sm:-bottom-6 sm:-left-6 sm:mt-0 sm:w-72"
                        >
                            <img
                                src="{{ $heroSecondaryUrl }}"
                                alt="{{ $heroSecondary->name }}"
                                class="h-14 w-16 shrink-0 rounded-xl object-cover"
                            >
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-[#1B2338]">{{ $heroSecondary->name }}</p>
                                <p class="truncate text-[11px] text-[#5F6677]">{{ $heroSecondary->address }}</p>
                                @if ($heroSecondary->startingMonthlyPrice())
                                    <p class="mt-0.5 text-xs font-bold text-[#8B2620]">
                                        Mulai Rp{{ number_format($heroSecondary->startingMonthlyPrice(), 0, ',', '.') }}/bln
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Section Daftar Kost Pilihan --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="mb-9 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                    Pilihan Properti
                </p>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-[#1B2338] sm:text-3xl">
                    Daftar Kost Pilihan
                </h2>
                <p class="mt-1.5 text-sm text-[#5F6677] sm:text-base">
                    Pilihan properti unggulan GriyaKost yang siap menjadi hunian nyaman Anda.
                </p>
            </div>

            @if ($totalPropertiesCount > 3)
                <a
                    href="{{ route('website.properties.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm font-semibold text-[#8B2620] shadow-2xs transition-all hover:border-[#8B2620]"
                >
                    <span>Lihat Semua ({{ $totalPropertiesCount }} Kost)</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            @endif
        </div>

        @if ($properties->isEmpty())
            <div class="rounded-2xl border border-[#E3DFD6] bg-white p-10 text-center">
                <p class="text-sm text-[#5F6677]">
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
    <section class="border-y border-[#E3DFD6] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                    Standar Hunian Kami
                </p>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-[#1B2338] sm:text-3xl">
                    Keunggulan GriyaKost
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-[#5F6677] sm:text-base">
                    Dikelola secara profesional untuk memberikan kenyamanan dan kemudahan bagi setiap penghuni.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                {{-- Terpercaya --}}
                <div class="rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-7 transition-colors hover:border-[#D5CFC2]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 4 6.5v5.25c0 4.69 3.41 8.98 8 10.25 4.59-1.27 8-5.56 8-10.25V6.5L12 3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[#1B2338]">Terpercaya</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#5F6677]">
                        Dikelola langsung oleh pemilik dengan informasi kamar, harga, dan ketersediaan yang jelas.
                    </p>
                </div>

                {{-- Pembayaran Mudah --}}
                <div class="rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-7 transition-colors hover:border-[#D5CFC2]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect width="18" height="14" x="3" y="5" rx="2.5" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h3"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[#1B2338]">Pembayaran Mudah</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#5F6677]">
                        Penghuni dapat melihat tagihan bulanan dan melakukan pembayaran sewa secara praktis melalui sistem.
                    </p>
                </div>

                {{-- Fasilitas Lengkap --}}
                <div class="rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-7 transition-colors hover:border-[#D5CFC2]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FDF2F1] text-[#8B2620]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10.5 9-7 9 7V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8.5Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 21V13h6v8"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[#1B2338]">Fasilitas Lengkap</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#5F6677]">
                        Tersedia pilihan kamar ber-AC maupun non-AC, kamar mandi dalam, Wi-Fi, dapur bersama, dan parkir dalam.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Alur Pengajuan Sewa --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="rounded-3xl border border-[#E3DFD6] bg-white p-8 shadow-[0_4px_24px_rgba(27,35,56,0.04)] sm:p-10 lg:p-12">
            <div class="flex flex-col justify-between gap-4 border-b border-[#F0EDE6] pb-8 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                        Proses Cepat &amp; Aman
                    </p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-[#1B2338] sm:text-3xl">
                        Cara Mulai Menyewa di GriyaKost
                    </h2>
                </div>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                >
                    <span>Ajukan Sewa Sekarang</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="mt-8 grid gap-8 md:grid-cols-3">
                <div class="flex gap-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1B2338] text-sm font-bold text-white">1</span>
                    <div>
                        <h3 class="text-base font-bold text-[#1B2338]">Pilih Properti &amp; Tipe Kamar</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#5F6677]">
                            Telusuri katalog kost, cek ketersediaan kamar, dan kirim formulir pengajuan sewa secara online.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1B2338] text-sm font-bold text-white">2</span>
                    <div>
                        <h3 class="text-base font-bold text-[#1B2338]">Verifikasi Admin GriyaKost</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#5F6677]">
                            Pengelola meninjau pengajuan Anda, menetapkan unit kamar, dan mengirimkan tautan privat via WhatsApp.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#8B2620] text-sm font-bold text-white">3</span>
                    <div>
                        <h3 class="text-base font-bold text-[#1B2338]">Aktivasi Akun &amp; Kelola Tagihan</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#5F6677]">
                            Aktifkan akun penghuni dari tautan privat untuk memantau tagihan dan membayar sewa setiap bulan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
