@php
    $navItems = [
        ['label' => 'Ringkasan', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Properti & Kamar', 'href' => route('admin.properties.index'), 'active' => request()->routeIs('admin.properties.*')],
        ['label' => 'Pengajuan Sewa', 'href' => route('admin.applications.index'), 'active' => request()->routeIs('admin.applications.*')],
        ['label' => 'Penghuni', 'href' => route('admin.tenants.index'), 'active' => request()->routeIs('admin.tenants.*')],
        ['label' => 'Tagihan', 'href' => route('admin.bills.index'), 'active' => request()->routeIs('admin.bills.*')],
        ['label' => 'Pembayaran', 'href' => route('admin.payments.index'), 'active' => request()->routeIs('admin.payments.*')],
    ];
@endphp

@foreach ($navItems as $item)
    <a
        href="{{ $item['href'] }}"
        class="rounded-lg px-3 py-2 text-xs font-medium transition-colors sm:text-sm {{ $item['active'] ? 'bg-[#FDF2F1] font-semibold text-[#8B2620]' : 'text-[#646A7A] hover:bg-[#F4F3EF] hover:text-[#1E263D]' }}"
    >
        {{ $item['label'] }}
    </a>
@endforeach
