@extends('layouts.dashboard')

@section('title', 'Kelola Properti & Kamar - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338]">Kelola Enam Properti &amp; Kamar</h1>
        <p class="mt-1 text-sm text-[#5F6677]">
            Perbarui informasi properti, foto, tipe kamar, harga bulanan, fasilitas, dan unit kamar yang tersedia.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($properties as $property)
            @php
                $primaryImage = $property->primaryImage();
                $totalRooms = $property->totalActiveRoomsCount();
                $availableRooms = $property->availableRoomsCount();
            @endphp

            <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E3DFD6] bg-white shadow-[0_2px_12px_rgba(27,35,56,0.04)] transition-shadow hover:shadow-[0_10px_24px_rgba(27,35,56,0.07)]">
                <div class="relative aspect-[16/10] bg-[#ECE8DF]">
                    @if ($primaryImage)
                        <img
                            src="{{ $primaryImage->publicUrl() }}"
                            alt="{{ $property->name }}"
                            class="h-full w-full object-cover"
                        >
                    @endif
                    <span class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-xs font-semibold shadow-xs {{ $property->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $property->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h2 class="text-lg font-bold text-[#1B2338]">{{ $property->name }}</h2>
                    <p class="mt-1 text-xs text-[#5F6677]">{{ $property->address }}</p>

                    <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl border border-[#F0EDE6] bg-[#FAF8F4] p-3 text-xs">
                        <div>
                            <span class="text-[#5F6677]">Tipe Kamar</span>
                            <p class="font-bold text-[#1B2338]">{{ $property->roomTypes->count() }} tipe</p>
                        </div>
                        <div>
                            <span class="text-[#5F6677]">Ketersediaan</span>
                            <p class="tabular-nums font-bold text-[#1B2338]">{{ $availableRooms }} / {{ $totalRooms }} kamar</p>
                        </div>
                    </div>

                    <div class="mt-auto pt-4">
                        <a
                            href="{{ route('admin.properties.edit', $property) }}"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                        >
                            Kelola Properti &amp; Kamar
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

@endsection
