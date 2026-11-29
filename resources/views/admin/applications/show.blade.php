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
        <a href="{{ route('admin.applications.index') }}" class="text-sm font-medium text-[#646A7A] hover:text-[#8B2620]">
            ← Kembali ke Daftar Pengajuan
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Applicant Info --}}
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)] lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0EEE9] pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646A7A]">Pengajuan #{{ $application->id }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-[#1E263D]">{{ $application->full_name }}</h1>
                </div>
                <x-status-badge :status="$application->status" />
            </div>

            <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <p class="text-xs text-[#646A7A]">Nomor WhatsApp</p>
                    <p class="mt-0.5 font-semibold text-[#1E263D]">{{ $application->whatsapp_number }}</p>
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
                    <p class="text-xs text-[#646A7A]">Rencana Tanggal Mulai Sewa</p>
                    <p class="mt-0.5 font-semibold text-[#1E263D]">{{ $application->planned_start_date->format('d F Y') }}</p>
                </div>

                <div>
                    <p class="text-xs text-[#646A7A]">Properti Diminati</p>
                    <p class="mt-0.5 font-semibold text-[#1E263D]">{{ $application->property->name }}</p>
                </div>

                <div>
                    <p class="text-xs text-[#646A7A]">Tipe Kamar & Harga</p>
                    <p class="mt-0.5 font-semibold text-[#1E263D]">
                        {{ $application->roomType->name }} (Rp{{ number_format($application->roomType->monthly_price, 0, ',', '.') }}/bulan)
                    </p>
                </div>
            </div>

            @if ($application->message)
                <div class="mt-5 rounded-xl border border-[#F0EEE9] bg-[#F4F3EF]/60 p-4">
                    <p class="text-xs font-semibold text-[#646A7A]">Pesan Calon Penyewa</p>
                    <p class="mt-1 text-sm text-[#1E263D]">{{ $application->message }}</p>
                </div>
            @endif

            @if ($application->reviewed_at)
                <div class="mt-5 border-t border-[#F0EEE9] pt-4 text-xs text-[#646A7A]">
                    Diproses oleh <span class="font-semibold text-[#1E263D]">{{ $application->reviewer?->name ?? 'Admin' }}</span>
                    pada {{ $application->reviewed_at->format('d M Y H:i') }}
                    @if ($application->admin_notes)
                        <p class="mt-1 text-[#1E263D]">Catatan: {{ $application->admin_notes }}</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Action Panel --}}
        <div class="space-y-6">
            @if ($application->status === 'pending')
                <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
                    <h2 class="text-base font-bold text-[#1E263D]">Setujui Pengajuan</h2>
                    <p class="mt-1 text-xs text-[#646A7A]">
                        Pilih kamar yang tersedia dan tanggal mulai sewa. Sistem akan otomatis membuat kontrak sewa, tagihan awal, dan tautan privat akun penghuni.
                    </p>

                    <form method="POST" action="{{ route('admin.applications.approve', $application) }}" class="mt-4 space-y-3.5">
                        @csrf

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Pilih Kamar Tersedia</label>
                            <select name="room_id" required class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                                <option value="">-- Pilih Kamar --</option>
                                @foreach ($availableRooms as $room)
                                    <option
                                        value="{{ $room->id }}"
                                        @selected((string) old('room_id') === (string) $room->id)
                                    >
                                        Kamar {{ $room->room_number }} — {{ $room->roomType->name }} (Rp{{ number_format($room->roomType->monthly_price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($availableRooms->isEmpty())
                                <p class="mt-1 text-[11px] text-red-600">
                                    Belum ada unit kamar tersedia di properti ini. Tambahkan kamar terlebih dahulu di menu Properti & Kamar.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Tanggal Mulai Sewa</label>
                            <input
                                type="date"
                                name="start_date"
                                value="{{ old('start_date', $application->planned_start_date->toDateString()) }}"
                                required
                                class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Harga Sewa Bulanan (Rp)</label>
                            <input
                                type="number"
                                name="monthly_rent"
                                value="{{ old('monthly_rent', $application->roomType->monthly_price) }}"
                                min="0"
                                required
                                class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Catatan Admin (Opsional)</label>
                            <textarea name="admin_notes" rows="2" class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">{{ old('admin_notes') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            @disabled($availableRooms->isEmpty())
                            class="w-full cursor-pointer rounded-lg bg-[#8B2620] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Setujui & Buat Tautan Privat
                        </button>
                    </form>
                </div>

                <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
                    <h2 class="text-base font-bold text-[#1E263D]">Tolak Pengajuan</h2>
                    <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="mt-3 space-y-3" onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                        @csrf
                        <textarea name="admin_notes" rows="2" placeholder="Alasan penolakan (opsional)" class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @elseif ($application->status === 'approved')
                <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
                    <h2 class="text-base font-bold text-[#1E263D]">Status Akun Penghuni</h2>

                    @if ($application->accountInvitation?->used_at)
                        <p class="mt-2 text-xs text-emerald-700 font-medium">
                            Akun penghuni sudah diaktifkan pada {{ $application->accountInvitation->used_at->format('d M Y H:i') }}.
                        </p>
                    @else
                        <p class="mt-2 text-xs text-[#646A7A]">
                            Penghuni belum mengaktifkan akunnya melalui tautan privat. Anda dapat membuat ulang tautan privat baru jika diperlukan.
                        </p>
                        <form method="POST" action="{{ route('admin.applications.invitation', $application) }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-[#1E263D]/25 px-4 py-2 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]">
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
