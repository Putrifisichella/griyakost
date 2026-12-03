@if (session('success'))
    <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-emerald-200/90 bg-emerald-50/90 px-4 py-3.5 text-sm text-emerald-900 shadow-xs">
        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m5 12 4 4L19 6"/>
            </svg>
        </span>
        <div class="flex-1">
            <p class="font-semibold leading-snug">{{ session('success') }}</p>
            @if (session('activation_url'))
                <div class="mt-3 rounded-xl border border-emerald-200 bg-white p-3.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#5F6677]">Tautan Privat Aktivasi Akun Penghuni</p>
                    <p class="mt-1.5 break-all rounded-lg bg-[#F6F4EF] px-2.5 py-1.5 font-mono text-xs text-[#1B2338]">{{ session('activation_url') }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            type="button"
                            data-copy-text="{{ session('activation_url') }}"
                            class="cursor-pointer rounded-lg border border-[#E3DFD6] bg-white px-3 py-1.5 text-xs font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                        >
                            Salin Tautan
                        </button>
                        @if (session('activation_whatsapp_url'))
                            <a
                                href="{{ session('activation_whatsapp_url') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-emerald-700"
                            >
                                Kirim via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-red-200/90 bg-red-50/90 px-4 py-3.5 text-sm text-red-900 shadow-xs">
        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-white">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v4m0 4h.01"/>
            </svg>
        </span>
        <p class="font-medium leading-snug">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-2xl border border-red-200/90 bg-red-50/90 px-4 py-3.5 text-sm text-red-900 shadow-xs">
        <p class="font-semibold">Mohon periksa kembali data yang Anda masukkan:</p>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
