<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard - GriyaKost')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="flex min-h-screen flex-col overflow-x-hidden bg-[#F4F3EF] text-[#1E263D] antialiased">

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-50 border-b border-[#E6E4DF] bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                    <img
                        src="{{ asset('storage/logo-griyakos.png') }}"
                        alt="GriyaKost"
                        class="h-8 w-auto object-contain sm:h-9"
                    >
                </a>

                <span class="hidden rounded-full border border-[#E6E4DF] bg-[#F4F3EF] px-2.5 py-0.5 text-xs font-semibold text-[#646A7A] sm:inline-flex">
                    {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Portal Penghuni' }}
                </span>
            </div>

            {{-- Desktop Links --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi Dashboard">
                @yield('nav_links')
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <a
                    href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 text-xs font-medium text-[#646A7A] transition-colors hover:bg-[#F4F3EF] hover:text-[#1E263D]"
                >
                    Website Publik
                </a>

                <div class="h-4 w-px bg-[#E6E4DF]"></div>

                <span class="text-xs font-semibold text-[#1E263D]">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg border border-[#1E263D]/20 px-3 py-1.5 text-xs font-semibold text-[#1E263D] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                    >
                        Keluar
                    </button>
                </form>
            </div>

            {{-- Mobile Toggle --}}
            <button
                type="button"
                id="mobile-menu-toggle"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Buka menu dashboard"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E6E4DF] text-[#1E263D] hover:bg-[#F4F3EF] lg:hidden"
            >
                <svg id="mobile-menu-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden border-t border-[#E6E4DF] bg-white px-4 pb-4 pt-3 lg:hidden">
            <nav class="flex flex-col gap-1">
                @yield('mobile_nav_links')
            </nav>

            <div class="mt-3 flex items-center justify-between border-t border-[#E6E4DF] pt-3">
                <span class="text-xs font-semibold text-[#1E263D]">{{ auth()->user()->name }}</span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="rounded-lg border border-[#E6E4DF] px-3 py-1.5 text-xs font-medium text-[#646A7A]">
                        Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-[#8B2620] px-3 py-1.5 text-xs font-semibold text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        <x-flash-messages />

        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')

</body>
</html>
