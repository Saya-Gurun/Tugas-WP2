@props(['status'])
@php
    $styles = [
        'Pending' => 'bg-[#FFF8D6] text-[#7A5900]',
        'Approved' => 'bg-[#ECF5E4] text-[#285714]',
        'Rejected' => 'bg-[#FDECEC] text-[#B82828]',
        'In Process' => 'bg-[#E8F1FF] text-[#315AA7]',
        'Completed' => 'bg-[#E5F7EF] text-[#17644A]',
    ];
    $labels = ['Pending' => 'Menunggu Verifikasi', 'Approved' => 'Disetujui', 'Rejected' => 'Ditolak', 'In Process' => 'Dalam Proses', 'Completed' => 'Selesai'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold ' . ($styles[$status] ?? 'bg-gray-100 text-gray-700')]) }}>
    {{ $labels[$status] ?? $status }}
</span>
