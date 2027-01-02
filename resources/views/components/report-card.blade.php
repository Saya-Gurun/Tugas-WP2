@props(['report'])
<article class="group flex flex-col overflow-hidden rounded-xl border border-[#D4E1CB] bg-white transition-colors hover:border-[#3D7E21]/50">
    <div class="aspect-[4/3] overflow-hidden bg-[#F0F5EB]">
        @if ($report->photo_path)
            <img src="{{ $report->photo_url }}" alt="{{ $report->item_name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
        @else
            <div class="flex h-full items-center justify-center text-sm font-medium text-[#5D6E58]">Foto belum tersedia</div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <div class="mb-2 flex items-center justify-between gap-2">
            <span class="truncate text-xs font-medium text-[#5D6E58]">{{ $report->category->name }}</span>
            <x-status-badge :status="$report->status" />
        </div>
        <h3 class="mb-3 line-clamp-2 font-display text-base font-bold">{{ $report->item_name }}</h3>
        <div class="mt-auto space-y-1.5 border-t border-[#E7EFE1] pt-3 text-xs text-[#5D6E58]">
            <p class="truncate">{{ $report->location }}</p>
            <div class="flex items-center justify-between gap-2">
                <span>{{ $report->incident_date->format('d M Y') }}</span>
                <span class="font-mono text-[11px]">{{ $report->report_number }}</span>
            </div>
        </div>
        <button type="button" data-modal-target="report-detail-{{ $report->id }}" class="mt-4 rounded-lg px-4 py-2.5 text-sm font-semibold">
            Lihat Detail
        </button>
    </div>
</article>

<x-report-detail-modal :report="$report" />
