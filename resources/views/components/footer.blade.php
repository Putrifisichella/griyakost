<footer class="border-t border-[#E3DFD6] bg-[#1B2338] text-white/85">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center">
                    <x-brand-logo variant="light" size="md" />
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/70">
                    Hunian kost terkelola dengan lokasi strategis, harga bulanan yang transparan, dan portal penghuni untuk kemudahan tagihan maupun pembayaran.
                </p>

                <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs text-white/80">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>Dikelola langsung oleh pemilik GriyaKost</span>
                </div>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-xs font-bold uppercase tracking-widest text-[#D6B084]">Navigasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/75">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('website.properties.index') }}" class="transition-colors hover:text-white">Daftar Kost</a>
                    </li>
                    <li>
                        <a href="{{ route('website.rental-applications.create') }}" class="transition-colors hover:text-white">Ajukan Sewa</a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="transition-colors hover:text-white">Portal Penghuni &amp; Admin</a>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h3 class="text-xs font-bold uppercase tracking-widest text-[#D6B084]">Hubungi Pengelola</h3>
                <p class="mt-4 text-sm text-white/75">
                    Butuh survei lokasi atau informasi kamar kosong? Konsultasi langsung dengan admin GriyaKost.
                </p>

                <a
                    href="https://wa.me/6281908716960"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-4 inline-flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:border-emerald-400/50 hover:bg-emerald-600"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 0 1 2-2h3.28a1 1 0 0 1 .948.684l1.498 4.493a1 1 0 0 1-.502 1.21l-2.257 1.13a11.042 11.042 0 0 0 5.516 5.516l1.13-2.257a1 1 0 0 1 1.21-.502l4.493 1.498a1 1 0 0 1 .684.949V19a2 2 0 0 1-2 2h-1C9.716 21 3 14.284 3 6V5Z"/>
                    </svg>
                    <span>WhatsApp Admin (0819-0871-6960)</span>
                </a>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-white/60 sm:flex-row">
            <p>&copy; 2026 GriyaKost. All rights reserved.</p>
            <p>Sistem Informasi &amp; Manajemen Hunian GriyaKost</p>
        </div>
    </div>
</footer>
