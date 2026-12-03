@php
    $navItems = [
        [
            'label' => 'Ringkasan',
            'href' => route('tenant.dashboard'),
            'active' => request()->routeIs('tenant.dashboard'),
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'label' => 'Tagihan & Pembayaran',
            'href' => route('tenant.bills.index'),
            'active' => request()->routeIs('tenant.bills.*', 'tenant.payments.*'),
            'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
        ],
    ];
@endphp

@foreach ($navItems as $item)
    <a
        href="{{ $item['href'] }}"
        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#5F6677] hover:bg-[#F6F4EF] hover:text-[#1B2338]' }}"
    >
        <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-[#8B2620]' : 'text-[#5F6677]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
        </svg>
        <span>{{ $item['label'] }}</span>
    </a>
@endforeach
