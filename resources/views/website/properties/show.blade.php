@extends('website.layout')

@section('title', $property->name . ' - GriyaKost')
@section('meta_description', $property->description ?: 'Informasi properti ' . $property->name . ' dari GriyaKost.')

@section('content')

    @php
        $images = $property->images->sortByDesc('is_primary')->sortBy('sort_order')->values();
        $primaryImage = $images->first();
        $totalRooms = $property->totalActiveRoomsCount();
        $availableRooms = $property->availableRoomsCount();
        $whatsappMessage = urlencode("Halo Admin GriyaKost, saya ingin menanyakan informasi dan ketersediaan kamar di {$property->name}.");
    @endphp

    {{-- Header & Breadcrumb --}}
    <section class="border-b border-[#E6E4DF] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <a
                href="{{ route('website.properties.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#646A7A] transition-colors hover:text-[#8B2620]"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6-6-6 6 6 6"/>
                </svg>
                <span>Kembali ke Daftar Kost</span>
            </a>

            <div class="mt-5 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-full bg-[#FDF2F1] px-3 py-1 text-xs font-semibold text-[#8B2620]">
                            Properti GriyaKost
                        </span>

                        @if ($totalRooms > 0)
                            <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $availableRooms > 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-[#E6E4DF] bg-[#F4F3EF] text-[#646A7A]' }}">
                                {{ $availableRooms > 0 ? $availableRooms . ' dari ' . $totalRooms . ' kamar tersedia' : 'Semua kamar terisi' }}
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl lg:text-4xl">
                        {{ $property->name }}
                    </h1>

                    <p class="mt-2 flex items-center gap-2 text-sm text-[#646A7A] sm:text-base">
                        <svg class="h-4 w-4 shrink-0 text-[#8B2620]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                        <span>{{ $property->address }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="https://wa.me/6281908716960?text={{ $whatsappMessage }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#1E263D]/25 bg-white px-4 py-2.5 text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                    >
                        <span>Hubungi WhatsApp</span>
                    </a>

                    <a
                        href="{{ route('website.rental-applications.create', ['property_id' => $property->id]) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#8B2620] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                    >
                        <span>Ajukan Sewa</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Gallery & Overview --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            {{-- Gallery --}}
            <div class="lg:col-span-2">
                @if ($primaryImage)
                    <div class="overflow-hidden rounded-2xl border border-[#E6E4DF] bg-white shadow-[0_2px_12px_rgba(30,38,61,0.04)]">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($primaryImage->image_path) }}"
                            alt="{{ $primaryImage->caption ?: $property->name }}"
                            class="h-72 w-full object-cover sm:h-96 lg:h-[440px]"
                        >
                    </div>

                    @if ($images->count() > 1)
                        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            @foreach ($images->skip(1) as $image)
                                <div class="overflow-hidden rounded-xl border border-[#E6E4DF] bg-white">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                        alt="{{ $image->caption ?: $property->name }}"
                                        class="h-32 w-full object-cover sm:h-40"
                                    >
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="flex h-72 items-center justify-center rounded-2xl border border-[#E6E4DF] bg-white text-sm text-[#646A7A] sm:h-96">
                        Foto properti belum tersedia.
                    </div>
                @endif
            </div>

            {{-- Summary Sidebar --}}
            <aside class="flex flex-col gap-6">
                <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_12px_rgba(30,38,61,0.04)]">
                    <h2 class="text-base font-bold text-[#1E263D]">Tentang {{ $property->name }}</h2>

                    <p class="mt-3 text-sm leading-relaxed text-[#646A7A]">
                        {{ $property->description ?: 'Hunian nyaman di bawah pengelolaan GriyaKost dengan pilihan tipe kamar yang terawat dan akses lokasi yang strategis.' }}
                    </p>

                    <div class="mt-6 space-y-4 border-t border-[#F0EEE9] pt-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#FDF2F1] text-[#8B2620]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs text-[#646A7A]">Alamat</p>
                                <p class="text-sm font-semibold text-[#1E263D]">{{ $property->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#FDF2F1] text-[#8B2620]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs text-[#646A7A]">Ketersediaan Unit</p>
                                <p class="text-sm font-semibold text-[#1E263D]">
                                    @if ($totalRooms > 0)
                                        {{ $availableRooms }} tersedia dari {{ $totalRooms }} kamar
                                    @else
                                        {{ $property->roomTypes->count() }} tipe kamar
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if ($property->startingMonthlyPrice() !== null)
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#FDF2F1] text-[#8B2620]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v12m-4-8.5c0-1.38 1.79-2.5 4-2.5s4 1.12 4 2.5-1.79 2.5-4 2.5-4 1.12-4 2.5 1.79 2.5 4 2.5 4-1.12 4-2.5"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-[#646A7A]">Harga Sewa</p>
                                    <p class="text-sm font-semibold text-[#1E263D]">
                                        Mulai Rp{{ number_format($property->startingMonthlyPrice(), 0, ',', '.') }}/bulan
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- Room Types & Availability --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mb-7">
            <h2 class="text-2xl font-bold tracking-tight text-[#1E263D]">
                Pilihan Tipe Kamar & Ketersediaan
            </h2>
            <p class="mt-1.5 text-sm text-[#646A7A]">
                Pilih tipe kamar yang sesuai dengan kebutuhan Anda. Harga sewa berlaku per bulan.
            </p>
        </div>

        @if ($property->roomTypes->isEmpty())
            <div class="rounded-2xl border border-[#E6E4DF] bg-white p-10 text-center">
                <p class="text-sm font-medium text-[#646A7A]">Informasi jenis kamar belum tersedia.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($property->roomTypes as $roomType)
                    @php
                        $typeTotalRooms = $roomType->totalActiveRoomsCount();
                        $typeAvailableRooms = $roomType->availableRoomsCount();
                    @endphp

                    <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E6E4DF] bg-white shadow-[0_2px_12px_rgba(30,38,61,0.04)]">
                        <div class="border-b border-[#F0EEE9] p-6 sm:p-7">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646A7A]">
                                        Tipe Kamar
                                    </p>
                                    <h3 class="mt-1 text-xl font-bold text-[#1E263D]">
                                        {{ $roomType->name }}
                                    </h3>
                                </div>

                                @if ($typeTotalRooms > 0)
                                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $typeAvailableRooms > 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-[#E6E4DF] bg-[#F4F3EF] text-[#646A7A]' }}">
                                        {{ $typeAvailableRooms > 0 ? 'Tersedia ' . $typeAvailableRooms . ' kamar' : 'Penuh' }}
                                    </span>
                                @else
                                    <span class="rounded-full border border-[#E6E4DF] bg-[#F4F3EF] px-3 py-1 text-xs font-semibold text-[#646A7A]">
                                        Cek ketersediaan via admin
                                    </span>
                                @endif
                            </div>

                            @if ($roomType->description)
                                <p class="mt-3 text-sm leading-relaxed text-[#646A7A]">
                                    {{ $roomType->description }}
                                </p>
                            @endif

                            <div class="mt-5 flex items-baseline gap-1.5">
                                <span class="text-2xl font-bold text-[#1E263D] sm:text-3xl">
                                    Rp{{ number_format($roomType->monthly_price, 0, ',', '.') }}
                                </span>
                                <span class="text-sm text-[#646A7A]">/bulan</span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            @if ($roomType->facilities)
                                <div>
                                    <h4 class="text-sm font-bold text-[#1E263D]">Fasilitas</h4>
                                    <ul class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                        @foreach ($roomType->facilities as $facility)
                                            <li class="flex items-start gap-2 text-sm text-[#646A7A]">
                                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                                                </svg>
                                                <span>{{ $facility }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($roomType->capacity)
                                <p class="mt-5 text-xs font-medium text-[#646A7A]">
                                    Kapasitas: {{ $roomType->capacity }} orang per kamar
                                </p>
                            @endif

                            <div class="mt-auto pt-6">
                                <a
                                    href="{{ route('website.rental-applications.create', ['property_id' => $property->id, 'room_type_id' => $roomType->id]) }}"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                                >
                                    <span>Ajukan Sewa Kamar Ini</span>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Bottom CTA Banner --}}
        <div class="mt-10 flex flex-col justify-between gap-5 rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_12px_rgba(30,38,61,0.04)] sm:flex-row sm:items-center sm:p-8">
            <div>
                <h3 class="text-lg font-bold text-[#1E263D]">Butuh bantuan atau ingin survei lokasi?</h3>
                <p class="mt-1 text-sm text-[#646A7A]">
                    Ajukan sewa langsung melalui website atau hubungi admin GriyaKost di WhatsApp <span class="font-semibold text-[#1E263D]">081908716960</span>.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a
                    href="https://wa.me/6281908716960?text={{ $whatsappMessage }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center rounded-lg border border-[#1E263D]/25 px-4 py-2.5 text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Chat WhatsApp
                </a>

                <a
                    href="{{ route('website.rental-applications.create', ['property_id' => $property->id]) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#8B2620] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    Ajukan Sewa Sekarang
                </a>
            </div>
        </div>
    </section>

@endsection
