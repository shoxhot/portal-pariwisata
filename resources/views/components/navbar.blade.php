@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'portal.home', 'active' => request()->routeIs('portal.home')],
        ['label' => 'Paket Wisata', 'route' => 'portal.paket.index', 'active' => request()->routeIs('portal.paket.*')],
        ['label' => 'Berita', 'route' => 'portal.berita.index', 'active' => request()->routeIs('portal.berita.*')],
        ['label' => 'Pengumuman', 'route' => 'portal.pengumuman.index', 'active' => request()->routeIs('portal.pengumuman.*')],
        ['label' => 'Program Studi', 'route' => 'portal.program-studi', 'active' => request()->routeIs('portal.program-studi')],
        ['label' => 'Fasilitas', 'route' => 'portal.fasilitas', 'active' => request()->routeIs('portal.fasilitas')],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="relative z-40 bg-primary text-on-primary border-b border-primary-hover"
>
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl h-16 lg:h-20 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <a href="{{ route('portal.home') }}" class="flex items-center gap-gutter-sm min-w-0" aria-label="Politeknik Pariwisata Banua — Beranda">
            <x-icon name="explore" class="text-title-lg lg:text-headline-md shrink-0" />
            <span class="lg:hidden font-headline text-title-md text-on-primary whitespace-nowrap">Polpar Banua</span>
            <span class="hidden lg:flex flex-col">
                <span class="font-headline text-title-md text-on-primary leading-tight">Politeknik Pariwisata Banua</span>
                <span class="font-label text-label-sm text-on-primary">Kalimantan Selatan</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="font-label text-label-lg text-on-primary border-b-2 pb-1 transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'border-secondary' : 'border-transparent hover:border-secondary' }}"
                >{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('admin.dashboard') }}" title="Portal Admin" class="font-label text-label-lg bg-surface-container-lowest text-primary hover:bg-secondary hover:text-on-secondary px-gutter-md py-gutter-sm rounded-sm transition-colors duration-state-change ease-state-change">Portal Admin</a>
        </nav>

        <button
            type="button"
            @click="open = !open"
            aria-expanded="false"
            :aria-expanded="open.toString()"
            aria-controls="mobile-nav-drawer"
            :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 bg-primary-hover text-on-primary rounded-sm shrink-0"
        >
            <x-icon name="menu" class="text-title-lg" x-show="!open" />
            <x-icon name="close" class="text-title-lg" x-show="open" x-cloak />
        </button>
    </div>

    <nav
        id="mobile-nav-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-enter duration-surface-enter"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Navigasi utama mobile"
        class="lg:hidden bg-primary-hover border-t border-primary px-gutter-md py-gutter-md flex flex-col gap-gutter-sm"
    >
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                @click="open = false"
                class="font-label text-label-lg py-gutter-xs border-b transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'border-secondary text-secondary' : 'border-primary text-on-primary hover:text-secondary' }}"
            >{{ $item['label'] }}</a>
        @endforeach
        <a
            href="{{ route('portal.visi-misi') }}"
            @if (request()->routeIs('portal.visi-misi')) aria-current="page" @endif
            @click="open = false"
            class="font-label text-label-lg py-gutter-xs border-b transition-colors duration-state-change ease-state-change {{ request()->routeIs('portal.visi-misi') ? 'border-secondary text-secondary' : 'border-primary text-on-primary hover:text-secondary' }}"
        >Visi &amp; Misi</a>
        <a href="{{ route('admin.dashboard') }}" @click="open = false" class="font-label text-label-lg bg-surface-container-lowest text-primary hover:bg-secondary hover:text-on-secondary px-gutter-md py-gutter-sm rounded-sm text-center mt-gutter-xs transition-colors duration-state-change ease-state-change">Portal Admin</a>
    </nav>
</header>
