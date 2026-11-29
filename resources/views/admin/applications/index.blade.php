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
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">Panel Pengelola</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#1E263D]">Pengajuan Sewa Kost</h1>
            <p class="mt-1 text-sm text-[#646A7A]">
                Tinjau setiap pengajuan calon penyewa sebelum memberikan persetujuan dan tautan privat aktivasi akun.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.applications.index') }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $status === '' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E6E4DF] bg-white text-[#646A7A]' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'pending']) }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $status === 'pending' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E6E4DF] bg-white text-[#646A7A]' }}">
                Menunggu ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'approved']) }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $status === 'approved' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E6E4DF] bg-white text-[#646A7A]' }}">
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'rejected']) }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $status === 'rejected' ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E6E4DF] bg-white text-[#646A7A]' }}">
                Ditolak ({{ $counts['rejected'] }})
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
        @if ($applications->isEmpty())
            <p class="py-8 text-center text-sm text-[#646A7A]">Tidak ada data pengajuan sewa.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#E6E4DF] text-xs uppercase text-[#646A7A]">
                            <th class="pb-3 pr-4 font-semibold">Calon Penyewa</th>
                            <th class="pb-3 pr-4 font-semibold">Properti & Tipe</th>
                            <th class="pb-3 pr-4 font-semibold">Rencana Masuk</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEE9]">
                        @foreach ($applications as $application)
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-[#1E263D]">{{ $application->full_name }}</p>
                                    <p class="text-xs text-[#646A7A]">{{ $application->whatsapp_number }}</p>
                                </td>
                                <td class="py-4 pr-4">
                                    <p class="font-medium text-[#1E263D]">{{ $application->property->name }}</p>
                                    <p class="text-xs text-[#646A7A]">{{ $application->roomType->name }}</p>
                                </td>
                                <td class="py-4 pr-4 text-[#646A7A]">
                                    {{ $application->planned_start_date->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4">
                                    <x-status-badge :status="$application->status" />
                                </td>
                                <td class="py-4 text-right">
                                    <a
                                        href="{{ route('admin.applications.show', $application) }}"
                                        class="inline-flex rounded-lg border border-[#1E263D]/20 px-3 py-1.5 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]"
                                    >
                                        Detail & Tinjau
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
