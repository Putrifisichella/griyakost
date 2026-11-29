@props(['status'])

@php
    $styles = [
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'approved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'rejected' => 'bg-red-50 text-red-800 border-red-200',
        'active' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
        'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
        'unpaid' => 'bg-amber-50 text-amber-800 border-amber-200',
        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'success' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'failed' => 'bg-red-50 text-red-800 border-red-200',
        'expired' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];

    $labels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'active' => 'Aktif',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'unpaid' => 'Belum Lunas',
        'paid' => 'Lunas',
        'success' => 'Berhasil',
        'failed' => 'Gagal',
        'expired' => 'Kedaluwarsa',
    ];

    $class = $styles[$status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    $label = $labels[$status] ?? ucfirst((string) $status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {$class}"]) }}>
    {{ $label }}
</span>
