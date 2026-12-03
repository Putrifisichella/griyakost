@extends('layouts.dashboard')

@section('title', 'Dashboard Penghuni - GriyaKost')

@section('nav_links')
    @include('tenant._nav')
@endsection

@section('mobile_nav_links')
    @include('tenant._nav')
@endsection

@section('content')

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                Portal Penghuni
            </p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338] sm:text-3xl">
                Halo, {{ $tenant?->full_name ?? $user->name }}
            </h1>
            <p class="mt-1 text-sm text-[#5F6677]">
                Pantau informasi sewa kamar, tagihan bulanan, dan riwayat pembayaran Anda.
            </p>
        </div>

        <a
            href="{{ route('tenant.bills.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
        >
            Lihat Semua Tagihan
        </a>
    </div>

    {{-- Top Summary Grid --}}
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Active Rental Card --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_12px_rgba(27,35,56,0.03)] lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F0EDE6] pb-4">
                <h2 class="text-base font-bold text-[#1B2338]">Informasi Hunian &amp; Masa Sewa</h2>
                @if ($activeRental)
                    <x-status-badge :status="$activeRental->status" />
                @endif
            </div>

            @if ($activeRental)
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#5F6677]">Properti Kost</p>
                        <p class="mt-0.5 text-base font-bold text-[#1B2338]">
                            {{ $activeRental->room->roomType->property->name }}
                        </p>
                        <p class="text-xs text-[#5F6677]">
                            {{ $activeRental->room->roomType->property->address }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#5F6677]">Kamar &amp; Tipe</p>
                        <p class="mt-0.5 text-base font-bold text-[#1B2338]">
                            Kamar {{ $activeRental->room->room_number }} — {{ $activeRental->room->roomType->name }}
                        </p>
                        <p class="tabular-nums text-xs text-[#5F6677]">
                            Sewa Bulanan: Rp{{ number_format($activeRental->monthly_rent, 0, ',', '.') }}/bulan
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#5F6677]">Tanggal Mulai Sewa</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#1B2338]">
                            {{ $activeRental->start_date->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-xs text-[#5F6677]">
                            Jatuh tempo setiap tanggal {{ $activeRental->start_date->day }} tiap bulan
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#5F6677]">Akun WhatsApp</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#1B2338]">
                            {{ $user->whatsapp_number }}
                        </p>
                        @if ($user->email)
                            <p class="text-xs text-[#5F6677]">{{ $user->email }}</p>
                        @endif
                    </div>
                </div>
            @else
                <p class="mt-4 text-sm text-[#5F6677]">
                    Belum ada kontrak sewa aktif yang terhubung dengan akun Anda. Silakan hubungi admin GriyaKost jika membutuhkan bantuan.
                </p>
            @endif
        </div>

        {{-- Unpaid Bill Summary Card --}}
        <div class="flex flex-col justify-between rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_12px_rgba(27,35,56,0.03)]">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#5F6677]">
                    Tagihan Aktif
                </p>
                <p class="tabular-nums mt-2 text-3xl font-extrabold text-[#1B2338]">
                    Rp{{ number_format($unpaidBills->sum('amount'), 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#5F6677]">
                    {{ $unpaidBills->count() }} tagihan belum lunas
                </p>
            </div>

            @php
                $nextBill = $unpaidBills->first();
            @endphp

            @if ($nextBill)
                <div class="mt-6 border-t border-[#F0EDE6] pt-4">
                    <p class="text-xs text-[#5F6677]">
                        Jatuh tempo terdekat:
                        <span class="font-semibold text-[#1B2338]">{{ $nextBill->due_date->format('d/m/Y') }}</span>
                    </p>
                    <form method="POST" action="{{ route('tenant.bills.pay', $nextBill) }}" class="mt-3">
                        @csrf
                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-xl bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                        >
                            Bayar Sekarang
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs font-medium text-emerald-800">
                    Semua tagihan Anda saat ini sudah lunas.
                </div>
            @endif
        </div>
    </div>

    {{-- Bills & Payment History --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        {{-- Bills Table --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_12px_rgba(27,35,56,0.03)] lg:col-span-2">
            <div class="mb-4 flex items-center justify-between border-b border-[#F0EDE6] pb-3">
                <h2 class="text-base font-bold text-[#1B2338]">Tagihan Bulanan</h2>
                <a href="{{ route('tenant.bills.index') }}" class="text-xs font-semibold text-[#8B2620] hover:underline">
                    Selengkapnya →
                </a>
            </div>

            @if ($bills->isEmpty())
                <p class="py-6 text-center text-sm text-[#5F6677]">Belum ada tagihan tercatat.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-[#E3DFD6] text-xs uppercase text-[#5F6677]">
                                <th class="pb-3 pr-4 font-semibold">Periode</th>
                                <th class="pb-3 pr-4 font-semibold">Jatuh Tempo</th>
                                <th class="pb-3 pr-4 font-semibold">Nominal</th>
                                <th class="pb-3 pr-4 font-semibold">Status</th>
                                <th class="pb-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EDE6]">
                            @foreach ($bills->take(6) as $bill)
                                <tr class="transition-colors hover:bg-[#FAF8F4]/70">
                                    <td class="py-3.5 pr-4 font-medium text-[#1B2338]">
                                        {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 pr-4 text-[#5F6677]">
                                        {{ $bill->due_date->format('d M Y') }}
                                    </td>
                                    <td class="tabular-nums py-3.5 pr-4 font-semibold text-[#1B2338]">
                                        Rp{{ number_format($bill->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <x-status-badge :status="$bill->status" />
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <a
                                            href="{{ route('tenant.bills.show', $bill) }}"
                                            class="rounded-lg border border-[#E3DFD6] px-2.5 py-1 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]"
                                        >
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

        {{-- Recent Payments --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_12px_rgba(27,35,56,0.03)]">
            <h2 class="mb-4 border-b border-[#F0EDE6] pb-3 text-base font-bold text-[#1B2338]">Riwayat Pembayaran</h2>

            @if ($recentPayments->isEmpty())
                <p class="py-6 text-center text-sm text-[#5F6677]">Belum ada riwayat transaksi.</p>
            @else
                <div class="space-y-3">
                    @foreach ($recentPayments as $payment)
                        <div class="rounded-xl border border-[#F0EDE6] bg-[#FAF8F4] p-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold text-[#1B2338]">{{ $payment->order_id }}</span>
                                <x-status-badge :status="$payment->status" />
                            </div>
                            <p class="tabular-nums mt-1.5 text-sm font-bold text-[#1B2338]">
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </p>
                            <p class="mt-0.5 text-xs text-[#5F6677]">
                                {{ $payment->payment_type ? strtoupper(str_replace('_', ' ', $payment->payment_type)) : 'Menunggu metode' }}
                                · {{ $payment->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
