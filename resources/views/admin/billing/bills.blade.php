@extends('layouts.dashboard')

@section('title', 'Kelola Tagihan - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#1E263D]">Tagihan Bulanan Penghuni</h1>
            <p class="mt-1 text-sm text-[#646A7A]">
                Tanggal jatuh tempo setiap tagihan mengikuti tanggal mulai sewa masing-masing penghuni.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.bills.generate') }}">
            @csrf
            <button type="submit" class="cursor-pointer rounded-lg bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]">
                Generate Tagihan Jatuh Tempo
            </button>
        </form>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.bills.index') }}" class="mb-6 flex flex-wrap items-center gap-3 rounded-2xl border border-[#E6E4DF] bg-white p-4">
        <select name="status" class="rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs text-[#1E263D]">
            <option value="">Semua Status</option>
            <option value="unpaid" @selected($status === 'unpaid')>Belum Lunas</option>
            <option value="paid" @selected($status === 'paid')>Lunas</option>
            <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
        </select>

        <select name="property_id" class="rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs text-[#1E263D]">
            <option value="">Semua Properti</option>
            @foreach ($properties as $property)
                <option value="{{ $property->id }}" @selected($propertyId === $property->id)>{{ $property->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="cursor-pointer rounded-lg border border-[#1E263D]/25 px-4 py-2 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]">
            Filter
        </button>
    </form>

    <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
        @if ($bills->isEmpty())
            <p class="py-8 text-center text-sm text-[#646A7A]">Belum ada data tagihan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E6E4DF] text-xs uppercase text-[#646A7A]">
                            <th class="pb-3 pr-4 font-semibold">Penghuni</th>
                            <th class="pb-3 pr-4 font-semibold">Properti & Kamar</th>
                            <th class="pb-3 pr-4 font-semibold">Periode</th>
                            <th class="pb-3 pr-4 font-semibold">Jatuh Tempo</th>
                            <th class="pb-3 pr-4 font-semibold">Nominal</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEE9]">
                        @foreach ($bills as $bill)
                            <tr>
                                <td class="py-4 pr-4 font-semibold text-[#1E263D]">
                                    <a href="{{ route('admin.tenants.show', $bill->rental->tenant_id) }}" class="hover:text-[#8B2620]">
                                        {{ $bill->rental->tenant->full_name }}
                                    </a>
                                </td>
                                <td class="py-4 pr-4">
                                    <p class="font-medium text-[#1E263D]">{{ $bill->rental->room->roomType->property->name }}</p>
                                    <p class="text-xs text-[#646A7A]">Kamar {{ $bill->rental->room->room_number }}</p>
                                </td>
                                <td class="py-4 pr-4 text-xs text-[#1E263D]">
                                    {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4 text-xs text-[#646A7A]">
                                    {{ $bill->due_date->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4 font-bold text-[#1E263D]">
                                    Rp{{ number_format($bill->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 pr-4">
                                    <x-status-badge :status="$bill->status" />
                                </td>
                                <td class="py-4 text-right">
                                    @if ($bill->status === 'unpaid')
                                        <form method="POST" action="{{ route('admin.bills.update-status', $bill) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit" class="cursor-pointer rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                Tandai Lunas
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
