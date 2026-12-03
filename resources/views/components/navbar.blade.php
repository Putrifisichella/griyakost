@php
    $isHome = request()->routeIs('home');
    $isProperties = request()->routeIs('website.properties.*');
    $isApply = request()->routeIs('website.rental-applications.*');
    $isLogin = request()->routeIs('login');
@endphp

<header class="sticky top-0 z-50 border-b border-[#E3DFD6]/90 bg-[#FFFFFF]/90 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[74px] sm:px-6 lg:px-8">
        {{-- Logo --}}
        <a
            href="{{ route('home') }}"
            class="flex shrink-0 items-center rounded-xl py-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8B2620]/40"
        >
            <x-brand-logo size="md" />
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-1.5 md:flex" aria-label="Navigasi Utama">
            <a
                href="{{ route('home') }}"
                class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $isHome ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#ECE8DF]/60 hover:text-[#1B2338]' }}"
            >
                Beranda
            </a>

            <a
                href="{{ route('website.properties.index') }}"
                class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $isProperties ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#ECE8DF]/60 hover:text-[#1B2338]' }}"
            >
                Daftar Kost
            </a>

            <a
                href="{{ route('website.rental-applications.create') }}"
                class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $isApply ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#ECE8DF]/60 hover:text-[#1B2338]' }}"
            >
                Ajukan Sewa
            </a>
        </nav>

        {{-- Desktop Auth / CTA Actions --}}
        <div class="hidden items-center gap-2.5 md:flex">
            @auth
                <a
                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('tenant.dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#1B2338]/15 bg-white px-4 py-2 text-sm font-semibold text-[#1B2338] shadow-2xs transition-all hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    <span>{{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Penghuni' }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-xl bg-[#8B2620] px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#711D18]"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl border px-4 py-2 text-sm font-semibold transition-all {{ $isLogin ? 'border-[#8B2620] bg-[#FDF2F1] text-[#8B2620]' : 'border-[#E3DFD6] bg-white text-[#1B2338] hover:border-[#1B2338]/35' }}"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#8B2620] px-4 py-2 text-sm font-semibold text-white shadow-xs transition-all hover:bg-[#711D18]"
                >
                    <span>Daftar</span>
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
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
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E3DFD6] bg-white text-[#1B2338] transition-colors hover:bg-[#F6F4EF] md:hidden"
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
    <div id="mobile-menu" class="hidden border-t border-[#E3DFD6] bg-white px-4 pb-5 pt-3 md:hidden">
        <nav class="flex flex-col gap-1" aria-label="Navigasi Mobile">
            <a
                href="{{ route('home') }}"
                class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isHome ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#F6F4EF] hover:text-[#1B2338]' }}"
            >
                Beranda
            </a>

            <a
                href="{{ route('website.properties.index') }}"
                class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isProperties ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#F6F4EF] hover:text-[#1B2338]' }}"
            >
                Daftar Kost
            </a>

            <a
                href="{{ route('website.rental-applications.create') }}"
                class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isApply ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#F6F4EF] hover:text-[#1B2338]' }}"
            >
                Ajukan Sewa
            </a>
        </nav>

        <div class="mt-3 flex flex-col gap-2 border-t border-[#E3DFD6] pt-3">
            @auth
                <a
                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('tenant.dashboard') }}"
                    class="w-full rounded-xl border border-[#1B2338]/20 px-4 py-2.5 text-center text-sm font-semibold text-[#1B2338]"
                >
                    {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Penghuni' }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#8B2620] px-4 py-2.5 text-center text-sm font-semibold text-white"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-xl border border-[#E3DFD6] px-4 py-2.5 text-center text-sm font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('website.rental-applications.create') }}"
                    class="w-full rounded-xl bg-[#8B2620] px-4 py-2.5 text-center text-sm font-semibold text-white transition-colors hover:bg-[#711D18]"
                >
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</header>
