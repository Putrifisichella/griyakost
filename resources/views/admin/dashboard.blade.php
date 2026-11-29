@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">
                Panel Pengelola
            </p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl">
                Dashboard Operasional GriyaKost
            </h1>
            <p class="mt-1 text-sm text-[#646A7A]">
                Pantau properti, ketersediaan kamar, pengajuan sewa, penghuni, dan pembayaran dalam satu tempat.
            </p>
        </div>

        <a
            href="{{ route('admin.applications.index', ['status' => 'pending']) }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
        >
            Tinjau Pengajuan ({{ $pendingApplicationsCount }})
        </a>
    </div>

    {{-- KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-5 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <p class="text-xs font-medium text-[#646A7A]">Properti & Kamar</p>
            <p class="mt-2 text-2xl font-bold text-[#1E263D]">{{ $totalProperties }} Properti</p>
            <p class="mt-1 text-xs text-[#646A7A]">
                {{ $availableRooms }} tersedia · {{ $occupiedRooms }} terisi ({{ $totalActiveRooms }} total)
            </p>
        </div>

        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-5 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <p class="text-xs font-medium text-[#646A7A]">Pengajuan Menunggu</p>
            <p class="mt-2 text-2xl font-bold text-[#8B2620]">{{ $pendingApplicationsCount }}</p>
            <p class="mt-1 text-xs text-[#646A7A]">Menunggu keputusan persetujuan</p>
        </div>

        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-5 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <p class="text-xs font-medium text-[#646A7A]">Penghuni & Sewa Aktif</p>
            <p class="mt-2 text-2xl font-bold text-[#1E263D]">{{ $activeTenantsCount }} Penghuni</p>
            <p class="mt-1 text-xs text-[#646A7A]">{{ $activeRentalsCount }} kontrak sewa berjalan</p>
        </div>

        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-5 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <p class="text-xs font-medium text-[#646A7A]">Tagihan & Pemasukan Bulan Ini</p>
            <p class="mt-2 text-2xl font-bold text-[#1E263D]">
                Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-[#646A7A]">
                {{ $unpaidBillsCount }} tagihan belum lunas (Rp{{ number_format($unpaidBillsTotal, 0, ',', '.') }})
            </p>
        </div>
    </div>

    {{-- Recent Activity Grid --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Recent Applications --}}
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-[#1E263D]">Pengajuan Sewa Terbaru</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                    Semua Pengajuan →
                </a>
            </div>

            @if ($recentApplications->isEmpty())
                <p class="text-sm text-[#646A7A]">Belum ada pengajuan sewa masuk.</p>
            @else
                <div class="divide-y divide-[#F0EEE9]">
                    @foreach ($recentApplications as $application)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1E263D]">{{ $application->full_name }}</p>
                                <p class="truncate text-xs text-[#646A7A]">
                                    {{ $application->property->name }} · {{ $application->roomType->name }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <x-status-badge :status="$application->status" />
                                <a href="{{ route('admin.applications.show', $application) }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                                    Tinjau
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Upcoming Unpaid Bills --}}
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-[#1E263D]">Tagihan Belum Lunas</h2>
                <a href="{{ route('admin.bills.index') }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                    Kelola Tagihan →
                </a>
            </div>

            @if ($upcomingBills->isEmpty())
                <p class="text-sm text-[#646A7A]">Tidak ada tagihan yang belum lunas.</p>
            @else
                <div class="divide-y divide-[#F0EEE9]">
                    @foreach ($upcomingBills as $bill)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1E263D]">{{ $bill->rental->tenant->full_name }}</p>
                                <p class="truncate text-xs text-[#646A7A]">
                                    {{ $bill->rental->room->roomType->property->name }} · Kamar {{ $bill->rental->room->room_number }} · Jatuh tempo {{ $bill->due_date->format('d/m/Y') }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-bold text-[#1E263D]">Rp{{ number_format($bill->amount, 0, ',', '.') }}</p>
                                <x-status-badge :status="$bill->status" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
