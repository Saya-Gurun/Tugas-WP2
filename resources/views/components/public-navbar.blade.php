@php
    $links = [
        ['route' => 'public.home', 'label' => 'Beranda'],
        ['route' => 'public.catalog', 'params' => ['type' => 'lost'], 'label' => 'Barang Hilang'],
        ['route' => 'public.catalog', 'params' => ['type' => 'found'], 'label' => 'Barang Temuan'],
        ['route' => 'public.report.form', 'label' => 'Buat Laporan'],
        ['route' => 'public.about', 'label' => 'Tentang Temuin'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-[#D4E1CB] bg-white/95 backdrop-blur-sm">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-4 sm:px-6">
        <a href="{{ route('public.home') }}" class="rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#3D7E21]">
            <img src="{{ asset('assets/aistudio/Logo_Temuin_Hijau_Kuning_dengan_Ikon_Paket_edb508d0.png') }}" alt="TEMUIN" class="h-10 w-auto object-contain">
        </a>
        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            @foreach ($links as $link)
                @php($active = request()->routeIs($link['route']) && (! isset($link['params']) || request()->route('type') === $link['params']['type']))
                <a href="{{ route($link['route'], $link['params'] ?? []) }}"
                   class="relative py-2 text-sm font-medium transition-colors {{ $active ? 'font-semibold text-[#3D7E21]' : 'text-[#5D6E58] hover:text-[#1B2B17]' }}">
                    {{ $link['label'] }}
                    @if ($active)<span class="absolute inset-x-0 -bottom-[1px] h-0.5 bg-[#3D7E21]"></span>@endif
                </a>
            @endforeach
        </nav>
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
           class="button-primary hidden rounded-lg px-4 py-2 text-sm font-semibold lg:block">
            {{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}
        </a>
        <button type="button" data-menu-button aria-label="Buka menu" class="flex h-11 w-11 items-center justify-center rounded-lg border lg:hidden">
            <svg data-menu-icon viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
    <div data-mobile-menu class="hidden border-t border-[#D4E1CB] bg-white px-4 py-4 lg:hidden">
        @foreach ($links as $link)
            <a href="{{ route($link['route'], $link['params'] ?? []) }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-[#1B2B17] hover:bg-[#F7FAF3]">{{ $link['label'] }}</a>
        @endforeach
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="mt-2 block rounded-lg bg-[#3D7E21] px-4 py-2.5 text-center text-sm font-semibold text-white">{{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}</a>
    </div>
</header>
