@extends('layouts.app')
@section('title', $type === 'lost' ? 'Barang Hilang' : 'Barang Temuan')
@section('content')
<div class="mx-auto max-w-6xl space-y-8 px-4 py-10 pb-20 sm:px-6">
    <div class="border-b border-[#D4E1CB] pb-6"><h1 class="font-display text-3xl font-extrabold">{{ $type === 'lost' ? 'Daftar Barang Hilang' : 'Daftar Barang Temuan' }}</h1><p class="mt-2 max-w-2xl text-sm text-[#5D6E58]">{{ $type === 'lost' ? 'Laporan barang hilang yang telah diverifikasi admin.' : 'Laporan barang temuan terverifikasi yang dapat diajukan klaim.' }}</p></div>
    <form method="GET" class="space-y-4 rounded-xl border border-[#D4E1CB] bg-white p-5">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama barang atau warna..." class="rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-3 py-2.5 text-sm lg:col-span-2">
            <select name="category" class="rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-3 py-2.5 text-sm"><option value="">Semua Kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select>
            <input name="location" value="{{ request('location') }}" placeholder="Filter lokasi..." class="rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-3 py-2.5 text-sm">
            <input type="date" name="date" value="{{ request('date') }}" class="rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-3 py-2.5 text-sm">
        </div>
        <div class="flex items-center justify-between gap-3"><span class="text-xs text-[#5D6E58]">Menampilkan {{ $reports->total() }} laporan</span><div class="flex gap-2"><a href="{{ route('public.catalog', ['type' => $type]) }}" class="button-gold rounded-lg border px-4 py-2 text-xs font-medium">Reset</a><button class="rounded-lg px-4 py-2 text-xs font-semibold">Terapkan Filter</button></div></div>
    </form>
    @if ($reports->count())
        <div class="grid gap-6 md:grid-cols-3">@foreach ($reports as $report)<x-report-card :report="$report" />@endforeach</div>
        <div>{{ $reports->links() }}</div>
    @else
        <div class="rounded-xl border border-[#D4E1CB] bg-white p-12 text-center"><p class="font-display text-lg font-bold">Tidak Ada Laporan yang Sesuai</p><p class="mt-2 text-sm text-[#5D6E58]">Coba ubah kata kunci atau reset filter.</p></div>
    @endif
</div>
@endsection
