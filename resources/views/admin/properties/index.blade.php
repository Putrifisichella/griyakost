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
        <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#1E263D]">Kelola Enam Properti & Kamar</h1>
        <p class="mt-1 text-sm text-[#646A7A]">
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

            <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E6E4DF] bg-white shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
                <div class="relative aspect-[16/10] bg-[#EAE8E3]">
                    @if ($primaryImage)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($primaryImage->image_path) }}"
                            alt="{{ $property->name }}"
                            class="h-full w-full object-cover"
                        >
                    @endif
                    <span class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $property->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $property->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h2 class="text-lg font-bold text-[#1E263D]">{{ $property->name }}</h2>
                    <p class="mt-1 text-xs text-[#646A7A]">{{ $property->address }}</p>

                    <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl border border-[#F0EEE9] bg-[#F4F3EF]/60 p-3 text-xs">
                        <div>
                            <span class="text-[#646A7A]">Tipe Kamar</span>
                            <p class="font-bold text-[#1E263D]">{{ $property->roomTypes->count() }} tipe</p>
                        </div>
                        <div>
                            <span class="text-[#646A7A]">Ketersediaan</span>
                            <p class="font-bold text-[#1E263D]">{{ $availableRooms }} / {{ $totalRooms }} kamar</p>
                        </div>
                    </div>

                    <div class="mt-auto pt-4">
                        <a
                            href="{{ route('admin.properties.edit', $property) }}"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                        >
                            Kelola Properti & Kamar
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

@endsection
