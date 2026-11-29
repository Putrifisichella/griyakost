@php
    $isHome = request()->routeIs('home');
    $isProperties = request()->routeIs('website.properties.*');
    $isApply = request()->routeIs('website.rental-applications.*');
    $isLogin = request()->routeIs('login');
@endphp

<header class="sticky top-0 z-50 border-b border-[#E6E4DF] bg-white/95 backdrop-blur-sm">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[72px] sm:px-6 lg:px-8">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8B2620]/40">
            <img
                src="{{ asset('storage/logo-griyakos.png') }}"
                alt="GriyaKost"
                class="h-9 w-auto object-contain sm:h-10"
            >
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi Utama">
            <a
                href="{{ route('home') }}"
                class="rounded-lg px-4 py-2 text-sm font-medium transition-colors {{ $isHome ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
            >
                Beranda
            </a>

            <a
                href="{{ route('website.properties.index') }}"
                class="rounded-lg px-4 py-2 text-sm font-medium transition-colors {{ $isProperties ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
            >
                Daftar Kost
            </a>
        </nav>

        {{-- Desktop Auth / CTA Actions --}}
        <div class="hidden items-center gap-3 md:flex">
            @auth
                <a
                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('tenant.dashboard') }}"
                    class="rounded-lg border border-[#1E263D]/20 px-4 py-2 text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Penghuni' }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-[#8B2620] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-lg border px-4 py-2 text-sm font-semibold transition-colors {{ $isLogin ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#1E263D]/25 text-[#1E263D] hover:border-[#8B2620] hover:text-[#8B2620]' }}"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold text-white transition-colors {{ $isApply ? 'bg-[#731E19]' : 'bg-[#8B2620] hover:bg-[#731E19]' }}"
                >
                    Daftar
                </a>
            @endauth
        </div>

        {{-- Mobile Menu Toggle --}}
        <button
            type="button"
            id="mobile-menu-toggle"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="Buka menu navigasi"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E6E4DF] text-[#1E263D] transition-colors hover:bg-[#F4F3EF] md:hidden"
        >
            <svg id="mobile-menu-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Menu Panel --}}
    <div id="mobile-menu" class="hidden border-t border-[#E6E4DF] bg-white px-4 pb-5 pt-3 md:hidden">
        <nav class="flex flex-col gap-1" aria-label="Navigasi Mobile">
            <a
                href="{{ route('home') }}"
                class="rounded-lg px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isHome ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
            >
                Beranda
            </a>

            <a
                href="{{ route('website.properties.index') }}"
                class="rounded-lg px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isProperties ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
            >
                Daftar Kost
            </a>
        </nav>

        <div class="mt-3 flex flex-col gap-2 border-t border-[#E6E4DF] pt-3">
            @auth
                <a
                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('tenant.dashboard') }}"
                    class="w-full rounded-lg border border-[#1E263D]/25 px-4 py-2.5 text-center text-sm font-semibold text-[#1E263D]"
                >
                    {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Penghuni' }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-[#8B2620] px-4 py-2.5 text-center text-sm font-semibold text-white"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-lg border border-[#1E263D]/25 px-4 py-2.5 text-center text-sm font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="w-full rounded-lg bg-[#8B2620] px-4 py-2.5 text-center text-sm font-semibold text-white transition-colors hover:bg-[#731E19]"
                >
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</header>
