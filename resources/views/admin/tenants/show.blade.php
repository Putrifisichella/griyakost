@extends('layouts.dashboard')

@section('title', $tenant->full_name . ' - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.tenants.index') }}" class="text-sm font-medium text-[#5F6677] hover:text-[#8B2620]">
            ← Kembali ke Daftar Penghuni
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Tenant Profile --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
            <p class="text-xs font-bold uppercase tracking-wider text-[#8B2620]">Profil Penghuni</p>
            <h1 class="mt-1 text-xl font-extrabold text-[#1B2338]">{{ $tenant->full_name }}</h1>

            <div class="mt-5 space-y-3.5 text-sm">
                <div>
                    <p class="text-xs text-[#5F6677]">Nomor WhatsApp</p>
                    <p class="font-semibold text-[#1B2338]">{{ $tenant->whatsapp_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-[#5F6677]">Email</p>
                    <p class="font-semibold text-[#1B2338]">{{ $tenant->user?->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-[#5F6677]">Alamat Asal</p>
                    <p class="font-semibold text-[#1B2338]">{{ $tenant->address ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-[#5F6677]">Status Aktivasi Akun</p>
                    <p class="font-semibold text-[#1B2338]">
                        {{ $tenant->rentalApplication?->accountInvitation?->used_at ? 'Sudah Aktif' : 'Menunggu Aktivasi' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Rentals & Bills --}}
        <div class="space-y-6 lg:col-span-2">
            @foreach ($tenant->rentals->sortByDesc('start_date') as $rental)
                <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0EDE6] pb-4">
                        <div>
                            <h2 class="text-base font-bold text-[#1B2338]">
                                {{ $rental->room->roomType->property->name }} — Kamar {{ $rental->room->room_number }}
                            </h2>
                            <p class="tabular-nums text-xs text-[#5F6677]">
                                {{ $rental->room->roomType->name }} · Rp{{ number_format($rental->monthly_rent, 0, ',', '.') }}/bulan · Mulai {{ $rental->start_date->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$rental->status" />
                            @if ($rental->status === 'active')
                                <form method="POST" action="{{ route('admin.rentals.generate-bill', $rental) }}">
                                    @csrf
                                    <button type="submit" class="cursor-pointer rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]">
                                        + Tagihan Berikutnya
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.rentals.update-status', $rental) }}" onsubmit="return confirm('Tandai kontrak sewa ini selesai?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="cursor-pointer rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-semibold text-[#5F6677] hover:text-red-700">
                                        Akhiri Sewa
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-[#F0EDE6] text-[#5F6677]">
                                    <th class="pb-2 pr-3 font-semibold">Periode</th>
                                    <th class="pb-2 pr-3 font-semibold">Jatuh Tempo</th>
                                    <th class="pb-2 pr-3 font-semibold">Nominal</th>
                                    <th class="pb-2 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0EDE6]">
                                @foreach ($rental->bills->sortByDesc('period_start') as $bill)
                                    <tr>
                                        <td class="py-2.5 pr-3 font-medium text-[#1B2338]">
                                            {{ $bill->period_start->format('d M Y') }} – {{ $bill->period_end->format('d M Y') }}
                                        </td>
                                        <td class="py-2.5 pr-3 text-[#5F6677]">{{ $bill->due_date->format('d M Y') }}</td>
                                        <td class="tabular-nums py-2.5 pr-3 font-semibold text-[#1B2338]">Rp{{ number_format($bill->amount, 0, ',', '.') }}</td>
                                        <td class="py-2.5"><x-status-badge :status="$bill->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            {{-- Assign New Rental --}}
            @if ($availableRooms->isNotEmpty())
                <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
                    <h3 class="text-base font-bold text-[#1B2338]">Tambah / Pindah Kontrak Sewa Baru</h3>
                    <form method="POST" action="{{ route('admin.tenants.rentals.store', $tenant) }}" class="mt-4 grid gap-3 sm:grid-cols-3">
                        @csrf
                        <select id="tenant-room-select" name="room_id" required class="rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs">
                            <option value="">-- Pilih Kamar Tersedia --</option>
                            @foreach ($availableRooms as $room)
                                <option value="{{ $room->id }}" data-price="{{ $room->roomType->monthly_price }}">
                                    {{ $room->roomType->property->name }} - Kamar {{ $room->room_number }} (Rp{{ number_format($room->roomType->monthly_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs">
                        <input id="tenant-monthly-rent" type="number" name="monthly_rent" min="0" required placeholder="Harga sewa/bln (Rp)" class="rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs">
                        <div class="sm:col-span-3">
                            <button type="submit" class="cursor-pointer rounded-xl bg-[#8B2620] px-4 py-2 text-xs font-semibold text-white hover:bg-[#711D18]">
                                Simpan Kontrak Sewa Baru
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('tenant-room-select');
        const rentInput = document.getElementById('tenant-monthly-rent');
        if (!select || !rentInput) return;

        select.addEventListener('change', () => {
            const option = select.options[select.selectedIndex];
            const price = option?.dataset?.price;
            if (price) {
                rentInput.value = price;
            }
        });
    });
</script>
@endpush
