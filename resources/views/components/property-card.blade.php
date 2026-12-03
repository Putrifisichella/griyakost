@props(['property'])

@php
    $primaryImage = $property->primaryImage();
    $startingPrice = $property->startingMonthlyPrice();
    $availableRooms = $property->availableRoomsCount();
    $totalRooms = $property->totalActiveRoomsCount();
    $activeTypes = $property->roomTypes->where('is_active', true);
    $hasAc = $activeTypes->contains(fn ($t) => str_contains(strtolower($t->name), 'dengan ac'));
@endphp

<article
    class="property-card group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E3DFD6] bg-white shadow-[0_2px_14px_rgba(27,35,56,0.04)] transition-all duration-300 hover:-translate-y-1 hover:border-[#D5CFC2] hover:shadow-[0_14px_32px_rgba(27,35,56,0.09)]"
    data-name="{{ strtolower($property->name . ' ' . $property->address) }}"
    data-available="{{ $availableRooms > 0 ? '1' : '0' }}"
    data-has-ac="{{ $hasAc ? '1' : '0' }}"
    data-price="{{ $startingPrice ?? 0 }}"
>
    {{-- Property Photo --}}
    <a href="{{ route('website.properties.show', $property->slug) }}" class="relative block aspect-[16/10] w-full overflow-hidden bg-[#ECE8DF]">
        @if ($primaryImage)
            <img
                src="{{ $primaryImage->publicUrl() }}"
                alt="{{ $primaryImage->caption ?: $property->name }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center text-xs font-medium text-[#5F6677]">
                Foto properti belum tersedia
            </div>
        @endif

        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1B2338]/45 via-[#1B2338]/10 to-transparent"></div>

        @if ($totalRooms > 0)
            <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold shadow-sm backdrop-blur-xs {{ $availableRooms > 0 ? 'text-emerald-700' : 'text-[#5F6677]' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $availableRooms > 0 ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                <span>{{ $availableRooms > 0 ? $availableRooms . ' Kamar Tersedia' : 'Penuh' }}</span>
            </span>
        @endif

        @if ($activeTypes->isNotEmpty())
            <div class="absolute bottom-3 left-3.5 flex flex-wrap gap-1.5">
                @foreach ($activeTypes as $type)
                    <span class="rounded-md bg-[#1B2338]/80 px-2 py-0.5 text-[11px] font-medium text-white backdrop-blur-xs">
                        {{ $type->name }}
                    </span>
                @endforeach
            </div>
        @endif
    </a>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-6">
        <div>
            <h3 class="text-lg font-bold tracking-tight text-[#1B2338]">
                <a href="{{ route('website.properties.show', $property->slug) }}" class="transition-colors hover:text-[#8B2620]">
                    {{ $property->name }}
                </a>
            </h3>

            <p class="mt-1.5 flex items-start gap-1.5 text-sm text-[#5F6677]">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B2620]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
                <span>{{ $property->address }}</span>
            </p>
        </div>

        <div class="mt-4 flex flex-wrap gap-1.5 text-[11px] font-medium text-[#5F6677]">
            <span class="rounded-md bg-[#F6F4EF] px-2 py-1">KM Dalam</span>
            <span class="rounded-md bg-[#F6F4EF] px-2 py-1">Wi-Fi</span>
            <span class="rounded-md bg-[#F6F4EF] px-2 py-1">Parkir Dalam</span>
        </div>

        <div class="mt-auto pt-5">
            @if ($startingPrice !== null)
                <div class="mb-4 flex items-baseline justify-between border-t border-[#F0EDE6] pt-4">
                    <span class="text-xs font-medium text-[#5F6677]">Harga sewa mulai</span>
                    <div class="tabular-nums text-right">
                        <span class="text-lg font-bold text-[#1B2338]">
                            Rp{{ number_format($startingPrice, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-[#5F6677]">/bulan</span>
                    </div>
                </div>
            @endif

            <a
                href="{{ route('website.properties.show', $property->slug) }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#1B2338]/15 bg-[#F6F4EF]/60 px-4 py-2.5 text-sm font-semibold text-[#1B2338] transition-all hover:border-[#8B2620] hover:bg-[#8B2620] hover:text-white"
            >
                <span>Lihat Detail</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>
    </div>
</article>
