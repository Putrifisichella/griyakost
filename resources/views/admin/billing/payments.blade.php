@extends('layouts.dashboard')

@section('title', 'Riwayat Pembayaran - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338]">Transaksi Pembayaran Penghuni</h1>
        <p class="mt-1 text-sm text-[#5F6677]">
            Pantau seluruh transaksi payment gateway yang dilakukan oleh penghuni.
        </p>
    </div>

    <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
        @if ($payments->isEmpty())
            <p class="py-10 text-center text-sm text-[#5F6677]">Belum ada transaksi pembayaran tercatat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E3DFD6] text-xs uppercase text-[#5F6677]">
                            <th class="pb-3 pr-4 font-semibold">Order ID</th>
                            <th class="pb-3 pr-4 font-semibold">Penghuni &amp; Kamar</th>
                            <th class="pb-3 pr-4 font-semibold">Metode</th>
                            <th class="pb-3 pr-4 font-semibold">Nominal</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 font-semibold">Waktu Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE6]">
                        @foreach ($payments as $payment)
                            <tr class="transition-colors hover:bg-[#FAF8F4]/70">
                                <td class="py-4 pr-4 font-mono text-xs font-semibold text-[#1B2338]">
                                    {{ $payment->order_id }}
                                </td>
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1B2338]">{{ $payment->bill->rental->tenant->full_name }}</p>
                                    <p class="text-xs text-[#5F6677]">
                                        {{ $payment->bill->rental->room->roomType->property->name }} · Kamar {{ $payment->bill->rental->room->room_number }}
                                    </p>
                                </td>
                                <td class="py-4 pr-4 text-xs text-[#5F6677]">
                                    {{ $payment->payment_type ? strtoupper(str_replace('_', ' ', $payment->payment_type)) : '-' }}
                                </td>
                                <td class="tabular-nums py-4 pr-4 font-bold text-[#1B2338]">
                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 pr-4">
                                    <x-status-badge :status="$payment->status" />
                                </td>
                                <td class="py-4 text-xs text-[#5F6677]">
                                    {{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
