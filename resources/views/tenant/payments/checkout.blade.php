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
        <a href="{{ route('tenant.bills.show', $bill) }}" class="text-sm font-medium text-[#5F6677] hover:text-[#8B2620]">
            ← Kembali ke Detail Tagihan
        </a>

        <div class="mt-4 rounded-3xl border border-[#E3DFD6] bg-white p-6 shadow-[0_12px_36px_rgba(27,35,56,0.06)] sm:p-8">
            <div class="flex items-center justify-between border-b border-[#F0EDE6] pb-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#8B2620]">Payment Gateway</p>
                    <h1 class="mt-1 text-xl font-extrabold text-[#1B2338]">Konfirmasi Pembayaran Sewa</h1>
                </div>
                <x-status-badge :status="$payment->status" />
            </div>

            <div class="mt-5 rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-4 text-sm">
                <div class="flex justify-between py-1">
                    <span class="text-[#5F6677]">Kode Order</span>
                    <span class="font-mono font-semibold text-[#1B2338]">{{ $payment->order_id }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-[#5F6677]">Hunian</span>
                    <span class="font-semibold text-[#1B2338]">
                        {{ $bill->rental->room->roomType->property->name }} (Kamar {{ $bill->rental->room->room_number }})
                    </span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-[#5F6677]">Periode</span>
                    <span class="font-semibold text-[#1B2338]">
                        {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                    </span>
                </div>
                <div class="mt-2 flex justify-between border-t border-[#E3DFD6] pt-2.5 text-base">
                    <span class="font-bold text-[#1B2338]">Total Bayar</span>
                    <span class="tabular-nums font-extrabold text-[#8B2620]">Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            @if (! $isLiveGateway)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs leading-relaxed text-amber-800">
                    Mode simulasi Payment Gateway lokal aktif karena kredensial provider produksi belum dikonfigurasi pada environment.
                </div>

                <form method="POST" action="{{ route('tenant.payments.complete', $payment) }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#1B2338]">Pilih Metode Pembayaran</label>
                        <div class="grid gap-2.5 sm:grid-cols-3">
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#E3DFD6] p-3 text-sm transition-colors has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="qris" checked class="text-[#8B2620]">
                                <span class="font-medium text-[#1B2338]">QRIS</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#E3DFD6] p-3 text-sm transition-colors has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="bank_transfer" class="text-[#8B2620]">
                                <span class="font-medium text-[#1B2338]">Virtual Account</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#E3DFD6] p-3 text-sm transition-colors has-[:checked]:border-[#8B2620] has-[:checked]:bg-[#FDF2F1]">
                                <input type="radio" name="payment_type" value="gopay" class="text-[#8B2620]">
                                <span class="font-medium text-[#1B2338]">E-Wallet</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5 pt-2 sm:flex-row">
                        <button
                            type="submit"
                            name="outcome"
                            value="settlement"
                            class="flex-1 cursor-pointer rounded-xl bg-[#8B2620] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                        >
                            Konfirmasi Pembayaran Berhasil
                        </button>
                        <button
                            type="submit"
                            name="outcome"
                            value="cancel"
                            class="cursor-pointer rounded-xl border border-[#E3DFD6] px-4 py-3 text-sm font-semibold text-[#5F6677] transition-colors hover:border-red-300 hover:text-red-700"
                        >
                            Batalkan
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

@endsection
