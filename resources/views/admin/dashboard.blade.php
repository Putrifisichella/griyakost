@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    @php
        $occupancyRate = $totalActiveRooms > 0 ? round(($occupiedRooms / $totalActiveRooms) * 100) : 0;
    @endphp

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                Panel Pengelola
            </p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338] sm:text-3xl">
                Dashboard Operasional GriyaKost
            </h1>
            <p class="mt-1 text-sm text-[#5F6677]">
                Pantau properti, ketersediaan kamar, pengajuan sewa, penghuni, dan pembayaran dalam satu tempat.
            </p>
        </div>

        <a
            href="{{ route('admin.applications.index', ['status' => 'pending']) }}"
            class="inline-flex items-center justify-center rounded-xl bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
        >
            Tinjau Pengajuan ({{ $pendingApplicationsCount }})
        </a>
    </div>

    {{-- KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-5 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#5F6677]">Properti &amp; Okupansi</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#FDF2F1] text-[#8B2620]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-[#1B2338]">{{ $totalProperties }} Properti</p>
            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#ECE8DF]">
                <div class="h-full rounded-full bg-[#8B2620]" style="width: {{ $occupancyRate }}%"></div>
            </div>
            <p class="mt-1.5 text-xs text-[#5F6677]">
                {{ $availableRooms }} tersedia · {{ $occupiedRooms }} terisi ({{ $occupancyRate }}%)
            </p>
        </div>

        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-5 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#5F6677]">Pengajuan Menunggu</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </span>
            </div>
            <p class="tabular-nums mt-3 text-2xl font-extrabold text-[#8B2620]">{{ $pendingApplicationsCount }}</p>
            <p class="mt-1 text-xs text-[#5F6677]">Menunggu keputusan persetujuan</p>
        </div>

        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-5 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#5F6677]">Penghuni &amp; Sewa Aktif</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                </span>
            </div>
            <p class="tabular-nums mt-3 text-2xl font-extrabold text-[#1B2338]">{{ $activeTenantsCount }} Penghuni</p>
            <p class="mt-1 text-xs text-[#5F6677]">{{ $activeRentalsCount }} kontrak sewa berjalan</p>
        </div>

        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-5 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#5F6677]">Pemasukan Bulan Ini</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#FAF8F4] text-[#9C6B3B]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v12m-4-8.5c0-1.38 1.79-2.5 4-2.5s4 1.12 4 2.5-1.79 2.5-4 2.5-4 1.12-4 2.5 1.79 2.5 4 2.5 4-1.12 4-2.5"/>
                    </svg>
                </span>
            </div>
            <p class="tabular-nums mt-3 text-2xl font-extrabold text-[#1B2338]">
                Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-[#5F6677]">
                {{ $unpaidBillsCount }} tagihan belum lunas (Rp{{ number_format($unpaidBillsTotal, 0, ',', '.') }})
            </p>
        </div>
    </div>

    {{-- Recent Activity Grid --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Recent Applications --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="mb-4 flex items-center justify-between border-b border-[#F0EDE6] pb-3">
                <h2 class="text-base font-bold text-[#1B2338]">Pengajuan Sewa Terbaru</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                    Semua Pengajuan →
                </a>
            </div>

            @if ($recentApplications->isEmpty())
                <p class="py-6 text-center text-sm text-[#5F6677]">Belum ada pengajuan sewa masuk.</p>
            @else
                <div class="divide-y divide-[#F0EDE6]">
                    @foreach ($recentApplications as $application)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1B2338]">{{ $application->full_name }}</p>
                                <p class="truncate text-xs text-[#5F6677]">
                                    {{ $application->property->name }} · {{ $application->roomType->name }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2.5">
                                <x-status-badge :status="$application->status" />
                                <a href="{{ route('admin.applications.show', $application) }}" class="rounded-lg border border-[#E3DFD6] px-2.5 py-1 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]">
                                    Tinjau
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Upcoming Unpaid Bills --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <div class="mb-4 flex items-center justify-between border-b border-[#F0EDE6] pb-3">
                <h2 class="text-base font-bold text-[#1B2338]">Tagihan Belum Lunas</h2>
                <a href="{{ route('admin.bills.index') }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                    Kelola Tagihan →
                </a>
            </div>

            @if ($upcomingBills->isEmpty())
                <p class="py-6 text-center text-sm text-[#5F6677]">Tidak ada tagihan yang belum lunas.</p>
            @else
                <div class="divide-y divide-[#F0EDE6]">
                    @foreach ($upcomingBills as $bill)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1B2338]">{{ $bill->rental->tenant->full_name }}</p>
                                <p class="truncate text-xs text-[#5F6677]">
                                    {{ $bill->rental->room->roomType->property->name }} · Kamar {{ $bill->rental->room->room_number }} · Jatuh tempo {{ $bill->due_date->format('d/m/Y') }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="tabular-nums text-sm font-bold text-[#1B2338]">Rp{{ number_format($bill->amount, 0, ',', '.') }}</p>
                                <x-status-badge :status="$bill->status" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
