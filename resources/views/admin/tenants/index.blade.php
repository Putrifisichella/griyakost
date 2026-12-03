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
        <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338]">Daftar Penghuni &amp; Masa Sewa</h1>
        <p class="mt-1 text-sm text-[#5F6677]">
            Pantau penghuni aktif beserta keterkaitannya dengan properti, kamar, dan tagihan.
        </p>
    </div>

    <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
        @if ($tenants->isEmpty())
            <p class="py-10 text-center text-sm text-[#5F6677]">Belum ada data penghuni terdaftar.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E3DFD6] text-xs uppercase text-[#5F6677]">
                            <th class="pb-3 pr-4 font-semibold">Penghuni</th>
                            <th class="pb-3 pr-4 font-semibold">Hunian &amp; Kamar</th>
                            <th class="pb-3 pr-4 font-semibold">Mulai Sewa</th>
                            <th class="pb-3 pr-4 font-semibold">Status Sewa</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE6]">
                        @foreach ($tenants as $tenant)
                            @php
                                $activeRental = $tenant->rentals->firstWhere('status', 'active') ?? $tenant->rentals->sortByDesc('start_date')->first();
                            @endphp
                            <tr class="transition-colors hover:bg-[#FAF8F4]/70">
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1B2338]">{{ $tenant->full_name }}</p>
                                    <p class="text-xs text-[#5F6677]">{{ $tenant->whatsapp_number }}</p>
                                </td>
                                <td class="py-4 pr-4">
                                    @if ($activeRental)
                                        <p class="font-medium text-[#1B2338]">{{ $activeRental->room->roomType->property->name }}</p>
                                        <p class="text-xs text-[#5F6677]">Kamar {{ $activeRental->room->room_number }} · {{ $activeRental->room->roomType->name }}</p>
                                    @else
                                        <span class="text-xs text-[#5F6677]">Belum ada kamar</span>
                                    @endif
                                </td>
                                <td class="py-4 pr-4 text-[#5F6677]">
                                    {{ $activeRental?->start_date?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="py-4 pr-4">
                                    @if ($activeRental)
                                        <x-status-badge :status="$activeRental->status" />
                                    @else
                                        <span class="text-xs text-[#5F6677]">-</span>
                                    @endif
                                </td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="inline-flex rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]">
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
