@props([
    'variant' => 'dark',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'h-7',
        'md' => 'h-9',
        'lg' => 'h-11',
    ];

    $heightClass = $sizes[$size] ?? $sizes['md'];
    $roofColor = $variant === 'light' ? '#E28B83' : '#731D18';
    $wordmarkColor = $variant === 'light' ? '#FFFFFF' : '#1B2338';
    $subtitleColor = $variant === 'light' ? '#D6B084' : '#9C6B3B';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg
        viewBox="0 0 132 58"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        class="{{ $heightClass }} w-auto"
        aria-label="GriyaKost"
        role="img"
    >
        {{-- Architectural pitched roof + chimney --}}
        <path
            d="M32 23.5L66 4L100 23.5"
            stroke="{{ $roofColor }}"
            stroke-width="4.2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <path
            d="M42 12.5V6.5H47.5V15.5"
            fill="{{ $roofColor }}"
        />

        {{-- Brand wordmark --}}
        <text
            x="66"
            y="42.5"
            text-anchor="middle"
            fill="{{ $wordmarkColor }}"
            font-family="'Plus Jakarta Sans', system-ui, sans-serif"
            font-size="21"
            font-weight="800"
            letter-spacing="2.2"
        >GRIYA</text>

        {{-- Subtitle --}}
        <text
            x="66"
            y="55"
            text-anchor="middle"
            fill="{{ $subtitleColor }}"
            font-family="'Plus Jakarta Sans', system-ui, sans-serif"
            font-size="9.5"
            font-weight="600"
            letter-spacing="5.5"
        >KOST</text>
    </svg>
</span>
