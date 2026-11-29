@extends('layouts.dashboard')

@section('title', 'Kelola Penghuni - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#1E263D]">Daftar Penghuni & Masa Sewa</h1>
        <p class="mt-1 text-sm text-[#646A7A]">
            Pantau penghuni aktif beserta keterkaitannya dengan properti, kamar, dan tagihan.
        </p>
    </div>

    <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
        @if ($tenants->isEmpty())
            <p class="py-8 text-center text-sm text-[#646A7A]">Belum ada data penghuni terdaftar.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E6E4DF] text-xs uppercase text-[#646A7A]">
                            <th class="pb-3 pr-4 font-semibold">Penghuni</th>
                            <th class="pb-3 pr-4 font-semibold">Hunian & Kamar</th>
                            <th class="pb-3 pr-4 font-semibold">Mulai Sewa</th>
                            <th class="pb-3 pr-4 font-semibold">Status Sewa</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEE9]">
                        @foreach ($tenants as $tenant)
                            @php
                                $activeRental = $tenant->rentals->firstWhere('status', 'active') ?? $tenant->rentals->sortByDesc('start_date')->first();
                            @endphp
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1E263D]">{{ $tenant->full_name }}</p>
                                    <p class="text-xs text-[#646A7A]">{{ $tenant->whatsapp_number }}</p>
                                </td>
                                <td class="py-4 pr-4">
                                    @if ($activeRental)
                                        <p class="font-medium text-[#1E263D]">{{ $activeRental->room->roomType->property->name }}</p>
                                        <p class="text-xs text-[#646A7A]">Kamar {{ $activeRental->room->room_number }} · {{ $activeRental->room->roomType->name }}</p>
                                    @else
                                        <span class="text-xs text-[#646A7A]">Belum ada kamar</span>
                                    @endif
                                </td>
                                <td class="py-4 pr-4 text-[#646A7A]">
                                    {{ $activeRental?->start_date?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="py-4 pr-4">
                                    @if ($activeRental)
                                        <x-status-badge :status="$activeRental->status" />
                                    @else
                                        <span class="text-xs text-[#646A7A]">-</span>
                                    @endif
                                </td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="inline-flex rounded-lg border border-[#1E263D]/20 px-3 py-1.5 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
