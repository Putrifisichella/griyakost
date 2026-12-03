@extends('website.layout')

@section('title', 'Daftar Kost - GriyaKost')

@section('meta_description', 'Lihat seluruh pilihan properti GriyaKost beserta tipe kamar, harga sewa, dan ketersediaannya.')

@section('content')

    {{-- Page Header --}}
    <section class="border-b border-[#E3DFD6] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                        Katalog Properti
                    </p>
                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#1B2338] sm:text-3xl lg:text-4xl">
                        Daftar Kost GriyaKost
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#5F6677] sm:text-base">
                        Temukan properti kost yang paling sesuai dengan kebutuhan lokasi, tipe kamar, dan anggaran Anda.
                    </p>
                </div>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
                >
                    <span>Ajukan Sewa</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </div>

            @if ($properties->isNotEmpty())
                {{-- Interactive Filter & Search Bar --}}
                <div class="mt-8 flex flex-col gap-3 rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#5F6677]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                        </svg>
                        <input
                            type="search"
                            id="property-search"
                            placeholder="Cari nama kost atau lokasi (mis. Mahkota, Babakan, Arimbi)..."
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white py-2.5 pl-10 pr-4 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                    </div>

                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter properti">
                        <button
                            type="button"
                            data-filter="all"
                            class="filter-chip cursor-pointer rounded-xl border border-[#8B2620] bg-[#8B2620] px-3.5 py-2 text-xs font-semibold text-white transition-colors"
                        >
                            Semua ({{ $properties->count() }})
                        </button>
                        <button
                            type="button"
                            data-filter="available"
                            class="filter-chip cursor-pointer rounded-xl border border-[#E3DFD6] bg-white px-3.5 py-2 text-xs font-semibold text-[#5F6677] transition-colors hover:border-[#1B2338]/30 hover:text-[#1B2338]"
                        >
                            Kamar Tersedia
                        </button>
                        <button
                            type="button"
                            data-filter="ac"
                            class="filter-chip cursor-pointer rounded-xl border border-[#E3DFD6] bg-white px-3.5 py-2 text-xs font-semibold text-[#5F6677] transition-colors hover:border-[#1B2338]/30 hover:text-[#1B2338]"
                        >
                            Ada Kamar AC
                        </button>
                        <button
                            type="button"
                            data-filter="budget"
                            class="filter-chip cursor-pointer rounded-xl border border-[#E3DFD6] bg-white px-3.5 py-2 text-xs font-semibold text-[#5F6677] transition-colors hover:border-[#1B2338]/30 hover:text-[#1B2338]"
                        >
                            Mulai &le; Rp750rb
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Property Grid --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($properties->isEmpty())
            <div class="rounded-2xl border border-[#E3DFD6] bg-white p-12 text-center">
                <h2 class="text-lg font-bold text-[#1B2338]">Properti Belum Tersedia</h2>
                <p class="mt-2 text-sm text-[#5F6677]">Informasi properti akan segera diperbarui.</p>
            </div>
        @else
            <div id="property-grid" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($properties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>

            <div id="property-empty-filter" class="hidden rounded-2xl border border-[#E3DFD6] bg-white p-12 text-center">
                <p class="text-base font-bold text-[#1B2338]">Tidak ada kost yang cocok dengan filter Anda</p>
                <p class="mt-1.5 text-sm text-[#5F6677]">Coba ubah kata kunci pencarian atau pilih filter lainnya.</p>
                <button
                    type="button"
                    id="reset-property-filter"
                    class="mt-4 cursor-pointer rounded-xl border border-[#E3DFD6] bg-[#FAF8F4] px-4 py-2 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Tampilkan Semua Properti
                </button>
            </div>
        @endif
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('property-search');
        const chips = document.querySelectorAll('.filter-chip');
        const cards = document.querySelectorAll('.property-card');
        const emptyState = document.getElementById('property-empty-filter');
        const resetButton = document.getElementById('reset-property-filter');

        if (!cards.length) return;

        let activeFilter = 'all';

        function applyFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const nameText = card.dataset.name || '';
                const isAvailable = card.dataset.available === '1';
                const hasAc = card.dataset.hasAc === '1';
                const price = Number(card.dataset.price || 0);

                const matchesSearch = !query || nameText.includes(query);
                let matchesChip = true;

                if (activeFilter === 'available') matchesChip = isAvailable;
                if (activeFilter === 'ac') matchesChip = hasAc;
                if (activeFilter === 'budget') matchesChip = price > 0 && price <= 750000;

                const show = matchesSearch && matchesChip;
                card.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            emptyState?.classList.toggle('hidden', visibleCount > 0);
        }

        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                activeFilter = chip.dataset.filter || 'all';
                chips.forEach((c) => {
                    const selected = c === chip;
                    c.classList.toggle('border-[#8B2620]', selected);
                    c.classList.toggle('bg-[#8B2620]', selected);
                    c.classList.toggle('text-white', selected);
                    c.classList.toggle('border-[#E3DFD6]', !selected);
                    c.classList.toggle('bg-white', !selected);
                    c.classList.toggle('text-[#5F6677]', !selected);
                });
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);

        resetButton?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            const allChip = document.querySelector('.filter-chip[data-filter="all"]');
            allChip?.click();
        });
    });
</script>
@endpush
