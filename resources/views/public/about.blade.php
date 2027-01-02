@extends('layouts.app')
@section('title', 'Tentang Temuin')
@section('content')
<div class="mx-auto max-w-5xl space-y-14 px-4 py-12 pb-20 sm:px-6">
    <section class="space-y-6 rounded-2xl border border-[#D4E1CB] bg-white p-8 sm:p-10">
        <p class="text-xs font-semibold text-[#3D7E21]">Tentang Sistem</p>
        <h1 class="max-w-2xl font-display text-3xl font-extrabold sm:text-4xl">Mengembalikan Barang Kampus Secara Tertib, Aman, dan Terverifikasi.</h1>
        <p class="max-w-3xl text-base leading-relaxed text-[#5D6E58]"><strong class="text-[#1B2B17]">TEMUIN</strong> menjembatani penemu barang dan pemilik asli melalui kurasi admin yang menjaga privasi dan keabsahan bukti.</p>
        <div class="grid gap-6 border-t border-[#E7EFE1] pt-4 md:grid-cols-3">
            <div><h2 class="font-display font-bold">Tanpa Hambatan Akun</h2><p class="mt-1 text-sm text-[#5D6E58]">Pelapor dan pengklaim cukup mengisi formulir dan menyimpan nomor pelacakan.</p></div>
            <div><h2 class="font-display font-bold">Perlindungan Privasi</h2><p class="mt-1 text-sm text-[#5D6E58]">Kontak pelapor dan pengklaim hanya dapat diakses admin.</p></div>
            <div><h2 class="font-display font-bold">Verifikasi &amp; Arsip</h2><p class="mt-1 text-sm text-[#5D6E58]">Admin memverifikasi laporan dan mengarsipkan penyelesaian selama dua bulan.</p></div>
        </div>
    </section>
    <section class="space-y-6"><div><h2 class="font-display text-2xl font-bold">Alur Laporan Hingga Barang Dikembalikan</h2><p class="mt-1 text-sm text-[#5D6E58]">Tahapan baku untuk memastikan barang kembali ke pemilik sah.</p></div>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ([['Buat Laporan', 'Pengguna membuat laporan dan mendapatkan nomor unik.'], ['Verifikasi Admin', 'Admin memeriksa serta menyetujui atau menolak laporan.'], ['Publikasi', 'Laporan terverifikasi ditampilkan tanpa kontak pribadi.'], ['Ajukan Klaim', 'Pengguna mengirim identitas dan bukti kepemilikan.'], ['Verifikasi Klaim', 'Admin memeriksa bukti dan kecocokan ciri.'], ['Serah Terima', 'Klaim disetujui masuk ke proses serah terima.'], ['Barang Dikembalikan', 'Admin memverifikasi dokumentasi dan mengarsipkan laporan.']] as $step)
                <div class="rounded-xl border border-[#D4E1CB] bg-white p-5"><p class="font-mono text-xs font-semibold text-[#3D7E21]">LANGKAH {{ $loop->iteration }}</p><h3 class="mt-1 font-display font-bold">{{ $step[0] }}</h3><p class="mt-1 text-sm text-[#5D6E58]">{{ $step[1] }}</p></div>
            @endforeach
        </div>
    </section>
    <section class="flex flex-col items-center justify-between gap-6 rounded-2xl border border-[#C3DDB0] bg-[#ECF5E4] p-8 sm:flex-row"><div><h2 class="font-display text-xl font-bold">Kehilangan atau menemukan barang di kampus?</h2><p class="text-sm text-[#5D6E58]">Buat laporan atau lihat barang temuan sekarang.</p></div><div class="flex gap-3"><a href="{{ route('public.report.form') }}" class="rounded-lg bg-[#3D7E21] px-5 py-2.5 text-sm font-semibold text-white">Buat Laporan</a><a href="{{ route('public.catalog', ['type' => 'found']) }}" class="button-gold rounded-lg border px-5 py-2.5 text-sm font-semibold">Lihat Temuan</a></div></section>
</div>
@endsection
