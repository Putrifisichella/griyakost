@props(['property'])

@php
    $primaryImage = $property->primaryImage();
    $startingPrice = $property->startingMonthlyPrice();
    $availableRooms = $property->availableRoomsCount();
    $totalRooms = $property->totalActiveRoomsCount();
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E6E4DF] bg-white shadow-[0_2px_12px_rgba(30,38,61,0.04)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(30,38,61,0.08)]">
    {{-- Property Photo --}}
    <a href="{{ route('website.properties.show', $property->slug) }}" class="relative block aspect-[16/10] w-full overflow-hidden bg-[#EAE8E3]">
        @if ($primaryImage)
            <img
                src="{{ \Illuminate\Support\Facades\Storage::url($primaryImage->image_path) }}"
                alt="{{ $primaryImage->caption ?: $property->name }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center text-xs font-medium text-[#646A7A]">
                Foto properti belum tersedia
            </div>
        @endif

        @if ($totalRooms > 0)
            <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold shadow-sm {{ $availableRooms > 0 ? 'bg-white/95 text-emerald-700' : 'bg-white/95 text-[#646A7A]' }}">
                {{ $availableRooms > 0 ? $availableRooms . ' Kamar Tersedia' : 'Penuh' }}
            </span>
        @endif
    </a>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-lg font-bold tracking-tight text-[#1E263D]">
            <a href="{{ route('website.properties.show', $property->slug) }}" class="transition-colors hover:text-[#8B2620]">
                {{ $property->name }}
            </a>
        </h3>

        <p class="mt-1.5 flex items-start gap-1.5 text-sm text-[#646A7A]">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B2620]/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
            <span>{{ $property->address }}</span>
        </p>

        @if ($startingPrice !== null)
            <div class="mt-4 flex items-baseline gap-1 border-t border-[#F0EEE9] pt-4">
                <span class="text-xs text-[#646A7A]">Mulai</span>
                <span class="text-base font-bold text-[#1E263D]">
                    Rp{{ number_format($startingPrice, 0, ',', '.') }}
                </span>
                <span class="text-xs text-[#646A7A]">/bulan</span>
            </div>
        @endif

        <div class="mt-auto pt-5">
            <a
                href="{{ route('website.properties.show', $property->slug) }}"
                class="inline-flex w-full items-center justify-center rounded-lg border border-[#1E263D]/20 bg-white px-4 py-2.5 text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:bg-[#8B2620] hover:text-white"
            >
                Lihat Detail
            </a>
        </div>
    </div>
</article>
