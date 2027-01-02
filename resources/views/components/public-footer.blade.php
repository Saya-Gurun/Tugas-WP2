<footer class="border-t border-[#D4E1CB] bg-white">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-[#5D6E58] sm:px-6 sm:flex-row">
        <div class="flex flex-col items-center gap-3 sm:flex-row">
            <img src="{{ asset('assets/aistudio/Logo_Temuin_Hijau_Kuning_dengan_Ikon_Paket_edb508d0.png') }}" alt="TEMUIN" class="h-7 w-auto">
            <p class="font-medium text-[#1B2B17]">Sistem Informasi Barang Hilang dan Barang Temuan Kampus</p>
        </div>
        <div class="flex flex-wrap justify-center gap-5">
            <a href="{{ route('public.catalog', ['type' => 'lost']) }}" class="hover:text-[#3D7E21]">Barang Hilang</a>
            <a href="{{ route('public.catalog', ['type' => 'found']) }}" class="hover:text-[#3D7E21]">Barang Temuan</a>
            <a href="{{ route('public.report.form') }}" class="hover:text-[#3D7E21]">Buat Laporan</a>
            <a href="{{ route('public.about') }}" class="hover:text-[#3D7E21]">Tentang Temuin</a>
        </div>
    </div>
</footer>
