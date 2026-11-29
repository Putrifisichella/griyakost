@php
    $navItems = [
        ['label' => 'Ringkasan', 'route' => 'tenant.dashboard', 'active' => request()->routeIs('tenant.dashboard')],
        ['label' => 'Tagihan & Pembayaran', 'route' => 'tenant.bills.*', 'href' => route('tenant.bills.index'), 'active' => request()->routeIs('tenant.bills.*', 'tenant.payments.*')],
    ];
@endphp

@foreach ($navItems as $item)
    <a
        href="{{ $item['href'] ?? route($item['route']) }}"
        class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
    >
        {{ $item['label'] }}
    </a>
@endforeach
