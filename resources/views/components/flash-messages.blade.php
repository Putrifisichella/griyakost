@if (session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
        </svg>
        <div class="flex-1">
            <p class="font-medium">{{ session('success') }}</p>
            @if (session('activation_url'))
                <div class="mt-3 rounded-lg border border-emerald-200 bg-white p-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646A7A]">Tautan Privat Aktivasi Akun Penghuni</p>
                    <p class="mt-1 break-all font-mono text-xs text-[#1E263D]">{{ session('activation_url') }}</p>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <button
                            type="button"
                            onclick="navigator.clipboard.writeText('{{ session('activation_url') }}'); this.textContent='Tersalin!';"
                            class="cursor-pointer rounded-md border border-[#E6E4DF] bg-[#F4F3EF] px-3 py-1.5 text-xs font-semibold text-[#1E263D] hover:bg-[#E6E4DF]"
                        >
                            Salin Tautan
                        </button>
                        @if (session('activation_whatsapp_url'))
                            <a
                                href="{{ session('activation_whatsapp_url') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"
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
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/>
        </svg>
        <p class="font-medium">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
        <p class="font-semibold">Mohon periksa kembali data yang Anda masukkan:</p>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
