@extends('layouts.dashboard')

@section('title', 'Detail Tagihan #' . $bill->id . ' - GriyaKost')

@section('nav_links')
    @include('tenant._nav')
@endsection

@section('mobile_nav_links')
    @include('tenant._nav')
@endsection

@section('content')

    <div class="mb-6">
        <a href="{{ route('tenant.bills.index') }}" class="text-sm font-medium text-[#646A7A] hover:text-[#8B2620]">
            ← Kembali ke Daftar Tagihan
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_12px_rgba(30,38,61,0.04)] lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0EEE9] pb-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646A7A]">Tagihan Bulanan</p>
                    <h1 class="mt-1 text-2xl font-bold text-[#1E263D]">
                        {{ $bill->rental->room->roomType->property->name }} — Kamar {{ $bill->rental->room->room_number }}
                    </h1>
                </div>
                <x-status-badge :status="$bill->status" />
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-[#646A7A]">Periode Tagihan</p>
                    <p class="mt-0.5 text-sm font-semibold text-[#1E263D]">
                        {{ $bill->period_start->format('d F Y') }} – {{ $bill->period_end->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#646A7A]">Tanggal Jatuh Tempo</p>
                    <p class="mt-0.5 text-sm font-semibold text-[#1E263D]">
                        {{ $bill->due_date->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#646A7A]">Total Tagihan</p>
                    <p class="mt-0.5 text-2xl font-bold text-[#1E263D]">
                        Rp{{ number_format($bill->amount, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#646A7A]">Waktu Pelunasan</p>
                    <p class="mt-0.5 text-sm font-semibold text-[#1E263D]">
                        {{ $bill->paid_at ? $bill->paid_at->format('d M Y H:i') : 'Belum dibayar' }}
                    </p>
                </div>
            </div>

            @if ($bill->status === 'unpaid')
                <div class="mt-8 border-t border-[#F0EEE9] pt-6">
                    <form method="POST" action="{{ route('tenant.bills.pay', $bill) }}">
                        @csrf
                        <button
                            type="submit"
                            class="cursor-pointer rounded-lg bg-[#8B2620] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                        >
                            Bayar via Payment Gateway
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_12px_rgba(30,38,61,0.04)]">
            <h2 class="text-base font-bold text-[#1E263D]">Riwayat Transaksi</h2>

            @if ($bill->payments->isEmpty())
                <p class="mt-3 text-sm text-[#646A7A]">Belum ada percobaan pembayaran.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($bill->payments->sortByDesc('created_at') as $payment)
                        <div class="rounded-xl border border-[#F0EEE9] bg-[#F4F3EF]/60 p-3.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-semibold text-[#1E263D]">{{ $payment->order_id }}</span>
                                <x-status-badge :status="$payment->status" />
                            </div>
                            <p class="mt-1.5 font-semibold text-[#1E263D]">
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </p>
                            <p class="mt-0.5 text-[#646A7A]">
                                {{ $payment->payment_type ? strtoupper(str_replace('_', ' ', $payment->payment_type)) : 'Menunggu pembayaran' }}
                            </p>
                            @if ($payment->status === 'pending' && $payment->redirect_url)
                                <a href="{{ $payment->redirect_url }}" class="mt-2 inline-block font-semibold text-[#8B2620] hover:underline">
                                    Lanjutkan Pembayaran →
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
