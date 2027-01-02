@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="space-y-16 pb-20">
    <section class="border-b border-[#D4E1CB] bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:py-16">
            <div class="grid items-stretch gap-10 lg:grid-cols-12">
                <div class="flex flex-col justify-center space-y-6 lg:col-span-7">
                    <p class="text-xs font-semibold tracking-wide text-[#3D7E21]">Portal Resmi Barang Hilang &amp; Temuan Kampus</p>
                    <h1 class="font-display text-[clamp(2.1rem,3.8vw,3.25rem)] font-extrabold leading-[1.12] tracking-tight">Barang Hilang? Temukan Kembali Bersama Temuin.</h1>
                    <p class="max-w-xl text-base leading-relaxed text-[#5D6E58]">Layanan terpadu bagi mahasiswa, dosen, staf, dan masyarakat kampus untuk melaporkan barang hilang atau temuan secara cepat tanpa akun.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('public.report.form', ['type' => 'lost']) }}" class="rounded-lg bg-[#3D7E21] px-5 py-3 text-sm font-semibold text-white hover:bg-[#285714]">Laporkan Barang Hilang</a>
                        <a href="{{ route('public.report.form', ['type' => 'found']) }}" class="button-gold rounded-lg border px-5 py-3 text-sm font-semibold">Laporkan Barang Temuan</a>
                    </div>
                    <form action="{{ route('public.catalog', ['type' => 'found']) }}" class="flex max-w-xl flex-col gap-2.5 pt-2 sm:flex-row">
                        <input name="q" value="{{ request('q') }}" placeholder="Cari nama barang, lokasi, atau nomor laporan..." class="w-full rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-4 py-2.5 text-sm focus:border-[#3D7E21] focus:outline-none">
                        <button class="rounded-lg px-5 py-2.5 text-sm font-semibold">Cari Barang</button>
                    </form>
                </div>
                <div class="lg:col-span-5"><img src="{{ asset('assets/images/hero_campus_hub_1797005550349.jpg') }}" alt="Pos Layanan Temuin" class="h-full min-h-[280px] w-full rounded-2xl border border-[#D4E1CB] object-cover"></div>
            </div>
            <div class="mt-12 grid divide-y rounded-xl border border-[#D4E1CB] bg-[#F7FAF3] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                @foreach ([['Laporan Kehilangan', $stats['lost']], ['Laporan Barang Temuan', $stats['found']], ['Barang Berhasil Dikembalikan', $stats['returned']]] as $stat)
                    <div class="px-6 py-5"><p class="text-xs font-medium text-[#5D6E58]">{{ $stat[0] }}</p><p class="mt-1 font-display text-3xl font-extrabold {{ $loop->last ? 'text-[#3D7E21]' : '' }}">{{ $stat[1] }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="rounded-xl border border-[#D4E1CB] bg-white p-6">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-lg"><h2 class="font-display text-lg font-bold">Lacak Status Laporan atau Klaim</h2><p class="mt-1 text-sm text-[#5D6E58]">Masukkan nomor laporan TMN-... atau nomor klaim KLM-...</p></div>
                <form action="{{ route('public.track') }}" method="GET" class="flex max-w-md flex-1 gap-2.5">
                    <input name="number" required placeholder="Contoh: TMN-T-20261209-0002" class="w-full rounded-lg border border-[#D4E1CB] bg-[#F7FAF3] px-3.5 py-2.5 font-mono text-sm uppercase focus:outline-none">
                    <button class="rounded-lg bg-[#3D7E21] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#285714]">Lacak</button>
                </form>
            </div>
        </div>
    </section>

    @foreach ([['Barang Hilang Terbaru', $latestLost, 'lost'], ['Barang Temuan Terbaru', $latestFound, 'found']] as $section)
        <section class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6">
            <div class="flex items-end justify-between gap-4"><div><h2 class="font-display text-2xl font-bold">{{ $section[0] }}</h2><p class="mt-1 text-sm text-[#5D6E58]">Laporan terverifikasi yang terbaru.</p></div><a href="{{ route('public.catalog', ['type' => $section[2]]) }}" class="text-sm font-semibold text-[#3D7E21]">Lihat semua →</a></div>
            <div class="grid gap-6 md:grid-cols-3">@forelse ($section[1] as $report)<x-report-card :report="$report" />@empty<div class="col-span-3 rounded-xl border border-[#D4E1CB] bg-white p-10 text-center text-[#5D6E58]">Belum ada laporan.</div>@endforelse</div>
        </section>
    @endforeach
</div>
@endsection
