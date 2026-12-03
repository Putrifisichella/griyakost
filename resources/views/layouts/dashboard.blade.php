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

<body class="flex min-h-screen flex-col overflow-x-hidden bg-[#F6F4EF] text-[#1B2338] antialiased selection:bg-[#8B2620]/15 selection:text-[#8B2620]">

    {{-- Mobile & Tablet Top Navbar --}}
    <header class="sticky top-0 z-50 border-b border-[#E3DFD6] bg-white lg:hidden">
        <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                    <x-brand-logo size="sm" />
                </a>

                <span class="rounded-full border border-[#E3DFD6] bg-[#FAF8F4] px-2.5 py-0.5 text-[11px] font-semibold text-[#5F6677]">
                    {{ auth()->user()->role === 'admin' ? 'Admin' : 'Penghuni' }}
                </span>
            </div>

            <button
                type="button"
                id="mobile-menu-toggle"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Buka menu dashboard"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E3DFD6] text-[#1B2338] hover:bg-[#F6F4EF]"
            >
                <svg id="mobile-menu-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-[#E3DFD6] bg-white px-4 pb-4 pt-3">
            <nav class="flex flex-col gap-1" aria-label="Navigasi Dashboard Mobile">
                @yield('mobile_nav_links')
            </nav>

            <div class="mt-3 flex items-center justify-between border-t border-[#E3DFD6] pt-3">
                <span class="text-xs font-semibold text-[#1B2338]">{{ auth()->user()->name }}</span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="rounded-xl border border-[#E3DFD6] px-3 py-1.5 text-xs font-medium text-[#5F6677]">
                        Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl bg-[#8B2620] px-3 py-1.5 text-xs font-semibold text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1">
        {{-- Desktop Sidebar --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-[#E3DFD6] bg-white lg:flex">
            <div class="flex h-[74px] items-center justify-between border-b border-[#F0EDE6] px-6">
                <a href="{{ route('home') }}" class="flex items-center">
                    <x-brand-logo size="sm" />
                </a>
                <span class="rounded-full border border-[#E3DFD6] bg-[#FAF8F4] px-2.5 py-0.5 text-[11px] font-semibold text-[#5F6677]">
                    {{ auth()->user()->role === 'admin' ? 'Admin' : 'Penghuni' }}
                </span>
            </div>

            <div class="flex flex-1 flex-col justify-between p-4">
                <nav class="space-y-1" aria-label="Navigasi Dashboard">
                    @yield('nav_links')
                </nav>

                <div class="space-y-3 border-t border-[#F0EDE6] pt-4">
                    <a
                        href="{{ route('home') }}"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-[#5F6677] transition-colors hover:bg-[#F6F4EF] hover:text-[#1B2338]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Lihat Website Publik</span>
                    </a>

                    <div class="rounded-2xl border border-[#E3DFD6] bg-[#FAF8F4] p-3.5">
                        <p class="truncate text-xs font-bold text-[#1B2338]">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 truncate text-[11px] text-[#5F6677]">{{ auth()->user()->whatsapp_number }}</p>

                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-xl border border-[#E3DFD6] bg-white px-3 py-1.5 text-xs font-semibold text-[#1B2338] transition-colors hover:border-[#8B2620] hover:text-[#8B2620]"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-10">
                <x-flash-messages />

                @yield('content')
            </main>

            <footer class="border-t border-[#E3DFD6] bg-white/70 px-4 py-4 text-center text-xs text-[#5F6677] sm:px-6 lg:px-10">
                &copy; 2026 GriyaKost. All rights reserved.
            </footer>
        </div>
    </div>

    @stack('scripts')

</body>
</html>
