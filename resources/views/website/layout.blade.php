<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GriyaKost - Hunian Nyaman')</title>

    <meta name="description" content="@yield('meta_description', 'Temukan hunian kost nyaman bersama GriyaKost.')">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="flex min-h-screen flex-col overflow-x-hidden bg-[#F6F4EF] text-[#1B2338] antialiased selection:bg-[#8B2620]/15 selection:text-[#8B2620]">

    <x-navbar />

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <x-flash-messages />
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')

</body>
</html>
