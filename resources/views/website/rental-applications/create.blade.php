@extends('website.layout')

@section('title', 'Pengajuan Sewa - GriyaKost')

@section('meta_description', 'Ajukan permohonan sewa kamar di GriyaKost secara online.')

@section('content')

    @php
        $selectedPropertyId = (string) old('property_id', request('property_id'));
        $selectedRoomTypeId = (string) old('room_type_id', request('room_type_id'));

        $propertiesPayload = $properties->map(function ($property) {
            return [
                'id' => (string) $property->id,
                'name' => $property->name,
                'address' => $property->address,
                'room_types' => $property->roomTypes->map(function ($roomType) {
                    return [
                        'id' => (string) $roomType->id,
                        'name' => $roomType->name,
                        'monthly_price' => (int) $roomType->monthly_price,
                        'description' => $roomType->description,
                        'facilities' => $roomType->facilities ?? [],
                    ];
                })->values(),
            ];
        })->values();
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">
                Formulir Penyewaan
            </p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#1B2338] sm:text-3xl">
                Ajukan Sewa Kost
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#5F6677] sm:text-base">
                Lengkapi formulir berikut untuk mengajukan sewa kamar. Admin GriyaKost akan meninjau pengajuan Anda dan menghubungi melalui WhatsApp.
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Left Form --}}
            <form
                action="{{ route('website.rental-applications.store') }}"
                method="POST"
                class="space-y-5 rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_4px_20px_rgba(27,35,56,0.04)] sm:p-8 lg:col-span-7"
            >
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="full_name" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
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
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                        @error('full_name')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nomor WhatsApp --}}
                    <div>
                        <label for="whatsapp_number" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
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
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                        @error('whatsapp_number')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    {{-- Pilihan Properti --}}
                    <div>
                        <label for="property_id" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                            Pilih Properti
                        </label>
                        <select
                            id="property_id"
                            name="property_id"
                            required
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                        >
                            <option value="">-- Pilih Properti --</option>
                            @foreach ($properties as $property)
                                <option
                                    value="{{ $property->id }}"
                                    @selected($selectedPropertyId === (string) $property->id)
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
                        <label for="room_type_id" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                            Pilih Jenis Kamar
                        </label>
                        <select
                            id="room_type_id"
                            name="room_type_id"
                            required
                            @disabled($selectedPropertyId === '')
                            class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15 disabled:bg-[#F6F4EF] disabled:text-[#5F6677]"
                        >
                            <option value="">-- Pilih Jenis Kamar --</option>
                            @foreach ($properties as $property)
                                @if ($selectedPropertyId === '' || $selectedPropertyId === (string) $property->id)
                                    @foreach ($property->roomTypes as $roomType)
                                        <option
                                            value="{{ $roomType->id }}"
                                            @selected($selectedRoomTypeId === (string) $roomType->id)
                                        >
                                            {{ $roomType->name }} (Rp{{ number_format($roomType->monthly_price, 0, ',', '.') }}/bln)
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Tanggal Mulai Sewa --}}
                <div>
                    <label for="planned_start_date" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Rencana Tanggal Mulai Sewa
                    </label>
                    <input
                        type="date"
                        id="planned_start_date"
                        name="planned_start_date"
                        value="{{ old('planned_start_date') }}"
                        min="{{ now()->toDateString() }}"
                        required
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >
                    @error('planned_start_date')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pesan Tambahan --}}
                <div>
                    <label for="message" class="mb-1.5 block text-sm font-semibold text-[#1B2338]">
                        Pesan Tambahan
                        <span class="font-normal text-[#5F6677]">(Opsional)</span>
                    </label>
                    <textarea
                        id="message"
                        name="message"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tuliskan jadwal survei atau kebutuhan khusus Anda."
                        class="w-full rounded-xl border border-[#E3DFD6] bg-white px-4 py-2.5 text-sm text-[#1B2338] outline-none transition focus:border-[#8B2620] focus:ring-2 focus:ring-[#8B2620]/15"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-xl bg-[#8B2620] px-6 py-3.5 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
                >
                    Kirim Pengajuan Sewa
                </button>

                <p class="text-center text-xs leading-relaxed text-[#5F6677]">
                    Pengajuan akan ditinjau oleh admin GriyaKost. Setelah disetujui, Anda akan menerima tautan privat aktivasi akun penghuni.
                </p>
            </form>

            {{-- Right Summary & Assistance Sidebar --}}
            <aside class="space-y-5 lg:col-span-5">
                <div id="room-preview-card" class="rounded-2xl border border-[#E3DFD6] bg-white p-6 shadow-[0_4px_20px_rgba(27,35,56,0.04)]">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#8B2620]">Ringkasan Pilihan</p>
                    <h2 id="preview-property-name" class="mt-1.5 text-lg font-bold text-[#1B2338]">
                        Pilih Properti &amp; Tipe Kamar
                    </h2>
                    <p id="preview-property-address" class="mt-1 text-xs text-[#5F6677]">
                        Detail tarif bulanan dan fasilitas kamar akan muncul otomatis di sini.
                    </p>

                    <div id="preview-room-details" class="mt-5 hidden border-t border-[#F0EDE6] pt-4">
                        <div class="flex items-baseline justify-between">
                            <span id="preview-room-name" class="text-sm font-bold text-[#1B2338]"></span>
                            <span id="preview-room-price" class="tabular-nums text-lg font-extrabold text-[#8B2620]"></span>
                        </div>
                        <p id="preview-room-desc" class="mt-1.5 text-xs leading-relaxed text-[#5F6677]"></p>
                        <ul id="preview-room-facilities" class="mt-3 flex flex-wrap gap-1.5"></ul>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-6">
                    <h3 class="text-sm font-bold text-[#1B2338]">Alur Setelah Mengirim Pengajuan</h3>
                    <ol class="mt-3 space-y-2.5 text-xs leading-relaxed text-[#5F6677]">
                        <li class="flex gap-2.5">
                            <span class="font-bold text-[#8B2620]">1.</span>
                            <span>Admin GriyaKost mengecek ketersediaan kamar dan menghubungi nomor WhatsApp Anda.</span>
                        </li>
                        <li class="flex gap-2.5">
                            <span class="font-bold text-[#8B2620]">2.</span>
                            <span>Setelah disetujui, Anda menerima tautan privat aktivasi akun penghuni.</span>
                        </li>
                        <li class="flex gap-2.5">
                            <span class="font-bold text-[#8B2620]">3.</span>
                            <span>Tagihan bulanan otomatis mengikuti tanggal mulai sewa kamar Anda.</span>
                        </li>
                    </ol>
                </div>

                <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E3DFD6] bg-white p-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1B2338]">Butuh konsultasi langsung?</p>
                        <p class="mt-0.5 text-xs text-[#5F6677]">WhatsApp Admin: 081908716960</p>
                    </div>
                    <a
                        href="https://wa.me/6281908716960?text={{ urlencode('Halo Admin GriyaKost, saya ingin mengajukan sewa kamar kost.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex shrink-0 items-center justify-center rounded-xl border border-[#E3DFD6] px-4 py-2 text-xs font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                    >
                        Chat WhatsApp Admin
                    </a>
                </div>
            </aside>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const propertiesData = @json($propertiesPayload);
        const propertySelect = document.getElementById('property_id');
        const roomTypeSelect = document.getElementById('room_type_id');
        const initialRoomType = @json($selectedRoomTypeId);

        const previewPropertyName = document.getElementById('preview-property-name');
        const previewPropertyAddress = document.getElementById('preview-property-address');
        const previewRoomDetails = document.getElementById('preview-room-details');
        const previewRoomName = document.getElementById('preview-room-name');
        const previewRoomPrice = document.getElementById('preview-room-price');
        const previewRoomDesc = document.getElementById('preview-room-desc');
        const previewRoomFacilities = document.getElementById('preview-room-facilities');

        const formatRupiah = (amount) => 'Rp' + Number(amount || 0).toLocaleString('id-ID') + '/bln';

        function updatePreview() {
            const prop = propertiesData.find((p) => p.id === propertySelect.value);
            if (!prop) {
                previewPropertyName.textContent = 'Pilih Properti & Tipe Kamar';
                previewPropertyAddress.textContent = 'Detail tarif bulanan dan fasilitas kamar akan muncul otomatis di sini.';
                previewRoomDetails.classList.add('hidden');
                return;
            }

            previewPropertyName.textContent = prop.name;
            previewPropertyAddress.textContent = prop.address;

            const roomType = prop.room_types.find((rt) => rt.id === roomTypeSelect.value);
            if (!roomType) {
                previewRoomDetails.classList.add('hidden');
                return;
            }

            previewRoomName.textContent = roomType.name;
            previewRoomPrice.textContent = formatRupiah(roomType.monthly_price);
            previewRoomDesc.textContent = roomType.description || '';
            previewRoomFacilities.innerHTML = '';

            (roomType.facilities || []).forEach((item) => {
                const li = document.createElement('li');
                li.className = 'rounded-md bg-[#F6F4EF] px-2.5 py-1 text-[11px] font-medium text-[#1B2338]';
                li.textContent = item;
                previewRoomFacilities.appendChild(li);
            });

            previewRoomDetails.classList.remove('hidden');
        }

        function rebuildRoomTypes(preferredValue = '') {
            const prop = propertiesData.find((p) => p.id === propertySelect.value);
            roomTypeSelect.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Pilih Jenis Kamar --';
            roomTypeSelect.appendChild(placeholder);

            if (!prop) {
                roomTypeSelect.disabled = true;
                updatePreview();
                return;
            }

            prop.room_types.forEach((rt) => {
                const option = document.createElement('option');
                option.value = rt.id;
                option.textContent = `${rt.name} (${formatRupiah(rt.monthly_price)})`;
                if (preferredValue && preferredValue === rt.id) {
                    option.selected = true;
                }
                roomTypeSelect.appendChild(option);
            });

            roomTypeSelect.disabled = false;
            updatePreview();
        }

        propertySelect.addEventListener('change', () => {
            rebuildRoomTypes('');
        });

        roomTypeSelect.addEventListener('change', updatePreview);

        rebuildRoomTypes(initialRoomType);
    });
</script>
@endpush
