@extends('layouts.dashboard')

@section('title', 'Pembayaran Tagihan - GriyaKost')

@section('nav_links')
    @include('tenant._nav')
@endsection

@section('mobile_nav_links')
    @include('tenant._nav')
@endsection

@section('content')

    <div class="mx-auto max-w-xl">
        <a href="{{ route('tenant.bills.show', $bill) }}" class="text-sm font-medium text-[#646A7A] hover:text-[#8B2620]">
            ← Kembali ke Detail Tagihan
        </a>

        <div class="mt-4 rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_4px_20px_rgba(30,38,61,0.05)] sm:p-8">
            <div class="flex items-center justify-between border-b border-[#F0EEE9] pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#8B2620]">Payment Gateway</p>
                    <h1 class="mt-1 text-xl font-bold text-[#1E263D]">Konfirmasi Pembayaran Sewa</h1>
                </div>
                <x-status-badge :status="$payment->status" />
            </div>

            <div class="mt-5 rounded-xl border border-[#E6E4DF] bg-[#F4F3EF] p-4 text-sm">
                <div class="flex justify-between py-1">
                    <span class="text-[#646A7A]">Kode Order</span>
                    <span class="font-mono font-semibold text-[#1E263D]">{{ $payment->order_id }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-[#646A7A]">Hunian</span>
                    <span class="font-semibold text-[#1E263D]">
                        {{ $bill->rental->room->roomType->property->name }} (Kamar {{ $bill->rental->room->room_number }})
                    </span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-[#646A7A]">Periode</span>
                    <span class="font-semibold text-[#1E263D]">
                        {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                    </span>
                </div>
                <div class="mt-2 flex justify-between border-t border-[#E6E4DF] pt-2 text-base">
                    <span class="font-bold text-[#1E263D]">Total Bayar</span>
                    <span class="font-bold text-[#8B2620]">Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            @if (! $isLiveGateway)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs leading-relaxed text-amber-800">
                    Mode simulasi Payment Gateway lokal aktif karena kredensial provider produksi belum dikonfigurasi pada environment.
                </div>

                <form method="POST" action="{{ route('tenant.payments.complete', $payment) }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#1E263D]">Pilih Metode Pembayaran</label>
                        <div class="grid gap-2.5 sm:grid-cols-3">
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-[#E6E4DF] p-3 text-sm has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="qris" checked class="text-[#8B2620]">
                                <span class="font-medium text-[#1E263D]">QRIS</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-[#E6E4DF] p-3 text-sm has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="bank_transfer" class="text-[#8B2620]">
                                <span class="font-medium text-[#1E263D]">Virtual Account</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-[#E6E4DF] p-3 text-sm has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="gopay" class="text-[#8B2620]">
                                <span class="font-medium text-[#1E263D]">E-Wallet</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5 pt-2 sm:flex-row">
                        <button
                            type="submit"
                            name="outcome"
                            value="settlement"
                            class="flex-1 cursor-pointer rounded-lg bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                        >
                            Konfirmasi Pembayaran Berhasil
                        </button>
                        <button
                            type="submit"
                            name="outcome"
                            value="cancel"
                            class="cursor-pointer rounded-lg border border-[#E6E4DF] px-4 py-3 text-sm font-semibold text-[#646A7A] transition-colors hover:border-red-300 hover:text-red-700"
                        >
                            Batalkan
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

@endsection
