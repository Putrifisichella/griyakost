@extends('website.layout')

@section('title', 'Pengajuan Sewa - GriyaKost')

@section('meta_description', 'Ajukan permohonan sewa kamar di GriyaKost secara online.')

@section('content')

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B2620]">
                Formulir Penyewaan
            </p>

            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#1E263D] sm:text-3xl">
                Ajukan Sewa Kost
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-[#646A7A] sm:text-base">
                Lengkapi formulir berikut untuk mengajukan sewa kamar. Admin GriyaKost akan meninjau pengajuan Anda dan menghubungi melalui WhatsApp.
            </p>
        </div>

        <form
            action="{{ route('website.rental-applications.store') }}"
            method="POST"
            class="space-y-5 rounded-2xl border border-[#E6E4DF] bg-white p-6 shadow-[0_2px_12px_rgba(30,38,61,0.04)] sm:p-8"
        >
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="full_name" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name') }}"
                    required
                    maxlength="150"
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                >

                @error('full_name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor WhatsApp --}}
            <div>
                <label for="whatsapp_number" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                    Nomor WhatsApp Aktif
                </label>

                <input
                    type="tel"
                    id="whatsapp_number"
                    name="whatsapp_number"
                    value="{{ old('whatsapp_number') }}"
                    required
                    maxlength="20"
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                    class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                >

                @error('whatsapp_number')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- Pilihan Properti --}}
                <div>
                    <label for="property_id" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Pilih Properti
                    </label>

                    <select
                        id="property_id"
                        name="property_id"
                        required
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                        <option value="">-- Pilih Properti --</option>

                        @foreach ($properties as $property)
                            <option
                                value="{{ $property->id }}"
                                @selected((string) old('property_id', request('property_id')) === (string) $property->id)
                            >
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('property_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilihan Jenis Kamar --}}
                <div>
                    <label for="room_type_id" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                        Pilih Jenis Kamar
                    </label>

                    <select
                        id="room_type_id"
                        name="room_type_id"
                        required
                        disabled
                        class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15 disabled:bg-[#F4F3EF] disabled:text-[#646A7A]"
                    >
                        <option value="">-- Pilih Jenis Kamar --</option>

                        @foreach ($properties as $property)
                            @foreach ($property->roomTypes as $roomType)
                                <option
                                    value="{{ $roomType->id }}"
                                    data-property-id="{{ $property->id }}"
                                    @selected((string) old('room_type_id', request('room_type_id')) === (string) $roomType->id)
                                >
                                    {{ $roomType->name }} (Rp{{ number_format($roomType->monthly_price, 0, ',', '.') }}/bln)
                                </option>
                            @endforeach
                        @endforeach
                    </select>

                    @error('room_type_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tanggal Mulai Sewa --}}
            <div>
                <label for="planned_start_date" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                    Rencana Tanggal Mulai Sewa
                </label>

                <input
                    type="date"
                    id="planned_start_date"
                    name="planned_start_date"
                    value="{{ old('planned_start_date') }}"
                    min="{{ now()->toDateString() }}"
                    required
                    class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                >

                @error('planned_start_date')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pesan Tambahan --}}
            <div>
                <label for="message" class="mb-1.5 block text-sm font-semibold text-[#1E263D]">
                    Pesan Tambahan
                    <span class="font-normal text-[#646A7A]">(Opsional)</span>
                </label>

                <textarea
                    id="message"
                    name="message"
                    rows="4"
                    maxlength="1000"
                    placeholder="Tuliskan pertanyaan atau kebutuhan khusus Anda."
                    class="w-full rounded-lg border border-[#E6E4DF] bg-white px-4 py-2.5 text-sm text-[#1E263D] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                >{{ old('message') }}</textarea>

                @error('message')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-lg bg-[#8B2620] px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
            >
                Kirim Pengajuan Sewa
            </button>

            <p class="text-center text-xs leading-relaxed text-[#646A7A]">
                Pengajuan akan ditinjau oleh admin GriyaKost. Setelah disetujui, Anda akan menerima tautan privat aktivasi akun penghuni.
            </p>
        </form>

        {{-- WhatsApp Alternative --}}
        <div class="mt-6 flex flex-col justify-between gap-4 rounded-2xl border border-[#E6E4DF] bg-white p-5 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-bold text-[#1E263D]">Ingin konsultasi langsung dengan pengelola?</p>
                <p class="mt-0.5 text-xs text-[#646A7A]">Hubungi admin GriyaKost melalui WhatsApp di 081908716960.</p>
            </div>

            <a
                href="https://wa.me/6281908716960?text={{ urlencode('Halo Admin GriyaKost, saya ingin mengajukan sewa kamar kost.') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex shrink-0 items-center justify-center rounded-lg border border-[#1E263D]/25 px-4 py-2 text-xs font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
            >
                Chat WhatsApp Admin
            </a>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const propertySelect = document.getElementById('property_id');
        const roomTypeSelect = document.getElementById('room_type_id');

        const initialRoomType = roomTypeSelect.value;

        function filterRoomTypes() {
            const selectedProperty = propertySelect.value;
            let selectedRoomExists = false;

            Array.from(roomTypeSelect.options).forEach(function (option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const belongsToProperty = option.dataset.propertyId === selectedProperty;
                option.hidden = !belongsToProperty;

                if (belongsToProperty && option.value === initialRoomType) {
                    selectedRoomExists = true;
                }
            });

            roomTypeSelect.disabled = !selectedProperty;

            if (!selectedRoomExists) {
                roomTypeSelect.value = '';
            }
        }

        propertySelect.addEventListener('change', function () {
            roomTypeSelect.value = '';
            filterRoomTypes();
        });

        filterRoomTypes();
    });
</script>
@endpush
