<footer class="border-t border-[#E6E4DF] bg-white">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 sm:flex-row sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center">
            <img
                src="{{ asset('storage/logo-griyakos.png') }}"
                alt="GriyaKost"
                class="h-8 w-auto object-contain"
            >
        </a>

        <p class="text-center text-xs text-[#646A7A]">
            &copy; 2026 GriyaKost. All rights reserved.
        </p>

        <div class="flex items-center gap-4 text-xs text-[#646A7A]">
            <a href="{{ route('website.properties.index') }}" class="transition-colors hover:text-[#1E263D]">
                Daftar Kost
            </a>
            <a href="https://wa.me/6281908716960" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#8B2620]">
                WhatsApp Admin
            </a>
        </div>
    </div>
</footer>
