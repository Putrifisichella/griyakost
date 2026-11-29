@extends('layouts.dashboard')

@section('title', 'Kelola ' . $property->name . ' - GriyaKost')

@section('nav_links')
    @include('admin._nav')
@endsection

@section('mobile_nav_links')
    @include('admin._nav')
@endsection

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.properties.index') }}" class="text-sm font-medium text-[#646A7A] hover:text-[#8B2620]">
            ← Kembali ke Daftar Properti
        </a>

        <a
            href="{{ route('website.properties.show', $property->slug) }}"
            target="_blank"
            class="text-xs font-semibold text-[#8B2620] hover:underline"
        >
            Lihat di Website Publik ↗
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Property Info Form --}}
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)] lg:col-span-2">
            <h1 class="text-xl font-bold text-[#1E263D]">Informasi {{ $property->name }}</h1>

            <form method="POST" action="{{ route('admin.properties.update', $property) }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">Nama Properti</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $property->name) }}"
                        required
                        class="w-full rounded-lg border border-[#E6E4DF] px-4 py-2.5 text-sm outline-none focus:border-[#8B2620]"
                    >
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">Alamat</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $property->address) }}"
                        required
                        class="w-full rounded-lg border border-[#E6E4DF] px-4 py-2.5 text-sm outline-none focus:border-[#8B2620]"
                    >
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="w-full rounded-lg border border-[#E6E4DF] px-4 py-2.5 text-sm outline-none focus:border-[#8B2620]"
                    >{{ old('description', $property->description) }}</textarea>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-[#1E263D]">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $property->is_active)) class="h-4 w-4 rounded border-[#E6E4DF] text-[#8B2620]">
                    <span>Properti Aktif (Tampil di Website)</span>
                </label>

                <div>
                    <button type="submit" class="cursor-pointer rounded-lg bg-[#8B2620] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#731E19]">
                        Simpan Perubahan Properti
                    </button>
                </div>
            </form>
        </div>

        {{-- Property Images --}}
        <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
            <h2 class="text-base font-bold text-[#1E263D]">Foto Properti</h2>

            <div class="mt-4 space-y-3">
                @foreach ($property->images as $image)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-[#F0EEE9] p-2.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}" alt="{{ $image->caption }}" class="h-12 w-16 rounded-lg object-cover">
                            <div class="text-xs">
                                <p class="font-semibold text-[#1E263D]">{{ $image->is_primary ? 'Foto Utama' : 'Galeri' }}</p>
                                <p class="truncate text-[#646A7A]">{{ $image->caption ?: basename($image->image_path) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5">
                            @if (! $image->is_primary)
                                <form method="POST" action="{{ route('admin.properties.images.primary', [$property, $image]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer rounded border border-[#E6E4DF] px-2 py-1 text-[11px] font-semibold text-[#1E263D] hover:border-[#8B2620]">
                                        Utama
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.properties.images.destroy', [$property, $image]) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded border border-red-200 px-2 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('admin.properties.images.store', $property) }}" enctype="multipart/form-data" class="mt-5 space-y-3 border-t border-[#F0EEE9] pt-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Unggah Foto Baru</label>
                    <input type="file" name="image" accept="image/*" required class="w-full text-xs text-[#646A7A]">
                </div>
                <input type="text" name="caption" placeholder="Keterangan foto (opsional)" class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                <label class="inline-flex items-center gap-2 text-xs text-[#646A7A]">
                    <input type="checkbox" name="is_primary" value="1" class="rounded border-[#E6E4DF]">
                    Jadikan foto utama
                </label>
                <button type="submit" class="w-full cursor-pointer rounded-lg border border-[#1E263D]/25 px-4 py-2 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]">
                    Unggah Foto
                </button>
            </form>
        </div>
    </div>

    {{-- Room Types & Rooms --}}
    <div class="mt-8 space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-[#1E263D]">Tipe Kamar & Unit Kamar</h2>
        </div>

        @foreach ($property->roomTypes as $roomType)
            <div class="rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_10px_rgba(30,38,61,0.04)]">
                <div class="grid gap-6 lg:grid-cols-2">
                    {{-- Update Room Type Form --}}
                    <div>
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-base font-bold text-[#1E263D]">Tipe: {{ $roomType->name }}</h3>
                            <span class="text-xs font-semibold text-[#646A7A]">
                                {{ $roomType->availableRoomsCount() }} / {{ $roomType->totalActiveRoomsCount() }} tersedia
                            </span>
                        </div>

                        <form method="POST" action="{{ route('admin.room-types.update', $roomType) }}" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="grid gap-3 sm:grid-cols-3">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Nama Tipe</label>
                                    <input type="text" name="name" value="{{ $roomType->name }}" required class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Harga / Bulan (Rp)</label>
                                    <input type="number" name="monthly_price" value="{{ $roomType->monthly_price }}" min="0" required class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Kapasitas</label>
                                    <input type="number" name="capacity" value="{{ $roomType->capacity }}" min="1" max="10" required class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                                </div>
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Deskripsi</label>
                                <input type="text" name="description" value="{{ $roomType->description }}" class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#1E263D]">Fasilitas (pisahkan dengan baris baru atau koma)</label>
                                <textarea name="facilities_text" rows="2" class="w-full rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">{{ implode(', ', $roomType->facilities ?? []) }}</textarea>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label class="inline-flex items-center gap-2 text-xs text-[#1E263D]">
                                    <input type="checkbox" name="is_active" value="1" @checked($roomType->is_active) class="rounded border-[#E6E4DF]">
                                    Tipe kamar aktif
                                </label>

                                <button type="submit" class="cursor-pointer rounded-lg bg-[#8B2620] px-4 py-2 text-xs font-semibold text-white hover:bg-[#731E19]">
                                    Simpan Tipe Kamar
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Rooms List & Add Room --}}
                    <div class="border-t border-[#F0EEE9] pt-5 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                        <h4 class="text-sm font-bold text-[#1E263D]">Daftar Unit Kamar</h4>

                        <div class="mt-3 space-y-2">
                            @forelse ($roomType->rooms->sortBy('room_number') as $room)
                                @php
                                    $isOccupied = $room->rentals->where('status', 'active')->isNotEmpty();
                                @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#F0EEE9] bg-[#F4F3EF]/50 px-3 py-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#1E263D]">Kamar {{ $room->room_number }}</span>
                                        @if (! $room->is_active)
                                            <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[11px] font-semibold text-slate-700">Nonaktif</span>
                                        @elseif ($isOccupied)
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Terisi</span>
                                        @else
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">Tersedia</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('admin.rooms.update', $room) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="room_number" value="{{ $room->room_number }}">
                                            <input type="hidden" name="is_active" value="{{ $room->is_active ? 0 : 1 }}">
                                            <button type="submit" class="cursor-pointer rounded border border-[#E6E4DF] bg-white px-2 py-1 text-[11px] font-semibold text-[#1E263D] hover:border-[#8B2620]">
                                                {{ $room->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        @if (! $isOccupied)
                                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar {{ $room->room_number }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cursor-pointer rounded border border-red-200 bg-white px-2 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-[#646A7A]">Belum ada unit kamar pada tipe ini.</p>
                            @endforelse
                        </div>

                        <form method="POST" action="{{ route('admin.rooms.store', $roomType) }}" class="mt-4 flex flex-wrap gap-2 border-t border-[#F0EEE9] pt-4">
                            @csrf
                            <input
                                type="text"
                                name="room_number"
                                required
                                placeholder="No. Kamar (mis. A-01)"
                                class="flex-1 rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs"
                            >
                            <button type="submit" class="cursor-pointer rounded-lg border border-[#1E263D]/25 bg-white px-3.5 py-2 text-xs font-semibold text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]">
                                + Tambah Kamar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Add New Room Type --}}
        <div class="rounded-2xl border border-dashed border-[#D6D3CB] bg-white p-6">
            <h3 class="text-base font-bold text-[#1E263D]">Tambah Tipe Kamar Baru</h3>
            <form method="POST" action="{{ route('admin.room-types.store', $property) }}" class="mt-4 grid gap-3 sm:grid-cols-4">
                @csrf
                <input type="text" name="name" required placeholder="Nama tipe (mis. VIP AC)" class="rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                <input type="number" name="monthly_price" required min="0" placeholder="Harga/bulan (Rp)" class="rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                <input type="number" name="capacity" value="1" required min="1" max="10" placeholder="Kapasitas" class="rounded-lg border border-[#E6E4DF] px-3 py-2 text-xs">
                <button type="submit" class="cursor-pointer rounded-lg bg-[#8B2620] px-4 py-2 text-xs font-semibold text-white hover:bg-[#731E19]">
                    + Tambah Tipe Kamar
                </button>
            </form>
        </div>
    </div>

@endsection
