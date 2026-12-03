@extends('layouts.dashboard')

@section('title', 'Kelola Pengajuan Sewa - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B2338]">Pengajuan Sewa Kost</h1>
            <p class="mt-1 text-sm text-[#5F6677]">
                Tinjau setiap pengajuan calon penyewa sebelum memberikan persetujuan dan tautan privat aktivasi akun.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.applications.index') }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $status === '' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E3DFD6] bg-white text-[#5F6677] hover:text-[#1B2338]' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'pending']) }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $status === 'pending' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E3DFD6] bg-white text-[#5F6677] hover:text-[#1B2338]' }}">
                Menunggu ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'approved']) }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $status === 'approved' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E3DFD6] bg-white text-[#5F6677] hover:text-[#1B2338]' }}">
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'rejected']) }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $status === 'rejected' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E3DFD6] bg-white text-[#5F6677] hover:text-[#1B2338]' }}">
                Ditolak ({{ $counts['rejected'] }})
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_2px_10px_rgba(27,35,56,0.03)]">
        @if ($applications->isEmpty())
            <p class="py-10 text-center text-sm text-[#5F6677]">Tidak ada data pengajuan sewa.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E3DFD6] text-xs uppercase text-[#5F6677]">
                            <th class="pb-3 pr-4 font-semibold">Calon Penyewa</th>
                            <th class="pb-3 pr-4 font-semibold">Properti &amp; Tipe</th>
                            <th class="pb-3 pr-4 font-semibold">Rencana Masuk</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE6]">
                        @foreach ($applications as $application)
                            <tr class="transition-colors hover:bg-[#FAF8F4]/70">
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1B2338]">{{ $application->full_name }}</p>
                                    <p class="text-xs text-[#5F6677]">{{ $application->whatsapp_number }}</p>
                                </td>
                                <td class="py-4 pr-4">
                                    <p class="font-medium text-[#1B2338]">{{ $application->property->name }}</p>
                                    <p class="text-xs text-[#5F6677]">{{ $application->roomType->name }}</p>
                                </td>
                                <td class="py-4 pr-4 text-[#5F6677]">
                                    {{ $application->planned_start_date->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4">
                                    <x-status-badge :status="$application->status" />
                                </td>
                                <td class="py-4 text-right">
                                    <a
                                        href="{{ route('admin.applications.show', $application) }}"
                                        class="inline-flex rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                                    >
                                        Detail &amp; Tinjau
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
