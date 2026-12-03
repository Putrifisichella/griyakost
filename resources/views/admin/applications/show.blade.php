@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan #' . $application->id . ' - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.applications.index') }}" class="text-sm font-medium text-[#5F6677] hover:text-[#8B2620]">
            ← Kembali ke Daftar Pengajuan
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Applicant Info --}}
        <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)] lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0EDE6] pb-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#5F6677]">Pengajuan #{{ $application->id }}</p>
                    <h1 class="mt-1 text-2xl font-extrabold text-[#1B2338]">{{ $application->full_name }}</h1>
                </div>
                <x-status-badge :status="$application->status" />
            </div>

            <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <p class="text-xs text-[#5F6677]">Nomor WhatsApp</p>
                    <p class="mt-0.5 font-semibold text-[#1B2338]">{{ $application->whatsapp_number }}</p>
                    <a
                        href="{{ \App\Support\PhoneNumber::toWhatsAppUrl($application->whatsapp_number, 'Halo ' . $application->full_name . ', terkait pengajuan sewa Anda di GriyaKost...') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-1 inline-block text-xs font-semibold text-emerald-700 hover:underline"
                    >
                        Hubungi via WhatsApp ↗
                    </a>
                </div>

                <div>
                    <p class="text-xs text-[#5F6677]">Rencana Tanggal Mulai Sewa</p>
                    <p class="mt-0.5 font-semibold text-[#1B2338]">{{ $application->planned_start_date->format('d F Y') }}</p>
                </div>

                <div>
                    <p class="text-xs text-[#5F6677]">Properti Diminati</p>
                    <p class="mt-0.5 font-semibold text-[#1B2338]">{{ $application->property->name }}</p>
                </div>

                <div>
                    <p class="text-xs text-[#5F6677]">Tipe Kamar &amp; Harga</p>
                    <p class="tabular-nums mt-0.5 font-semibold text-[#1B2338]">
                        {{ $application->roomType->name }} (Rp{{ number_format($application->roomType->monthly_price, 0, ',', '.') }}/bulan)
                    </p>
                </div>
            </div>

            @if ($application->message)
                <div class="mt-5 rounded-xl border border-[#F0EDE6] bg-[#FAF8F4] p-4">
                    <p class="text-xs font-semibold text-[#5F6677]">Pesan Calon Penyewa</p>
                    <p class="mt-1 text-sm text-[#1B2338]">{{ $application->message }}</p>
                </div>
            @endif

            @if ($application->reviewed_at)
                <div class="mt-5 border-t border-[#F0EDE6] pt-4 text-xs text-[#5F6677]">
                    Diproses oleh <span class="font-semibold text-[#1B2338]">{{ $application->reviewer?->name ?? 'Admin' }}</span>
                    pada {{ $application->reviewed_at->format('d M Y H:i') }}
                    @if ($application->admin_notes)
                        <p class="mt-1 text-[#1B2338]">Catatan: {{ $application->admin_notes }}</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Action Panel --}}
        <div class="space-y-6">
            @if ($application->status === 'pending')
                <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
                    <h2 class="text-base font-bold text-[#1B2338]">Setujui Pengajuan</h2>
                    <p class="mt-1 text-xs text-[#5F6677]">
                        Pilih kamar yang tersedia dan tanggal mulai sewa. Sistem akan otomatis membuat kontrak sewa, tagihan awal, dan tautan privat akun penghuni.
                    </p>

                    <form method="POST" action="{{ route('admin.applications.approve', $application) }}" class="mt-4 space-y-3.5">
                        @csrf

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1B2338]">Pilih Kamar Tersedia</label>
                            <select name="room_id" id="approve-room-select" required class="w-full rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs">
                                <option value="">-- Pilih Kamar --</option>
                                @foreach ($availableRooms as $room)
                                    <option
                                        value="{{ $room->id }}"
                                        data-price="{{ $room->roomType->monthly_price }}"
                                        @selected((string) old('room_id') === (string) $room->id)
                                    >
                                        Kamar {{ $room->room_number }} — {{ $room->roomType->name }} (Rp{{ number_format($room->roomType->monthly_price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($availableRooms->isEmpty())
                                <p class="mt-1 text-[11px] text-red-600">
                                    Belum ada unit kamar tersedia di properti ini. Tambahkan kamar terlebih dahulu di menu Properti &amp; Kamar.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1B2338]">Tanggal Mulai Sewa</label>
                            <input
                                type="date"
                                name="start_date"
                                value="{{ old('start_date', $application->planned_start_date->toDateString()) }}"
                                required
                                class="w-full rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1B2338]">Harga Sewa Bulanan (Rp)</label>
                            <input
                                type="number"
                                id="approve-monthly-rent"
                                name="monthly_rent"
                                value="{{ old('monthly_rent', $application->roomType->monthly_price) }}"
                                min="0"
                                required
                                class="w-full rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1B2338]">Catatan Admin (Opsional)</label>
                            <textarea name="admin_notes" rows="2" class="w-full rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs">{{ old('admin_notes') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            @disabled($availableRooms->isEmpty())
                            class="w-full cursor-pointer rounded-xl bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#711D18] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Setujui &amp; Buat Tautan Privat
                        </button>
                    </form>
                </div>

                <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
                    <h2 class="text-base font-bold text-[#1B2338]">Tolak Pengajuan</h2>
                    <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="mt-3 space-y-3" onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                        @csrf
                        <textarea name="admin_notes" rows="2" placeholder="Alasan penolakan (opsional)" class="w-full rounded-xl border border-[#E3DFD6] px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full cursor-pointer rounded-xl border border-red-200 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @elseif ($application->status === 'approved')
                <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
                    <h2 class="text-base font-bold text-[#1B2338]">Status Akun Penghuni</h2>

                    @if ($application->accountInvitation?->used_at)
                        <p class="mt-2 text-xs font-medium text-emerald-700">
                            Akun penghuni sudah diaktifkan pada {{ $application->accountInvitation->used_at->format('d M Y H:i') }}.
                        </p>
                    @else
                        <p class="mt-2 text-xs text-[#5F6677]">
                            Penghuni belum mengaktifkan akunnya melalui tautan privat. Anda dapat membuat ulang tautan privat baru jika diperlukan.
                        </p>
                        <form method="POST" action="{{ route('admin.applications.invitation', $application) }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full cursor-pointer rounded-xl border border-[#E3DFD6] px-4 py-2 text-xs font-semibold text-[#1B2338] hover:border-[#8B2620] hover:text-[#8B2620]">
                                Buat Tautan Privat Baru
                            </button>
                        </form>
                    @endif

                    @if ($application->tenant)
                        <a href="{{ route('admin.tenants.show', $application->tenant) }}" class="mt-4 inline-block text-xs font-semibold text-[#8B2620] hover:underline">
                            Lihat Profil Penghuni →
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const roomSelect = document.getElementById('approve-room-select');
        const rentInput = document.getElementById('approve-monthly-rent');
        if (!roomSelect || !rentInput) return;

        roomSelect.addEventListener('change', () => {
            const option = roomSelect.options[roomSelect.selectedIndex];
            const price = option?.dataset?.price;
            if (price) {
                rentInput.value = price;
            }
        });
    });
</script>
@endpush
