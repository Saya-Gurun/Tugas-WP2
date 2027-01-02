@extends('layouts.app')
@section('title', 'Hasil Pelacakan')
@section('content')
<div class="mx-auto max-w-2xl px-4 py-14 sm:px-6">
    <div class="rounded-2xl border border-[#D4E1CB] bg-white p-8">
        <p class="text-xs font-semibold text-[#3D7E21]">HASIL PELACAKAN</p>
        <h1 class="mt-2 font-display text-2xl font-bold">{{ $record instanceof \App\Models\Report ? $record->report_number : $record->claim_number }}</h1>
        <div class="mt-6 space-y-3 text-sm">
            <p><span class="text-[#5D6E58]">Nama Barang:</span> <strong>{{ $record instanceof \App\Models\Report ? $record->item_name : $record->report->item_name }}</strong></p>
            <p><span class="text-[#5D6E58]">Status:</span> <x-status-badge :status="$record->status" /></p>
            @if ($record->rejection_reason)<p><span class="text-[#5D6E58]">Alasan:</span> {{ $record->rejection_reason }}</p>@endif
        </div>
        <a href="{{ route('public.home') }}" class="mt-8 inline-block rounded-lg bg-[#3D7E21] px-5 py-2.5 text-sm font-semibold text-white">Kembali ke Beranda</a>
    </div>
</div>
@endsection
