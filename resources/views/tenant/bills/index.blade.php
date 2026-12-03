@extends('layouts.dashboard')

@section('title', 'Tagihan & Pembayaran - GriyaKost')

@section('nav_links')
    @include('tenant._nav')
@endsection

@section('mobile_nav_links')
    @include('tenant._nav')
@endsection

@section('content')

    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
            Portal Penghuni
        </p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338]">
            Daftar Tagihan &amp; Pembayaran
        </h1>
        <p class="mt-1 text-sm text-[#5F6677]">
            Tagihan sewa bulanan dibuat mengikuti tanggal mulai sewa kamar Anda.
        </p>
    </div>

    <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_12px_rgba(27,35,56,0.03)]">
        @if ($bills->isEmpty())
            <p class="py-10 text-center text-sm text-[#5F6677]">Belum ada tagihan untuk akun Anda.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E3DFD6] text-xs uppercase text-[#5F6677]">
                            <th class="pb-3 pr-4 font-semibold">Properti / Kamar</th>
                            <th class="pb-3 pr-4 font-semibold">Periode Sewa</th>
                            <th class="pb-3 pr-4 font-semibold">Jatuh Tempo</th>
                            <th class="pb-3 pr-4 font-semibold">Nominal</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE6]">
                        @foreach ($bills as $bill)
                            <tr class="transition-colors hover:bg-[#FAF8F4]/70">
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1B2338]">{{ $bill->rental->room->roomType->property->name }}</p>
                                    <p class="text-xs text-[#5F6677]">Kamar {{ $bill->rental->room->room_number }} ({{ $bill->rental->room->roomType->name }})</p>
                                </td>
                                <td class="py-4 pr-4 text-[#1B2338]">
                                    {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4 text-[#5F6677]">
                                    {{ $bill->due_date->format('d M Y') }}
                                </td>
                                <td class="tabular-nums py-4 pr-4 font-bold text-[#1B2338]">
                                    Rp{{ number_format($bill->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 pr-4">
                                    <x-status-badge :status="$bill->status" />
                                </td>
                                <td class="py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a
                                            href="{{ route('tenant.bills.show', $bill) }}"
                                            class="rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]"
                                        >
                                            Detail
                                        </a>
                                        @if ($bill->status === 'unpaid')
                                            <form method="POST" action="{{ route('tenant.bills.pay', $bill) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer rounded-xl bg-[#8B2620] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#711D18]"
                                                >
                                                    Bayar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
